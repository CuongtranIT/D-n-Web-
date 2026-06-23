<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/database.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Vui lòng đăng nhập']);
    exit;
}

$maTaiKhoan = intval($_SESSION['user_id']);
try {
        $sql = "SELECT p.id, p.package_code, p.price, p.created_at, p.payment_status, g.title, g.description,
                 h.MaHoaDon, h.SoHoaDon, pt.TenPhuongThuc as phuong_thuc
             FROM purchases p
             LEFT JOIN goi_kham g ON p.package_code = g.code
             LEFT JOIN hoadon h ON h.MaPurchase = p.id
             LEFT JOIN thanhtoan tt ON tt.MaHoaDon = h.MaHoaDon
             LEFT JOIN phuongthuctt pt ON pt.MaPhuongThuc = tt.MaPhuongThuc
             WHERE p.MaTaiKhoan = ?
             ORDER BY p.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$maTaiKhoan]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['status' => 'success', 'data' => $rows]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

?>
