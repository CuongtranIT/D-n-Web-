 <?php
$host = "localhost";
$dbname = "quanlyphongkham";
$user = "root";
$pass = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // Nếu database cũ chưa có các cột xác thực/OTP, tự động thêm cột này.
    $checkTable = $pdo->query("SHOW TABLES LIKE 'taikhoan'")->fetch();
    if ($checkTable) {
        $checkColumn = $pdo->query("SHOW COLUMNS FROM taikhoan LIKE 'is_verified'")->fetch();
        if (!$checkColumn) {
            $pdo->exec("ALTER TABLE taikhoan ADD COLUMN is_verified TINYINT(1) NOT NULL DEFAULT 0 AFTER LanDangNhapCuoi");
        }

        $checkOtpCode = $pdo->query("SHOW COLUMNS FROM taikhoan LIKE 'otp_code'")->fetch();
        if (!$checkOtpCode) {
            $pdo->exec("ALTER TABLE taikhoan ADD COLUMN otp_code VARCHAR(6) DEFAULT NULL AFTER is_verified");
        }

        $checkOtpExpires = $pdo->query("SHOW COLUMNS FROM taikhoan LIKE 'otp_expires_at'")->fetch();
        if (!$checkOtpExpires) {
            $pdo->exec("ALTER TABLE taikhoan ADD COLUMN otp_expires_at DATETIME DEFAULT NULL AFTER otp_code");
        }
    }

    // Fix schema nếu cột lịch hẹn / phiếu khám vẫn bắt NOT NULL khi chưa phân công chuyên khoa / bác sĩ
    $schemaUpdates = [
        ['table' => 'lichhen', 'column' => 'MaChuyenKhoa', 'definition' => 'SMALLINT(6) DEFAULT NULL'],
        ['table' => 'lichhen', 'column' => 'MaBacSi', 'definition' => 'INT(11) DEFAULT NULL'],
        ['table' => 'lichhen', 'column' => 'GioHen', 'definition' => 'TIME DEFAULT NULL'],
        ['table' => 'phieukham', 'column' => 'MaChuyenKhoa', 'definition' => 'SMALLINT(6) DEFAULT NULL'],
        ['table' => 'phieukham', 'column' => 'MaBacSi', 'definition' => 'INT(11) DEFAULT NULL'],
        ['table' => 'phieukham', 'column' => 'NgayKham', 'definition' => 'DATE DEFAULT NULL'],
        ['table' => 'phieukham', 'column' => 'GioKham', 'definition' => 'TIME DEFAULT NULL'],
        ['table' => 'phieukham', 'column' => 'GioTiepNhan', 'definition' => 'TIME DEFAULT NULL'],
        ['table' => 'phieukham', 'column' => 'STT', 'definition' => 'INT(11) DEFAULT NULL'],
        // Thêm cột lưu mã gói khám nếu chưa có
        ['table' => 'phieukham', 'column' => 'MaGoiKham', 'definition' => "VARCHAR(100) DEFAULT NULL"],
    ];

    foreach ($schemaUpdates as $update) {
        $row = $pdo->query("SHOW COLUMNS FROM {$update['table']} LIKE '{$update['column']}'")->fetch();
        if ($row) {
            if (strtoupper($row['Null']) === 'NO') {
                $pdo->exec("ALTER TABLE {$update['table']} MODIFY {$update['column']} {$update['definition']}");
            }
        } else {
            $pdo->exec("ALTER TABLE {$update['table']} ADD COLUMN {$update['column']} {$update['definition']}");
        }
    }

    // Ensure hoadon.MaPurchase exists to link purchases -> hoadon
    $checkHoDon = $pdo->query("SHOW TABLES LIKE 'hoadon'")->fetch();
    if ($checkHoDon) {
        $col = $pdo->query("SHOW COLUMNS FROM hoadon LIKE 'MaPurchase'")->fetch();
        if (!$col) {
            $pdo->exec("ALTER TABLE hoadon ADD COLUMN MaPurchase INT DEFAULT NULL AFTER MaPhieuKham");
        }
    }

    // Ensure purchases.payment_status exists
    $checkPurchases = $pdo->query("SHOW TABLES LIKE 'purchases'")->fetch();
    if ($checkPurchases) {
        $col2 = $pdo->query("SHOW COLUMNS FROM purchases LIKE 'payment_status'")->fetch();
        if (!$col2) {
            $pdo->exec("ALTER TABLE purchases ADD COLUMN payment_status VARCHAR(30) DEFAULT 'PENDING' AFTER price");
        }
    }

} catch(PDOException $e){
    die("Lỗi kết nối: " . $e->getMessage());
}
?>