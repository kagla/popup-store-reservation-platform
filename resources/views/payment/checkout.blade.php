<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            결제
        </h2>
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
                            <span class="font-medium text-gray-900">ORDER-{{ $reservation->id }}</span>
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

                    @if($reservation->products && $reservation->products->count() > 0)
                        <div class="border-t border-gray-200 pt-3 mb-3">
                            <h4 class="text-sm font-medium text-gray-700 mb-2">선택 상품</h4>
                            @foreach($reservation->products as $product)
                                <div class="flex justify-between text-sm py-1">
                                    <span class="text-gray-600">{{ $product->name }} x {{ $product->pivot->quantity }}</span>
                                    <span class="text-gray-900">{{ number_format($product->pivot->price * $product->pivot->quantity) }}원</span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="border-t border-gray-200 pt-3">
                        <div class="flex justify-between font-semibold text-gray-900 text-lg">
                            <span>결제 금액</span>
                            <span>{{ number_format($reservation->total_amount) }}원</span>
                        </div>
                    </div>
                </div>

                <!-- Toss Payments Widget -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">결제 수단</h3>
                    <div id="payment-widget"></div>
                    <div id="agreement"></div>
                    <button id="payment-button"
                        class="w-full mt-6 py-3 px-4 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition text-sm font-semibold">
                        {{ number_format($reservation->total_amount) }}원 결제하기
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://js.tosspayments.com/v1/payment-widget"></script>
    <script>
        const clientKey = '{{ config("services.toss.client_key") }}';
        const customerKey = '{{ auth()->id() }}_{{ time() }}';

        const paymentWidget = PaymentWidget(clientKey, customerKey);

        paymentWidget.renderPaymentMethods('#payment-widget', { value: {{ $reservation->total_amount }} });
        paymentWidget.renderAgreement('#agreement');

        document.getElementById('payment-button').addEventListener('click', function () {
            paymentWidget.requestPayment({
                orderId: 'ORDER-{{ $reservation->id }}',
                orderName: '{{ $reservation->timeSlot->popupStore->name }} 예약',
                successUrl: '{{ route("payment.success") }}',
                failUrl: '{{ route("payment.fail") }}',
                customerEmail: '{{ auth()->user()->email }}',
                customerName: '{{ auth()->user()->name }}',
            });
        });
    </script>
</x-app-layout>
