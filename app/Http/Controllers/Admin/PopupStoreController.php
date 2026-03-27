<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\PopupStore;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PopupStoreController extends Controller
{
    public function index()
    {
        $stores = PopupStore::withCount(['products', 'timeSlots', 'timeSlots as reservations_count' => function($q) {
            $q->select(\DB::raw('COALESCE(SUM(current_bookings), 0)'));
        }])->latest()->paginate(10);
        return view('admin.stores.index', compact('stores'));
    }

    public function create()
    {
        return view('admin.stores.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'open_time' => 'required',
            'close_time' => 'required',
            'slot_duration' => 'required|integer|in:15,30,60',
            'status' => 'required|in:upcoming,active,ended',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('stores', 'public');
        }

        $store = PopupStore::create($validated);
        $this->generateTimeSlots($store);

        return redirect()->route('admin.stores.index')->with('success', '팝업스토어가 등록되었습니다.');
    }

    public function edit(PopupStore $store)
    {
        return view('admin.stores.edit', compact('store'));
    }

    public function update(Request $request, PopupStore $store)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'open_time' => 'required',
            'close_time' => 'required',
            'slot_duration' => 'required|integer|in:15,30,60',
            'status' => 'required|in:upcoming,active,ended',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('stores', 'public');
        }

        $store->update($validated);

        return redirect()->route('admin.stores.index')->with('success', '팝업스토어가 수정되었습니다.');
    }

    public function destroy(PopupStore $store)
    {
        $store->delete();
        return redirect()->route('admin.stores.index')->with('success', '팝업스토어가 삭제되었습니다.');
    }

    private function generateTimeSlots(PopupStore $store)
    {
        $start = Carbon::parse($store->start_date);
        $end = Carbon::parse($store->end_date);

        while ($start->lte($end)) {
            $slotStart = Carbon::parse($store->open_time);
            $slotEnd = Carbon::parse($store->close_time);

            while ($slotStart->lt($slotEnd)) {
                $slotEndTime = $slotStart->copy()->addMinutes($store->slot_duration);
                if ($slotEndTime->gt($slotEnd)) break;

                TimeSlot::create([
                    'popup_store_id' => $store->id,
                    'date' => $start->toDateString(),
                    'start_time' => $slotStart->format('H:i'),
                    'end_time' => $slotEndTime->format('H:i'),
                    'max_capacity' => 10,
                ]);

                $slotStart = $slotEndTime;
            }

            $start->addDay();
        }
    }
}
