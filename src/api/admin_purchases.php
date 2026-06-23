<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/database.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// simple admin check
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['status' => 'error', 'message' => 'Không có quyền truy cập.']);
    exit;
}

try {
        $sql = "SELECT p.id, p.MaTaiKhoan, p.package_code, p.price, p.payment_status, p.created_at, g.title, g.description, u.HoTen as user_name,
                 h.MaHoaDon, h.SoHoaDon, pt.TenPhuongThuc as phuong_thuc
             FROM purchases p
             LEFT JOIN goi_kham g ON p.package_code = g.code
             LEFT JOIN hoadon h ON h.MaPurchase = p.id
             LEFT JOIN thanhtoan tt ON tt.MaHoaDon = h.MaHoaDon
             LEFT JOIN phuongthuctt pt ON pt.MaPhuongThuc = tt.MaPhuongThuc
             LEFT JOIN taikhoan t ON t.MaTaiKhoan = p.MaTaiKhoan
             LEFT JOIN benhnhan u ON u.MaTaiKhoan = t.MaTaiKhoan
             ORDER BY p.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['status' => 'success', 'data' => $rows]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

?>
