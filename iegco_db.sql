-- ============================================================
-- قاعدة بيانات IEGCO - النسخة النهائية والمظبطة بالكامل
-- ============================================================

-- ------------------------------------------------------------
-- 1. حذف وإنشاء قاعدة البيانات
-- ------------------------------------------------------------
DROP DATABASE IF EXISTS `iegco_db`;
CREATE DATABASE `iegco_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `iegco_db`;

-- ------------------------------------------------------------
-- 2. جدول الأدوار (Roles)
-- ------------------------------------------------------------
CREATE TABLE `roles` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `role_name` varchar(50) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `role_name` (`role_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `roles` (`role_name`) VALUES ('admin'), ('editor'), ('user');

-- ------------------------------------------------------------
-- 3. جدول المستخدمين (Users) - النسخة النهائية
-- ------------------------------------------------------------
CREATE TABLE `users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `username` varchar(50) NOT NULL,
    `full_name` varchar(100) NOT NULL DEFAULT '',
    `password` varchar(255) NOT NULL,
    `email` varchar(100) DEFAULT NULL,
    `phone` varchar(20) DEFAULT NULL,
    `profile_image` varchar(255) DEFAULT NULL,
    `role` enum('admin','maintenance','sales','production','viewer','editor') NOT NULL DEFAULT 'viewer',
    `department` varchar(50) DEFAULT NULL,
    `is_active` tinyint(1) NOT NULL DEFAULT 1,
    `created_by` int(11) DEFAULT NULL,
    `last_login` timestamp NULL DEFAULT NULL,
    `reset_token` varchar(255) DEFAULT NULL,
    `reset_expires` timestamp NULL DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `username` (`username`),
    UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ====== المستخدمين مع كلمات المرور الصحيحة ======
-- admin: admin123
-- marwan: 123456789
-- Mostafa: admin123
-- Ahmed: admin123
-- sara: admin123

INSERT INTO `users` (`username`, `full_name`, `password`, `email`, `phone`, `role`, `department`, `is_active`) VALUES
('admin', 'Administrator', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@iegco.com', '01003030381', 'admin', 'إدارة', 1),
('marwan', 'Marwan Mostafa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'marwan@iegco.com', '01003030381', 'admin', 'إدارة', 1),
('Mostafa', 'Mostafa Mohamed', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mostafa@iegco.com', '01234567890', 'maintenance', 'الصيانة', 1),
('Ahmed', 'Ahmed Ali', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ahmed@iegco.com', '01123456789', 'sales', 'المبيعات', 1),
('sara', 'Sara Hassan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'sara@iegco.com', '01098765432', 'production', 'الإنتاج', 1);

-- ------------------------------------------------------------
-- 4. جدول الإعدادات (Settings)
-- ------------------------------------------------------------
CREATE TABLE `settings` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `key_name` varchar(100) NOT NULL,
    `value` text DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `key_name` (`key_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`key_name`, `value`) VALUES
