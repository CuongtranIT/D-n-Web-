<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/database.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Vui lòng đăng nhập']);
    exit;
}

$purchaseId = isset($_GET['purchase_id']) ? intval($_GET['purchase_id']) : 0;
if ($purchaseId <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'purchase_id không hợp lệ']);
    exit;
}

try {
    $sql = "SELECT p.id as purchase_id, p.MaTaiKhoan, p.package_code, p.price AS purchase_price, p.created_at AS purchased_at,
                   g.title, g.description,
                   h.MaHoaDon, h.SoHoaDon, h.TongThanhToan, h.NgayTao AS hoa_don_ngaytao,
                   tt.MaPhuongThuc, pt.TenPhuongThuc
            FROM purchases p
            LEFT JOIN goi_kham g ON p.package_code = g.code
            LEFT JOIN hoadon h ON h.MaPurchase = p.id
            LEFT JOIN thanhtoan tt ON tt.MaHoaDon = h.MaHoaDon
            LEFT JOIN phuongthuctt pt ON pt.MaPhuongThuc = tt.MaPhuongThuc
            WHERE p.id = ? LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$purchaseId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy giao dịch']);
        exit;
    }
    echo json_encode(['status' => 'success', 'data' => $row]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

?>