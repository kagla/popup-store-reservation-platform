<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            체크인 결과
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(isset($reservation))
                    <div class="text-center mb-6">
                        @if($checkinSuccess ?? false)
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 mb-4">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-green-600">체크인 완료</h3>
                        @else
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-100 mb-4">
                                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-red-600">체크인 실패</h3>
                            @if(isset($errorMessage))
                                <p class="text-sm text-red-500 mt-1">{{ $errorMessage }}</p>
                            @endif
                        @endif
                    </div>

                    <div class="border-t border-gray-200 pt-4 space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">예약번호</span>
                            <span class="text-sm font-medium text-gray-900">#{{ $reservation->id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">고객명</span>
                            <span class="text-sm font-medium text-gray-900">{{ $reservation->user->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">스토어</span>
                            <span class="text-sm font-medium text-gray-900">{{ $reservation->timeSlot->popupStore->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">예약 시간</span>
                            <span class="text-sm font-medium text-gray-900">{{ $reservation->timeSlot->date->format('Y-m-d') }} {{ $reservation->timeSlot->start_time }} ~ {{ $reservation->timeSlot->end_time }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">상태</span>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                @if($reservation->status === 'confirmed') bg-green-100 text-green-800
                                @elseif($reservation->status === 'checked_in') bg-blue-100 text-blue-800
                                @elseif($reservation->status === 'cancelled') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ $reservation->status }}
                            </span>
                        </div>

                        @if($reservation->products && $reservation->products->count() > 0)
                            <div class="border-t border-gray-200 pt-3 mt-3">
                                <span class="text-sm font-medium text-gray-700">선택 상품</span>
                                <ul class="mt-2 space-y-1">
                                    @foreach($reservation->products as $product)
                                        <li class="text-sm text-gray-600 flex justify-between">
                                            <span>{{ $product->name }} x {{ $product->pivot->quantity }}</span>
                                            <span>{{ number_format($product->pivot->price * $product->pivot->quantity) }}원</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-100 mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-red-600">예약을 찾을 수 없습니다</h3>
                    </div>
                @endif

                <div class="mt-6">
                    <a href="{{ route('admin.checkin.index') }}" class="w-full inline-flex justify-center items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 transition">
                        돌아가기
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
