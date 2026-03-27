<?php
namespace App\Http\Controllers;
use App\Models\PopupStore;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class StoreController extends Controller
{
    public function index()
    {
        $stores = Cache::remember('stores.active', 300, function () {
            return PopupStore::where('status', 'active')
                ->withCount('products')
                ->latest()
                ->get();
        });

        $upcomingStores = PopupStore::where('status', 'upcoming')->latest()->get();

        return view('stores.index', compact('stores', 'upcomingStores'));
    }

    public function show(PopupStore $store)
    {
        $store->load('products');
        $dates = $store->timeSlots()
            ->select('date')
            ->distinct()
            ->where('date', '>=', today())
            ->orderBy('date')
            ->pluck('date');

        return view('stores.show', compact('store', 'dates'));
    }

    public function timeSlots(PopupStore $store, Request $request)
    {
        $date = $request->get('date', today()->toDateString());
        $slots = $store->timeSlots()
            ->where('date', $date)
            ->orderBy('start_time')
            ->get();

        return response()->json($slots);
    }
}
