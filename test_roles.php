<?php
require_once __DIR__ . '/config/database.php';
$sql = "SELECT tk.MaTaiKhoan, tk.DangHoatDong, vt.TenVaiTro, nv.MaNhanVien 
        FROM TAIKHOAN tk
        LEFT JOIN NHANVIEN nv ON tk.MaTaiKhoan = nv.MaTaiKhoan
        LEFT JOIN TAIKHOAN_VAITRO tkvt ON tk.MaTaiKhoan = tkvt.MaTaiKhoan
        LEFT JOIN VAITRO vt ON tkvt.MaVaiTro = vt.MaVaiTro
        WHERE vt.TenVaiTro IN ('KY_THUAT_VIEN', 'DUOC_SI')";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($data);
