<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            내 예약 목록
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">스토어</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">일시</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">상태</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">결제 상태</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">금액</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">관리</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($reservations as $reservation)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $reservation->timeSlot->popupStore->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $reservation->timeSlot->date->format('Y-m-d') }}<br>
                                        <span class="text-xs">{{ $reservation->timeSlot->start_time }} ~ {{ $reservation->timeSlot->end_time }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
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
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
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
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ number_format($reservation->total_amount) }}원
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                        <a href="{{ route('reservations.show', $reservation) }}" class="text-indigo-600 hover:text-indigo-900">상세</a>
                                        @if(in_array($reservation->status, ['pending', 'confirmed']))
                                            @if($reservation->payment_status === 'pending' && $reservation->total_amount > 0)
                                                <a href="{{ route('payment.checkout', $reservation) }}" class="text-green-600 hover:text-green-900">결제</a>
                                            @endif
                                            <form action="{{ route('reservations.cancel', $reservation) }}" method="POST" class="inline" onsubmit="return confirm('예약을 취소하시겠습니까?')">
                                                @csrf
                                                <button type="submit" class="text-red-600 hover:text-red-900">취소</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">
                                        예약 내역이 없습니다.
                                        <a href="{{ route('stores.index') }}" class="text-indigo-600 hover:text-indigo-800 block mt-2">스토어 둘러보기</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(isset($reservations) && $reservations instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="px-6 py-4">
                        {{ $reservations->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
