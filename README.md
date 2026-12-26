# SalvaMedic — Clinic Consultation System

A clinic web app built as my graduation project. Patients book appointments, doctors see their day and their patients' records, and an AI assistant gives quick guidance on symptoms in Egyptian Arabic.

**Stack:** PHP 7.4+, MySQL, JavaScript, HTML5, CSS3. Plain PHP with a small JSON API layer, no framework.

**Live demo (static build, sample data):** https://ahgamal5001-beep.github.io/SalvaMedic-demo/ — the same screens without PHP or MySQL, since GitHub Pages cannot run PHP.

## What's inside

- `index.php` — landing page
- `pages/` — public pages (about, services, booking, doctors, contact) plus the patient, doctor and admin dashboards behind login
- `API/` — JSON endpoints for users, doctors, patients, appointments, medical records and the AI diagnosis
- `css/`, `img/` — styles and assets
- `consultation3.sql` — database schema with seed data for the doctors table

---

# SalvaMedic - Consultation System
## خطوات التشغيل

### 1. المتطلبات
- XAMPP أو WAMP (PHP 7.4+ / MySQL)
- المشروع يعمل على localhost

---

### 2. إعداد قاعدة البيانات
1. افتح **phpMyAdmin** على `http://localhost/phpmyadmin`
2. اضغط **Import**
3. ارفع ملف `consultation3.sql`
4. اضغط **Go** — هيعمل الـ database والجداول وبيانات الأطباء تلقائياً

---

### 3. إعداد المشروع
ضع مجلد `consultation` داخل:
- **XAMPP:** `C:/xampp/htdocs/consultation`
- **WAMP:** `C:/wamp64/www/consultation`

---

### 4. تشغيل الموقع
افتح المتصفح واكتب:
```
http://localhost/consultation/index.php
```

---

### 5. الـ API Base URL
لو غيرت مسار التثبيت، افتح الملف:
```
pages/booking/book_appointment.php
```
وغيّر مسار `../../API/` ليناسب موقعك.

---

## هيكل المشروع
```
consultation/
├── index.php                  ← الصفحة الرئيسية
├── consultation3.sql          ← قاعدة البيانات
├── API/
│   ├── db.php
│   ├── users.php
│   ├── doctors.php
│   ├── appointment.php
│   ├── patients.php
│   ├── diagnosis.php
│   └── medical_records.php
├── css/
│   ├── style.css              ← CSS الرئيسي
│   ├── login.css
│   ├── register.css
│   └── booking.css
├── img/                       ← كل الصور هنا
└── pages/
    ├── auth/
    │   ├── login.php
    │   ├── register.php
    │   └── logout.php
    ├── booking/
    │   └── book_appointment.php
    ├── about/
    │   └── about.html
    ├── services/
    │   ├── services.html
    │   └── bot/
    │       └── medical_app_enhanced.html
    ├── doctors/
    │   └── doctor.html
    └── contact/
        └── index.html
```

---

## المشاكل التي تم إصلاحها
1. ✅ SQL Injection — كل الـ APIs تستخدم Prepared Statements
2. ✅ CORS Headers مضافة على كل الـ APIs
3. ✅ `register.php` يرسل البيانات صح مع `name` attributes
4. ✅ `hell_yeah.js` syntax error في الـ fetch تم إصلاحه
5. ✅ `patient_id` يجي من الـ session مش hard-coded
6. ✅ `doctor_id` يتحفظ صح من الـ dropdown
7. ✅ رابط services في الـ navbar كان غلط (index.html → services.html)
8. ✅ مجلد `مهم جدا` اتغير لـ `pages/services/bot`
9. ✅ إزالة Bootstrap+Tailwind معاً من نفس الصفحة
10. ✅ كل الصور في مجلد `img/` واحد
11. ✅ `Full Name` column في doctors اتغير لـ `full_name`
12. ✅ أطباء sample لكل التخصصات الموجودة في الـ dropdown

---

## Setup notes (English)

This is a PHP + MySQL project written for XAMPP/WAMP. Two files that hold credentials are not
included with real values:

- **Database:** copy `API/db.example.php` to `API/db.php` and fill in your MySQL host, user,
  password and database name. `API/db.php` is git-ignored so your credentials stay local.
- **AI keys:** `API/ai_diagnosis.php` (Groq) and `API/test_gemini.php` (Gemini) read their keys
  from the `GROQ_API_KEY` and `GEMINI_API_KEY` environment variables. Without them the rest of
  the app works; only the AI assistant and the Gemini test page return an auth error.

## Features

- Patient, doctor and admin areas with session-based login.
- Appointment booking with doctor and time-slot selection.
- Medical records per patient.
- Services page with an AI symptom assistant that replies in Egyptian Arabic (Groq / Gemini).
- Arabic RTL interface, plain PHP + MySQL, no framework.

**Stack:** PHP 7.4+, MySQL, JavaScript, HTML5, CSS3.
