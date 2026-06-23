<?php
require_once __DIR__ . '/config/database.php';

try {
    // Check if STT exists in PHIEUKHAM
    $hasSTT = false;
    try {
        $pdo->query("SELECT STT FROM PHIEUKHAM LIMIT 1");
        $hasSTT = true;
    } catch (PDOException $e) {
        $hasSTT = false;
    }

    if (!$hasSTT) {
        $pdo->exec("ALTER TABLE `phieukham` ADD COLUMN `STT` int(11) DEFAULT NULL AFTER `MaPhieuKham`");
        echo "Successfully added STT column to PHIEUKHAM table.\n";
    } else {
        echo "STT column already exists in PHIEUKHAM.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
