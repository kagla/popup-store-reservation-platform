<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">예약 확인</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('reservations.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="time_slot_id" value="{{ $timeSlot->id }}">

                    <!-- 예약 정보 -->
                    <div class="border-b border-gray-200 pb-4 mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">예약 정보</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">스토어</span>
                                <span class="font-medium text-gray-900">{{ $timeSlot->popupStore->name }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">날짜</span>
                                <span class="font-medium text-gray-900">{{ $timeSlot->date->format('Y-m-d') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">시간</span>
                                <span class="font-medium text-gray-900">{{ $timeSlot->start_time }} ~ {{ $timeSlot->end_time }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">잔여석</span>
                                <span class="font-medium text-gray-900">{{ $timeSlot->max_capacity - $timeSlot->current_bookings }}자리</span>
                            </div>
                        </div>
                    </div>

                    <!-- 선택 상품 -->
                    <div class="border-b border-gray-200 pb-4 mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">선택 상품</h3>
                        @if($selectedProducts->isEmpty())
                            <p class="text-sm text-gray-500">선택한 상품이 없습니다. (입장 예약만 진행)</p>
                            {{-- 상품 없이도 예약 가능하도록 더미 값 --}}
                        @else
                            <div class="space-y-3">
                                @php $total = 0; @endphp
                                @foreach($selectedProducts as $product)
                                    @php $subtotal = $product->price * $product->quantity; $total += $subtotal; @endphp
                                    <input type="hidden" name="products[{{ $product->id }}]" value="{{ $product->quantity }}">
                                    <div class="flex justify-between items-center text-sm border border-gray-100 rounded-lg p-3">
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $product->name }}</p>
                                            <p class="text-indigo-600">{{ number_format($product->price) }}원 x {{ $product->quantity }}개</p>
                                        </div>
                                        <span class="font-semibold text-gray-900">{{ number_format($subtotal) }}원</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-4 pt-3 border-t border-gray-200">
                                <div class="flex justify-between font-semibold text-gray-900 text-lg">
                                    <span>합계</span>
                                    <span>{{ number_format($total) }}원</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- 버튼 -->
                    <div class="flex justify-between items-center">
                        <a href="{{ route('stores.show', $timeSlot->popupStore) }}" class="text-sm text-gray-500 hover:text-gray-700">
                            돌아가기
                        </a>
                        <button type="submit" class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                            예약 확정
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
