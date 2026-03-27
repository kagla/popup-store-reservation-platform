<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PaymentController extends Controller
{
    private string $mid = 'INIpayTest';
    private string $signKey = 'SU5JTElURV9UUklQTEVERVNfS0VZU1RS';

    public function checkout(Reservation $reservation)
    {
        $this->authorize('view', $reservation);

        if ($reservation->payment_status === 'paid') {
            return redirect()->route('reservations.show', $reservation);
        }

        $reservation->load(['timeSlot.popupStore', 'reservationProducts.product']);

        $timestamp = now()->format('YmdHis');
        $oid = $reservation->order_uid;
        $price = $reservation->total_amount;

        $mKey = hash('sha256', $this->signKey);
        $signature = hash('sha256', "oid={$oid}&price={$price}&timestamp={$timestamp}");

        return view('payment.checkout', [
            'reservation' => $reservation,
            'mid' => $this->mid,
            'oid' => $oid,
            'price' => $price,
            'timestamp' => $timestamp,
            'signature' => $signature,
            'mKey' => $mKey,
            'returnUrl' => route('payment.return'),
            'closeUrl' => route('payment.close'),
        ]);
    }

    public function paymentReturn(Request $request)
    {
        $resultCode = $request->input('resultCode');
        $resultMsg = $request->input('resultMsg');
        $authToken = $request->input('authToken');
        $authUrl = $request->input('authUrl');
        $mid = $request->input('mid');
        $orderNumber = $request->input('orderNumber');
        $txTid = $request->input('txTid');
        $charset = $request->input('charset', 'UTF-8');
        $format = $request->input('format', 'JSON');

        $reservation = Reservation::where('order_uid', $orderNumber)->first();

        if (!$reservation) {
            return redirect()->route('payment.fail')->with('error', '잘못된 주문번호입니다.');
        }

        if ($resultCode !== '0000') {
            return redirect()->route('payment.fail')->with('error', $resultMsg ?? '결제 인증에 실패했습니다.');
        }

        // 이니시스 승인 요청
        $timestamp = now()->format('YmdHis');
        $signature = hash('sha256', "authToken={$authToken}&timestamp={$timestamp}");

        $response = Http::asForm()->post($authUrl, [
            'mid' => $mid,
            'authToken' => $authToken,
            'timestamp' => $timestamp,
            'signature' => $signature,
            'charset' => $charset,
            'format' => $format,
        ]);

        $result = $response->json();

        if ($result && ($result['resultCode'] ?? '') === '0000') {
            $reservation->update([
                'status' => 'confirmed',
                'payment_status' => 'paid',
                'payment_key' => $result['tid'] ?? $txTid,
            ]);

            $this->generateQrCode($reservation);

            return redirect()->route('reservations.show', $reservation)->with('success', '결제가 완료되었습니다.');
        }

        return redirect()->route('payment.fail')->with('error', $result['resultMsg'] ?? '결제 승인에 실패했습니다.');
    }

    public function close()
    {
        return view('payment.close');
    }

    public function success(Request $request)
    {
        return redirect()->route('reservations.index')->with('success', '결제가 완료되었습니다.');
    }

    public function fail(Request $request)
    {
        return view('payment.fail', [
            'message' => $request->session()->get('error', $request->get('message', '결제에 실패했습니다.')),
        ]);
    }

    private function generateQrCode(Reservation $reservation)
    {
        $qrContent = route('admin.checkin.verify.qr', $reservation->id);
        $path = 'qrcodes/reservation-' . $reservation->id . '.svg';

        $qrCode = QrCode::format('svg')
            ->size(300)
            ->generate($qrContent);

        Storage::disk('public')->put($path, $qrCode);

        $reservation->update(['qr_code_path' => $path]);
    }
}
