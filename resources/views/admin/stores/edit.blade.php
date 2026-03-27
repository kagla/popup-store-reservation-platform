<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            스토어 수정: {{ $store->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.stores.update', $store) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Name -->
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">스토어 이름</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $store->name) }}"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">설명</label>
                        <textarea name="description" id="description" rows="4"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $store->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Location -->
                    <div class="mb-4">
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-1">위치</label>
                        <input type="text" name="location" id="location" value="{{ old('location', $store->location) }}"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                        @error('location')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Image -->
                    <div class="mb-4">
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-1">이미지</label>
                        @if($store->image)
                            <div class="mb-2">
                                <img src="{{ Storage::url($store->image) }}" alt="{{ $store->name }}" class="h-32 w-auto rounded-md object-cover">
                            </div>
                        @endif
                        <input type="file" name="image" id="image" accept="image/*"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <p class="mt-1 text-xs text-gray-500">변경하려면 새 이미지를 선택하세요.</p>
                        @error('image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Dates -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">시작일</label>
                            <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $store->start_date?->format('Y-m-d') ?? $store->start_date) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            @error('start_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">종료일</label>
                            <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $store->end_date?->format('Y-m-d') ?? $store->end_date) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            @error('end_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Times -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="open_time" class="block text-sm font-medium text-gray-700 mb-1">오픈 시간</label>
                            <input type="time" name="open_time" id="open_time" value="{{ old('open_time', $store->open_time) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            @error('open_time')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="close_time" class="block text-sm font-medium text-gray-700 mb-1">마감 시간</label>
                            <input type="time" name="close_time" id="close_time" value="{{ old('close_time', $store->close_time) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            @error('close_time')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Slot Duration & Status -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label for="slot_duration" class="block text-sm font-medium text-gray-700 mb-1">슬롯 단위</label>
                            <select name="slot_duration" id="slot_duration"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                <option value="15" {{ old('slot_duration', $store->slot_duration) == '15' ? 'selected' : '' }}>15분</option>
                                <option value="30" {{ old('slot_duration', $store->slot_duration) == '30' ? 'selected' : '' }}>30분</option>
                                <option value="60" {{ old('slot_duration', $store->slot_duration) == '60' ? 'selected' : '' }}>60분</option>
                            </select>
                            @error('slot_duration')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">상태</label>
                            <select name="status" id="status"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                <option value="draft" {{ old('status', $store->status) == 'draft' ? 'selected' : '' }}>임시저장</option>
                                <option value="upcoming" {{ old('status', $store->status) == 'upcoming' ? 'selected' : '' }}>예정</option>
                                <option value="active" {{ old('status', $store->status) == 'active' ? 'selected' : '' }}>운영중</option>
                                <option value="ended" {{ old('status', $store->status) == 'ended' ? 'selected' : '' }}>종료</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('admin.stores.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 transition">
                            취소
                        </a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                            수정
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
