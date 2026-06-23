<?php
require_once __DIR__ . '/config/database.php';
$sql = "SELECT 
            tk.MaTaiKhoan AS id,
            tk.DangHoatDong AS is_active,
            vt.TenVaiTro AS role_name
        FROM TAIKHOAN tk
        INNER JOIN NHANVIEN nv ON tk.MaTaiKhoan = nv.MaTaiKhoan
        LEFT JOIN TAIKHOAN_VAITRO tkvt ON tk.MaTaiKhoan = tkvt.MaTaiKhoan
        LEFT JOIN VAITRO vt ON tkvt.MaVaiTro = vt.MaVaiTro
        WHERE (vt.TenVaiTro != 'BENH_NHAN' OR vt.TenVaiTro IS NULL)";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$raw_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$users = [];
foreach ($raw_data as $row) {
    $user_status = ($row['is_active'] == 1) ? 'active' : 'inactive';
    $users[] = [
        'id' => $row['id'],
        'role_name' => $row['role_name'],
        'status' => $user_status
    ];
}

$selectedRole = 'KY_THUAT_VIEN';
$filtered = array_filter($users, function($member) use ($selectedRole) {
    if (($member['status'] ?? '') !== 'active') return false;
    if (!empty($selectedRole) && ($member['role_name'] ?? '') !== $selectedRole) {
        return false;
    }
    return true;
});
print_r(array_values($filtered));
