<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PopupStore;
use App\Models\Product;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => '관리자',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Customer user
        User::create([
            'name' => '테스트 고객',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        // Popup Stores
        $store1 = PopupStore::create([
            'name' => '나이키 한정판 스니커즈 팝업',
            'description' => '2026년 봄 시즌 한정판 스니커즈를 만나보세요. 선착순 한정 수량으로 준비되었습니다.',
            'location' => '서울 성수동 S팩토리',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
            'open_time' => '10:00',
            'close_time' => '20:00',
            'slot_duration' => 30,
            'status' => 'active',
        ]);

        $store2 = PopupStore::create([
            'name' => '루이비통 아트 컬렉션 팝업',
            'description' => '루이비통 x 현대 아티스트 콜라보레이션 한정판 컬렉션을 경험하세요.',
            'location' => '서울 강남 가로수길',
            'start_date' => now()->addDays(3)->toDateString(),
            'end_date' => now()->addDays(14)->toDateString(),
            'open_time' => '11:00',
            'close_time' => '21:00',
            'slot_duration' => 30,
            'status' => 'upcoming',
        ]);

        $store3 = PopupStore::create([
            'name' => '스타벅스 리저브 한정 MD 팝업',
            'description' => '스타벅스 리저브 로스터리 한정 굿즈와 특별한 커피 경험을 제공합니다.',
            'location' => '서울 여의도 더현대',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'open_time' => '10:30',
            'close_time' => '20:30',
            'slot_duration' => 15,
            'status' => 'active',
        ]);

        // Products for Store 1
        Product::create(['popup_store_id' => $store1->id, 'name' => 'Air Jordan 1 Retro High OG', 'price' => 219000, 'current_stock' => 50, 'description' => '클래식 에어 조던 1 레트로 하이 OG 한정판']);
        Product::create(['popup_store_id' => $store1->id, 'name' => 'Nike Dunk Low Premium', 'price' => 159000, 'current_stock' => 80, 'description' => '프리미엄 덩크 로우 한정 컬러웨이']);
        Product::create(['popup_store_id' => $store1->id, 'name' => 'Air Max 1 Anniversary', 'price' => 189000, 'current_stock' => 30, 'description' => '에어맥스 1 기념 에디션']);

        // Products for Store 2
        Product::create(['popup_store_id' => $store2->id, 'name' => 'LV x Artist Tote Bag', 'price' => 3500000, 'current_stock' => 10, 'description' => '아티스트 콜라보 토트백']);
        Product::create(['popup_store_id' => $store2->id, 'name' => 'LV Art Scarf Limited', 'price' => 890000, 'current_stock' => 20, 'description' => '한정판 아트 스카프']);

        // Products for Store 3
        Product::create(['popup_store_id' => $store3->id, 'name' => '리저브 텀블러 500ml', 'price' => 45000, 'current_stock' => 200, 'description' => '스타벅스 리저브 한정 텀블러']);
        Product::create(['popup_store_id' => $store3->id, 'name' => '리저브 머그컵 세트', 'price' => 38000, 'current_stock' => 150, 'description' => '리저브 로스터리 머그컵 2종 세트']);
        Product::create(['popup_store_id' => $store3->id, 'name' => '싱글 오리진 원두 250g', 'price' => 28000, 'current_stock' => 100, 'description' => '한정 싱글 오리진 원두']);

        // Generate time slots for active stores
        foreach ([$store1, $store3] as $store) {
            $start = Carbon::parse($store->start_date);
            $end = Carbon::parse($store->end_date);

            while ($start->lte($end)) {
                $slotStart = Carbon::parse($store->open_time);
                $slotEnd = Carbon::parse($store->close_time);

                while ($slotStart->lt($slotEnd)) {
                    $slotEndTime = $slotStart->copy()->addMinutes($store->slot_duration);
                    if ($slotEndTime->gt($slotEnd)) break;

                    TimeSlot::create([
                        'popup_store_id' => $store->id,
                        'date' => $start->toDateString(),
                        'start_time' => $slotStart->format('H:i'),
                        'end_time' => $slotEndTime->format('H:i'),
                        'max_capacity' => 10,
                    ]);

                    $slotStart = $slotEndTime;
                }

                $start->addDay();
            }
        }
    }
}
