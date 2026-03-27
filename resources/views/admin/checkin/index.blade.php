<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            체크인 확인
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.checkin.verify') }}" method="POST">
                    @csrf

                    <div class="mb-6">
                        <label for="reservation_id" class="block text-sm font-medium text-gray-700 mb-1">예약 번호</label>
                        <input type="text" name="reservation_id" id="reservation_id" value="{{ old('reservation_id') }}"
                            placeholder="예약 번호를 입력하세요"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-lg" required autofocus>
                        @error('reservation_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-3 bg-indigo-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                        체크인 확인
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
