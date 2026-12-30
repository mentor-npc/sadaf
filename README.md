# Sadaf

Shaxsiy daromad va xarajatlarni yozib boradigan veb-ilova.

## Imkoniyatlar

- Ro'yxatdan o'tish va kirish
- Daromad va xarajatlarni kategoriya bilan yozish, o'chirish
- Yozuvlarni CSV (Excel) qilib yuklab olish
- Profilni tahrirlash

## Xavfsizlik

Parollar `password_hash` bilan saqlanadi, so'rovlar PDO prepared statement orqali ketadi, foydalanuvchi faqat o'z yozuvini o'zgartira oladi.
Baza ma'lumotlari muhit o'zgaruvchilaridan o'qiladi: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.

## Ishga tushirish

1. MySQL'da `scripts/database.sql` ni yuklang (namuna yozuvlar: `scripts/sample_data.sql`)
2. Muhit o'zgaruvchilarini bering
3. Papkani PHP 8 serverida oching

## Texnologiya

PHP, MySQL, JavaScript, HTML, CSS.

## Mualliflik

© 2026 Nazirjon Madaminov. Kod ko'rish uchun ochiq, lekin ruxsatsiz nusxalash va ishlatish mumkin emas: [LICENSE](LICENSE).
