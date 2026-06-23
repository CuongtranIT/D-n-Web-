<?php
require_once __DIR__ . '/config/database.php';
$sql = "SELECT vt.TenVaiTro, COUNT(*) as count
        FROM TAIKHOAN tk
        INNER JOIN NHANVIEN nv ON tk.MaTaiKhoan = nv.MaTaiKhoan
        LEFT JOIN TAIKHOAN_VAITRO tkvt ON tk.MaTaiKhoan = tkvt.MaTaiKhoan
        LEFT JOIN VAITRO vt ON tkvt.MaVaiTro = vt.MaVaiTro
        WHERE (vt.TenVaiTro != 'BENH_NHAN' OR vt.TenVaiTro IS NULL)
        GROUP BY vt.TenVaiTro";
$stmt = $pdo->query($sql);
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
