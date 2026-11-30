-- BSHONG - MAU SCRIPT CAP NHAT SCHEMA
-- File nay chi la mau, khong phai mot ban cap nhat can ap dung.
-- Sao chep thanh YYYYMMDD_NNN_mo_ta_thay_doi.sql va hoan thien truoc khi dung.
--
-- Muc dich: ghi ro thay doi can thuc hien.
-- Bang/cot/index bi tac dong: ghi ro ten va pham vi.
-- Phu thuoc: ghi ten file can chay truoc, hoac ghi khong co.
-- Moi truong ho tro: ghi phien ban MySQL/MariaDB da doi chieu.
-- Dieu kien truoc khi chay: ghi schema hien co va yeu cau du lieu.
-- Chay lai: ghi chi chay mot lan, hoac mo ta kiem tra giup chay lap an toan.
-- Trien khai code: ghi thu tu ap dung SQL va code neu tinh nang phu thuoc schema.
-- Hoan tac: ghi cach khoi phuc; khong de lenh hoan tac hoat dong cuoi file.
--
-- Chon database trong phpMyAdmin truoc khi copy chay.
-- Khong ghi USE voi ten database cuc bo hoac thong tin ket noi that.

-- 1. XAC NHAN DATABASE DANG CHON
SELECT DATABASE() AS selected_database;

-- 2. KIEM TRA TRUOC THAY DOI
-- Thay your_table, your_column bang ten thuc te trong ban sao cua file.
SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_KEY, EXTRA
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME = 'your_table'
  AND COLUMN_NAME = 'your_column';

-- 3. CAP NHAT CAU TRUC
-- Chen lenh SQL that o phan nay. Cac vi du duoi day deu dang comment.
-- Chi giu thao tac phu hop, voi kieu du lieu, NULL/default va index da xem xet.
--
-- Vi du them cot:
-- ALTER TABLE `your_table`
--     ADD COLUMN `your_column` VARCHAR(255) NULL;
--
-- Vi du tao bang:
-- CREATE TABLE `your_new_table` (
--     `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
--     PRIMARY KEY (`id`)
-- ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
--
-- Neu can chuyen du lieu truoc khi doi kieu/NOT NULL/UNIQUE,
-- viet ro cac buoc va dieu kien kiem tra phu hop voi thay doi thuc te.
-- Voi don thuoc, xem ca pk_donthuoc va cac bang pk_donthuocMMYYYY.

-- 4. KIEM TRA SAU THAY DOI
-- Sua dieu kien va ghi ro ket qua mong doi trong ban sao cua file.
SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_KEY, EXTRA
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME = 'your_table'
  AND COLUMN_NAME = 'your_column';

-- 5. GHI CHU HOAN TAC / KHOI PHUC
-- Dien phuong an theo thay doi thuc te; chi dat lenh hoan tac o dang comment
-- hoac file rieng. Khong gia dinh ROLLBACK hoan tac duoc lenh DDL.
