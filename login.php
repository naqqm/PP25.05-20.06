<?php
session_start();
require_once 'db.php'; 

// Проверяем статус авторизации
$isLoggedIn = isset($_SESSION['user_id']);

if ($isLoggedIn) {
    // Единый редирект: админа — в админку, юзера — в профиль
    if ($_SESSION['user_role'] === 'admin') {
        header("Location: admin_panel.php");
    } else {
        header("Location: profile.php");
    }
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($login) || empty($password)) {
        $error = 'Пожалуйста, введите логин и пароль.';
    } else {
        $stmt = $pdo->prepare("SELECT id, login, password, role FROM users WHERE login = ?");
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Пишем данные в сессию
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_login'] = $user['login'];
            $_SESSION['user_role'] = $user['role']; 
            
            // Направление после успешного ввода (исправлено на admin_panel.php)
            if ($user['role'] === 'admin') {
                header("Location: admin_panel.php"); 
            } else {
                header("Location: profile.php");
            }
            exit;
        } else {
            $error = 'Неверный логин или пароль.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Цитрус — Вход в личный кабинет</title>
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
                <?php if ($isLoggedIn): ?>
                    <a href="profile.php" class="btn btn-header">Личный кабинет</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-header">Авторизация</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="login-section">
        <div class="hero-pattern"></div>
        <div class="login-container">
            <div class="login-card">
                <h1 class="login-title">Вход в систему</h1>
                
                <?php if (!empty($error)): ?>
                    <div class="flash-error" style="color: #dc3545; margin-bottom: 15px; text-align: center; font-weight: 500;">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                
                <form method="post" action="login.php" novalidate class="login-form">
                    <div class="form-group">
                        <label class="form-label">Логин или e-mail</label>
                        <input type="text" name="login" class="form-input" placeholder="example@mail.ru" value="<?= htmlspecialchars($_POST['login'] ?? '') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Пароль</label>
                        <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                    </div>
                    
                    <center>
                        <p class="policy-text">
                            При нажатии кнопки "Войти" вы автоматически соглашаетесь с 
                            <a href="documents/политика.docx" download class="policy-link">политикой конфиденциальности</a>
                        </p>
                    </center>
                    
                    <button class="btn btn-submit-login" type="submit">Войти</button>
                </form>

                <p class="register-redirect">
                    <a href="register.php" style="color: #2563eb; text-decoration: none;">Нет аккаунта? Зарегистрироваться</a>
                </p>
            </div>
        </div>
    </main>
</body>
</html>