<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            팝업 스토어
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Active Stores -->
            <div class="mb-10">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">운영 중인 스토어</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($activeStores ?? [] as $store)
                        <a href="{{ route('stores.show', $store) }}" class="block bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow">
                            @if($store->image)
                                <img src="{{ Storage::url($store->image) }}" alt="{{ $store->name }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                            @endif
                            <div class="p-4">
                                <h4 class="text-lg font-semibold text-gray-900 mb-1">{{ $store->name }}</h4>
                                <div class="flex items-center text-sm text-gray-500 mb-1">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ $store->location }}
                                </div>
                                <div class="flex items-center text-sm text-gray-500 mb-2">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $store->start_date->format('Y-m-d') }} ~ {{ $store->end_date->format('Y-m-d') }}
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-gray-400">상품 {{ $store->products_count ?? $store->products->count() }}개</span>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">운영중</span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full text-center py-8 text-gray-500">현재 운영 중인 스토어가 없습니다.</div>
                    @endforelse
                </div>
            </div>

            <!-- Upcoming Stores -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">오픈 예정 스토어</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($upcomingStores ?? [] as $store)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg opacity-90">
                            @if($store->image)
                                <img src="{{ Storage::url($store->image) }}" alt="{{ $store->name }}" class="w-full h-48 object-cover grayscale-[30%]">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-gray-300 to-gray-400 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                            @endif
                            <div class="p-4">
                                <h4 class="text-lg font-semibold text-gray-900 mb-1">{{ $store->name }}</h4>
                                <div class="flex items-center text-sm text-gray-500 mb-1">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ $store->location }}
                                </div>
                                <div class="flex items-center text-sm text-gray-500 mb-2">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $store->start_date->format('Y-m-d') }} ~ {{ $store->end_date->format('Y-m-d') }}
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-gray-400">상품 {{ $store->products_count ?? $store->products->count() }}개</span>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">오픈 예정</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-8 text-gray-500">오픈 예정인 스토어가 없습니다.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
