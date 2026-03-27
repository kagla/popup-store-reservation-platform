<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            예약 확인
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('reservations.store') }}" method="POST" x-data="{
                    products: {{ json_encode($selectedProducts ?? []) }},
                    get total() {
                        return this.products.reduce((sum, p) => sum + p.price * p.quantity, 0);
                    }
                }">
                    @csrf
                    <input type="hidden" name="time_slot_id" value="{{ $timeSlot->id }}">

                    <!-- Time Slot Info -->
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

                    <!-- Products Selection -->
                    <div class="border-b border-gray-200 pb-4 mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">상품 선택</h3>
                        <div class="space-y-3">
                            @foreach($timeSlot->popupStore->products as $product)
                                <div class="flex items-center justify-between border border-gray-200 rounded-lg p-3"
                                    x-data="{
                                        included: products.some(p => p.id === {{ $product->id }}),
                                        qty: (products.find(p => p.id === {{ $product->id }}) || {}).quantity || 0
                                    }">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $product->name }}</p>
                                        <p class="text-sm text-indigo-600">{{ number_format($product->price) }}원</p>
                                        <p class="text-xs {{ $product->current_stock > 0 ? 'text-green-500' : 'text-red-500' }}">
                                            재고: {{ $product->current_stock }}
                                        </p>
                                    </div>
                                    @if($product->current_stock > 0)
                                        <div class="flex items-center space-x-2">
                                            <label class="text-sm text-gray-600">수량:</label>
                                            <input type="number" name="products[{{ $product->id }}]"
                                                value="{{ $selectedProducts->firstWhere('id', $product->id)?->quantity ?? 0 }}"
                                                min="0" max="{{ $product->current_stock }}"
                                                class="w-20 border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Actions -->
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
