<?php
require_once 'models/Database.php';

$pdo = Database::getConnection();

// đổi 2 dòng này theo ý bạn
$username = 'admin';
$newPassword = 'Admin@123';

$hash = password_hash($newPassword, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE quan_tri_vien SET mat_khau = ?, trang_thai = 1 WHERE ten_dang_nhap = ?");
$stmt->execute([$hash, $username]);

if ($stmt->rowCount() > 0) {
    echo "Reset thanh cong.<br>";
    echo "Username: " . htmlspecialchars($username) . "<br>";
    echo "Password moi: " . htmlspecialchars($newPassword);
} else {
    echo "Khong tim thay username: " . htmlspecialchars($username);
}