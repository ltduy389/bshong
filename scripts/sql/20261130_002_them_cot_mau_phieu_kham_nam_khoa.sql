-- BSHONG - MAU PHIEU KHAM NAM KHOA
-- Muc dich: them 13 cot nullable vao pk_phieukhamphusan_mau; giu PRIMARY KEY (mahs).
-- Pham vi: chi pk_phieukhamphusan_mau. Khong sua phieu kham that hay bang don thuoc.
-- Phu thuoc: bang mau hien co. Phieu nam khoa that can SQL 001 rieng.
-- Trien khai: chay SQL 001 neu chua ap dung, roi SQL 002 nay truoc khi dung mau nam khoa.
-- Da doi chieu metadata cuc bo: MariaDB 12.3.2, InnoDB, PRIMARY KEY (mahs),
-- id AUTO_INCREMENT co index thuong; chua co 13 cot ben duoi (30/11/2026).
-- Moi truong trien khai khac can doi chieu metadata truoc khi chay.
-- Dung information_schema + PREPARE, khong dung ADD COLUMN IF NOT EXISTS.
-- Dieu kien: da chon database; bang ton tai va PRIMARY KEY chi gom mahs;
-- co quyen ALTER. Neu metadata khac, dung lai de doi chieu truoc khi chay.
-- Chay lai: chi them cot chua co, khong doi kieu hay xoa du lieu cot da co.
-- Cot da co sai kieu/nullable can xu ly rieng sau khi kiem tra ket qua cuoi.
-- Trang thai ban giao: CHUA chay tren database that.
-- Hoan tac: khoi phuc ban sao luu neu can. Khong tu dong DROP cot co du lieu;
-- ROLLBACK khong hoan tac ALTER TABLE.

SELECT DATABASE() AS selected_database, VERSION() AS server_version;
SELECT ENGINE FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pk_phieukhamphusan_mau';
SELECT INDEX_NAME, COLUMN_NAME, SEQ_IN_INDEX, NON_UNIQUE
FROM information_schema.STATISTICS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pk_phieukhamphusan_mau';

SET @namkhoa_mau_old_group_concat = @@SESSION.group_concat_max_len;
SET SESSION group_concat_max_len = 8192;
SELECT GROUP_CONCAT(CONCAT('ADD COLUMN `', desired.col, '` ', desired.def) ORDER BY desired.n SEPARATOR ', ')
INTO @namkhoa_mau_columns
FROM (
    SELECT 1 AS n, 'tinhhoan_trai_kichthuoc' AS col, 'VARCHAR(100) NULL' AS def
    UNION ALL SELECT 2, 'tinhhoan_trai_matdo', 'VARCHAR(100) NULL'
    UNION ALL SELECT 3, 'ongdantinh_trai', 'VARCHAR(100) NULL'
    UNION ALL SELECT 4, 'maotinh_trai', 'VARCHAR(100) NULL'
    UNION ALL SELECT 5, 'tinhhoan_phai_kichthuoc', 'VARCHAR(100) NULL'
    UNION ALL SELECT 6, 'tinhhoan_phai_matdo', 'VARCHAR(100) NULL'
    UNION ALL SELECT 7, 'ongdantinh_phai', 'VARCHAR(100) NULL'
    UNION ALL SELECT 8, 'maotinh_phai', 'VARCHAR(100) NULL'
    UNION ALL SELECT 9, 'namkhoa_batthuongkhac', 'TEXT NULL'
    UNION ALL SELECT 10, 'tinhdichdo', 'TEXT NULL'
    UNION ALL SELECT 11, 'xetnghiem_khac', 'TEXT NULL'
    UNION ALL SELECT 12, 'benhsu_namkhoa', 'TEXT NULL'
    UNION ALL SELECT 13, 'maicd', 'VARCHAR(20) NULL'
) desired
LEFT JOIN information_schema.COLUMNS actual
    ON actual.TABLE_SCHEMA = DATABASE() AND actual.TABLE_NAME = 'pk_phieukhamphusan_mau' AND actual.COLUMN_NAME = desired.col
WHERE actual.COLUMN_NAME IS NULL;
SET @namkhoa_mau_ddl = IF(@namkhoa_mau_columns IS NULL,
    'SELECT ''Khong co cot nam khoa can them'' AS status',
    CONCAT('ALTER TABLE `pk_phieukhamphusan_mau` ', @namkhoa_mau_columns));
PREPARE namkhoa_mau_stmt FROM @namkhoa_mau_ddl;
EXECUTE namkhoa_mau_stmt;
DEALLOCATE PREPARE namkhoa_mau_stmt;
SET SESSION group_concat_max_len = @namkhoa_mau_old_group_concat;

-- Mong doi: 13 dong, IS_NULLABLE = YES; 8 varchar(100), 4 text, 1 varchar(20).
SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pk_phieukhamphusan_mau'
  AND COLUMN_NAME IN ('tinhhoan_trai_kichthuoc','tinhhoan_trai_matdo','ongdantinh_trai','maotinh_trai',
    'tinhhoan_phai_kichthuoc','tinhhoan_phai_matdo','ongdantinh_phai','maotinh_phai',
    'namkhoa_batthuongkhac','tinhdichdo','xetnghiem_khac','benhsu_namkhoa','maicd')
ORDER BY ORDINAL_POSITION;
-- Mong doi PRIMARY KEY van chi gom mahs.
SELECT COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pk_phieukhamphusan_mau' AND CONSTRAINT_NAME = 'PRIMARY'
ORDER BY ORDINAL_POSITION;
