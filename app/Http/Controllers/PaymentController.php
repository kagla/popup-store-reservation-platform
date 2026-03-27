<?php
namespace App\Http\Controllers;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function checkout(Reservation $reservation)
    {
        $this->authorize('view', $reservation);

        if ($reservation->payment_status === 'paid') {
            return redirect()->route('reservations.show', $reservation);
        }

        $reservation->load(['timeSlot.popupStore', 'reservationProducts.product']);

        return view('payment.checkout', [
            'reservation' => $reservation,
            'clientKey' => config('services.toss.client_key'),
        ]);
    }

    public function success(Request $request)
    {
        $paymentKey = $request->paymentKey;
        $orderId = $request->orderId;
        $amount = $request->amount;

        $reservationId = str_replace('ORDER-', '', $orderId);
        $reservation = Reservation::findOrFail($reservationId);

        if ((int)$amount !== (int)$reservation->total_amount) {
            return redirect()->route('payment.fail')->with('error', '결제 금액이 일치하지 않습니다.');
        }

        $response = Http::withBasicAuth(config('services.toss.secret_key'), '')
            ->post('https://api.tosspayments.com/v1/payments/confirm', [
                'paymentKey' => $paymentKey,
                'orderId' => $orderId,
                'amount' => (int)$amount,
            ]);

        if ($response->successful()) {
            $reservation->update([
                'status' => 'confirmed',
                'payment_status' => 'paid',
                'payment_key' => $paymentKey,
            ]);

            $this->generateQrCode($reservation);

            return redirect()->route('reservations.show', $reservation)->with('success', '결제가 완료되었습니다.');
        }

        return redirect()->route('payment.fail')->with('error', $response->json('message', '결제 승인에 실패했습니다.'));
    }

    public function fail(Request $request)
    {
        return view('payment.fail', [
            'message' => $request->session()->get('error', $request->get('message', '결제에 실패했습니다.')),
        ]);
    }

    private function generateQrCode(Reservation $reservation)
    {
        $qrContent = route('admin.checkin.verify', $reservation->id);
        $path = 'qrcodes/reservation-' . $reservation->id . '.svg';

        $qrCode = QrCode::format('svg')
            ->size(300)
            ->generate($qrContent);

        Storage::disk('public')->put($path, $qrCode);

        $reservation->update(['qr_code_path' => $path]);
    }
}
