<?php
// ========== تهيئة الهيدر ==========
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$root = realpath(__DIR__ . '/../') . '/';

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

$lang = getCurrentLanguage();
$current_page = basename($_SERVER['PHP_SELF']);
$dir = ($lang == 'ar') ? 'rtl' : 'ltr';

$isAdmin = isAdmin();
$user = null;
if ($isAdmin && isset($_SESSION['admin_id'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['admin_id']]);
        $user = $stmt->fetch();
    } catch (PDOException $e) {
        $isAdmin = false;
    }
}

// ====== صلاحيات الأدوار ======
$user_role = $_SESSION['role'] ?? 'viewer';
$is_admin = ($user_role == 'admin');
$can_maintenance = ($user_role == 'admin' || $user_role == 'maintenance' || $user_role == 'maintenance_manager');
$can_sales = ($user_role == 'admin' || $user_role == 'sales' || $user_role == 'sales_manager');
$can_production = ($user_role == 'admin' || $user_role == 'production' || $user_role == 'production_manager');

$avatar_url = 'assets/images/default-avatar.png';
if ($user && !empty($user['profile_image'])) {
    $avatar_path = $user['profile_image'];
    if (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) {
        $avatar_url = '../' . ltrim($avatar_path, '/');
    } else {
        $avatar_url = $avatar_path;
    }
    if (!file_exists($root . $avatar_path)) {
        $avatar_url = 'assets/images/default-avatar.png';
    }
}

$final_title = isset($page_title) ? $page_title : getSetting('site_title', 'IEGCO - Industrial Printing Solutions');
$final_description = isset($page_description) ? $page_description : getSetting('site_description', 'Leading provider of industrial inkjet printers and coding machines');

$logoPath = getSetting('logo_path', 'assets/images/logo.png');
if (!file_exists($root . $logoPath)) {
    $logoPath = 'assets/images/422364910_898106972319005_4554628569880608848_n.png';
}

$faviconPath = getSetting('favicon', 'assets/images/favicon.ico');

$contact_email = getSetting('contact_email', 'info@iegco.com');
$contact_phone = getSetting('contact_phone', '01220997663');
$whatsapp_number = getSetting('whatsapp_number', '201220997663');

$facebook_url = getSetting('facebook_url', '#');
$linkedin_url = getSetting('linkedin_url', '#');
$youtube_url = getSetting('youtube_url', '#');
$instagram_url = getSetting('instagram_url', '#');

$login_url = 'login.php';
$logout_url = '../logout.php';
$dashboard_url = 'admin/index.php';
$site_url = 'index.php';

$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}

$is_admin_page = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false);

if ($is_admin_page) {
    $logoPath = '../' . $logoPath;
    $avatar_url = '../' . $avatar_url;
    $faviconPath = '../' . $faviconPath;
    $login_url = '../login.php';
    $logout_url = '../logout.php';
    $site_url = '../index.php';
    $dashboard_url = 'index.php';
}

// ====== جلب الإشعارات للأدمن فقط ======
$total_notifications = 0;
if ($isAdmin) {
    $total_notifications = getTotalNotifications();
}

