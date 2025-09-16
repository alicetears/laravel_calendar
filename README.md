# Laravel Calendar Application

ปฏิทินงบประมาณรายจ่ายประจำปีงบประมาณ พ.ศ. 2569 (ฉบับปรับปรุง)

## Features

- แสดงปฏิทินงบประมาณในรูปแบบ Gantt Chart
- รายการกิจกรรมพร้อมรายละเอียด
- Timeline แสดงช่วงเวลาของแต่ละกิจกรรม
- Event-bar แสดงชื่อกิจกรรมและวันที่
- Responsive design สำหรับทุกอุปกรณ์
- Popup แสดงรายละเอียดกิจกรรม
- Single-row table timeline header

## Installation

### Option 1: Standalone HTML (แนะนำสำหรับการทดสอบ)

1. เปิดไฟล์ `standalone_with_titles.html` ในเบราว์เซอร์
2. ไม่ต้องติดตั้งอะไรเพิ่มเติม

### Option 2: Laravel Application

1. Clone หรือดาวน์โหลดโปรเจค
2. ติดตั้ง dependencies (ถ้าใช้ Composer):
   ```bash
   composer install
   ```

3. สร้างไฟล์ `.env` และตั้งค่าฐานข้อมูล:
   ```bash
   cp .env.example .env
   ```

4. สร้างฐานข้อมูลและรัน migrations:
   ```bash
   php artisan migrate
   ```

5. Seed ข้อมูลตัวอย่าง:
   ```bash
   php artisan db:seed
   ```

6. เริ่มต้นเซิร์ฟเวอร์:
   ```bash
   php artisan serve
   ```

## Usage

### Standalone Version
เปิดไฟล์ `standalone_with_titles.html` ในเบราว์เซอร์

### Laravel Version
เปิดเบราว์เซอร์และไปที่ `http://localhost:8000` เพื่อดูปฏิทิน

### การใช้งาน

1. **ดูรายการกิจกรรม**: ด้านซ้ายแสดงรายการกิจกรรมทั้งหมด
2. **ดู Timeline**: ด้านขวาแสดง Timeline ของกิจกรรม
3. **Event-bar**: แสดงชื่อกิจกรรมและวันที่ใน timeline
4. **คลิกกิจกรรม**: คลิกที่กิจกรรมเพื่อดูรายละเอียดใน popup
5. **Responsive**: ใช้งานได้บนมือถือและแท็บเล็ต

## File Structure

```
laravel_calendar/
├── app/
│   ├── Http/Controllers/
│   │   └── CalendarController.php
│   └── Models/
│       └── CalendarEvent.php
├── database/
│   ├── migrations/
│   │   └── 2024_01_01_000000_create_calendar_events_table.php
│   └── seeders/
│       ├── CalendarEventSeeder.php
│       └── DatabaseSeeder.php
├── public/
│   ├── css/
│   │   └── calendar.css
│   ├── js/
│   │   └── calendar.js
│   ├── index.php
│   └── .htaccess
├── resources/
│   └── views/
│       └── calendar/
│           └── index.blade.php
├── routes/
│   └── web.php
├── standalone.html
├── standalone_single_row.html
└── standalone_with_titles.html
```

## API Endpoints

- `GET /` - หน้าแรกแสดงปฏิทิน
- `GET /calendar/events` - ดึงข้อมูลกิจกรรมทั้งหมด
- `GET /calendar/events/{id}` - ดึงข้อมูลกิจกรรมเฉพาะ

## Customization

### เพิ่มกิจกรรมใหม่

1. แก้ไขไฟล์ `database/seeders/CalendarEventSeeder.php`
2. รัน `php artisan db:seed`

### แก้ไขสีและสไตล์

แก้ไขไฟล์ `public/css/calendar.css`

### แก้ไข JavaScript

แก้ไขไฟล์ `public/js/calendar.js`

## Browser Support

- Chrome (แนะนำ)
- Firefox
- Safari
- Edge

## License

MIT License