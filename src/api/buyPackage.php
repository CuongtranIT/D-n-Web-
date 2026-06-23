<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/database.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Vui lòng đăng nhập để mua gói.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$pkg = isset($input['package']) ? trim($input['package']) : '';
$paymentMethodInput = isset($input['payment_method']) ? trim($input['payment_method']) : '';

try {
    // Ensure tables exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS goi_kham (
        id INT AUTO_INCREMENT PRIMARY KEY,
        code VARCHAR(100) NOT NULL UNIQUE,
        title VARCHAR(255) NOT NULL,
        price INT NOT NULL DEFAULT 0,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS purchases (
        id INT AUTO_INCREMENT PRIMARY KEY,
        MaTaiKhoan INT NOT NULL,
        package_code VARCHAR(100) NOT NULL,
        price INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_user (MaTaiKhoan),
        INDEX idx_package (package_code)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

    // Seed known packages if not exist
    $seed = [
        ['code' => 'general', 'title' => 'Khám Tổng quát Toàn diện', 'price' => 3500000, 'description' => 'Đánh giá toàn diện chức năng cơ quan, phát hiện sớm các nguy cơ bệnh lý.'],
        ['code' => 'cardio', 'title' => 'Tầm soát Bệnh lý Tim mạch', 'price' => 2200000, 'description' => 'Kiểm tra chuyên sâu hệ tim mạch, ECG, siêu âm tim.']
    ];
    $insStmt = $pdo->prepare("INSERT IGNORE INTO goi_kham (code, title, price, description) VALUES (:code, :title, :price, :desc)");
    foreach ($seed as $s) {
        $insStmt->execute([':code' => $s['code'], ':title' => $s['title'], ':price' => $s['price'], ':desc' => $s['description']]);
    }

    // validate package
    $stmt = $pdo->prepare("SELECT * FROM goi_kham WHERE code = ? LIMIT 1");
    $stmt->execute([$pkg]);
    $pkgRow = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$pkgRow) {
        echo json_encode(['status' => 'error', 'message' => 'Gói khám không hợp lệ.']);
        exit;
    }

    $maTaiKhoan = intval($_SESSION['user_id']);

    // check existing purchase
    $chk = $pdo->prepare("SELECT id FROM purchases WHERE MaTaiKhoan = ? AND package_code = ? LIMIT 1");
    $chk->execute([$maTaiKhoan, $pkgRow['code']]);
    if ($chk->fetch()) {
        echo json_encode(['status' => 'error', 'message' => 'Bạn đã mua gói này trước đó.']);
        exit;
    }

    // insert purchase
    $ins = $pdo->prepare("INSERT INTO purchases (MaTaiKhoan, package_code, price) VALUES (?, ?, ?)");
    $ins->execute([$maTaiKhoan, $pkgRow['code'], intval($pkgRow['price'])]);
    $purchaseId = $pdo->lastInsertId();

    // Determine payment method id (MaPhuongThuc)
    $maPhuongThuc = null;
    if ($paymentMethodInput !== '') {
        // accept numeric id or textual alias
        if (is_numeric($paymentMethodInput)) $maPhuongThuc = intval($paymentMethodInput);
        else {
            $pm = strtoupper($paymentMethodInput);
            if (in_array($pm, ['TIEN_MAT','CASH','CASH_ON'])) $maPhuongThuc = 1;
            if (in_array($pm, ['CHUYEN_KHOAN','TRANSFER'])) $maPhuongThuc = 2;
            if (in_array($pm, ['QR','QR_CODE'])) $maPhuongThuc = 3;
        }
    }

    // Create a hoadon record for this package purchase and link to purchase
    // Generate SoHoaDon simple: HD + timestamp + random
    $soHoaDon = 'HD' . date('YmdHis') . rand(10,99);
    $tong = intval($pkgRow['price']);
    $stmtHd = $pdo->prepare("INSERT INTO hoadon (SoHoaDon, MaPhieuKham, MaPurchase, TongTienCLS, TongTienThuoc, TongCong, GiamGia, TongThanhToan, TrangThai, NgayTao, NgayThanhToan) VALUES (?, NULL, ?, 0, 0, ?, 0, ?, 'DA_THANH_TOAN', NOW(), NOW())");
    $stmtHd->execute([$soHoaDon, $purchaseId, $tong, $tong]);
    $maHoaDon = $pdo->lastInsertId();

    // Record a payment row in thanhtoan table if exists and maPhuongThuc provided
    try {
        if ($maPhuongThuc) {
            $stmtPay = $pdo->prepare("INSERT INTO thanhtoan (MaHoaDon, MaPhuongThuc, SoTien, NguoiThu, NgayThanhToan, GhiChu) VALUES (?, ?, ?, ?, NOW(), ?)");
            $stmtPay->execute([$maHoaDon, $maPhuongThuc, $tong, $maTaiKhoan, 'Thanh toán mua gói khám']);
            // mark purchase as PAID
            try { $pdo->prepare("UPDATE purchases SET payment_status = 'PAID' WHERE id = ?")->execute([$purchaseId]); } catch(Exception $e){}
        } else {
            // fallback: insert without phuong thuc if table requires it
            $stmtPay = $pdo->prepare("INSERT INTO thanhtoan (MaHoaDon, MaPhuongThuc, SoTien, NguoiThu, NgayThanhToan, GhiChu) VALUES (?, NULL, ?, ?, NOW(), ?)");
            $stmtPay->execute([$maHoaDon, $tong, $maTaiKhoan, 'Thanh toán mua gói khám']);
            try { $pdo->prepare("UPDATE purchases SET payment_status = 'PAID' WHERE id = ?")->execute([$purchaseId]); } catch(Exception $e){}
        }
    } catch (Exception $e) {
        // ignore if table/columns missing
    }

    echo json_encode(['status' => 'success', 'message' => 'Mua gói thành công', 'data' => ['purchase_id' => $purchaseId, 'MaHoaDon' => $maHoaDon, 'SoHoaDon' => $soHoaDon]]);
    exit;

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Lỗi lưu giao dịch: ' . $e->getMessage()]);
    exit;
}

?>
