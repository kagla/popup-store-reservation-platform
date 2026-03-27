<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\PopupStore;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_stores' => PopupStore::count(),
            'active_stores' => PopupStore::where('status', 'active')->count(),
            'total_reservations' => Reservation::count(),
            'total_revenue' => Reservation::where('payment_status', 'paid')->sum('total_amount'),
            'total_users' => User::where('role', 'customer')->count(),
            'today_reservations' => Reservation::whereDate('created_at', today())->count(),
        ];

        $monthly_revenue = Reservation::where('payment_status', 'paid')
            ->selectRaw("strftime('%Y-%m', created_at) as month, SUM(total_amount) as revenue")
            ->groupBy('month')
            ->orderBy('month')
            ->limit(12)
            ->get();

        $recent_reservations = Reservation::with(['user', 'timeSlot.popupStore'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'monthly_revenue', 'recent_reservations'));
    }
}
