<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $store->name }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{
        selectedDate: '',
        selectedSlot: null,
        timeSlots: [],
        cart: {},
        loading: false,
        async loadSlots(date) {
            this.selectedDate = date;
            this.selectedSlot = null;
            this.loading = true;
            const response = await fetch(`/stores/{{ $store->id }}/time-slots?date=${date}`);
            this.timeSlots = await response.json();
            this.loading = false;
        },
        addToCart(productId, name, price) {
            if (!this.cart[productId]) {
                this.cart[productId] = {name, price, quantity: 1};
            }
        },
        removeFromCart(productId) {
            delete this.cart[productId];
        },
        get total() {
            return Object.values(this.cart).reduce((sum, item) => sum + item.price * item.quantity, 0);
        },
        get cartCount() {
            return Object.keys(this.cart).length;
        },
        get allSlotsFull() {
            return this.timeSlots.length > 0 && this.timeSlots.every(s => s.current_bookings >= s.max_capacity);
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Store Info -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Store Details -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        @if($store->image)
                            <img src="{{ Storage::url($store->image) }}" alt="{{ $store->name }}" class="w-full h-64 object-cover">
                        @else
                            <div class="w-full h-64 bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center">
                                <svg class="w-24 h-24 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                        @endif
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $store->name }}</h3>
                            <p class="text-gray-600 mb-4">{{ $store->description }}</p>
                            <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ $store->location }}
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $store->start_date->format('Y-m-d') }} ~ {{ $store->end_date->format('Y-m-d') }}
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $store->open_time }} ~ {{ $store->close_time }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Products -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">상품 목록</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @forelse($store->products as $product)
                                <div class="border border-gray-200 rounded-lg p-4 flex justify-between items-center">
                                    <div class="flex items-center">
                                        @if($product->image)
                                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-16 h-16 rounded-md object-cover mr-3">
                                        @else
                                            <div class="w-16 h-16 bg-gray-100 rounded-md flex items-center justify-center mr-3">
                                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                </svg>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $product->name }}</p>
                                            <p class="text-sm text-indigo-600 font-semibold">{{ number_format($product->price) }}원</p>
                                            <p class="text-xs {{ $product->current_stock > 0 ? 'text-green-500' : 'text-red-500' }}">
                                                {{ $product->current_stock > 0 ? '재고 있음' : '품절' }}
                                            </p>
                                        </div>
                                    </div>
                                    @if($product->current_stock > 0)
                                        <button
                                            @click="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }})"
                                            class="px-3 py-1.5 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700 transition">
                                            담기
                                        </button>
                                    @endif
                                </div>
                            @empty
                                <div class="col-span-full text-center py-4 text-gray-500">등록된 상품이 없습니다.</div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Date Picker & Time Slots -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">날짜 및 시간 선택</h3>

                        <!-- Date Selection -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">방문 날짜</label>
                            <input type="date"
                                x-model="selectedDate"
                                @change="loadSlots($event.target.value)"
                                min="{{ $store->start_date->format('Y-m-d') }}"
                                max="{{ $store->end_date->format('Y-m-d') }}"
                                class="w-full sm:w-auto border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <!-- Time Slots -->
                        <div x-show="selectedDate" x-cloak>
                            <label class="block text-sm font-medium text-gray-700 mb-2">시간대 선택</label>

                            <!-- Loading -->
                            <div x-show="loading" class="text-center py-4">
                                <svg class="animate-spin h-6 w-6 text-indigo-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <p class="text-sm text-gray-500 mt-2">시간대를 불러오는 중...</p>
                            </div>

                            <!-- Slot Grid -->
                            <div x-show="!loading && timeSlots.length > 0" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2">
                                <template x-for="slot in timeSlots" :key="slot.id">
                                    <button
                                        @click="slot.current_bookings < slot.max_capacity ? selectedSlot = slot : null"
                                        :class="{
                                            'border-indigo-500 bg-indigo-50 text-indigo-700': selectedSlot && selectedSlot.id === slot.id,
                                            'border-gray-200 hover:border-indigo-300': slot.current_bookings < slot.max_capacity && (!selectedSlot || selectedSlot.id !== slot.id),
                                            'border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed': slot.current_bookings >= slot.max_capacity
                                        }"
                                        class="border rounded-md p-2 text-center text-sm transition"
                                        :disabled="slot.current_bookings >= slot.max_capacity">
                                        <span x-text="slot.start_time + ' ~ ' + slot.end_time" class="block font-medium"></span>
                                        <span x-text="slot.current_bookings >= slot.max_capacity ? '마감' : `${slot.max_capacity - slot.current_bookings}자리 남음`"
                                            :class="slot.current_bookings >= slot.max_capacity ? 'text-red-400' : 'text-green-500'"
                                            class="text-xs"></span>
                                    </button>
                                </template>
                            </div>

                            <!-- No Slots -->
                            <div x-show="!loading && timeSlots.length === 0" class="text-center py-4 text-gray-500 text-sm">
                                선택한 날짜에 이용 가능한 시간대가 없습니다.
                            </div>

                            <!-- Waiting Queue Button -->
                            <div x-show="!loading && allSlotsFull" class="mt-4">
                                @auth
                                    <form action="{{ route('waiting.join', $store) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="date" x-bind:value="selectedDate">
                                        <button type="submit" class="w-full py-2 px-4 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 transition text-sm font-medium">
                                            대기열 등록
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="block w-full py-2 px-4 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 transition text-sm font-medium text-center">
                                        로그인 후 대기열 등록
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar: Cart & Reservation -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 sticky top-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">
                            장바구니
                            <span x-show="cartCount > 0" class="text-sm font-normal text-gray-500" x-text="'(' + cartCount + '개)'"></span>
                        </h3>

                        <!-- Cart Items -->
                        <div x-show="cartCount > 0" class="space-y-3 mb-4">
                            <template x-for="(item, productId) in cart" :key="productId">
                                <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900" x-text="item.name"></p>
                                        <p class="text-xs text-gray-500" x-text="item.price.toLocaleString() + '원'"></p>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <button @click="item.quantity > 1 ? item.quantity-- : removeFromCart(productId)"
                                            class="w-6 h-6 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center text-sm hover:bg-gray-300">-</button>
                                        <span class="text-sm font-medium w-6 text-center" x-text="item.quantity"></span>
                                        <button @click="item.quantity++"
                                            class="w-6 h-6 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center text-sm hover:bg-gray-300">+</button>
                                        <button @click="removeFromCart(productId)"
                                            class="text-red-400 hover:text-red-600 ml-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div x-show="cartCount === 0" class="text-center py-4 text-gray-400 text-sm">
                            상품을 장바구니에 담아보세요.
                        </div>

                        <!-- Total -->
                        <div x-show="cartCount > 0" class="border-t border-gray-200 pt-3 mb-4">
                            <div class="flex justify-between font-semibold text-gray-900">
                                <span>합계</span>
                                <span x-text="total.toLocaleString() + '원'"></span>
                            </div>
                        </div>

                        <!-- Selected Slot Info -->
                        <div x-show="selectedSlot" class="bg-indigo-50 rounded-lg p-3 mb-4">
                            <p class="text-xs text-indigo-600 font-medium mb-1">선택한 시간</p>
                            <p class="text-sm font-semibold text-indigo-800">
                                <span x-text="selectedDate"></span>
                                <span x-text="selectedSlot ? selectedSlot.start_time + ' ~ ' + selectedSlot.end_time : ''"></span>
                            </p>
                        </div>

                        <!-- Reserve Button -->
                        @auth
                            <form action="{{ route('reservations.create') }}" method="GET">
                                <input type="hidden" name="store_id" value="{{ $store->id }}">
                                <template x-if="selectedSlot">
                                    <input type="hidden" name="time_slot_id" :value="selectedSlot.id">
                                </template>
                                <template x-for="(item, productId) in cart" :key="'cart-' + productId">
                                    <div>
                                        <input type="hidden" :name="'products[' + productId + ']'" :value="item.quantity">
                                    </div>
                                </template>
                                <button type="submit"
                                    :disabled="!selectedSlot"
                                    :class="selectedSlot ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-gray-300 cursor-not-allowed'"
                                    class="w-full py-3 px-4 text-white rounded-md transition text-sm font-semibold">
                                    예약하기
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="block w-full py-3 px-4 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition text-sm font-semibold text-center">
                                로그인 후 예약하기
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
