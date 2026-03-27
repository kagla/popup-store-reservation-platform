<?php
namespace App\Http\Controllers;
use App\Models\PopupStore;
use App\Models\WaitingQueue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class WaitingQueueController extends Controller
{
    public function join(Request $request, PopupStore $store)
    {
        $existing = WaitingQueue::where('user_id', $request->user()->id)
            ->where('popup_store_id', $store->id)
            ->whereIn('status', ['waiting', 'notified'])
            ->first();

        if ($existing) {
            return back()->with('error', '이미 대기열에 등록되어 있습니다.');
        }

        $queueNumber = Redis::incr("waiting_queue:{$store->id}:counter");

        WaitingQueue::create([
            'user_id' => $request->user()->id,
            'popup_store_id' => $store->id,
            'queue_number' => $queueNumber,
            'status' => 'waiting',
        ]);

        return back()->with('success', "대기번호 {$queueNumber}번으로 등록되었습니다.");
    }

    public function status(Request $request)
    {
        $queues = $request->user()->waitingQueues()
            ->with('popupStore')
            ->whereIn('status', ['waiting', 'notified'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('waiting.status', compact('queues'));
    }

    public function cancel(WaitingQueue $queue)
    {
        if ($queue->user_id !== auth()->id()) {
            abort(403);
        }

        $queue->update(['status' => 'cancelled']);
        return back()->with('success', '대기가 취소되었습니다.');
    }
}
