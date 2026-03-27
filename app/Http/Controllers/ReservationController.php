<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Reservation;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Events\StockUpdated;

class ReservationController extends Controller
{
    public function create(Request $request)
    {
        $timeSlot = TimeSlot::with('popupStore.products')->findOrFail($request->time_slot_id);

        if (!$timeSlot->isAvailable()) {
            return back()->with('error', '선택한 시간대가 만석입니다.');
        }

        // Parse cart data from query string (products[id] = quantity)
        $cartData = $request->get('products', []);
        $selectedProducts = collect();
        foreach ($cartData as $productId => $quantity) {
            if ((int)$quantity > 0) {
                $product = $timeSlot->popupStore->products->firstWhere('id', $productId);
                if ($product) {
                    $selectedProducts->push((object)[
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => $product->price,
                        'quantity' => (int)$quantity,
                    ]);
                }
            }
        }

        return view('reservations.create', compact('timeSlot', 'selectedProducts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'time_slot_id' => 'required|exists:time_slots,id',
            'products' => 'required|array|min:1',
            'products.*' => 'integer|min:0',
        ]);

        // Filter out zero-quantity products and build items array
        $items = [];
        foreach ($validated['products'] as $productId => $quantity) {
            if ((int)$quantity > 0) {
                $items[] = ['id' => (int)$productId, 'quantity' => (int)$quantity];
            }
        }

        if (empty($items)) {
            return back()->with('error', '상품을 1개 이상 선택해주세요.');
        }

        $lockKey = 'reservation:lock:' . $validated['time_slot_id'];

        $lock = Cache::lock($lockKey, 10);

        if (!$lock->get()) {
            return back()->with('error', '다른 사용자가 예약 중입니다. 잠시 후 다시 시도해주세요.');
        }

        try {
            return DB::transaction(function () use ($items, $validated, $request) {
                $timeSlot = TimeSlot::lockForUpdate()->findOrFail($validated['time_slot_id']);

                if (!$timeSlot->isAvailable()) {
                    return back()->with('error', '선택한 시간대가 만석입니다.');
                }

                $totalAmount = 0;
                $productDetails = [];

                foreach ($items as $item) {
                    $product = Product::findOrFail($item['id']);

                    if (!$product->decrementStock($item['quantity'])) {
                        throw new \Exception("'{$product->name}' 재고가 부족합니다.");
                    }

                    $totalAmount += $product->price * $item['quantity'];
                    $productDetails[] = [
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'unit_price' => $product->price,
                    ];
                }

                $reservation = Reservation::create([
                    'user_id' => $request->user()->id,
                    'time_slot_id' => $timeSlot->id,
                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                    'total_amount' => $totalAmount,
                ]);

                foreach ($productDetails as $detail) {
                    $reservation->reservationProducts()->create($detail);
                }

                $timeSlot->increment('current_bookings');

                Cache::forget('stores.active');

                foreach ($items as $item) {
                    $product = Product::find($item['id']);
                    if ($product) {
                        event(new StockUpdated($product->id, $product->name, $product->current_stock, $timeSlot->popup_store_id));
                    }
                }

                return redirect()->route('payment.checkout', $reservation);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        } finally {
            $lock->release();
        }
    }

    public function index(Request $request)
    {
        $reservations = $request->user()->reservations()
            ->with(['timeSlot.popupStore', 'reservationProducts.product'])
            ->latest()
            ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    public function show(Reservation $reservation)
    {
        $this->authorize('view', $reservation);
        $reservation->load(['timeSlot.popupStore', 'reservationProducts.product']);
        return view('reservations.show', compact('reservation'));
    }

    public function cancel(Reservation $reservation)
    {
        $this->authorize('view', $reservation);

        if ($reservation->status === 'cancelled') {
            return back()->with('error', '이미 취소된 예약입니다.');
        }

        $timeSlot = $reservation->timeSlot;
        $hoursUntilSlot = now()->diffInHours($timeSlot->date->setTimeFrom(\Carbon\Carbon::parse($timeSlot->start_time)), false);

        DB::transaction(function () use ($reservation, $timeSlot) {
            $reservation->update([
                'status' => 'cancelled',
                'payment_status' => $reservation->payment_status === 'paid' ? 'refund_pending' : 'unpaid',
            ]);

            $timeSlot->decrement('current_bookings');

            foreach ($reservation->reservationProducts as $rp) {
                Product::where('id', $rp->product_id)
                    ->increment('current_stock', $rp->quantity);
            }
        });

        if ($reservation->payment_status === 'refund_pending') {
            dispatch(new \App\Jobs\ProcessRefund($reservation));
        }

        return redirect()->route('reservations.index')->with('success', '예약이 취소되었습니다.');
    }
}
