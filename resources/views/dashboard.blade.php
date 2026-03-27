<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            대시보드
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800">안녕하세요, {{ Auth::user()->name }}님!</h3>
                <p class="text-sm text-gray-500 mt-1">팝업 스토어 예약 현황을 확인하세요.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Reservations -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">최근 예약</h3>
                        <a href="{{ route('reservations.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">전체 보기</a>
                    </div>

                    <div class="space-y-3">
                        @forelse($recentReservations ?? [] as $reservation)
                            <a href="{{ route('reservations.show', $reservation) }}" class="block border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $reservation->timeSlot->popupStore->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $reservation->timeSlot->date->format('Y-m-d') }} {{ $reservation->timeSlot->start_time }}</p>
                                    </div>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        @if($reservation->status === 'confirmed') bg-green-100 text-green-800
                                        @elseif($reservation->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($reservation->status === 'checked_in') bg-blue-100 text-blue-800
                                        @elseif($reservation->status === 'cancelled') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        @switch($reservation->status)
                                            @case('pending') 대기중 @break
                                            @case('confirmed') 확정 @break
                                            @case('checked_in') 체크인 @break
                                            @case('cancelled') 취소됨 @break
                                            @default {{ $reservation->status }}
                                        @endswitch
                                    </span>
                                </div>
                                <div class="mt-2 flex justify-between text-sm">
                                    <span class="text-gray-500">{{ number_format($reservation->total_amount) }}원</span>
                                    <span class="@if($reservation->payment_status === 'paid') text-green-600 @else text-yellow-600 @endif">
                                        {{ $reservation->payment_status === 'paid' ? '결제완료' : '미결제' }}
                                    </span>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-6 text-gray-500 text-sm">
                                <p>예약 내역이 없습니다.</p>
                                <a href="{{ route('stores.index') }}" class="text-indigo-600 hover:text-indigo-800 mt-1 inline-block">스토어 둘러보기</a>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Waiting Queue Status -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">대기열 현황</h3>
                        <a href="{{ route('waiting.status') }}" class="text-sm text-indigo-600 hover:text-indigo-800">전체 보기</a>
                    </div>

                    <div class="space-y-3">
                        @forelse($waitingEntries ?? [] as $entry)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $entry->popupStore->name }}</p>
                                        <p class="text-sm text-gray-500">대기 번호: #{{ $entry->queue_number }}</p>
                                    </div>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        @if($entry->status === 'waiting') bg-yellow-100 text-yellow-800
                                        @elseif($entry->status === 'notified') bg-blue-100 text-blue-800
                                        @elseif($entry->status === 'converted') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        @switch($entry->status)
                                            @case('waiting') 대기중 @break
                                            @case('notified') 알림 발송됨 @break
                                            @case('converted') 예약 전환됨 @break
                                            @case('expired') 만료됨 @break
                                            @default {{ $entry->status }}
                                        @endswitch
                                    </span>
                                </div>
                                @if($entry->status === 'notified' && $entry->expires_at && !$entry->expires_at->isPast())
                                    <div class="mt-2">
                                        <a href="{{ route('stores.show', $entry->popupStore) }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                                            지금 예약하기 ({{ $entry->expires_at->diffForHumans() }} 만료)
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-6 text-gray-500 text-sm">
                                <p>대기 중인 항목이 없습니다.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
