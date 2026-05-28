<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    die("Ошибка: У вас нет прав для этого действия.");
}

$target_user_id = intval($_POST['user_id'] ?? 0);
$new_role = $_POST['role'] ?? 'user';
$allowed_roles = ['user', 'admin'];

if ($target_user_id > 0 && in_array($new_role, $allowed_roles)) {
    
    if ($target_user_id === intval($_SESSION['user_id']) && $new_role !== 'admin') {
        $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'");
        $admin_count = $stmt->fetchColumn();
        
        if ($admin_count <= 1) {
            die("Ошибка: Вы единственный администратор. Вы не можете снять с себя эту роль!");
        }
    }

    $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
    if ($stmt->execute([$new_role, $target_user_id])) {
        echo "Роль успешно обновлена!";
    } else {
        echo "Произошла ошибка при обновлении роли.";
    }
}
?>