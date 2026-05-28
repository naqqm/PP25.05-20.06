<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'] ?? 'user';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_id'])) {
    $cancel_id = intval($_POST['cancel_id']);
    try {
        $u_stmt = $pdo->prepare("UPDATE contact_requests SET status = 'closed' WHERE id = ? AND user_id = ? AND status = 'new'");
        $u_stmt->execute([$cancel_id, $user_id]);
        
        header("Location: profile.php?success=cancelled");
        exit;
    } catch (\PDOException $e) {
        die("Ошибка при изменении статуса: " . $e->getMessage());
    }
}

try {
    $stmt = $pdo->prepare("SELECT id, username, email, phone, message, status, created_at FROM contact_requests WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $requests = $stmt->fetchAll();
} catch (\PDOException $e) {
    die("Ошибка при загрузке заявок: " . $e->getMessage());
}

function getStatusBadge($status) {
    switch ($status) {
        case 'new':
            return '<span class="status-badge badge-new" title="Заявка принята и ожидает распределения менеджером">Новая</span>';
        case 'in_progress':
            return '<span class="status-badge badge-progress" title="Специалист уже разбирается в вашей ситуации">В работе</span>';
        case 'email_sent':
            return '<span class="status-badge badge-email" title="Мы отправили ответ на ваш Email. Проверьте почту и папку Спам">Проверьте почту ✉️</span>';
        case 'awaiting_call':
            return '<span class="status-badge badge-call" title="Менеджер запланировал звонок или пытается до вас дозвониться">Ожидает созвона 📞</span>';
        case 'closed':
            return '<span class="status-badge badge-closed" title="Заявка успешно отработана или закрыта вами">Обработана</span>';
        default:
            return '<span class="status-badge">' . htmlspecialchars($status) . '</span>';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Цитрус — Личный кабинет</title>
    <link rel="stylesheet" href="style/profile.css">
    <link rel="stylesheet" href="style/login.css">
</head>
<body>

    <header class="header">
        <div class="container header-inner">
            <a href="index.php" class="logo-link">
                <img src="img/logo2.png" alt="Цитрус Кадровый Аутсорсинг" class="logo">
            </a>
            <nav class="nav-menu">
                <a href="index.php#kdp" class="nav-link">Аутсорсинг КДП</a>
                <a href="index.php#voen-uchet" class="nav-link">Воинский учет</a>
                <a href="index.php#audit-git" class="nav-link">Аудит и Риски</a>
            </nav>
            <div class="header-cta">
                <a href="logout.php" class="btn-logout">Выйти</a>
            </div>
        </div>
    </header>

    <main class="profile-container">
        
        <div class="user-info-card">
            <h2>Личный кабинет</h2>
            <p>Добро пожаловать, <strong><?= htmlspecialchars($_SESSION['user_login']) ?></strong>!</p>
            <p>Ваш статус в системе: <strong><?= $user_role === 'admin' ? 'Администратор' : 'Пользователь' ?></strong></p>
            
            <?php if ($user_role === 'admin'): ?>
                <a href="admin.php" class="btn-admin">Панель администратора</a>
            <?php endif; ?>
        </div>

        <div class="requests-section">
            <h2 style="color: #fff;">История ваших заявок</h2>

            <?php if (empty($requests)): ?>
                <div class="no-requests">
                    <p>Вы еще не оставляли заявок на обратную связь.</p>
                    <p style="margin-top: 10px; font-size: 14px;"><a href="index.php#contact" style="color: #ff9900;">Оставить первую заявку</a></p>
                </div>
            <?php else: ?>
                <table class="requests-table">
                    <thead>
                        <tr>
                            <th style="width: 15%;">Дата</th>
                            <th style="width: 25%;">Данные для связи</th>
                            <th style="width: 35%;">Сообщение</th>
                            <th style="width: 15%;">Статус</th>
                            <th style="width: 10%;">Действие</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $request): ?>
                            <tr>
                                <td><?= date('d.m.Y H:i', strtotime($request['created_at'])) ?></td>
                                
                                <td>
                                    <strong><?= htmlspecialchars($request['username']) ?></strong>
                                    <div class="contact-details">
                                        <?= htmlspecialchars($request['phone']) ?><br>
                                        <?= htmlspecialchars($request['email']) ?>
                                    </div>
                                </td>
                                
                                <td><?= nl2br(htmlspecialchars($request['message'])) ?></td>
                                <td><?= getStatusBadge($request['status']) ?></td>
                                
                                <td>
                                    <?php if ($request['status'] === 'new'): ?>
                                        <form method="POST" style="margin:0;" onsubmit="return confirm('Вы уверены, что хотите отозвать эту заявку?');">
                                            <input type="hidden" name="cancel_id" value="<?= $request['id'] ?>">
                                            <button type="submit" class="btn-cancel">Отменить</button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: #ccc; font-size: 12px;">Недоступно</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

    </main>

</body>
</html>