// ====== تحديد الصفحة الحالية للـ Sidebar ======
$current_file = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="<?= $lang == 'ar' ? 'ar' : 'en' ?>" dir="<?= $dir ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="<?= htmlspecialchars($final_description) ?>">
    <title><?= htmlspecialchars($final_title) ?></title>
    
    <link rel="icon" type="image/x-icon" href="<?= $faviconPath ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $faviconPath ?>">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', 'Cairo', sans-serif;
            font-size: 1rem;
            line-height: 1.5;
            background-color: #f9fafb;
            color: #1f2937;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main { flex: 1 0 auto; }
        .container { width: 100%; max-width: 1280px; margin: 0 auto; padding: 0 1rem; }
        @media (min-width: 768px) { .container { padding: 0 1.5rem; } }
        .bg-red-iegco { background-color: #E31E24; }
        .text-red-iegco { color: #E31E24; }
        .border-red-iegco { border-color: #E31E24; }
        .hover\:bg-red-700:hover { background-color: #c41e22; }
        
        .nav-link {
            font-size: 0.8rem;
            font-weight: 500;
            padding: 0.3rem 0;
            position: relative;
            transition: color 0.2s;
            white-space: nowrap;
        }
        @media (min-width: 1024px) { .nav-link { font-size: 0.85rem; } }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            width: 0;
            height: 2px;
            background: #E31E24;
            transition: width 0.2s;
        }
        [dir="ltr"] .nav-link::after { left: 0; right: auto; }
        [dir="rtl"] .nav-link::after { right: 0; left: auto; }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        .nav-link.active { color: #E31E24 !important; }
        
        .btn-sm {
            padding: 0.25rem 0.7rem;
            font-size: 0.7rem;
            border-radius: 9999px;
            font-weight: 500;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }
        @media (min-width: 768px) { .btn-sm { padding: 0.3rem 0.8rem; font-size: 0.75rem; } }
        
        .btn-outline { border: 1.5px solid #E31E24; color: #E31E24; background: transparent; }
        .btn-outline:hover { background: #E31E24; color: white; }
        .btn-solid { background: #E31E24; color: white; }
        .btn-solid:hover { background: #c41e22; transform: translateY(-1px); }
        .btn-admin-login { background: #E31E24; color: white; border: 1.5px solid #E31E24; }
        .btn-admin-login:hover { background: #c41e22; transform: translateY(-1px); }
        
        .logo-img { height: 40px; width: auto; transition: height 0.2s; }
        @media (min-width: 768px) { .logo-img { height: 50px; } }
        @media (min-width: 1024px) { .logo-img { height: 60px; } }
        
        .mobile-menu { display: none; background: white; border-top: 1px solid #e5e7eb; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .mobile-menu.open { display: block; }
        .mobile-link { display: block; padding: 0.6rem 1rem; font-size: 0.9rem; border-radius: 0.5rem; transition: background 0.2s; }
        .mobile-link:hover { background-color: #f3f4f6; color: #E31E24; }
        
        .top-bar { font-size: 0.65rem; padding: 0.25rem 0; background: #1f2937; color: white; }
        @media (min-width: 768px) { .top-bar { font-size: 0.7rem; padding: 0.3rem 0; } }
        .top-bar a { color: #e5e7eb; transition: color 0.2s; }
        .top-bar a:hover { color: #E31E24; }
        
        .social-icon { width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; background: #374151; transition: background 0.2s; }
        @media (min-width: 768px) { .social-icon { width: 24px; height: 24px; } }
        .social-icon:hover { background: #E31E24; }
        
        .avatar-img { width: 24px; height: 24px; border-radius: 50%; object-fit: cover; border: 2px solid #E31E24; }
        @media (min-width: 768px) { .avatar-img { width: 28px; height: 28px; } }
        .avatar-img-sm { width: 22px; height: 22px; border-radius: 50%; object-fit: cover; border: 1.5px solid #E31E24; }
        .dropdown-avatar { width: 20px; height: 20px; border-radius: 50%; object-fit: cover; border: 1px solid #ccc; }
        
        .cart-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #E31E24;
            color: white;
            font-size: 8px;
            font-weight: bold;
            border-radius: 50%;
            width: 14px;
            height: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        @media (min-width: 768px) { .cart-badge { width: 16px; height: 16px; font-size: 9px; } }
        .cart-badge.hidden { display: none; }
        
        .hide-in-admin { display: none; }
        @media (min-width: 768px) { .hide-in-admin { display: inline-flex; } }
        body.admin-page .hide-in-admin { display: none !important; }
        
        .btn-go-site {
            background: #E31E24;
            color: white;
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        @media (min-width: 768px) { .btn-go-site { padding: 4px 12px; font-size: 12px; } }
        .btn-go-site:hover {
            background: #c41e22;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(227,30,36,0.3);
        }
        
        .nav-gap { gap: 0.25rem; }
        @media (min-width: 768px) { .nav-gap { gap: 0.5rem; } }
        @media (min-width: 1024px) { .nav-gap { gap: 0.75rem; } }
        
        .header-py { padding-top: 0.5rem; padding-bottom: 0.5rem; }
        @media (min-width: 768px) { .header-py { padding-top: 0.75rem; padding-bottom: 0.75rem; } }

        /* ====== نظام الإشعارات ====== */
        .notification-bell-fixed {
            position: fixed;
            bottom: 90px;
            right: 20px;
            z-index: 99998;
            cursor: pointer;
            background: white;
            padding: 12px;
            border-radius: 50%;
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
            border: 1px solid rgba(0,0,0,0.04);
            display: <?= $total_notifications > 0 ? 'flex' : 'none' ?>;
            width: 50px;
            height: 50px;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        .notification-bell-fixed:hover {
            transform: scale(1.08);
            box-shadow: 0 6px 30px rgba(227,30,36,0.25);
        }
        .notification-bell-fixed .bell-badge-fixed {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #E31E24;
            color: white;
            font-size: 10px;
            font-weight: 700;
            border-radius: 50%;
            min-width: 20px;
            height: 20px;
            display: <?= $total_notifications > 0 ? 'flex' : 'none' ?>;
            align-items: center;
            justify-content: center;
            padding: 0 5px;
            animation: bellPulse 1.5s infinite;
        }
        @keyframes bellPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }
        @keyframes bellRing {
            0% { transform: rotate(0); }
            10% { transform: rotate(15deg); }
            20% { transform: rotate(-15deg); }
            30% { transform: rotate(10deg); }
            40% { transform: rotate(-10deg); }
            50% { transform: rotate(5deg); }
            60% { transform: rotate(-5deg); }
            70% { transform: rotate(2deg); }
            80% { transform: rotate(-2deg); }
            90% { transform: rotate(1deg); }
            100% { transform: rotate(0); }
        }
        .bell-ring { animation: bellRing 0.8s ease; }
        @keyframes slideUp {
            from { transform: translateY(80px) scale(0.95); opacity: 0; }
            to { transform: translateY(0) scale(1); opacity: 1; }
        }
        #notificationPopup {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 99999;
            background: white;
            border-radius: 14px;
            box-shadow: 0 10px 50px rgba(0,0,0,0.15);
            border: 1px solid rgba(0,0,0,0.04);
            padding: 16px 20px;
            max-width: 380px;
            width: 100%;
            border-left: 4px solid #E31E24;
            animation: slideUp 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        #notificationPopup:hover { box-shadow: 0 12px 60px rgba(0,0,0,0.2); }
        .popup-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #fee2e2;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .popup-content { flex: 1; min-width: 0; }
        .popup-title { font-weight: 700; font-size: 14px; color: #1f2937; }
        .popup-text { font-size: 13px; color: #6b7280; line-height: 1.4; word-wrap: break-word; }
        .popup-time { font-size: 11px; color: #9ca3af; margin-top: 2px; }
        .popup-close {
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            font-size: 16px;
            padding: 4px;
            flex-shrink: 0;
        }
        .popup-close:hover { color: #4b5563; }
        @media (max-width: 480px) {
            .notification-bell-fixed { bottom: 80px; right: 10px; width: 44px; height: 44px; padding: 10px; }
            #notificationPopup { max-width: 92%; right: 10px; bottom: 10px; padding: 14px 16px; }
        }

        /* ====== Styles للـ Admin Sidebar ====== */
        .admin-layout {
            display: flex;
            gap: 0;
            background: #f0f2f5;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 260px;
            background: #1a1a2e;
            color: white;
            padding: 20px 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            flex-shrink: 0;
        }
        .admin-sidebar-brand {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .admin-sidebar-brand h3 {
            color: white;
            font-size: 18px;
            font-weight: 700;
        }
        .admin-sidebar-brand p {
            color: rgba(255,255,255,0.4);
            font-size: 12px;
        }
        .admin-sidebar-menu {
            padding: 16px 12px;
        }
        .admin-sidebar-menu .menu-label {
            font-size: 11px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.3);
            padding: 8px 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .admin-sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s;
            font-size: 14px;
        }
        .admin-sidebar-menu a:hover {
            background: rgba(255,255,255,0.08);
            color: white;
        }
        .admin-sidebar-menu a.active {
            background: #E31E24;
            color: white;
        }
        .admin-sidebar-menu a i {
            width: 20px;
            text-align: center;
        }
        .admin-sidebar-menu .logout-link {
            border-top: 1px solid rgba(255,255,255,0.08);
            margin-top: 16px;
            padding-top: 12px;
        }
        .admin-sidebar-menu .logout-link a {
            color: rgba(255,255,255,0.5);
        }
        .admin-sidebar-menu .logout-link a:hover {
            background: rgba(255,255,255,0.08);
            color: white;
        }
        .admin-content {
            flex: 1;
            padding: 24px 30px;
        }
        @media (max-width: 768px) {
            .admin-sidebar {
                display: none;
                width: 100%;
                height: auto;
                position: relative;
            }
            .admin-sidebar.open {
                display: block;
            }
            .admin-content {
                padding: 16px;
            }
            .sidebar-toggle-mobile {
                display: flex !important;
            }
        }
        .sidebar-toggle-mobile {
            display: none;
            background: #1a1a2e;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }
        .sidebar-toggle-mobile:hover {
            background: #2d2d4e;
        }
    </style>
</head>
<body class="<?= $is_admin_page ? 'admin-page' : '' ?>">

<!-- Top Bar -->
<div class="top-bar hidden md:block">
    <div class="container flex justify-between items-center">
        <div class="flex gap-3 lg:gap-4">
            <a href="tel:<?= $contact_phone ?>"><i class="fas fa-phone-alt mr-1"></i> <?= $contact_phone ?></a>
            <a href="mailto:<?= $contact_email ?>"><i class="fas fa-envelope mr-1"></i> <?= $contact_email ?></a>
        </div>
        <div class="flex items-center gap-2 lg:gap-3">
            <?php if (!empty($facebook_url) && $facebook_url != '#'): ?>
            <a href="<?= $facebook_url ?>" target="_blank" class="social-icon"><i class="fab fa-facebook-f text-xs"></i></a>
            <?php endif; ?>
            <?php if (!empty($linkedin_url) && $linkedin_url != '#'): ?>
            <a href="<?= $linkedin_url ?>" target="_blank" class="social-icon"><i class="fab fa-linkedin-in text-xs"></i></a>
            <?php endif; ?>
            <?php if (!empty($youtube_url) && $youtube_url != '#'): ?>
            <a href="<?= $youtube_url ?>" target="_blank" class="social-icon"><i class="fab fa-youtube text-xs"></i></a>
            <?php endif; ?>
            <?php if (!empty($instagram_url) && $instagram_url != '#'): ?>
            <a href="<?= $instagram_url ?>" target="_blank" class="social-icon"><i class="fab fa-instagram text-xs"></i></a>
            <?php endif; ?>
            <div class="w-px h-4 bg-gray-600 mx-1"></div>
            <a href="?lang=ar" class="<?= $lang === 'ar' ? 'text-red-iegco' : '' ?> hover:text-red-iegco">🇸🇦 عربي</a>
            <a href="?lang=en" class="<?= $lang === 'en' ? 'text-red-iegco' : '' ?> hover:text-red-iegco">🇬🇧 English</a>
        </div>
    </div>
</div>

<!-- Header -->
<header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container">
        <div class="flex items-center justify-between flex-wrap header-py">
            <a href="<?= $site_url ?>" class="flex-shrink-0">
                <img src="<?= $logoPath ?>" alt="Logo" class="logo-img" onerror="this.src='<?= $is_admin_page ? '../assets/images/logo.png' : 'assets/images/logo.png' ?>'">
            </a>

            <nav class="hidden md:flex items-center nav-gap">
                <?php if (!$is_admin_page): ?>
                <a href="index.php" class="nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>"><?= __('Home') ?></a>
                <a href="about.php" class="nav-link <?= $current_page == 'about.php' ? 'active' : '' ?>"><?= __('About Us') ?></a>
                <a href="products.php" class="nav-link <?= $current_page == 'products.php' ? 'active' : '' ?>"><?= __('Products') ?></a>
                <a href="industries.php" class="nav-link <?= $current_page == 'industries.php' ? 'active' : '' ?>"><?= __('Industries') ?></a>
                <a href="production.php" class="nav-link <?= $current_page == 'production.php' ? 'active' : '' ?>"><?= __('Production') ?></a>
                <a href="maintenance-request.php" class="nav-link <?= $current_page == 'maintenance-request.php' ? 'active' : '' ?>"><?= __('Request Maintenance') ?></a>
                <a href="quotation-request.php" class="nav-link <?= $current_page == 'quotation-request.php' ? 'active' : '' ?>"><?= __('Request Quotation') ?></a>
                <a href="testimonials.php" class="nav-link <?= $current_page == 'testimonials.php' ? 'active' : '' ?>"><?= __('Testimonials') ?></a>
                <a href="submit-testimonial.php" class="nav-link <?= $current_page == 'submit-testimonial.php' ? 'active' : '' ?>"><?= __('Submit Your Testimonial') ?></a>
                <a href="faq.php" class="nav-link <?= $current_page == 'faq.php' ? 'active' : '' ?>"><?= __('FAQ') ?></a>
                <a href="blog.php" class="nav-link <?= $current_page == 'blog.php' ? 'active' : '' ?>"><?= __('Blog') ?></a>
                <a href="contact.php" class="nav-link <?= $current_page == 'contact.php' ? 'active' : '' ?>"><?= __('Contact') ?></a>
                <a href="track-order.php" class="nav-link <?= $current_page == 'track-order.php' ? 'active' : '' ?>"><?= __('Track Order') ?></a>
                
                <!-- ====== رابط تتبع عرض السعر ====== -->
                <a href="track-quotation.php" class="nav-link <?= $current_page == 'track-quotation.php' ? 'active' : '' ?>">
                    <i class="fas fa-search mr-1"></i> <?= __('Track Quotation') ?>
                </a>
                
                <?php if ($isAdmin): ?>
                <a href="admin/index.php" class="nav-link bg-red-iegco text-white px-2 py-1 rounded-full hover:bg-red-700" style="font-size:0.7rem;">
                    <i class="fas fa-chart-pie mr-1"></i> <?= __('Dashboard') ?>
                </a>
                <?php endif; ?>
                
                <?php else: ?>
                <a href="<?= $site_url ?>" class="nav-link bg-red-iegco text-white px-2 py-1 rounded-full hover:bg-red-700" style="font-size:0.7rem;">
                    <i class="fas fa-arrow-left mr-1"></i> <?= __('Back to Site') ?>
                </a>
                <?php endif; ?>
            </nav>

            <div class="flex items-center gap-1 md:gap-2">
                <?php if (!$is_admin_page): ?>
                <a href="cart.php" class="relative text-gray-700 hover:text-industrial-red transition hide-in-admin">
                    <i class="fas fa-shopping-cart text-sm md:text-base"></i>
                    <span id="cartCount" class="cart-badge <?= $cart_count > 0 ? '' : 'hidden' ?>"><?= $cart_count ?></span>
                </a>
                <?php endif; ?>

                <?php if (!$is_admin_page): ?>
                <a href="contact.php" class="btn-sm btn-solid shadow-sm hidden sm:inline-flex">
                    <i class="fas fa-paper-plane text-xs"></i> <?= __('Get a Quote') ?>
                </a>
                <?php endif; ?>
                
                <?php if ($is_admin_page): ?>
                <a href="<?= $site_url ?>" class="btn-go-site">
                    <i class="fas fa-arrow-left"></i> <?= __('Back to Site') ?>
                </a>
                <?php endif; ?>
                
                <?php if ($isAdmin && $user): ?>
                <div class="relative group">
                    <button class="btn-sm btn-outline flex items-center gap-1">
                        <?php if (!empty($user['profile_image']) && file_exists($root . ($is_admin_page ? '../' : '') . $user['profile_image'])): ?>
                            <img src="<?= $avatar_url ?>" alt="Avatar" class="avatar-img">
                        <?php else: ?>
                            <i class="fas fa-user-circle text-red-600 text-base"></i>
                        <?php endif; ?>
                        <span class="hidden sm:inline text-xs"><?= htmlspecialchars($user['username']) ?></span>
                    </button>
                    <div class="absolute <?= $dir === 'rtl' ? 'left-0' : 'right-0' ?> mt-2 bg-white shadow-lg rounded-md hidden group-hover:block w-40 z-50 border text-sm">
                        <div class="px-3 py-2 border-b flex items-center gap-2">
                            <?php if (!empty($user['profile_image']) && file_exists($root . ($is_admin_page ? '../' : '') . $user['profile_image'])): ?>
                                <img src="<?= $avatar_url ?>" alt="Avatar" class="dropdown-avatar">
                            <?php else: ?>
                                <i class="fas fa-user-circle text-red-600 text-base"></i>
                            <?php endif; ?>
                            <span class="font-medium text-xs"><?= htmlspecialchars($user['username']) ?></span>
                        </div>
                        <?php if ($is_admin_page): ?>
                        <a href="index.php" class="block px-3 py-2 hover:bg-gray-100 border-b text-xs">
                            <i class="fas fa-chart-pie mr-2 text-red-600"></i> <?= __('Dashboard') ?>
                        </a>
                        <a href="<?= $site_url ?>" class="block px-3 py-2 hover:bg-gray-100 border-b text-xs">
                            <i class="fas fa-globe mr-2 text-blue-600"></i> <?= __('Back to Site') ?>
                        </a>
                        <a href="profile.php" class="block px-3 py-2 hover:bg-gray-100 text-xs">
                            <i class="fas fa-user mr-2"></i> <?= __('My Profile') ?>
                        </a>
                        <?php else: ?>
                        <a href="admin/index.php" class="block px-3 py-2 hover:bg-gray-100 border-b text-xs">
                            <i class="fas fa-chart-pie mr-2 text-red-600"></i> <?= __('Dashboard') ?>
                        </a>
                        <a href="admin/profile.php" class="block px-3 py-2 hover:bg-gray-100 text-xs">
                            <i class="fas fa-user mr-2"></i> <?= __('My Profile') ?>
                        </a>
                        <?php endif; ?>
                        <a href="<?= $logout_url ?>" class="block px-3 py-2 hover:bg-gray-100 border-t text-red-600 text-xs">
                            <i class="fas fa-sign-out-alt mr-2"></i> <?= __('Logout') ?>
                        </a>
                    </div>
                </div>
                <?php else: ?>
                <!-- ====== تم إخفاء زر Admin Login ====== -->
                <!-- زر الدخول للمشرفين تم نقله إلى أسفل الصفحة -->
                <?php endif; ?>
                
                <div class="flex md:hidden gap-1">
                    <a href="?lang=ar" class="px-1.5 py-0.5 rounded text-xs <?= $lang === 'ar' ? 'bg-red-iegco text-white' : 'bg-gray-200' ?>">🇸🇦</a>
                    <a href="?lang=en" class="px-1.5 py-0.5 rounded text-xs <?= $lang === 'en' ? 'bg-red-iegco text-white' : 'bg-gray-200' ?>">🇬🇧</a>
                </div>
                
                <button id="menuToggle" class="md:hidden text-lg focus:outline-none p-1">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="mobile-menu md:hidden">
        <div class="container py-2 space-y-1">
            <?php if (!$is_admin_page): ?>
            <a href="index.php" class="mobile-link"><?= __('Home') ?></a>
            <a href="about.php" class="mobile-link"><?= __('About Us') ?></a>
            <a href="products.php" class="mobile-link"><?= __('Products') ?></a>
            <a href="industries.php" class="mobile-link"><?= __('Industries') ?></a>
            <a href="production.php" class="mobile-link"><?= __('Production') ?></a>
            <a href="maintenance-request.php" class="mobile-link"><?= __('Request Maintenance') ?></a>
            <a href="quotation-request.php" class="mobile-link"><?= __('Request Quotation') ?></a>
            <a href="testimonials.php" class="mobile-link"><?= __('Testimonials') ?></a>
            <a href="submit-testimonial.php" class="mobile-link"><?= __('Submit Your Testimonial') ?></a>
            <a href="faq.php" class="mobile-link"><?= __('FAQ') ?></a>
            <a href="blog.php" class="mobile-link"><?= __('Blog') ?></a>
            <a href="contact.php" class="mobile-link"><?= __('Contact') ?></a>
            <a href="track-order.php" class="mobile-link"><?= __('Track Order') ?></a>
            
            <!-- ====== رابط تتبع عرض السعر في الموبايل ====== -->
            <a href="track-quotation.php" class="mobile-link">
                <i class="fas fa-search mr-1"></i> <?= __('Track Quotation') ?>
            </a>
            
            <?php else: ?>
            <a href="<?= $site_url ?>" class="mobile-link bg-red-iegco text-white text-center">
                <i class="fas fa-arrow-left mr-1"></i> <?= __('Back to Site') ?>
            </a>
            <?php endif; ?>
            
            <?php if (!$is_admin_page): ?>
            <div class="flex items-center gap-3 px-2 py-2 border-t mt-2">
                <a href="cart.php" class="flex-1 text-center bg-industrial-red text-white font-bold py-2 rounded-lg text-sm">
                    <i class="fas fa-shopping-cart mr-1"></i> <?= __('Cart') ?>
                    <span id="mobileCartCount" class="bg-white text-industrial-red rounded-full px-2 py-0.5 text-xs ml-1"><?= $cart_count ?></span>
                </a>
            </div>
            <?php endif; ?>

            <?php if ($isAdmin): ?>
            <?php if ($is_admin_page): ?>
            <a href="index.php" class="mobile-link bg-red-iegco text-white text-center mt-2">
                <i class="fas fa-chart-pie mr-1"></i> <?= __('Dashboard') ?>
            </a>
            <?php else: ?>
            <a href="admin/index.php" class="mobile-link bg-red-iegco text-white text-center mt-2">
                <i class="fas fa-chart-pie mr-1"></i> <?= __('Dashboard') ?>
            </a>
            <?php endif; ?>
            <a href="<?= $site_url ?>" class="mobile-link border-t mt-2">
                <i class="fas fa-globe mr-1"></i> <?= __('Back to Site') ?>
            </a>
            <?php endif; ?>
            
            <hr class="my-2">
            
            <?php if ($isAdmin && $user): ?>
            <div class="flex items-center gap-3 px-2 py-1">
                <?php if (!empty($user['profile_image']) && file_exists($root . ($is_admin_page ? '../' : '') . $user['profile_image'])): ?>
                    <img src="<?= $avatar_url ?>" alt="Avatar" class="avatar-img-sm">
                <?php else: ?>
                    <i class="fas fa-user-circle text-red-600 text-base"></i>
                <?php endif; ?>
                <span class="font-medium text-sm"><?= htmlspecialchars($user['username']) ?></span>
            </div>
            <div class="flex gap-2 pt-2">
                <a href="<?= $is_admin_page ? 'profile.php' : 'admin/profile.php' ?>" class="flex-1 text-center btn-sm btn-outline">
                    <i class="fas fa-user mr-1"></i> <?= __('Profile') ?>
                </a>
                <a href="<?= $logout_url ?>" class="flex-1 text-center btn-sm btn-solid bg-red-600 hover:bg-red-700">
                    <i class="fas fa-sign-out-alt mr-1"></i> <?= __('Logout') ?>
                </a>
            </div>
            <?php else: ?>
            <div class="flex gap-2 pt-2">
                <!-- ====== تم إخفاء زر Admin Login من الموبايل ====== -->
            </div>
            <?php endif; ?>
            
            <div class="pt-3 text-center text-sm text-gray-500">
                <a href="tel:<?= $contact_phone ?>" class="block py-1"><i class="fas fa-phone mr-2"></i> <?= $contact_phone ?></a>
                <a href="mailto:<?= $contact_email ?>" class="block py-1"><i class="fas fa-envelope mr-2"></i> <?= $contact_email ?></a>
            </div>
        </div>
    </div>
</header>

<!-- ====== بداية الـ Admin Layout ====== -->
<?php if ($is_admin_page): ?>
<div class="admin-layout">
    <!-- ====== Sidebar ====== -->
    <div class="admin-sidebar" id="adminSidebar">
        <div class="admin-sidebar-brand">
            <h3>IEGCO</h3>
            <p>لوحة التحكم</p>
        </div>
        
        <div class="admin-sidebar-menu">
            <!-- ====== الرئيسية ====== -->
            <div class="menu-label">الرئيسية</div>
            <a href="index.php" class="<?= ($current_file == 'index.php') ? 'active' : '' ?>">
                <i class="fas fa-home"></i> لوحة التحكم
            </a>
            
            <!-- ====== الصيانة ====== -->
            <?php if ($can_maintenance): ?>
            <div class="menu-label">الصيانة</div>
            <a href="maintenance-requests.php" class="<?= ($current_file == 'maintenance-requests.php') ? 'active' : '' ?>">
                <i class="fas fa-clipboard-list"></i> طلبات الصيانة
            </a>
            <a href="maintenance_dashboard.php" class="<?= ($current_file == 'maintenance_dashboard.php') ? 'active' : '' ?>">
                <i class="fas fa-chart-pie"></i> لوحة الصيانة
            </a>
            <?php endif; ?>
            
            <!-- ====== المبيعات ====== -->
            <?php if ($can_sales): ?>
            <div class="menu-label">المبيعات</div>
            <a href="quotation-requests.php" class="<?= ($current_file == 'quotation-requests.php') ? 'active' : '' ?>">
                <i class="fas fa-file-invoice"></i> عروض الأسعار
            </a>
            <a href="leads.php" class="<?= ($current_file == 'leads.php') ? 'active' : '' ?>">
                <i class="fas fa-user-tie"></i> العملاء المحتملين
            </a>
            <a href="sales_dashboard.php" class="<?= ($current_file == 'sales_dashboard.php') ? 'active' : '' ?>">
                <i class="fas fa-chart-line"></i> لوحة المبيعات
            </a>
            <?php endif; ?>
            
            <!-- ====== الإنتاج ====== -->
            <?php if ($can_production): ?>
            <div class="menu-label">الإنتاج</div>
            <a href="production_dashboard.php" class="<?= ($current_file == 'production_dashboard.php') ? 'active' : '' ?>">
                <i class="fas fa-industry"></i> لوحة الإنتاج
            </a>
            <a href="production.php" class="<?= ($current_file == 'production.php') ? 'active' : '' ?>">
                <i class="fas fa-cogs"></i> إدارة الإنتاج
            </a>
            <?php endif; ?>
            
            <!-- ====== المحتوى ====== -->
            <div class="menu-label">المحتوى</div>
            <a href="products.php" class="<?= ($current_file == 'products.php') ? 'active' : '' ?>">
                <i class="fas fa-boxes"></i> المنتجات
            </a>
            <a href="industries.php" class="<?= ($current_file == 'industries.php') ? 'active' : '' ?>">
                <i class="fas fa-building"></i> القطاعات
            </a>
            
            <!-- ====== العملاء ====== -->
            <?php if ($is_admin): ?>
            <div class="menu-label">👥 العملاء</div>
            <a href="clients.php" class="<?= ($current_file == 'clients.php') ? 'active' : '' ?>">
                <i class="fas fa-users"></i> إدارة العملاء
            </a>
            <?php endif; ?>
            
            <!-- ====== الحملات الإعلانية ====== -->
            <?php if ($is_admin): ?>
            <div class="menu-label">📢 الحملات الإعلانية</div>
            <a href="ad-campaigns.php" class="<?= ($current_file == 'ad-campaigns.php') ? 'active' : '' ?>">
                <i class="fas fa-bullhorn"></i> إدارة الحملات
            </a>
            <?php endif; ?>
            
            <!-- ====== الإدارة ====== -->
            <?php if ($isAdmin): ?>
            <div class="menu-label">الإدارة</div>
            <a href="orders.php" class="<?= ($current_file == 'orders.php') ? 'active' : '' ?>">
                <i class="fas fa-shopping-bag"></i> الطلبات
            </a>
            <a href="slides.php" class="<?= ($current_file == 'slides.php') ? 'active' : '' ?>">
                <i class="fas fa-images"></i> السلايدرات
            </a>
            <a href="faqs.php" class="<?= ($current_file == 'faqs.php') ? 'active' : '' ?>">
                <i class="fas fa-question-circle"></i> الأسئلة
            </a>
            <a href="settings.php" class="<?= ($current_file == 'settings.php') ? 'active' : '' ?>">
                <i class="fas fa-cog"></i> الإعدادات
            </a>
            <a href="users_management.php" class="<?= ($current_file == 'users_management.php') ? 'active' : '' ?>">
                <i class="fas fa-users-cog"></i> المستخدمين
            </a>
            <?php endif; ?>
            
            <!-- ====== تسجيل الخروج ====== -->
            <div class="logout-link">
                <a href="<?= $logout_url ?>">
                    <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                </a>
            </div>
        </div>
    </div>
    
    <!-- ====== المحتوى الرئيسي ====== -->
    <div class="admin-content">
        <!-- زر toggle للموبايل -->
        <button class="sidebar-toggle-mobile" onclick="document.getElementById('adminSidebar').classList.toggle('open')">
            <i class="fas fa-bars"></i> القائمة
        </button>
<?php endif; ?>