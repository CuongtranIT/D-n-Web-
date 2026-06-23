<?php
$staffList = json_decode(file_get_contents('http://localhost/QuanLyPhongKham-main/src/api/getNhanVienList.php'), true)['data'];

$selectedRole = 'KY_THUAT_VIEN';
$searchQuery = '';

$filteredStaff = array_filter($staffList, function($member) use ($selectedRole, $searchQuery) {
    if (($member['status'] ?? '') !== 'active') return false;

    if (!empty($selectedRole) && ($member['role_name'] ?? '') !== $selectedRole) {
        return false;
    }

    if (!empty($searchQuery)) {
        $memberName = mb_strtolower($member['name'] ?? '', 'UTF-8');
        $searchLower = mb_strtolower($searchQuery, 'UTF-8');
        if (strpos($memberName, $searchLower) === false) {
            return false;
        }
    }
    return true;
});

print_r(array_values($filteredStaff));
