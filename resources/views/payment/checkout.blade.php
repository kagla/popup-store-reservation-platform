<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">결제</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Order Summary -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">주문 요약</h3>
                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">주문번호</span>
                            <span class="font-medium text-gray-900">{{ $oid }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">스토어</span>
                            <span class="font-medium text-gray-900">{{ $reservation->timeSlot->popupStore->name }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">날짜</span>
                            <span class="font-medium text-gray-900">{{ $reservation->timeSlot->date->format('Y-m-d') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">시간</span>
                            <span class="font-medium text-gray-900">{{ $reservation->timeSlot->start_time }} ~ {{ $reservation->timeSlot->end_time }}</span>
                        </div>
                    </div>

                    @if($reservation->reservationProducts->count() > 0)
                        <div class="border-t border-gray-200 pt-3 mb-3">
                            <h4 class="text-sm font-medium text-gray-700 mb-2">선택 상품</h4>
                            @foreach($reservation->reservationProducts as $rp)
                                <div class="flex justify-between text-sm py-1">
                                    <span class="text-gray-600">{{ $rp->product->name }} x {{ $rp->quantity }}</span>
                                    <span class="text-gray-900">{{ number_format($rp->unit_price * $rp->quantity) }}원</span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="border-t border-gray-200 pt-3">
                        <div class="flex justify-between font-semibold text-gray-900 text-lg">
                            <span>결제 금액</span>
                            <span>{{ number_format($price) }}원</span>
                        </div>
                    </div>
                </div>

                <!-- Payment -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">결제 수단</h3>

                    <div class="bg-blue-50 rounded-lg p-4 mb-6 space-y-2">
                        <div class="flex items-center text-sm text-blue-700 font-medium">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            KG이니시스 테스트 결제
                        </div>
                        <p class="text-xs text-blue-600 ml-7">테스트 모드 - 실제 결제되지 않습니다</p>
                    </div>

                    <button type="button" onclick="payRequest()"
                        class="w-full py-3 px-4 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition text-sm font-semibold">
                        {{ number_format($price) }}원 결제하기
                    </button>

                    <a href="{{ route('reservations.show', $reservation) }}"
                        class="block text-center mt-3 text-sm text-gray-500 hover:text-gray-700">
                        나중에 결제하기
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 이니시스 결제 폼 (hidden) -->
    <form id="SendPayForm_id" name="SendPayForm_id" method="POST" hidden>
        <input type="hidden" name="version" value="1.0">
        <input type="hidden" name="mid" value="{{ $mid }}">
        <input type="hidden" name="oid" value="{{ $oid }}">
        <input type="hidden" name="goodname" value="{{ $reservation->timeSlot->popupStore->name }} 예약">
        <input type="hidden" name="price" value="{{ $price }}">
        <input type="hidden" name="currency" value="WON">
        <input type="hidden" name="buyername" value="{{ auth()->user()->name }}">
        <input type="hidden" name="buyertel" value="010-0000-0000">
        <input type="hidden" name="buyeremail" value="{{ auth()->user()->email }}">
        <input type="hidden" name="timestamp" value="{{ $timestamp }}">
        <input type="hidden" name="signature" value="{{ $signature }}">
        <input type="hidden" name="returnUrl" value="{{ $returnUrl }}">
        <input type="hidden" name="closeUrl" value="{{ $closeUrl }}">
        <input type="hidden" name="mKey" value="{{ $mKey }}">
        <input type="hidden" name="gopaymethod" value="Card:DirectBank:VBank">
        <input type="hidden" name="offerPeriod" value="">
        <input type="hidden" name="acceptmethod" value="below1000">
    </form>

    <!-- 이니시스 웹표준 JS SDK (테스트) -->
    <script src="https://stgstdpay.inicis.com/stdjs/INIStdPay.js" charset="UTF-8"></script>
    <script>
        function payRequest() {
            INIStdPay.pay('SendPayForm_id');
        }
    </script>
</x-app-layout>
