<?php
$_GET['role'] = 'all';
$_GET['status'] = 'all';
ob_start();
require 'src/api/getNhanVienList.php';
$json = ob_get_clean();
$data = json_decode($json, true);

$filtered = array_filter($data['data'], function($u) {
    return in_array($u['role_name'], ['KY_THUAT_VIEN', 'DUOC_SI']);
});
print_r($filtered);
