<?php
// ========== login.php ==========
require_once 'inc/db.php';
require_once 'inc/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// لو مسجل دخول بالفعل يروح للداشبورد
if (isset($_SESSION['user_id'])) {
    header('Location: admin/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'الرجاء إدخال اسم المستخدم وكلمة المرور';
    } else {
        if (loginUser($username, $password)) {
            header('Location: admin/index.php');
            exit;
        } else {
            $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
        }
    }
}

$lang = getCurrentLanguage();
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $lang == 'ar' ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title><?= __('Admin Login') ?> | IEGCO</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        /* ====== Reset & Base ====== */
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        html, body {
            min-height: 100vh;
            height: 100%;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            position: relative;
            overflow: hidden;
        }
        /* ====== خلفية متحركة ====== */
        body::before {
            content: '';
            position: absolute;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: radial-gradient(ellipse at 30% 50%, rgba(227,30,36,0.08) 0%, transparent 60%),
                        radial-gradient(ellipse at 70% 50%, rgba(227,30,36,0.05) 0%, transparent 50%);
            animation: bgMove 20s ease-in-out infinite alternate;
            z-index: 0;
        }
        @keyframes bgMove {
            0% { transform: translate(0,0) rotate(0deg); }
            100% { transform: translate(2%,2%) rotate(3deg); }
        }
        /* ====== جسيمات متحركة ====== */
        .particles {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 0; overflow: hidden; pointer-events: none;
        }
        .particle {
            position: absolute; width: 4px; height: 4px; background: rgba(227,30,36,0.3); border-radius: 50%;
            animation: float 15s infinite linear;
        }
        .particle:nth-child(1) { top: 10%; left: 10%; animation-duration: 18s; }
        .particle:nth-child(2) { top: 20%; left: 80%; animation-duration: 22s; animation-delay: 2s; width: 6px; height: 6px; }
        .particle:nth-child(3) { top: 60%; left: 5%; animation-duration: 20s; animation-delay: 4s; }
        .particle:nth-child(4) { top: 70%; left: 90%; animation-duration: 25s; animation-delay: 1s; width: 8px; height: 8px; }
        .particle:nth-child(5) { top: 40%; left: 50%; animation-duration: 16s; animation-delay: 3s; }
        .particle:nth-child(6) { top: 85%; left: 30%; animation-duration: 19s; animation-delay: 5s; width: 5px; height: 5px; }
        .particle:nth-child(7) { top: 15%; left: 50%; animation-duration: 21s; animation-delay: 6s; }
        .particle:nth-child(8) { top: 50%; left: 70%; animation-duration: 17s; animation-delay: 2s; width: 7px; height: 7px; }
        @keyframes float {
            0% { transform: translateY(0) translateX(0) scale(1); opacity: 0.3; }
            25% { transform: translateY(-30px) translateX(20px) scale(1.2); opacity: 0.6; }
            50% { transform: translateY(-60px) translateX(-10px) scale(1); opacity: 0.3; }
            75% { transform: translateY(-30px) translateX(30px) scale(0.8); opacity: 0.6; }
            100% { transform: translateY(0) translateX(0) scale(1); opacity: 0.3; }
        }
        /* ====== الحاوية الرئيسية ====== */
        .login-container {
            position: relative; z-index: 1; 
            width: 100%; 
            max-width: 420px;
            background: rgba(255,255,255,0.03); 
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px; 
            padding: clamp(28px, 5vw, 48px) clamp(20px, 4vw, 40px) clamp(24px, 4vw, 40px);
            border: 1px solid rgba(255,255,255,0.06);
            box-shadow: 0 30px 80px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.02) inset;
        }
        /* ====== الشعار ====== */
        .login-logo { 
            text-align: center; 
            margin-bottom: clamp(20px, 4vw, 36px); 
        }
        .login-logo .logo-wrapper { 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            gap: clamp(10px, 2vw, 16px); 
            margin-bottom: 10px; 
            flex-wrap: wrap;
        }
        .login-logo .logo-icon {
            width: clamp(50px, 10vw, 64px); 
            height: clamp(50px, 10vw, 64px);
            background: linear-gradient(135deg, #E31E24 0%, #b3181d 100%);
            border-radius: 16px; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            font-size: clamp(22px, 5vw, 28px); 
            font-weight: 800; 
            color: #fff;
            box-shadow: 0 8px 32px rgba(227,30,36,0.3); 
            flex-shrink: 0;
        }
        .login-logo .logo-text { 
            text-align: left; 
        }
        .login-logo .logo-text h1 { 
            font-size: clamp(22px, 5vw, 28px); 
            font-weight: 800; 
            color: #fff; 
            letter-spacing: -0.5px; 
            line-height: 1.1; 
        }
        .login-logo .logo-text h1 span { color: #E31E24; }
        .login-logo .logo-text .subtitle { 
            color: rgba(255,255,255,0.35); 
            font-size: clamp(11px, 2vw, 13px); 
            font-weight: 400; 
            letter-spacing: 0.5px; 
            text-transform: uppercase; 
        }
        .login-logo .logo-text .subtitle i { color: #E31E24; margin: 0 4px; }
        /* ====== الفورم ====== */
        .login-form { margin-top: 8px; }
        .form-group { 
            margin-bottom: clamp(14px, 2.5vw, 20px); 
            position: relative; 
        }
        .form-group label { 
            display: block; 
            color: rgba(255,255,255,0.6); 
            font-size: clamp(12px, 1.8vw, 13px); 
            font-weight: 500; 
            margin-bottom: 5px; 
            letter-spacing: 0.3px; 
        }
        .form-group .input-wrapper {
            position: relative; 
            display: flex; 
            align-items: center;
            background: rgba(255,255,255,0.04); 
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px; 
            transition: all 0.3s ease;
        }
        .form-group .input-wrapper:focus-within {
            border-color: #E31E24; 
            box-shadow: 0 0 0 4px rgba(227,30,36,0.1);
            background: rgba(255,255,255,0.06);
        }
        .form-group .input-wrapper .input-icon { 
            padding: 0 clamp(10px, 1.5vw, 14px) 0 clamp(12px, 2vw, 16px); 
            color: rgba(255,255,255,0.25); 
            font-size: clamp(14px, 2vw, 16px); 
            flex-shrink: 0; 
        }
        .form-group .input-wrapper input {
            width: 100%; 
            padding: clamp(10px, 2vw, 14px) clamp(12px, 2vw, 16px) clamp(10px, 2vw, 14px) 0; 
            background: transparent; 
            border: none; 
            outline: none;
            color: #fff; 
            font-size: clamp(14px, 2vw, 15px); 
            font-weight: 400; 
            font-family: inherit;
            min-height: clamp(44px, 7vw, 52px);
        }
        .form-group .input-wrapper input::placeholder { color: rgba(255,255,255,0.2); }
        .form-group .input-wrapper .toggle-password {
            padding: 0 clamp(12px, 2vw, 16px) 0 clamp(10px, 1.5vw, 14px); 
            color: rgba(255,255,255,0.25); 
            cursor: pointer; 
            font-size: clamp(14px, 2vw, 16px);
            transition: color 0.3s ease; 
            flex-shrink: 0;
        }
        .form-group .input-wrapper .toggle-password:hover { color: rgba(255,255,255,0.5); }
        /* ====== خيارات الفورم ====== */
        .form-options { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: clamp(16px, 3vw, 24px); 
            flex-wrap: wrap; 
            gap: 8px;
        }
        .form-options .remember { 
            display: flex; 
            align-items: center; 
            gap: 8px; 
            color: rgba(255,255,255,0.4); 
            font-size: clamp(12px, 1.8vw, 13px); 
            cursor: pointer; 
        }
        .form-options .remember input[type="checkbox"] {
            appearance: none; 
            width: clamp(16px, 3vw, 18px); 
            height: clamp(16px, 3vw, 18px); 
            border: 2px solid rgba(255,255,255,0.15);
            border-radius: 5px; 
            background: transparent; 
            cursor: pointer; 
            position: relative;
            transition: all 0.3s ease; 
            flex-shrink: 0;
        }
        .form-options .remember input[type="checkbox"]:checked { background: #E31E24; border-color: #E31E24; }
        .form-options .remember input[type="checkbox"]:checked::after {
            content: '✓'; 
            position: absolute; 
            top: 50%; 
            left: 50%; 
            transform: translate(-50%,-50%);
            color: #fff; 
            font-size: clamp(10px, 1.5vw, 12px); 
            font-weight: 700;
        }
        .form-options a { 
            color: rgba(255,255,255,0.3); 
            font-size: clamp(12px, 1.8vw, 13px); 
            text-decoration: none; 
            transition: color 0.3s ease; 
        }
        .form-options a:hover { color: rgba(255,255,255,0.6); }
        /* ====== زر تسجيل الدخول ====== */
        .btn-submit {
            width: 100%; 
            padding: clamp(14px, 2.5vw, 16px);
            background: linear-gradient(135deg, #E31E24 0%, #b3181d 100%);
            border: none; 
            border-radius: 12px; 
            color: #fff; 
            font-size: clamp(15px, 2vw, 16px); 
            font-weight: 600;
            cursor: pointer; 
            transition: all 0.3s ease; 
            position: relative; 
            overflow: hidden; 
            font-family: inherit;
            letter-spacing: 0.3px;
            min-height: clamp(50px, 8vw, 56px);
        }
        .btn-submit:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 8px 32px rgba(227,30,36,0.35); 
        }
        .btn-submit:active { transform: translateY(0); }
        .btn-submit::after {
            content: ''; 
            position: absolute; 
            top: -50%; 
            left: -50%; 
            width: 200%; 
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.05), transparent);
            transform: rotate(45deg) translateX(-100%); 
            transition: transform 0.6s ease;
        }
        .btn-submit:hover::after { transform: rotate(45deg) translateX(100%); }
        .btn-submit i { 
            margin-<?= $lang == 'ar' ? 'left' : 'right' ?>: 8px; 
        }
        /* ====== رسالة الخطأ ====== */
        .error-message {
            background: rgba(227,30,36,0.12); 
            border: 1px solid rgba(227,30,36,0.2);
            border-radius: 10px; 
            padding: clamp(10px, 1.8vw, 12px) clamp(14px, 2vw, 16px); 
            color: #f87171; 
            font-size: clamp(13px, 1.8vw, 14px);
            margin-bottom: clamp(16px, 2.5vw, 20px); 
            display: <?= $error ? 'flex' : 'none' ?>; 
            align-items: center; 
            gap: 10px;
        }
        .error-message i { font-size: clamp(14px, 2vw, 16px); flex-shrink: 0; }
        /* ====== الـ Footer ====== */
        .login-footer { 
            text-align: center; 
            margin-top: clamp(20px, 3.5vw, 28px); 
            padding-top: clamp(16px, 2.5vw, 20px); 
            border-top: 1px solid rgba(255,255,255,0.04); 
        }
        .login-footer p { 
            color: rgba(255,255,255,0.2); 
            font-size: clamp(11px, 1.5vw, 12px); 
            letter-spacing: 0.5px; 
        }
        .login-footer .lang-switch { 
            display: flex; 
            justify-content: center; 
            gap: clamp(8px, 1.5vw, 12px); 
            margin-top: clamp(8px, 1.5vw, 12px); 
        }
        .login-footer .lang-switch a {
            color: rgba(255,255,255,0.25); 
            text-decoration: none; 
            font-size: clamp(12px, 1.8vw, 13px); 
            font-weight: 500;
            transition: all 0.3s ease; 
            padding: 4px 12px; 
            border-radius: 6px;
        }
        .login-footer .lang-switch a:hover { color: rgba(255,255,255,0.5); }
        .login-footer .lang-switch a.active { 
            color: #fff; 
            background: rgba(227,30,36,0.15); 
        }
        /* ====== تحسينات الشاشات الصغيرة ====== */
        @media (max-width: 480px) {
            .login-container { 
                padding: 24px 18px 20px; 
                border-radius: 20px;
                max-width: 100%;
            }
            .login-logo .logo-wrapper { 
                flex-direction: column; 
                gap: 10px; 
            }
            .login-logo .logo-text { 
                text-align: center; 
            }
            .login-logo .logo-icon { 
                width: 52px; 
                height: 52px; 
                font-size: 22px; 
            }
            .form-options { 
                flex-direction: column; 
                align-items: flex-start; 
                gap: 8px;
            }
            .btn-submit { 
                min-height: 48px; 
                font-size: 15px; 
            }
        }
        @media (max-width: 380px) {
            .login-container { 
                padding: 18px 14px 16px; 
                border-radius: 16px;
            }
            .login-logo .logo-icon { 
                width: 44px; 
                height: 44px; 
                font-size: 18px; 
                border-radius: 12px;
            }
            .login-logo .logo-text h1 { 
                font-size: 20px; 
            }
            .form-group .input-wrapper input { 
                min-height: 40px; 
                font-size: 13px; 
            }
            .btn-submit { 
                min-height: 44px; 
                font-size: 14px; 
            }
            .form-options .remember { 
                font-size: 12px; 
            }
            .form-options a { 
                font-size: 12px; 
            }
        }
        @media (max-width: 320px) {
            .login-container { 
                padding: 14px 10px 12px; 
                border-radius: 12px;
            }
            .login-logo .logo-wrapper { 
                gap: 6px; 
            }
            .login-logo .logo-icon { 
                width: 38px; 
                height: 38px; 
                font-size: 16px; 
                border-radius: 10px;
            }
            .login-logo .logo-text h1 { 
                font-size: 18px; 
            }
            .login-logo .logo-text .subtitle { 
                font-size: 10px; 
            }
            .form-group label { 
                font-size: 11px; 
            }
            .form-group .input-wrapper input { 
                min-height: 36px; 
                font-size: 12px; 
                padding: 8px 10px 8px 0; 
            }
            .btn-submit { 
                min-height: 40px; 
                font-size: 13px; 
                padding: 10px; 
            }
        }
        /* ====== تحسينات للشاشات المتوسطة (تابلت) ====== */
        @media (min-width: 481px) and (max-width: 768px) {
            .login-container { 
                max-width: 380px; 
                padding: 36px 30px 30px; 
            }
            .login-logo .logo-icon { 
                width: 56px; 
                height: 56px; 
                font-size: 24px; 
            }
            .login-logo .logo-text h1 { 
                font-size: 26px; 
            }
        }
        @media (min-width: 769px) and (max-width: 1024px) {
            .login-container { 
                max-width: 400px; 
            }
        }
        /* ====== تحسينات للشاشات الكبيرة ====== */
        @media (min-width: 1025px) {
            .login-container { 
                max-width: 440px; 
            }
        }
        /* ====== تحسينات للوضع الأفقي على الموبايل ====== */
        @media (max-height: 600px) and (orientation: landscape) {
            .login-container { 
                padding: 16px 20px; 
                max-width: 360px;
            }
            .login-logo { 
                margin-bottom: 12px; 
            }
            .login-logo .logo-wrapper { 
                flex-direction: row; 
                gap: 10px; 
            }
            .login-logo .logo-icon { 
                width: 40px; 
                height: 40px; 
                font-size: 18px; 
                border-radius: 12px;
            }
            .login-logo .logo-text h1 { 
                font-size: 20px; 
            }
            .form-group { 
                margin-bottom: 10px; 
            }
            .form-group .input-wrapper input { 
                min-height: 36px; 
                padding: 6px 10px 6px 0; 
            }
            .btn-submit { 
                min-height: 40px; 
                padding: 10px; 
                font-size: 14px; 
            }
            .form-options { 
                margin-bottom: 12px; 
            }
            .login-footer { 
                margin-top: 12px; 
                padding-top: 10px; 
            }
        }
    </style>
</head>
<body>

    <div class="particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <div class="login-container">
        <div class="login-logo">
            <div class="logo-wrapper">
                <div class="logo-icon">I</div>
                <div class="logo-text">
                    <h1>IEG<span>CO</span></h1>
                    <div class="subtitle"><i class="fas fa-shield-alt"></i> <?= __('Admin Login') ?></div>
                </div>
            </div>
        </div>

        <?php if ($error): ?>
        <div class="error-message" style="display:flex;">
            <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="" class="login-form">
            <div class="form-group">
                <label><i class="fas fa-user" style="margin-right:6px;"></i> <?= __('Username') ?></label>
                <div class="input-wrapper">
                    <span class="input-icon"><i class="fas fa-user"></i></span>
                    <input type="text" name="username" placeholder="<?= __('Enter your username') ?>" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-lock" style="margin-right:6px;"></i> <?= __('Password') ?></label>
                <div class="input-wrapper">
                    <span class="input-icon"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" id="password" placeholder="<?= __('Enter your password') ?>" required>
                    <span class="toggle-password" onclick="togglePassword()">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </span>
                </div>
            </div>

            <div class="form-options">
                <label class="remember">
                    <input type="checkbox" name="remember"> <?= __('Remember me') ?>
                </label>
                <a href="#"><?= __('Forgot password?') ?></a>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-arrow-right-to-bracket"></i> <?= __('Login') ?>
            </button>
        </form>

        <div class="login-footer">
            <div class="lang-switch">
                <a href="?lang=ar" class="<?= $lang == 'ar' ? 'active' : '' ?>">🇸🇦 عربي</a>
                <a href="?lang=en" class="<?= $lang == 'en' ? 'active' : '' ?>">🇬🇧 EN</a>
            </div>
            <p style="margin-top:12px;">&copy; <?= date('Y') ?> IEGCO. <?= __('All rights reserved.') ?></p>
        </div>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (password.type === 'password') {
                password.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                password.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }
        <?php if ($error): ?>
        setTimeout(function() {
            const error = document.querySelector('.error-message');
            if (error) {
                error.style.transition = 'opacity 0.5s ease';
                error.style.opacity = '0';
                setTimeout(function() { error.style.display = 'none'; }, 500);
            }
        }, 5000);
        <?php endif; ?>
    </script>

</body>
</html>