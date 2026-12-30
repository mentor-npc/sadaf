-- =====================================================
-- SADAF - Namuna foydalanuvchilar va ma'lumotlar
-- Bu SQL faylni OpenServer phpMyAdmin orqali import qiling
-- MUHIM: Avval database.sql ni import qilgan bo'lishingiz kerak!
-- =====================================================

USE nazirjon;

-- =====================================================
-- NAMUNA FOYDALANUVCHILAR
-- Parollar: 123456 (bcrypt bilan shifrlangan)
-- =====================================================

INSERT INTO users (login, password, name, phone, created_at) VALUES
-- Foydalanuvchi 1: Anvar Karimov | Login: anvar | Parol: 123456
('anvar', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Anvar Karimov', '+998901234567', '2025-01-01 10:00:00'),

-- Foydalanuvchi 2: Malika Rahimova | Login: malika | Parol: 123456
('malika', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Malika Rahimova', '+998909876543', '2025-01-05 14:30:00');

-- Foydalanuvchi ID larini olish
SET @anvar_id = (SELECT id FROM users WHERE login = 'anvar');
SET @malika_id = (SELECT id FROM users WHERE login = 'malika');

-- =====================================================
-- ANVAR KARIMOV UCHUN DAROMADLAR (2025-2026)
-- =====================================================

INSERT INTO incomes (user_id, category_id, amount, note, created_at) VALUES
-- 2025 yil daromadlari
(@anvar_id, 1, 8500000, 'Yanvar oyi maoshi', '2025-01-15 09:00:00'),
(@anvar_id, 2, 2000000, 'Web sayt loyihasi', '2025-01-20 14:00:00'),
(@anvar_id, 1, 8500000, 'Fevral oyi maoshi', '2025-02-15 09:00:00'),
(@anvar_id, 1, 8500000, 'Mart oyi maoshi', '2025-03-15 09:00:00'),
(@anvar_id, 2, 3500000, 'Mobile app loyihasi', '2025-03-25 16:00:00'),
(@anvar_id, 1, 8500000, 'Aprel oyi maoshi', '2025-04-15 09:00:00'),
(@anvar_id, 1, 9000000, 'May oyi maoshi', '2025-05-15 09:00:00'),
(@anvar_id, 4, 500000, 'Sovg`a', '2025-05-20 11:00:00'),
(@anvar_id, 1, 9000000, 'Iyun oyi maoshi', '2025-06-15 09:00:00'),
(@anvar_id, 1, 9000000, 'Iyul oyi maoshi', '2025-07-15 09:00:00'),
(@anvar_id, 2, 4000000, 'E-commerce loyihasi', '2025-07-28 15:00:00'),
(@anvar_id, 1, 9500000, 'Avgust oyi maoshi', '2025-08-15 09:00:00'),
(@anvar_id, 1, 9500000, 'Sentabr oyi maoshi', '2025-09-15 09:00:00'),
(@anvar_id, 1, 9500000, 'Oktabr oyi maoshi', '2025-10-15 09:00:00'),
(@anvar_id, 3, 1200000, 'Aktsiya dividendi', '2025-10-30 10:00:00'),
(@anvar_id, 1, 10000000, 'Noyabr oyi maoshi', '2025-11-15 09:00:00'),
(@anvar_id, 1, 10000000, 'Dekabr oyi maoshi', '2025-12-15 09:00:00'),
(@anvar_id, 7, 5000000, 'Yillik bonus', '2025-12-25 12:00:00'),

-- 2026 yil daromadlari
(@anvar_id, 1, 10500000, 'Yanvar oyi maoshi', '2026-01-15 09:00:00'),
(@anvar_id, 2, 6000000, 'Dashboard loyihasi', '2026-01-10 14:00:00');

-- =====================================================
-- ANVAR KARIMOV UCHUN XARAJATLAR (2025-2026)
-- =====================================================

INSERT INTO expenses (user_id, category_id, amount, note, created_at) VALUES
-- 2025 Yanvar
(@anvar_id, 1, 1500000, 'Oylik oziq-ovqat xarajati', '2025-01-10 12:00:00'),
(@anvar_id, 2, 300000, 'Benzin', '2025-01-12 08:30:00'),
(@anvar_id, 4, 450000, 'Elektr va gaz', '2025-01-18 10:00:00'),

-- 2025 Fevral
(@anvar_id, 1, 1600000, 'Oziq-ovqat', '2025-02-08 13:00:00'),
(@anvar_id, 3, 200000, 'Kino va restoran', '2025-02-14 19:00:00'),
(@anvar_id, 2, 350000, 'Benzin', '2025-02-20 09:00:00'),

-- 2025 Mart
(@anvar_id, 1, 1700000, 'Oziq-ovqat', '2025-03-05 11:00:00'),
(@anvar_id, 6, 500000, 'Online kurs', '2025-03-10 15:00:00'),
(@anvar_id, 7, 800000, 'Kiyim-kechak', '2025-03-22 14:00:00'),

-- 2025 Aprel
(@anvar_id, 1, 1800000, 'Oziq-ovqat', '2025-04-07 12:30:00'),
(@anvar_id, 4, 480000, 'Kommunal to`lovlar', '2025-04-15 10:00:00'),
(@anvar_id, 5, 350000, 'Dori-darmonlar', '2025-04-20 16:00:00'),

-- 2025 May
(@anvar_id, 1, 1900000, 'Oziq-ovqat', '2025-05-03 13:00:00'),
(@anvar_id, 2, 400000, 'Benzin', '2025-05-15 08:00:00'),
(@anvar_id, 3, 500000, 'Bayram tadbirlari', '2025-05-09 18:00:00'),

-- 2025 Iyun
(@anvar_id, 1, 2000000, 'Oziq-ovqat', '2025-06-10 12:00:00'),
(@anvar_id, 7, 1200000, 'Yozgi kiyimlar', '2025-06-20 15:00:00'),
(@anvar_id, 4, 500000, 'Kommunal', '2025-06-25 09:00:00'),

-- 2025 Iyul
(@anvar_id, 1, 2100000, 'Oziq-ovqat', '2025-07-08 11:30:00'),
(@anvar_id, 3, 1500000, 'Sayohat', '2025-07-15 07:00:00'),
(@anvar_id, 2, 450000, 'Benzin', '2025-07-22 09:00:00'),

-- 2025 Avgust
(@anvar_id, 1, 2200000, 'Oziq-ovqat', '2025-08-05 12:00:00'),
(@anvar_id, 6, 1000000, 'IT kurslar', '2025-08-12 14:00:00'),
(@anvar_id, 5, 400000, 'Tibbiy tekshiruv', '2025-08-20 10:00:00'),

-- 2025 Sentabr
(@anvar_id, 1, 2100000, 'Oziq-ovqat', '2025-09-07 13:00:00'),
(@anvar_id, 6, 800000, 'Kitoblar', '2025-09-15 16:00:00'),
(@anvar_id, 4, 520000, 'Kommunal', '2025-09-22 09:30:00'),

-- 2025 Oktabr
(@anvar_id, 1, 2300000, 'Oziq-ovqat', '2025-10-10 12:00:00'),
(@anvar_id, 7, 1500000, 'Kuzgi kiyimlar', '2025-10-18 14:00:00'),
(@anvar_id, 2, 500000, 'Benzin', '2025-10-25 08:00:00'),

-- 2025 Noyabr
(@anvar_id, 1, 2400000, 'Oziq-ovqat', '2025-11-05 11:00:00'),
(@anvar_id, 3, 600000, 'Konsert', '2025-11-12 20:00:00'),
(@anvar_id, 5, 300000, 'Dorilar', '2025-11-20 15:00:00'),

-- 2025 Dekabr
(@anvar_id, 1, 2800000, 'Oziq-ovqat va bayram', '2025-12-08 12:00:00'),
(@anvar_id, 7, 2000000, 'Sovg`alar', '2025-12-20 16:00:00'),
(@anvar_id, 4, 600000, 'Kommunal (qish)', '2025-12-22 10:00:00'),

-- 2026 Yanvar
(@anvar_id, 1, 2500000, 'Oylik oziq-ovqat', '2026-01-08 12:00:00'),
(@anvar_id, 2, 550000, 'Benzin', '2026-01-12 09:00:00'),
(@anvar_id, 4, 650000, 'Kommunal to`lovlar', '2026-01-14 10:30:00');

-- =====================================================
-- MALIKA RAHIMOVA UCHUN DAROMADLAR (2025-2026)
-- =====================================================

INSERT INTO incomes (user_id, category_id, amount, note, created_at) VALUES
-- 2025 yil daromadlari
(@malika_id, 1, 6000000, 'Yanvar oyi maoshi', '2025-01-15 09:00:00'),
(@malika_id, 1, 6000000, 'Fevral oyi maoshi', '2025-02-15 09:00:00'),
(@malika_id, 2, 1500000, 'Dizayn loyihasi', '2025-02-20 14:00:00'),
(@malika_id, 1, 6500000, 'Mart oyi maoshi', '2025-03-15 09:00:00'),
(@malika_id, 1, 6500000, 'Aprel oyi maoshi', '2025-04-15 09:00:00'),
(@malika_id, 1, 6500000, 'May oyi maoshi', '2025-05-15 09:00:00'),
(@malika_id, 2, 2000000, 'Logo dizayni', '2025-05-25 15:00:00'),
(@malika_id, 1, 7000000, 'Iyun oyi maoshi', '2025-06-15 09:00:00'),
(@malika_id, 1, 7000000, 'Iyul oyi maoshi', '2025-07-15 09:00:00'),
(@malika_id, 4, 800000, 'Tug`ilgan kun sovg`asi', '2025-07-20 12:00:00'),
(@malika_id, 1, 7000000, 'Avgust oyi maoshi', '2025-08-15 09:00:00'),
(@malika_id, 2, 2500000, 'Brending loyihasi', '2025-08-28 16:00:00'),
(@malika_id, 1, 7500000, 'Sentabr oyi maoshi', '2025-09-15 09:00:00'),
(@malika_id, 1, 7500000, 'Oktabr oyi maoshi', '2025-10-15 09:00:00'),
(@malika_id, 1, 7500000, 'Noyabr oyi maoshi', '2025-11-15 09:00:00'),
(@malika_id, 1, 8000000, 'Dekabr oyi maoshi', '2025-12-15 09:00:00'),
(@malika_id, 7, 3000000, 'Yillik bonus', '2025-12-28 11:00:00'),

-- 2026 yil daromadlari
(@malika_id, 1, 8500000, 'Yanvar oyi maoshi', '2026-01-15 09:00:00'),
(@malika_id, 2, 3000000, 'UI/UX loyihasi', '2026-01-08 14:00:00');

-- =====================================================
-- MALIKA RAHIMOVA UCHUN XARAJATLAR (2025-2026)
-- =====================================================

INSERT INTO expenses (user_id, category_id, amount, note, created_at) VALUES
-- 2025 Yanvar
(@malika_id, 1, 1200000, 'Oziq-ovqat', '2025-01-08 12:00:00'),
(@malika_id, 7, 500000, 'Kosmetika', '2025-01-15 15:00:00'),
(@malika_id, 4, 380000, 'Kommunal', '2025-01-20 10:00:00'),

-- 2025 Fevral
(@malika_id, 1, 1300000, 'Oziq-ovqat', '2025-02-10 13:00:00'),
(@malika_id, 3, 400000, 'Spa va dam olish', '2025-02-14 11:00:00'),
(@malika_id, 2, 200000, 'Taksi', '2025-02-22 18:00:00'),

-- 2025 Mart
(@malika_id, 1, 1400000, 'Oziq-ovqat', '2025-03-07 12:30:00'),
(@malika_id, 7, 1000000, 'Bahorgi kiyimlar', '2025-03-15 14:00:00'),
(@malika_id, 5, 250000, 'Vitaminlar', '2025-03-20 09:00:00'),

-- 2025 Aprel
(@malika_id, 1, 1350000, 'Oziq-ovqat', '2025-04-05 11:00:00'),
(@malika_id, 6, 600000, 'Dizayn kursi', '2025-04-12 15:00:00'),
(@malika_id, 4, 400000, 'Kommunal', '2025-04-18 10:00:00'),

-- 2025 May
(@malika_id, 1, 1500000, 'Oziq-ovqat', '2025-05-08 12:00:00'),
(@malika_id, 3, 700000, 'Bayram tadbirlari', '2025-05-09 19:00:00'),
(@malika_id, 7, 800000, 'Aksessuarlar', '2025-05-22 16:00:00'),

-- 2025 Iyun
(@malika_id, 1, 1600000, 'Oziq-ovqat', '2025-06-10 13:00:00'),
(@malika_id, 7, 1500000, 'Yozgi kiyimlar', '2025-06-18 14:00:00'),
(@malika_id, 2, 250000, 'Transport', '2025-06-25 08:00:00'),

-- 2025 Iyul
(@malika_id, 1, 1700000, 'Oziq-ovqat', '2025-07-07 12:00:00'),
(@malika_id, 3, 2000000, 'Tug`ilgan kun bayram', '2025-07-20 18:00:00'),
(@malika_id, 5, 350000, 'Sog`liq uchun', '2025-07-28 10:00:00'),

-- 2025 Avgust
(@malika_id, 1, 1800000, 'Oziq-ovqat', '2025-08-05 11:30:00'),
(@malika_id, 3, 1800000, 'Sayohat', '2025-08-15 06:00:00'),
(@malika_id, 4, 420000, 'Kommunal', '2025-08-22 09:00:00'),

-- 2025 Sentabr
(@malika_id, 1, 1750000, 'Oziq-ovqat', '2025-09-08 12:00:00'),
(@malika_id, 6, 400000, 'Kitoblar', '2025-09-15 15:00:00'),
(@malika_id, 7, 600000, 'Kuzgi aksessuarlar', '2025-09-25 14:00:00'),

-- 2025 Oktabr
(@malika_id, 1, 1900000, 'Oziq-ovqat', '2025-10-10 13:00:00'),
(@malika_id, 7, 1800000, 'Qishki kiyimlar', '2025-10-20 15:00:00'),
(@malika_id, 5, 500000, 'Tibbiy tekshiruv', '2025-10-28 10:00:00'),

-- 2025 Noyabr
(@malika_id, 1, 2000000, 'Oziq-ovqat', '2025-11-07 12:00:00'),
(@malika_id, 3, 450000, 'Kino va dam olish', '2025-11-15 19:00:00'),
(@malika_id, 4, 550000, 'Kommunal (qish)', '2025-11-22 10:00:00'),

-- 2025 Dekabr
(@malika_id, 1, 2500000, 'Oziq-ovqat va bayram', '2025-12-10 12:00:00'),
(@malika_id, 7, 2500000, 'Yangi yil sovg`alari', '2025-12-22 15:00:00'),
(@malika_id, 3, 1000000, 'Yangi yil bayrami', '2025-12-31 20:00:00'),

-- 2026 Yanvar
(@malika_id, 1, 2200000, 'Oylik oziq-ovqat', '2026-01-10 12:00:00'),
(@malika_id, 4, 600000, 'Kommunal to`lovlar', '2026-01-15 10:00:00'),
(@malika_id, 7, 700000, 'Kosmetika', '2026-01-12 14:00:00');

-- =====================================================
-- FOYDALANUVCHI MA'LUMOTLARI
-- =====================================================
-- 
-- FOYDALANUVCHI 1:
-- Ism: Anvar Karimov
-- Login: anvar
-- Parol: 123456
-- Telefon: +998901234567
-- 
-- FOYDALANUVCHI 2:
-- Ism: Malika Rahimova
-- Login: malika
-- Parol: 123456
-- Telefon: +998909876543
-- 
-- =====================================================
