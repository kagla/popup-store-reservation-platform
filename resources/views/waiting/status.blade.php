<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            대기열 현황
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if(isset($waitingEntries) && $waitingEntries->count() > 0)
                    <div class="divide-y divide-gray-200">
                        @foreach($waitingEntries as $entry)
                            <div class="p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900">{{ $entry->popupStore->name }}</h4>
                                    <p class="text-sm text-gray-500 mt-1">대기 번호: <span class="font-medium text-indigo-600">#{{ $entry->queue_number }}</span></p>
                                    <p class="text-sm text-gray-500">등록일: {{ $entry->created_at->format('Y-m-d H:i') }}</p>
                                    @if($entry->notified_at)
                                        <p class="text-sm text-gray-500">알림 발송: {{ $entry->notified_at->format('Y-m-d H:i') }}</p>
                                    @endif
                                    @if($entry->expires_at)
                                        <p class="text-sm {{ $entry->expires_at->isPast() ? 'text-red-500' : 'text-orange-500' }}">
                                            만료: {{ $entry->expires_at->format('Y-m-d H:i') }}
                                            @if($entry->expires_at->isPast())
                                                (만료됨)
                                            @else
                                                ({{ $entry->expires_at->diffForHumans() }})
                                            @endif
                                        </p>
                                    @endif
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                                        @if($entry->status === 'waiting') bg-yellow-100 text-yellow-800
                                        @elseif($entry->status === 'notified') bg-blue-100 text-blue-800
                                        @elseif($entry->status === 'converted') bg-green-100 text-green-800
                                        @elseif($entry->status === 'expired') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        @switch($entry->status)
                                            @case('waiting') 대기중 @break
                                            @case('notified') 알림 발송됨 @break
                                            @case('converted') 예약 전환됨 @break
                                            @case('expired') 만료됨 @break
                                            @case('cancelled') 취소됨 @break
                                            @default {{ $entry->status }}
                                        @endswitch
                                    </span>

                                    @if($entry->status === 'notified' && !$entry->expires_at?->isPast())
                                        <a href="{{ route('stores.show', $entry->popupStore) }}" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-xs rounded-md hover:bg-indigo-700 transition">
                                            예약하기
                                        </a>
                                    @endif

                                    @if(in_array($entry->status, ['waiting', 'notified']))
                                        <form action="{{ route('waiting.cancel', $entry) }}" method="POST" onsubmit="return confirm('대기를 취소하시겠습니까?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-sm text-red-600 hover:text-red-800">취소</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 text-center text-gray-500">
                        <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-sm">대기열에 등록된 항목이 없습니다.</p>
                        <a href="{{ route('stores.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm mt-2 inline-block">스토어 둘러보기</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
