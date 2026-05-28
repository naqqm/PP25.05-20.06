<?php
session_start();
require_once 'db.php'; 

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? ''; 

    if (empty($login) || empty($password) || empty($password_confirm)) {
        $error = 'Пожалуйста, заполните все поля.';
    } elseif ($password !== $password_confirm) {
        $error = 'Пароли не совпадают.';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен быть не менее 6 символов.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
        $stmt->execute([$login]);
        
        if ($stmt->fetch()) {
            $error = 'Пользователь с таким логином/e-mail уже существует.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Если в БД для поля role указано значение по умолчанию 'user', 
            // запрос можно оставить таким. Иначе используйте: INSERT INTO users (login, password, role) VALUES (?, ?, 'user')
            $stmt = $pdo->prepare("INSERT INTO users (login, password) VALUES (?, ?)");
            if ($stmt->execute([$login, $hashed_password])) {
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['user_login'] = $login;
                $_SESSION['user_role'] = 'user'; // Добавили роль по умолчанию для сессии
                
                header("Location: profile.php");
                exit;
            } else {
                $error = 'Произошла ошибка при регистрации. Попробуйте позже.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Цитрус — регистрация в личном кабинете</title>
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
                <a href="login.php" class="btn btn-header">Авторизация</a>
            </div>
        </div>
    </header>

    <main class="login-section">
        <div class="hero-pattern"></div>
        <div class="login-container">
            <div class="login-card">
                <h1 class="login-title">Регистрация</h1>

                <?php if (!empty($error)): ?>
                <div class="flash-error" style="color: red; margin-bottom: 15px; text-align: center;">
                    <?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>

                <form method="post" action="register.php" novalidate class="register-form">
                    <div class="form-group">
                        <label class="form-label">Логин или e-mail</label>
                        <input type="text" name="login" class="form-input" placeholder="example@mail.ru" value="<?= htmlspecialchars($_POST['login'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Пароль</label>
                        <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Повторите пароль</label>
                        <input type="password" name="password_confirm" class="form-input" placeholder="••••••••" required>
                    </div>

                    <center>
                        <p class="policy-text">
                            При нажатии кнопки "Зарегистрироваться" вы автоматически соглашаетесь с
                            <a href="documents/политика.docx" download class="policy-link">политикой
                                конфиденциальности</a>
                        </p>
                    </center>

                    <button class="btn btn-submit-login" type="submit">Зарегистрироваться</button>
                </form>

                <p class="register-redirect">
                    <a href="login.php">Уже есть аккаунт? Войти</a>
                </p>
            </div>
        </div>
    </main>
</body>
</html>