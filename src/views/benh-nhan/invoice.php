<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../../config/database.php';

$purchaseId = isset($_GET['purchase_id']) ? intval($_GET['purchase_id']) : 0;
if ($purchaseId <= 0) { echo '<div style="padding:24px;color:#dc2626;">Purchase id không hợp lệ.</div>'; exit; }

// Allow admin or the owner of purchase
$isAdmin = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
$userId = $_SESSION['user_id'] ?? 0;

try {
    $stmt = $pdo->prepare("SELECT p.id as purchase_id, p.MaTaiKhoan, p.package_code, p.price AS purchase_price, p.payment_status, p.created_at as purchased_at,
        g.title, g.description,
        h.MaHoaDon, h.SoHoaDon, h.TongThanhToan, h.NgayTao AS hoa_don_ngaytao,
        tt.MaPhuongThuc, pt.TenPhuongThuc,
        bn.HoTen as benhnhan_name, bn.MaBenhNhan
        FROM purchases p
        LEFT JOIN goi_kham g ON p.package_code = g.code
        LEFT JOIN hoadon h ON h.MaPurchase = p.id
        LEFT JOIN thanhtoan tt ON tt.MaHoaDon = h.MaHoaDon
        LEFT JOIN phuongthuctt pt ON pt.MaPhuongThuc = tt.MaPhuongThuc
        LEFT JOIN taikhoan t ON t.MaTaiKhoan = p.MaTaiKhoan
        LEFT JOIN benhnhan bn ON bn.MaTaiKhoan = t.MaTaiKhoan
        WHERE p.id = ? LIMIT 1");
    $stmt->execute([$purchaseId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) { echo '<div style="padding:24px;color:#dc2626;">Giao dịch không tồn tại.</div>'; exit; }
    if (!$isAdmin && intval($row['MaTaiKhoan']) !== intval($userId)) { echo '<div style="padding:24px;color:#dc2626;">Bạn không có quyền xem hóa đơn này.</div>'; exit; }
} catch (Exception $e) { echo '<div style="padding:24px;color:#dc2626;">Lỗi: '.htmlspecialchars($e->getMessage()).'</div>'; exit; }

?><!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hóa đơn - <?= htmlspecialchars($row['SoHoaDon'] ?? ''); ?></title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;color:#0f172a;padding:20px}
        .inv{max-width:760px;margin:0 auto;border:1px solid #e6eef6;padding:18px;border-radius:8px}
        .inv-header{display:flex;justify-content:space-between;align-items:center}
        .inv-items{margin-top:12px;border-top:1px solid #eef2ff;padding-top:8px}
        .row{display:flex;justify-content:space-between;padding:8px 0}
        .muted{color:#475569}
        .total{font-size:18px;font-weight:700;color:#0369a1}
        @media print { .no-print{display:none} }
    </style>
</head>
<body>
<div class="inv">
    <div class="inv-header">
        <div>
            <h2 style="margin:0">Phòng khám - Hóa đơn mua gói</h2>
            <div class="muted">Số hóa đơn: <strong><?= htmlspecialchars($row['SoHoaDon'] ?? '') ?></strong></div>
        </div>
        <div style="text-align:right">
            <div class="muted">Ngày: <?= htmlspecialchars($row['hoa_don_ngaytao'] ?? $row['purchased_at']) ?></div>
            <div class="muted">Mã GD: #<?= htmlspecialchars($row['purchase_id']) ?></div>
        </div>
    </div>

    <div style="margin-top:12px">
        <div class="muted">Khách hàng: <strong><?= htmlspecialchars($row['benhnhan_name'] ?? ($_SESSION['user_name'] ?? '')) ?></strong></div>
        <div class="muted">Gói: <strong><?= htmlspecialchars($row['title'] ?? $row['package_code']) ?></strong></div>
        <div class="muted">Trạng thái thanh toán: <strong><?= htmlspecialchars($row['payment_status'] ?? '') ?></strong></div>
        <div class="muted">Phương thức: <strong><?= htmlspecialchars($row['TenPhuongThuc'] ?? 'Chưa xác định') ?></strong></div>
    </div>

    <div class="inv-items">
        <div class="row"><div>Gói khám</div><div>Thành tiền</div></div>
        <div class="row"><div><?= htmlspecialchars($row['title'] ?? $row['package_code']) ?></div><div class="total"><?= number_format($row['purchase_price'] ?? $row['TongThanhToan'] ?? 0) ?> VNĐ</div></div>
    </div>

    <div style="margin-top:18px;display:flex;justify-content:flex-end;gap:8px">
        <button class="no-print" onclick="window.print()">In hóa đơn</button>
        <a class="no-print" href="index.php?page=dat-lich">Đóng</a>
    </div>
</div>
</body>
</html>
