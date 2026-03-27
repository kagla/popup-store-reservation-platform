# 팝업스토어 예약 플랫폼

한정판 상품 실시간 예약 & 대기열 관리 시스템

## 주요 기능

### 고객 기능
- **팝업스토어 탐색**: 현재 운영 중인/예정된 팝업스토어 목록 조회
- **실시간 예약**: 타임슬롯 기반 예약 시스템 (15분/30분/60분 단위)
- **장바구니**: Alpine.js 기반 실시간 상품 선택 및 수량 조절
- **결제**: 토스페이먼츠 연동 테스트 결제
- **QR 체크인**: 결제 완료 시 QR 코드 자동 생성
- **대기열**: 만석 시 대기번호 발급, 순번 도래 시 이메일 알림
- **마이페이지**: 예약 내역, 대기열 현황 확인

### 관리자 기능
- **대시보드**: 매출, 예약 수, 회원 수 등 통계 및 Chart.js 차트
- **팝업스토어 CRUD**: 스토어 등록 시 타임슬롯 자동 생성
- **상품 관리**: 상품 등록/수정/삭제 및 재고 관리
- **QR 체크인**: 예약번호 입력 또는 QR 스캔으로 체크인 처리

### 기술적 특징
- **Optimistic Locking**: 상품 재고의 동시성 제어 (version 컬럼)
- **Redis Lock**: 예약 생성 시 분산 잠금으로 동시 접근 방지
- **DB Transaction**: 예약/결제/환불의 원자성 보장
- **Redis 캐싱**: 인기 스토어 목록 5분 캐싱
- **Queue 기반 비동기 처리**: 환불, 대기열 알림
- **WebSocket 이벤트**: 재고 변동 실시간 브로드캐스트

## 기술 스택

| 구분 | 기술 |
|------|------|
| Backend | Laravel (PHP 8.4) |
| Frontend | Blade + Tailwind CSS + Alpine.js |
| Database | SQLite (개발) / MySQL/PostgreSQL (운영) |
| Cache & Queue | Redis |
| 결제 | KG이니시스 웹표준결제 (테스트) |
| 실시간 통신 | Laravel Reverb (WebSocket) |
| QR 코드 | SimpleSoftwareIO/simple-qrcode |
| 차트 | Chart.js |
| 인증 | Laravel Breeze (Blade) |

## 설치 방법

### 사전 요구사항

- PHP 8.2 이상
- Composer
- Node.js 18 이상 & npm
- Redis 서버
- Git

### 1. 프로젝트 클론

```bash
git clone https://github.com/kagla/popup-store-reservation-platform.git
cd popup-store-reservation-platform
```

### 2. PHP 의존성 설치

```bash
composer install
```

### 3. 환경 설정

```bash
cp .env.example .env
php artisan key:generate
```

`.env` 파일을 열어 아래 항목을 설정합니다:

```dotenv
# 데이터베이스 (SQLite 기본 설정)
DB_CONNECTION=sqlite

# Redis (반드시 설정)
REDIS_HOST=127.0.0.1
REDIS_PORT=6379

# 캐시 & 큐 드라이버
CACHE_STORE=redis
QUEUE_CONNECTION=redis

# KG이니시스 테스트 결제 (별도 설정 불필요 - 코드에 테스트 MID 내장)
# MID: INIpayTest
# Sign Key: SU5JTElURV9UUklQTEVERVNfS0VZU1RS

# 실시간 알림 (Reverb)
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=popup-store
REVERB_APP_KEY=popup-store-key
REVERB_APP_SECRET=popup-store-secret
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

### 4. 데이터베이스 마이그레이션 & 시딩

```bash
# SQLite 데이터베이스 파일 생성
touch database/database.sqlite

# 마이그레이션 실행
php artisan migrate

# 시드 데이터 추가 (관리자/고객 계정 + 샘플 데이터)
php artisan db:seed
```

### 5. 프론트엔드 빌드

```bash
npm install
npm run build
```

### 6. 스토리지 링크

```bash
php artisan storage:link
```

### 7. 서버 실행

```bash
# 개발 서버
php artisan serve

# 큐 워커 (별도 터미널)
php artisan queue:work redis

# 스케줄러 (별도 터미널, 대기열 자동 처리)
php artisan schedule:work

