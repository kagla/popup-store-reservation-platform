<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class CheckinController extends Controller
{
    public function index()
    {
        return view('admin.checkin.index');
    }

    public function verify(Request $request, $id = null)
    {
        $reservationId = $id ?? $request->reservation_id;
        $reservation = Reservation::with(['user', 'timeSlot.popupStore', 'reservationProducts.product'])
            ->find($reservationId);

        if (!$reservation) {
            return back()->with('error', '유효하지 않은 예약입니다.');
        }

        if ($reservation->checked_in) {
            return back()->with('error', '이미 체크인된 예약입니다.');
        }

        if ($reservation->status !== 'confirmed') {
            return back()->with('error', '확정되지 않은 예약입니다.');
        }

        $reservation->update([
            'checked_in' => true,
            'checked_in_at' => now(),
        ]);

        return view('admin.checkin.result', compact('reservation'));
    }
}
