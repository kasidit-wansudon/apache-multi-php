# Apache Multi-PHP Demo

จำลอง RedHat server: รัน **Zend 2 (PHP 7.4)** กับ **Laravel (PHP 8.4)** บน Apache ตัวเดียวกัน ใช้ **MySQL 5.7 ร่วมกัน**

> **สถานะ:** ตัวอย่างสำหรับทดลอง ทำเมื่อเมษายน 2026 ก่อนต่อยอดเป็น [k8s-multi-php](https://github.com/kasidit-wansudon/k8s-multi-php) ไม่ได้ดูแลต่อแล้ว `zend2-app` กับ `laravel-app` เป็นหน้า PHP หน้าเดียวที่บอกเวอร์ชันและทดสอบต่อฐานข้อมูล ไม่ใช่ framework จริง รหัสผ่านทั้งหมดเป็นค่าตัวอย่าง และทุก port เปิดเฉพาะในเครื่อง PHP 7.4 กับ MySQL 5.7 หมดอายุ support แล้ว ห้ามใช้เปิดสู่อินเทอร์เน็ต

## สถาปัตยกรรม

```
                    Apache (:9080)
                    ┌──────────┐
                    │          │
    zend2.localhost │          │ laravel.localhost
          ┌────────┤          ├────────┐
          │        └──────────┘        │
          ▼                            ▼
    ┌──────────┐                ┌──────────┐
    │ PHP-FPM  │                │ PHP-FPM  │
    │   7.4    │                │   8.4    │
    │ (Zend 2) │                │(Laravel) │
    └────┬─────┘                └────┬─────┘
         │                           │
         └───────────┬───────────────┘
                     ▼
              ┌──────────────┐
              │  MySQL 5.7   │
              │ (demo_db) │
              └──────────────┘
```

## เริ่มต้น

```bash
# 1. เข้าโฟลเดอร์
cd apache-multi-php

# 2. เพิ่ม domain ใน /etc/hosts
echo "127.0.0.1 zend2.localhost laravel.localhost" | sudo tee -a /etc/hosts

# 3. Docker ขึ้น!
docker compose up -d --build

# 4. รอสักครู่แล้วเช็ค
docker compose ps
```

## ทดสอบ

| URL | คาดหวัง |
|-----|---------|
| http://zend2.localhost:9080 | PHP **7.4** + MySQL 5.7 connected |
| http://laravel.localhost:9080 | PHP **8.4** + MySQL 5.7 connected |
| http://localhost:9888 | phpMyAdmin |

## Services ทั้งหมด

| Service | Port | หน้าที่ |
|---------|------|---------|
| Apache | 9080 | Reverse Proxy แยก PHP ตาม domain |
| PHP-FPM 7.4 | 9000 (internal) | สำหรับ Zend 2 |
| PHP-FPM 8.4 | 9000 (internal) | สำหรับ Laravel |
| MySQL 5.7 | 3307 | DB ร่วมกัน |
| phpMyAdmin | 9888 | จัดการ DB |

## ย้ายไป RedHat Server จริง

Config เหมือนกันเลย แค่เปลี่ยน:

```apache
# จาก (Docker)
SetHandler "proxy:fcgi://php74:9000"
SetHandler "proxy:fcgi://php84:9000"

# เป็น (RedHat + Remi)
SetHandler "proxy:unix:/var/opt/remi/php74/run/php-fpm/www.sock|fcgi://localhost"
SetHandler "proxy:unix:/var/opt/remi/php84/run/php-fpm/www.sock|fcgi://localhost"
```

และเปลี่ยน ServerName เป็น domain จริง

## หยุด / ลบ

```bash
# หยุด
docker compose down

# หยุด + ลบข้อมูล MySQL
docker compose down -v
```