# Reverb WebSocket 서버 (별도 터미널, 실시간 알림)
php artisan reverb:start
```

개발 모드에서 Vite를 사용하려면:

```bash
npm run dev
```

## 테스트 계정

| 역할 | 이메일 | 비밀번호 |
|------|--------|----------|
| 관리자 | admin@example.com | password |
| 고객 | customer@example.com | password |

## 사용 방법

### 고객 흐름

1. **회원가입/로그인**: 상단 네비게이션에서 회원가입 또는 로그인
2. **스토어 탐색**: 메인 페이지에서 활성 팝업스토어 목록 확인
3. **스토어 상세**: 스토어 클릭 → 상품 확인 및 장바구니에 담기
4. **날짜/시간 선택**: 방문 날짜 선택 → 사용 가능한 타임슬롯 확인 및 선택
5. **예약**: "예약하기" 버튼 클릭 → 장바구니 내용 확인 후 "예약 확정"
6. **결제**: KG이니시스 테스트 결제창에서 카드 결제 진행 (실제 결제 안됨)
7. **QR 코드**: 결제 완료 후 예약 상세 페이지에서 QR 코드 확인
8. **방문**: 팝업스토어 방문 시 QR 코드 제시

### 대기열 이용

1. 모든 타임슬롯이 만석일 경우 "대기열 등록" 버튼 노출
2. 대기번호 발급 후 "대기열 현황" 페이지에서 상태 확인
3. 취소 발생 시 순번에 따라 이메일 알림 발송 (30분 내 예약 필요)

### 관리자 흐름

1. **관리자 로그인**: admin@example.com / password
2. **대시보드**: 전체 통계 및 월별 매출 차트 확인
3. **스토어 등록**: "새 스토어 등록" → 정보 입력 → 타임슬롯 자동 생성
4. **상품 관리**: 스토어 목록에서 "상품" 버튼 → 상품 CRUD
5. **체크인**: "체크인" 메뉴 → 예약번호 입력 → 체크인 확인

## 데이터베이스 구조

```
users              - 회원 (role: customer/admin)
popup_stores       - 팝업스토어 (이름, 위치, 기간, 운영시간, 슬롯단위)
products           - 상품 (스토어별, 가격, 재고, version)
time_slots         - 타임슬롯 (날짜, 시간, 정원, 현재예약수)
reservations       - 예약 (회원, 슬롯, 상태, 결제상태, QR코드, order_uid(UUID))
reservation_products - 예약-상품 중간테이블 (수량, 단가)
waiting_queue      - 대기열 (회원, 스토어, 대기번호, 만료시간)
```

## API 엔드포인트

| Method | URI | 설명 |
|--------|-----|------|
| GET | `/` | 스토어 목록 (메인) |
| GET | `/stores/{id}` | 스토어 상세 |
| GET | `/stores/{id}/time-slots?date=` | 날짜별 타임슬롯 (JSON) |
| GET | `/reservations` | 내 예약 목록 |
| POST | `/reservations` | 예약 생성 |
| POST | `/reservations/{id}/cancel` | 예약 취소 |
| GET | `/payment/{id}/checkout` | 결제 페이지 |
| GET | `/payment/success` | 결제 성공 콜백 |
| POST | `/waiting/{store}/join` | 대기열 등록 |
| GET | `/waiting/status` | 대기열 현황 |
| GET | `/admin/dashboard` | 관리자 대시보드 |
| CRUD | `/admin/stores` | 스토어 관리 |
| CRUD | `/admin/stores/{id}/products` | 상품 관리 |
| POST | `/admin/checkin/verify` | QR 체크인 확인 |

## 주요 기술 구현 상세

### Optimistic Locking (재고 동시성 제어)

```php
// Product::decrementStock()
public function decrementStock(int $quantity = 1): bool
{
    $affected = static::where('id', $this->id)
        ->where('version', $this->version)
        ->where('current_stock', '>=', $quantity)
        ->update([
            'current_stock' => DB::raw("current_stock - {$quantity}"),
            'version' => DB::raw('version + 1'),
        ]);
    return $affected > 0;
}
```

### Redis 분산 잠금 (예약 동시 접근 방지)

```php
$lock = Cache::lock('reservation:lock:' . $timeSlotId, 10);
if ($lock->get()) {
    try {
        // 예약 처리
    } finally {
        $lock->release();
    }
}
```

### 대기열 자동 처리 (스케줄러)

```php
// routes/console.php
Schedule::job(new ProcessWaitingQueue)->everyMinute();
```

## 운영 환경 배포 시 참고사항

- `DB_CONNECTION`을 `mysql` 또는 `pgsql`로 변경
- Redis 서버 연결 정보 확인
- `QUEUE_CONNECTION=redis` 설정 후 큐 워커를 Supervisor로 관리
- KG이니시스 실거래 MID/Sign Key로 교체 (`PaymentController.php`의 `$mid`, `$signKey`)
- `APP_ENV=production`, `APP_DEBUG=false` 설정
- `npm run build`로 프론트엔드 프로덕션 빌드
- HTTPS 설정 및 `APP_URL` 업데이트
- `php artisan config:cache && php artisan route:cache && php artisan view:cache`

## 라이선스

MIT License