('site_title', 'IEGCO - Industrial Printing Solutions'),
('site_description', 'Leading provider of industrial inkjet printers and coding machines in Egypt & Africa'),
('logo_path', 'assets/images/logo.png'),
('favicon', 'assets/images/favicon.ico'),
('contact_email', 'info@iegco.com'),
('contact_phone', '01220997663'),
('address', '15 May City - Cairo, Egypt'),
('facebook_url', 'https://www.facebook.com/iegco'),
('linkedin_url', 'https://www.linkedin.com/company/ieg-printing-solutions'),
('youtube_url', 'https://youtube.com/@integratedengineeringgroup'),
('instagram_url', 'https://www.instagram.com/iegco'),
('whatsapp_number', '201220997663'),
('google_maps_embed', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3453.0!2d31.2357!3d30.0444!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzDCsDAyJzQwLjAiTiAzMcKwMTQnMDguNSJF!5e0!3m2!1sen!2seg!4v1234567890'),
('stat_happy_clients', '1250+'),
('stat_machines_installed', '3800+'),
('stat_countries_exported', '28+'),
('stat_support', '24/7'),
('about_text_ar', 'مجموعة IEGCO للهندسة المتكاملة هي شركة رائدة في مجال توفير طابعات الحبر الصناعي وماكينات الترميز، تخدم الأسواق المصرية والشرق أوسطية بأحدث التقنيات ودعم ما بعد البيع الاستثنائي.'),
('about_text_en', 'Integrated Engineering Group (IEGCO) is a leading provider of industrial inkjet printers and coding machines, serving the Egyptian and Middle Eastern markets with cutting-edge technology and exceptional after-sales support.');

-- ------------------------------------------------------------
-- 5. جدول اللغات (Languages)
-- ------------------------------------------------------------
CREATE TABLE `languages` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `code` varchar(10) NOT NULL,
    `name` varchar(50) NOT NULL,
    `flag` varchar(10) DEFAULT NULL,
    `direction` enum('ltr','rtl') DEFAULT 'ltr',
    `is_active` tinyint(1) DEFAULT 1,
    `is_default` tinyint(1) DEFAULT 0,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `languages` (`code`, `name`, `flag`, `direction`, `is_active`, `is_default`) VALUES
('en', 'English', '🇬🇧', 'ltr', 1, 1),
('ar', 'العربية', '🇸🇦', 'rtl', 1, 0);

-- ------------------------------------------------------------
-- 6. جدول المنتجات (Products)
-- ------------------------------------------------------------
CREATE TABLE `products` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(200) NOT NULL,
    `slug` varchar(200) NOT NULL,
    `category` varchar(100) DEFAULT NULL,
    `description` text DEFAULT NULL,
    `specifications` text DEFAULT NULL,
    `image` varchar(255) DEFAULT NULL,
    `price` decimal(10,2) DEFAULT NULL,
    `pdf_catalog` varchar(255) DEFAULT NULL,
    `featured` tinyint(1) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `views` int(11) DEFAULT 0,
    `lang` varchar(5) DEFAULT 'en',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `slug` (`slug`),
    KEY `idx_lang` (`lang`),
    KEY `idx_featured` (`featured`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `products` (`name`, `slug`, `category`, `description`, `specifications`, `image`, `price`, `featured`, `lang`) VALUES
('CIJ Printer X5000', 'cij-printer-x5000', 'CIJ Printers', 'طابعة مستمرة عالية السرعة للعبوات والكرتون.', 'السرعة: 300 م/دقيقة، دقة 600 نقطة/بوصة', 'assets/images/products/cij-x5000.jpg', 15000.00, 1, 'ar'),
('CIJ Printer X5000', 'cij-printer-x5000-en', 'CIJ Printers', 'High speed continuous inkjet printer for cartons and packaging.', 'Speed: 300 m/min, Resolution: 600 DPI', 'assets/images/products/cij-x5000.jpg', 15000.00, 1, 'en'),
('TIJ Printer Pro', 'tij-printer-pro', 'TIJ Printers', 'طباعة حرارية عالية الدقة للأسطح المختلفة.', 'دقة 1200 نقطة/بوصة، سرعة 50 م/دقيقة', 'assets/images/products/tij-pro.jpg', 8500.00, 1, 'ar'),
('TIJ Printer Pro', 'tij-printer-pro-en', 'TIJ Printers', 'High precision thermal inkjet printing for various surfaces.', 'Resolution 1200 DPI, Speed 50 m/min', 'assets/images/products/tij-pro.jpg', 8500.00, 1, 'en'),
('Laser Coder LX', 'laser-coder-lx', 'Laser Coders', 'نقش ليزر دائم على المعادن والبلاستيك.', 'قوة 30 واط، سرعة 200 حرف/ثانية', 'assets/images/products/laser-lx.jpg', 25000.00, 1, 'ar'),
('Laser Coder LX', 'laser-coder-lx-en', 'Laser Coders', 'Permanent laser marking on metals and plastics.', 'Power 30W, Speed 200 chars/sec', 'assets/images/products/laser-lx.jpg', 25000.00, 1, 'en');

-- ------------------------------------------------------------
-- 7. جدول القطاعات (Industries)
-- ------------------------------------------------------------
CREATE TABLE `industries` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(255) NOT NULL,
    `description` text DEFAULT NULL,
    `icon` varchar(100) DEFAULT 'fa-solid fa-industry',
    `image` varchar(255) DEFAULT NULL,
    `lang` varchar(5) DEFAULT 'ar',
    `order` int(11) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `industries` (`name`, `description`, `icon`, `image`, `lang`, `order`, `status`) VALUES
('الصناعات الغذائية', 'حلول الطباعة للصناعات الغذائية والمشروبات', 'fa-solid fa-utensils', NULL, 'ar', 1, 1),
('Food & Beverage', 'Printing solutions for food and beverage industries', 'fa-solid fa-utensils', NULL, 'en', 1, 1),
('المستحضرات الدوائية', 'حلول الطباعة للصناعات الدوائية', 'fa-solid fa-capsules', NULL, 'ar', 2, 1),
('Pharmaceutical', 'Printing solutions for pharmaceutical industries', 'fa-solid fa-capsules', NULL, 'en', 2, 1),
('التعبئة والتغليف', 'حلول الطباعة لصناعات التعبئة والتغليف', 'fa-solid fa-box', NULL, 'ar', 3, 1),
('Packaging', 'Printing solutions for packaging industries', 'fa-solid fa-box', NULL, 'en', 3, 1),
('الأسمنت', 'حلول الطباعة لصناعة الأسمنت', 'fa-solid fa-hard-hat', NULL, 'ar', 4, 1),
('Cement', 'Printing solutions for cement industry', 'fa-solid fa-hard-hat', NULL, 'en', 4, 1),
('التصنيع', 'حلول الطباعة للصناعات التحويلية', 'fa-solid fa-industry', NULL, 'ar', 5, 1),
('Manufacturing', 'Printing solutions for manufacturing industries', 'fa-solid fa-industry', NULL, 'en', 5, 1);

-- ------------------------------------------------------------
-- 8. جدول الأسئلة الشائعة (FAQs)
-- ------------------------------------------------------------
CREATE TABLE `faqs` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `question` text NOT NULL,
    `answer` text NOT NULL,
    `order` int(11) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `lang` varchar(5) DEFAULT 'en',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `faqs` (`question`, `answer`, `order`, `status`, `lang`) VALUES
('ما هي فترة الضمان؟', 'ماكيناتنا تأتي بضمان لمدة عام كامل ضد عيوب الصناعة.', 1, 1, 'ar'),
('What is the warranty period?', 'Our machines come with a full 1-year warranty against manufacturing defects.', 1, 1, 'en'),
('هل توفرون قطع غيار؟', 'نعم، نوفر جميع قطع الغيار الأصلية لجميع موديلاتنا.', 2, 1, 'ar'),
('Do you provide spare parts?', 'Yes, we provide all original spare parts for all our models.', 2, 1, 'en'),
('كيف أحصل على دعم فني؟', 'يمكنك التواصل مع فريق الدعم الفني عبر الهاتف أو البريد الإلكتروني على مدار الساعة.', 3, 1, 'ar'),
('How can I get technical support?', 'You can contact our technical support team via phone or email 24/7.', 3, 1, 'en');

-- ------------------------------------------------------------
-- 9. جدول السلايدرات (Slides)
-- ------------------------------------------------------------
CREATE TABLE `slides` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(255) NOT NULL,
    `subtitle` text DEFAULT NULL,
    `image_path` varchar(500) NOT NULL,
    `button_text` varchar(100) DEFAULT NULL,
    `button_link` varchar(500) DEFAULT NULL,
    `status` tinyint(1) DEFAULT 1,
    `order` int(11) DEFAULT 0,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `slides` (`title`, `subtitle`, `image_path`, `button_text`, `button_link`, `order`, `status`) VALUES
('Industrial Printing Solutions', 'أحدث تقنيات الطباعة الصناعية في مصر وأفريقيا', 'assets/uploads/slides/slide1.jpg', 'اكتشف المزيد', 'products.php', 1, 1),
('Industrial Printing Solutions', 'Latest industrial printing technologies in Egypt and Africa', 'assets/uploads/slides/slide1.jpg', 'Discover More', 'products.php', 1, 1),
('طابعات CIJ عالية السرعة', 'حلول طباعة مستمرة لخطوط الإنتاج', 'assets/uploads/slides/slide2.jpg', 'طلب عرض سعر', 'quotation-request.php', 2, 1),
('High Speed CIJ Printers', 'Continuous printing solutions for production lines', 'assets/uploads/slides/slide2.jpg', 'Request Quote', 'quotation-request.php', 2, 1),
('خدمة ما بعد البيع', 'دعم فني وقطع غيار أصلية', 'assets/uploads/slides/slide3.jpg', 'اتصل بنا', 'contact.php', 3, 1),
('After Sales Service', 'Technical support and original spare parts', 'assets/uploads/slides/slide3.jpg', 'Contact Us', 'contact.php', 3, 1);

-- ------------------------------------------------------------
-- 10. جدول آراء العملاء (Testimonials)
-- ------------------------------------------------------------
CREATE TABLE `testimonials` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `client_name` varchar(100) NOT NULL,
    `client_position` varchar(100) DEFAULT NULL,
    `client_company` varchar(100) DEFAULT NULL,
    `content` text NOT NULL,
    `rating` int(11) DEFAULT 5,
    `order` int(11) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `lang` varchar(5) DEFAULT 'en',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `testimonials` (`client_name`, `client_position`, `client_company`, `content`, `rating`, `status`, `lang`) VALUES
('أحمد محمد', 'مدير المصنع', 'الشركة العربية للصناعات', 'طابعات IEGCO غيرت طريقة عملنا بالكامل، الجودة والسرعة مذهلة!', 5, 1, 'ar'),
('Ahmed Mohamed', 'Factory Manager', 'Arab Industrial Company', 'IEGCO printers completely changed our workflow, amazing quality and speed!', 5, 1, 'en'),
('سارة علي', 'رئيس قسم التعبئة', 'مصنع النيل للتعبئة', 'خدمة ما بعد البيع ممتازة والدعم الفني على أعلى مستوى.', 5, 1, 'ar'),
('Sara Ali', 'Packaging Department Head', 'Nile Packaging Factory', 'Excellent after-sales service and top-notch technical support.', 5, 1, 'en');

-- ------------------------------------------------------------
-- 11. جدول المدونة (Blog)
-- ------------------------------------------------------------
CREATE TABLE `blog_posts` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(200) NOT NULL,
    `slug` varchar(200) NOT NULL,
    `content` longtext NOT NULL,
    `excerpt` text DEFAULT NULL,
    `image` varchar(255) DEFAULT NULL,
    `views` int(11) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `lang` varchar(5) DEFAULT 'en',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `slug` (`slug`),
    KEY `idx_lang` (`lang`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `blog_posts` (`title`, `slug`, `content`, `excerpt`, `image`, `lang`) VALUES
('أحدث تقنيات الطباعة الصناعية', 'latest-industrial-printing-technologies', '<p>شهدت صناعة الطباعة الصناعية تطوراً هائلاً في السنوات الأخيرة...</p>', 'تعرف على أحدث التقنيات في عالم الطباعة الصناعية', 'assets/uploads/blog/tech1.jpg', 'ar'),
('Latest Industrial Printing Technologies', 'latest-industrial-printing-technologies-en', '<p>The industrial printing industry has witnessed tremendous development in recent years...</p>', 'Discover the latest technologies in industrial printing', 'assets/uploads/blog/tech1.jpg', 'en');

-- ------------------------------------------------------------
-- 12. جدول العملاء المحتملين (Leads)
-- ------------------------------------------------------------
CREATE TABLE `leads` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(100) NOT NULL,
    `email` varchar(100) NOT NULL,
    `phone` varchar(20) DEFAULT NULL,
    `company` varchar(100) DEFAULT NULL,
    `product_interest` varchar(100) DEFAULT NULL,
    `message` text DEFAULT NULL,
    `status` enum('new','contacted','converted') DEFAULT 'new',
    `ip_address` varchar(45) DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`),
    KEY `idx_email` (`email`),
    KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 13. جدول محتويات الصفحات (Page Contents)
-- ------------------------------------------------------------
CREATE TABLE `page_contents` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `page` varchar(100) NOT NULL,
    `section` varchar(100) NOT NULL,
    `content` longtext NOT NULL,
    `language_code` varchar(5) NOT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `page_section_lang` (`page`, `section`, `language_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `page_contents` (`page`, `section`, `content`, `language_code`) VALUES
('about', 'main_text', '<p>تأسست شركة IEGCO لتكون رائدة في مجال حلول الطباعة الصناعية والترميز في مصر وأفريقيا.</p>', 'ar'),
('about', 'main_text', '<p>IEGCO was founded to be a leader in industrial printing and coding solutions in Egypt and Africa.</p>', 'en'),
('about', 'vision', '<p>أن نكون الشريك الأول للطباعة الصناعية في أفريقيا والشرق الأوسط.</p>', 'ar'),
('about', 'vision', '<p>To be the first partner for industrial printing in Africa and the Middle East.</p>', 'en'),
('about', 'mission', '<p>تقديم تقنيات طباعة مبتكرة وخدمة متميزة لعملائنا.</p>', 'ar'),
('about', 'mission', '<p>Providing innovative printing technologies and excellent service to our customers.</p>', 'en'),
('about', 'image', 'assets/images/factory-placeholder.jpg', 'ar'),
('about', 'image', 'assets/images/factory-placeholder.jpg', 'en');

-- ------------------------------------------------------------
-- 14. جدول أقسام الصفحات (Page Sections)
-- ------------------------------------------------------------
CREATE TABLE `page_sections` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `section_key` varchar(100) NOT NULL,
    `title` varchar(255) DEFAULT NULL,
    `content` text DEFAULT NULL,
    `image` varchar(255) DEFAULT NULL,
    `button_text` varchar(100) DEFAULT NULL,
    `button_link` varchar(255) DEFAULT NULL,
    `order` int(11) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `section_key` (`section_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `page_sections` (`section_key`, `title`, `content`, `button_text`, `button_link`, `order`, `status`) VALUES
('products', 'Our Industrial Solutions', 'مجموعة متكاملة من حلول الطباعة الصناعية', 'اعرف أكثر', 'products.php', 2, 1),
('stats', NULL, NULL, NULL, NULL, 3, 1),
('cta', 'Ready to Optimize Your Production Line?', 'احصل على استشارة مجانية الآن', 'احصل على استشارة مجانية', 'contact.php', 4, 1);

-- ------------------------------------------------------------
-- 15. جدول طلبات الصيانة (Maintenance Requests)
-- ------------------------------------------------------------
CREATE TABLE `maintenance_requests` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `customer_name` varchar(100) NOT NULL,
    `customer_email` varchar(100) NOT NULL,
    `customer_phone` varchar(20) DEFAULT NULL,
    `product_id` int(11) DEFAULT NULL,
    `title` varchar(255) NOT NULL,
    `description` text NOT NULL,
    `items` longtext DEFAULT NULL,
    `total_amount` decimal(10,2) DEFAULT 0.00,
    `image_paths` text DEFAULT NULL,
    `customer_message` text DEFAULT NULL,
    `preferred_date` datetime DEFAULT NULL,
    `scheduled_date` datetime DEFAULT NULL,
    `status` enum('new','scheduled','in_progress','completed','cancelled','replied') DEFAULT 'new',
    `admin_reply` text DEFAULT NULL,
    `replied_at` timestamp NULL DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`),
    KEY `idx_email` (`customer_email`),
    KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 16. جدول ردود الصيانة (Maintenance Replies)
-- ------------------------------------------------------------
CREATE TABLE `maintenance_replies` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `request_id` int(11) NOT NULL,
    `reply` text NOT NULL,
    `replied_by` enum('admin','customer') DEFAULT 'admin',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `request_id` (`request_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 17. جدول الإنتاج (Production)
-- ------------------------------------------------------------
CREATE TABLE `production` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(200) NOT NULL,
    `description` text DEFAULT NULL,
    `image` varchar(255) DEFAULT NULL,
    `video_url` varchar(255) DEFAULT NULL,
    `order` int(11) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `lang` varchar(5) DEFAULT 'en',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `production` (`title`, `description`, `image`, `order`, `lang`) VALUES
('خط إنتاجنا الحديث', 'نحن نمتلك أحدث خطوط الإنتاج في المنطقة', 'assets/images/production/line1.jpg', 1, 'ar'),
('Our Modern Production Line', 'We have the most advanced production lines in the region', 'assets/images/production/line1.jpg', 1, 'en');

-- ------------------------------------------------------------
-- 18. جدول الصيانة (Maintenance)
-- ------------------------------------------------------------
CREATE TABLE `maintenance` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(200) NOT NULL,
    `description` text DEFAULT NULL,
    `image` varchar(255) DEFAULT NULL,
    `order` int(11) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `lang` varchar(5) DEFAULT 'en',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `maintenance` (`title`, `description`, `image`, `order`, `lang`) VALUES
('خدمات الصيانة الاحترافية', 'فريق متخصص لصيانة جميع أنواع الطابعات الصناعية', 'assets/images/maintenance/service1.jpg', 1, 'ar'),
('Professional Maintenance Services', 'Specialized team for all types of industrial printers', 'assets/images/maintenance/service1.jpg', 1, 'en');

-- ------------------------------------------------------------
-- 19. جدول إحصائيات الزوار (Visitor Stats)
-- ------------------------------------------------------------
CREATE TABLE `visitor_stats` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `visit_date` date NOT NULL,
    `page_views` int(11) DEFAULT 0,
    `unique_visitors` int(11) DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `visit_date` (`visit_date`),
    KEY `idx_visit_date` (`visit_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 20. جدول تتبع الزيارات (Page Views)
-- ------------------------------------------------------------
CREATE TABLE `page_views` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `page_url` varchar(255) DEFAULT NULL,
    `ip_address` varchar(45) DEFAULT NULL,
    `user_agent` text DEFAULT NULL,
    `referrer` text DEFAULT NULL,
    `utm_source` varchar(100) DEFAULT NULL,
    `utm_medium` varchar(100) DEFAULT NULL,
    `utm_campaign` varchar(100) DEFAULT NULL,
    `utm_term` varchar(100) DEFAULT NULL,
    `utm_content` varchar(100) DEFAULT NULL,
    `view_date` date DEFAULT NULL,
    `view_time` time DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `view_date` (`view_date`),
    KEY `utm_campaign` (`utm_campaign`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 21. جدول الحملات الإعلانية (Ad Campaigns)
-- ------------------------------------------------------------
CREATE TABLE `ad_campaigns` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(255) NOT NULL,
    `subtitle` varchar(255) DEFAULT NULL,
    `description` text DEFAULT NULL,
    `campaign_type` enum('sms','email','sales','social') DEFAULT 'sales',
    `image` varchar(255) DEFAULT NULL,
    `link` varchar(255) DEFAULT NULL,
    `link_text` varchar(100) DEFAULT NULL,
    `client_id` int(11) DEFAULT NULL,
    `is_featured` tinyint(1) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `order` int(11) DEFAULT 0,
    `start_date` datetime DEFAULT NULL,
    `end_date` datetime DEFAULT NULL,
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
    `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `ad_campaigns` (`title`, `subtitle`, `description`, `campaign_type`, `image`, `link`, `link_text`, `client_id`, `is_featured`, `status`, `order`) VALUES
('حلول الطباعة الصناعية', 'أحدث تقنيات الطباعة', 'نقدم أحدث حلول الطباعة الصناعية لتحسين كفاءة الإنتاج', 'sales', NULL, 'products.php', 'اكتشف المزيد', NULL, 1, 1, 1),
('ماكينات الترميز', 'دقة وسرعة', 'ماكينات ترميز عالية الجودة لمختلف الصناعات', 'sales', NULL, 'products.php', 'اطلب الآن', NULL, 1, 1, 2),
('خدمات الصيانة', 'دعم فني 24/7', 'خدمات صيانة احترافية لضمان استمرارية الإنتاج', 'sales', NULL, 'maintenance-request.php', 'طلب صيانة', NULL, 0, 1, 3);

-- ------------------------------------------------------------
-- 22. جدول العملاء (Clients)
-- ------------------------------------------------------------
CREATE TABLE `clients` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(255) NOT NULL,
    `logo` varchar(255) DEFAULT NULL,
    `website` varchar(255) DEFAULT NULL,
    `description` text DEFAULT NULL,
    `order` int(11) DEFAULT 0,
    `status` tinyint(1) DEFAULT 1,
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
    `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `clients` (`name`, `logo`, `website`, `description`, `order`, `status`) VALUES
('شركة التقنية المتقدمة', NULL, 'https://example1.com', 'شريك استراتيجي في مجال الحلول التقنية', 1, 1),
('مؤسسة الصناعات الحديثة', NULL, 'https://example2.com', 'من كبار عملائنا في قطاع التصنيع', 2, 1),
('شركة الهندسة المتكاملة', NULL, 'https://example3.com', 'شريك موثوق في المشاريع الهندسية', 3, 1),
('مصنع الأمل للصناعات', NULL, 'https://example4.com', 'من العملاء المميزين في قطاع الصناعات الغذائية', 4, 1),
('شركة البناء الحديث', NULL, 'https://example5.com', 'شريك استراتيجي في قطاع البناء والتشييد', 5, 1);

-- ------------------------------------------------------------
-- 23. جدول عروض الأسعار (Quotation Requests)
-- ------------------------------------------------------------
CREATE TABLE `quotation_requests` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `customer_name` varchar(255) NOT NULL,
    `company_name` varchar(255) DEFAULT NULL,
    `email` varchar(255) NOT NULL,
    `phone` varchar(50) DEFAULT NULL,
    `product` varchar(255) NOT NULL,
    `quantity` int(11) DEFAULT 1,
    `message` text DEFAULT NULL,
    `admin_reply` text DEFAULT NULL,
    `status` varchar(50) DEFAULT 'new',
    `lang` varchar(10) DEFAULT 'ar',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
    `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_email` (`email`),
    KEY `idx_status` (`status`),
    KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 24. جدول الطلبات (Orders)
-- ------------------------------------------------------------
CREATE TABLE `orders` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `order_number` varchar(50) NOT NULL,
    `customer_name` varchar(100) NOT NULL,
    `customer_email` varchar(100) NOT NULL,
    `customer_phone` varchar(20) DEFAULT NULL,
    `address` text NOT NULL,
    `items` longtext NOT NULL,
    `total` decimal(10,2) NOT NULL,
    `notes` text DEFAULT NULL,
    `status` enum('pending','processing','completed','cancelled') DEFAULT 'pending',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `order_number` (`order_number`),
    KEY `idx_status` (`status`),
    KEY `idx_email` (`customer_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 25. جدول شيفتات المستخدمين (User Shifts)
-- ------------------------------------------------------------
CREATE TABLE `user_shifts` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) NOT NULL,
    `shift_date` date NOT NULL,
    `check_in` datetime DEFAULT NULL,
    `check_out` datetime DEFAULT NULL,
    `status` enum('active','completed','missed') DEFAULT 'active',
    `notes` text DEFAULT NULL,
    `ip_address` varchar(45) DEFAULT NULL,
    `user_agent` text DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`),
    KEY `shift_date` (`shift_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 26. جدول سجل نشاطات الأدمن (Admin Activities)
-- ------------------------------------------------------------
CREATE TABLE `admin_activities` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `admin_id` int(11) NOT NULL,
    `action` varchar(100) NOT NULL,
    `details` text DEFAULT NULL,
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `admin_id` (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 27. جدول الإشعارات (Notifications)
-- ------------------------------------------------------------
CREATE TABLE `notifications` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) DEFAULT NULL,
    `type` varchar(50) NOT NULL,
    `message` text NOT NULL,
    `link` varchar(255) DEFAULT NULL,
    `is_read` tinyint(1) DEFAULT 0,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`),
    KEY `is_read` (`is_read`),
    KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 28. الفهارس النهائية
-- ------------------------------------------------------------
ALTER TABLE `products` ADD INDEX `idx_lang` (`lang`);
ALTER TABLE `products` ADD INDEX `idx_status` (`status`);
ALTER TABLE `products` ADD INDEX `idx_featured` (`featured`);

ALTER TABLE `blog_posts` ADD INDEX `idx_lang` (`lang`);
ALTER TABLE `blog_posts` ADD INDEX `idx_status` (`status`);

ALTER TABLE `maintenance_requests` ADD INDEX `idx_status` (`status`);
ALTER TABLE `maintenance_requests` ADD INDEX `idx_email` (`customer_email`);
ALTER TABLE `maintenance_requests` ADD INDEX `idx_created` (`created_at`);

ALTER TABLE `quotation_requests` ADD INDEX `idx_status` (`status`);
ALTER TABLE `quotation_requests` ADD INDEX `idx_email` (`email`);
ALTER TABLE `quotation_requests` ADD INDEX `idx_created_at` (`created_at`);

ALTER TABLE `leads` ADD INDEX `idx_status` (`status`);
ALTER TABLE `leads` ADD INDEX `idx_email` (`email`);
ALTER TABLE `leads` ADD INDEX `idx_created` (`created_at`);

ALTER TABLE `orders` ADD INDEX `idx_status` (`status`);
ALTER TABLE `orders` ADD INDEX `idx_email` (`customer_email`);
ALTER TABLE `orders` ADD INDEX `idx_order_number` (`order_number`);

ALTER TABLE `visitor_stats` ADD INDEX `idx_visit_date` (`visit_date`);
ALTER TABLE `page_views` ADD INDEX `idx_view_date` (`view_date`);
ALTER TABLE `page_views` ADD INDEX `idx_utm_campaign` (`utm_campaign`);

-- ============================================================
-- انتهى الملف - جميع الجداول مظبطة وجاهزة للعمل
-- ============================================================