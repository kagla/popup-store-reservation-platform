<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            예약 상세 #{{ $reservation->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <!-- Status Badge -->
                <div class="flex items-center justify-between mb-6">
                    <span class="px-3 py-1 text-sm font-semibold rounded-full
                        @if($reservation->status === 'confirmed') bg-green-100 text-green-800
                        @elseif($reservation->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($reservation->status === 'checked_in') bg-blue-100 text-blue-800
                        @elseif($reservation->status === 'cancelled') bg-red-100 text-red-800
                        @else bg-gray-100 text-gray-800 @endif">
                        @switch($reservation->status)
                            @case('pending') 대기중 @break
                            @case('confirmed') 확정 @break
                            @case('checked_in') 체크인 완료 @break
                            @case('cancelled') 취소됨 @break
                            @default {{ $reservation->status }}
                        @endswitch
                    </span>
                    <span class="px-3 py-1 text-sm font-semibold rounded-full
                        @if($reservation->payment_status === 'paid') bg-green-100 text-green-800
                        @elseif($reservation->payment_status === 'pending') bg-yellow-100 text-yellow-800
                        @else bg-gray-100 text-gray-800 @endif">
                        @switch($reservation->payment_status)
                            @case('pending') 미결제 @break
                            @case('paid') 결제완료 @break
                            @case('refunded') 환불됨 @break
                            @default {{ $reservation->payment_status }}
                        @endswitch
                    </span>
                </div>

                <!-- Reservation Details -->
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between border-b border-gray-100 pb-2">
                        <span class="text-sm text-gray-500">스토어</span>
                        <span class="text-sm font-medium text-gray-900">{{ $reservation->timeSlot->popupStore->name }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-100 pb-2">
                        <span class="text-sm text-gray-500">위치</span>
                        <span class="text-sm font-medium text-gray-900">{{ $reservation->timeSlot->popupStore->location }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-100 pb-2">
                        <span class="text-sm text-gray-500">예약 날짜</span>
                        <span class="text-sm font-medium text-gray-900">{{ $reservation->timeSlot->date->format('Y-m-d') }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-100 pb-2">
                        <span class="text-sm text-gray-500">예약 시간</span>
                        <span class="text-sm font-medium text-gray-900">{{ $reservation->timeSlot->start_time }} ~ {{ $reservation->timeSlot->end_time }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-100 pb-2">
                        <span class="text-sm text-gray-500">예약자</span>
                        <span class="text-sm font-medium text-gray-900">{{ $reservation->user->name }}</span>
                    </div>
                </div>

                <!-- Products -->
                @if($reservation->products && $reservation->products->count() > 0)
                    <div class="mb-6">
                        <h4 class="text-sm font-semibold text-gray-700 mb-3">선택 상품</h4>
                        <div class="space-y-2">
                            @foreach($reservation->products as $product)
                                <div class="flex justify-between text-sm border-b border-gray-100 pb-2">
                                    <span class="text-gray-600">{{ $product->name }} x {{ $product->pivot->quantity }}</span>
                                    <span class="font-medium text-gray-900">{{ number_format($product->pivot->unit_price * $product->pivot->quantity) }}원</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Total -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <div class="flex justify-between font-semibold text-gray-900">
                        <span>총 금액</span>
                        <span class="text-lg">{{ number_format($reservation->total_amount) }}원</span>
                    </div>
                </div>

                <!-- QR Code -->
                @if($reservation->payment_status === 'paid' && $reservation->qr_code_path)
                    <div class="text-center mb-6 border border-gray-200 rounded-lg p-6">
                        <p class="text-sm text-gray-500 mb-3">체크인용 QR 코드</p>
                        <img src="{{ Storage::url($reservation->qr_code_path) }}" alt="QR Code" class="mx-auto w-48 h-48">
                        <p class="text-xs text-gray-400 mt-2">방문 시 이 QR 코드를 제시해 주세요.</p>
                    </div>
                @endif

                <!-- Actions -->
                <div class="flex justify-between items-center">
                    <a href="{{ route('reservations.index') }}" class="text-sm text-gray-500 hover:text-gray-700">
                        목록으로
                    </a>
                    <div class="space-x-2">
                        @if($reservation->payment_status === 'pending' && $reservation->total_amount > 0 && in_array($reservation->status, ['pending', 'confirmed']))
                            <a href="{{ route('payment.checkout', $reservation) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition">
                                결제하기
                            </a>
                        @endif
                        @if(in_array($reservation->status, ['pending', 'confirmed']))
                            <form action="{{ route('reservations.cancel', $reservation) }}" method="POST" class="inline" onsubmit="return confirm('예약을 취소하시겠습니까?')">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition">
                                    예약 취소
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
