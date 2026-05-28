<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Цитрус — Автоматизация 1С, Налоги, Кадры</title>
    <link rel="stylesheet" href="style/style.css">
    <style>
        .form-group {
            margin-bottom: 1.2rem;
            position: relative;
        }
        .error-message {
            color: #dc3545;
            font-size: 12px;
            margin-top: 4px;
            display: none;
        }
        .form-input.invalid {
            border-color: #dc3545 !important;
            background-color: #fff8f8;
        }
        .form-box textarea.form-input {
            min-height: 100px;
            resize: vertical;
            font-family: inherit;
        }
    </style>
</head>
<body>

    <header class="header">
        <div class="container header-inner">
            <a href="index.php">
                <img src="img/logo2.png" alt="Цитрус" class="logo">
            </a>
            <nav class="nav-menu">
                <a href="#1c" class="nav-link">1С:Франчайзи</a>
                <a href="#tax" class="nav-link">Налоговая консультация</a>
                <a href="HR.php" class="nav-link">Кадровый учет</a>
            </nav>
            <div class="header-cta">
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="profile.php" class="btn btn-header">Личный кабинет</a>
    <?php else: ?>
        <a href="login.php" class="btn btn-header">Авторизация</a>
    <?php endif; ?>
</div>
        </div>
    </header>

    <section class="hero">
        <div class="hero-pattern"></div>
        <div class="container hero-content">
            <span class="hero-badge">Официальный партнер Фирмы «1С»</span>
            <h1 class="hero-title">Консалтинг, автоматизация <span>1С</span> и кадры в единой экосистеме</h1>
            <p class="hero-subtitle">Закрываем главные потребности бизнеса: от корректного учета и настройки ПО до подбора сильной команды.</p>
            <a href="#contact" class="btn btn-hero">Связаться со специалистом</a>
        </div>
    </section>

    <section id="1c" class="section bg-white">
        <div class="container">
            <center>
                <span class="section-tag tag-red">01. Автоматизация</span>
                <h2 class="section-title">Внедрение и доработка 1С</h2>
            </center>
            
            <div class="grid-3">
                <div class="card-1c">
                    <div class="card-icon">1С</div>
                    <h3 class="card-title">Сопровождение (ИТС)</h3>
                    <p class="card-desc">Обновление конфигураций, отчетности, исправление ошибок и поддержка пользователей 24/7.</p>
                </div>
                <div class="card-1c">
                    <div class="card-icon">PRO</div>
                    <h3 class="card-title">Крупные внедрения</h3>
                    <p class="card-desc">Перенос данных из зарубежных ERP, проектирование архитектуры под требования корпораций.</p>
                </div>
                <div class="card-1c">
                    <div class="card-icon">CRM</div>
                    <h3 class="card-title">Интеграции</h3>
                    <p class="card-desc">Свяжем 1С с вашим сайтом, маркетплейсами, CRM-системами и клиент-банками.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="tax" class="section bg-dark">
        <div class="container grid-2">
            <div>
                <span class="section-tag tag-yellow">02. Безопасность</span>
                <h2 class="section-title" style="margin-bottom: 1.5rem;">Налоговый консалтинг и аудит</h2>
                <p class="tax-text">Защищаем бизнес от налоговых рисков. Проверяем корректность ведения учета перед сдачей отчетности в ФНС и находим законные способы оптимизации.</p>
                <div class="tax-quote">«Качественный код в 1С бесполезен, если сама методология налогового учета нарушает законодательство. Мы объединяем эти сферы».</div>
            </div>
            
            <div class="task-box">
                <h3 class="task-box-title">Решаемые задачи:</h3>
                <ul class="task-list">
                    <li class="task-item"><span class="bullet-red"></span> Подготовка к камеральным и выездным проверкам</li>
                    <li class="task-item"><span class="bullet-red"></span> Экспресс-аудит текущей базы 1С на налоговые риски</li>
                    <li class="task-item"><span class="bullet-red"></span> Разработка учетной политики организации</li>
                </ul>
            </div>
        </div>
    </section>

    <section id="hr" class="section bg-white">
        <div class="container">
            <div class="text-center" style="margin-bottom: 4rem;">
                <span class="section-tag tag-blue">03. Команда</span>
                <h2 class="section-title" style="margin-bottom: 0; margin-top: 0.5rem;">Подбор экспертов в области финансов и IT</h2>
            </div>
            
            <div class="grid-2">
                <div class="card-hr">
                    <div class="hr-check">✓</div>
                    <div>
                        <h3 class="hr-title">Финансовые кадры</h3>
                        <p class="hr-desc">Подбираем главных бухгалтеров, финансовых директоров и аналитиков со знанием специфики 1С:ERP.</p>
                    </div>
                </div>
                <div class="card-hr">
                    <div class="hr-check">✓</div>
                    <div>
                        <h3 class="hr-title">IT-специалисты</h3>
                        <p class="hr-desc">Поиск и хантинг штатных разработчиков 1С, системных аналитиков и администраторов баз данных.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="section">
        <div class="contact">
            <h2 class="section-title" style="margin-bottom: 1.5rem;">Связаться с нами</h2>
            
            <form class="form-box" id="contactForm" action="handler.php?source=login_page_footer" method="POST" novalidate>
                
                <div class="form-group">
                    <label class="form-label">Ваше имя</label>
                    <input type="text" name="username" id="username" class="form-input" minlength="2" required>
                    <div class="error-message">Имя должно содержать не менее 2 символов.</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Телефон для связи</label>
                    <input type="tel" name="phone" id="phone" class="form-input" placeholder="+7 (___) ___-__-__" required>
                    <div class="error-message">Пожалуйста, введите корректный номер телефона.</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Электронная почта (E-mail)</label>
                    <input type="email" name="email" id="email" class="form-input" placeholder="example@mail.ru" required>
                    <div class="error-message">Введите корректный адрес электронной почты.</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Ваш вопрос или описание задачи</label>
                    <textarea name="message" id="message" class="form-input" placeholder="Опишите кратко вашу задачу..." required></textarea>
                    <div class="error-message">Пожалуйста, напишите текст вашего обращения.</div>
                </div>

                <button type="submit" class="btn btn-submit">Получить консультацию</button>
            </form>
        </div>
    </section>

    <footer class="footer">
        <div class="container footer-inner">
            <center>
                <div>
                    <a href="index.php">
                        <img src="img/logo.webp" alt="Цитрус" class="logo">
                    </a>
                    <p class="footer-desc">Официальный партнер Фирмы «1С». Экспертный аудит и автоматизация.</p>
                    <div class="copyright">© 2026 ООО «Цитрус». Все права защищены.</div>
                    <div class="contact-phone">+7 (495) 000-00-00</div>
                    <a href="mailto:info@citrus-audit.ru" class="contact-email">info@citrus-audit.ru</a>
                </div>
            </center>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('contactForm');
            const phoneInput = document.getElementById('phone');

            phoneInput.addEventListener('input', function (e) {
                let matrix = "+7 (___) ___-__-__",
                    i = 0,
                    def = matrix.replace(/\D/g, ""),
                    val = this.value.replace(/\D/g, "");
                
                if (def.length >= val.length) val = def;
                
                this.value = matrix.replace(/./g, function (a) {
                    return /[_\d]/.test(a) && i < val.length ? val.charAt(i++) : i >= val.length ? "" : a;
                });
            });

            form.addEventListener('submit', function (e) {
                let isValid = true;
                document.querySelectorAll('.form-input').forEach(input => {
                    input.classList.remove('invalid');
                    const errDiv = input.parentElement.querySelector('.error-message');
                    if (errDiv) errDiv.style.display = 'none';
                });
                const username = document.getElementById('username');
                if (username.value.trim().length < 2) {
                    showError(username);
                    isValid = false;
                }
                if (phoneInput.value.length < 18) {
                    showError(phoneInput);
                    isValid = false;
                }
                const email = document.getElementById('email');
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email.value.trim())) {
                    showError(email);
                    isValid = false;
                }
                const message = document.getElementById('message');
                if (message.value.trim() === '') {
                    showError(message);
                    isValid = false;
                }
                if (!isValid) {
                    e.preventDefault();
                }
            });
            function showError(inputElement) {
                inputElement.classList.add('invalid');
                const errorDiv = inputElement.parentElement.querySelector('.error-message');
                if (errorDiv) {
                    errorDiv.style.display = 'block';
                }
            }
        });
    </script>

</body>
</html>