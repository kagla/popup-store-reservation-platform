<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            결제 실패
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-100 mb-4">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>

                <h3 class="text-lg font-semibold text-gray-900 mb-2">결제에 실패했습니다</h3>
                <p class="text-sm text-gray-500 mb-6">{{ $message ?? request('message', '결제 처리 중 오류가 발생했습니다.') }}</p>

                @if(request('code'))
                    <p class="text-xs text-gray-400 mb-6">오류 코드: {{ request('code') }}</p>
                @endif

                <div class="flex justify-center space-x-3">
                    @if(isset($reservation))
                        <a href="{{ route('payment.checkout', $reservation) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                            다시 시도
                        </a>
                    @endif
                    <a href="{{ route('reservations.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 transition">
                        예약 목록
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
