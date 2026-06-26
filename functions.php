<?php
// ========== إعدادات الجلسة ==========
if (session_status() === PHP_SESSION_NONE) session_start();

// ========== دوال اللغة ==========
function getCurrentLanguage() {
    if (isset($_GET['lang'])) {
        $lang = $_GET['lang'];
        if ($lang == 'ar' || $lang == 'en') {
            $_SESSION['lang'] = $lang;
            return $lang;
        }
    }
    if (isset($_SESSION['lang'])) {
        return $_SESSION['lang'];
    }
    $_SESSION['lang'] = 'ar';
    return 'ar';
}

function setLanguage($lang) {
    if ($lang == 'ar' || $lang == 'en') {
        $_SESSION['lang'] = $lang;
        return true;
    }
    return false;
}

// ========== دوال إضافية للغة ==========
function getLangCode() {
    return getCurrentLanguage();
}

function isArabic() {
    return getCurrentLanguage() === 'ar';
}

function isEnglish() {
    return getCurrentLanguage() === 'en';
}

function getDir() {
    return isArabic() ? 'rtl' : 'ltr';
}

function getLangClass() {
    return isArabic() ? 'lang-ar' : 'lang-en';
}

function loadTranslations() {
    $lang = getCurrentLanguage();
    
    if ($lang == 'ar') {
        return [
            // ====== القائمة الرئيسية ======
            'Home' => 'الرئيسية',
            'About Us' => 'عن الشركة',
            'Products' => 'المنتجات',
            'Industries' => 'القطاعات',
            'Testimonials' => 'شهادات العملاء',
            'FAQ' => 'الأسئلة الشائعة',
            'Blog' => 'المدونة',
            'Contact' => 'اتصل بنا',
            'Contact Us' => 'اتصل بنا',
            'Get a Quote' => 'احصل على عرض',
            
            // ====== الصفحة الرئيسية (المضافة حديثاً) ======
            'Our Products' => 'منتجاتنا',
            'Discover our wide range of industrial printing and coding solutions.' => 'اكتشف مجموعتنا الواسعة من حلول الطباعة والترميز الصناعية.',
            'Industries We Serve' => 'القطاعات التي نخدمها',
            'Discover the industries where our printing solutions make a difference.' => 'اكتشف القطاعات التي تُحدث فيها حلول الطباعة لدينا فرقاً.',
            'What Our Clients Say About IEGCO' => 'ماذا يقول عملاؤنا عن IEGCO',
            'What Our Clients Say' => 'ماذا يقول عملاؤنا',
            
            // ====== الحساب ======
            'Login' => 'تسجيل الدخول',
            'Register' => 'إنشاء حساب',
            'Logout' => 'تسجيل خروج',
            'My Profile' => 'حسابي',
            'Dashboard' => 'لوحة التحكم',
            'Admin Login' => 'دخول المشرفين',
            'Email' => 'البريد الإلكتروني',
            'Password' => 'كلمة المرور',
            'Confirm Password' => 'تأكيد كلمة المرور',
            'Username' => 'اسم المستخدم',
            "Don't have an account?" => "ليس لديك حساب؟",
            'Already have an account?' => 'لديك حساب بالفعل؟',
            'Invalid email or password' => 'بريد إلكتروني أو كلمة مرور غير صحيحة',
            'Passwords do not match' => 'كلمتا المرور غير متطابقتين',
            'Username or email already exists' => 'اسم المستخدم أو البريد الإلكتروني موجود بالفعل',
            'Registration successful' => 'تم التسجيل بنجاح',
            
            // ====== أزرار ======
            'Learn More' => 'اعرف أكثر',
            'Discover More' => 'اكتشف المزيد',
            'Read More' => 'اقرأ المزيد',
            'Submit' => 'إرسال',
            'Save' => 'حفظ',
            'Edit' => 'تعديل',
            'Delete' => 'حذف',
            'View' => 'عرض',
            'Back' => 'رجوع',
            'Search' => 'بحث',
            'Filter' => 'فلترة',
            'All' => 'الكل',
            'Submit Request' => 'إرسال الطلب',
            'Send Reply' => 'إرسال رد',
            'Update' => 'تحديث',
            'Change Status' => 'تغيير الحالة',
            'Update Status' => 'تحديث الحالة',
            'Add to Cart' => 'أضف للسلة',
            'Buy Now' => 'اطلب الآن',
            'Request Quotation' => 'طلب عرض سعر',
            'Submit Quotation Request' => 'إرسال طلب عرض السعر',
            'Place Order' => 'إرسال الطلب',
            'Proceed to Checkout' => 'المتابعة للدفع',
            'Clear Cart' => 'تفريغ السلة',
            'Continue Shopping' => 'مواصلة التسوق',
            'Checkout' => 'إتمام الطلب',
            'Shopping Cart' => 'سلة المشتريات',
            'Order Summary' => 'ملخص الطلب',
            'Customer Information' => 'معلومات العميل',
            'Full Name' => 'الاسم الكامل',
            'Address' => 'العنوان',
            'Order Notes' => 'ملاحظات الطلب',
            'Back to Cart' => 'العودة للسلة',
            'Your cart is empty.' => 'سلتك فارغة.',
            'Product added to cart successfully!' => 'تم إضافة المنتج للسلة بنجاح!',
            'Failed to add product to cart.' => 'فشل إضافة المنتج للسلة.',
            'Failed to update cart.' => 'فشل تحديث السلة.',
            'Are you sure you want to remove this item?' => 'هل أنت متأكد من حذف هذا المنتج؟',
            'Are you sure you want to clear your cart?' => 'هل أنت متأكد من تفريغ السلة؟',
            'Failed to remove item.' => 'فشل حذف المنتج.',
            'Failed to clear cart.' => 'فشل تفريغ السلة.',
            'An error occurred.' => 'حدث خطأ.',
            'EGP' => 'ج.م',
            'Total' => 'الإجمالي',
            'Product' => 'المنتج',
            'Price' => 'السعر',
            'Quantity' => 'الكمية',
            'Action' => 'إجراء',
            'Notes' => 'ملاحظات',
            'Orders' => 'الطلبات',
            'Order Details' => 'تفاصيل الطلب',
            'Order Information' => 'معلومات الطلب',
            'Status' => 'الحالة',
            'Date' => 'التاريخ',
            'Pending' => 'قيد الانتظار',
            'Processing' => 'قيد المعالجة',
            'Completed' => 'مكتمل',
            'Cancelled' => 'ملغي',
            'Order #' => 'طلب رقم',
            'Customer Name' => 'اسم العميل',
            'Phone' => 'الهاتف',
            'Order Number' => 'رقم الطلب',
            'Order Items' => 'عناصر الطلب',
            'Order Status' => 'حالة الطلب',
            'Order Date' => 'تاريخ الطلب',
            'Track Order' => 'تتبع الطلب',
            'Track Your Order' => 'تتبع طلبك',
            'Check another order' => 'فحص طلب آخر',
            'Enter your order number and email to check the status of your order.' => 'أدخل رقم الطلب والبريد الإلكتروني للتحقق من حالة طلبك.',
            'No order found with these details' => 'لم يتم العثور على طلب بهذه البيانات',
            'Please enter order number and email' => 'يرجى إدخال رقم الطلب والبريد الإلكتروني',
            'Order found' => 'تم العثور على الطلب',
            'You can track your order using the order number above' => 'يمكنك تتبع طلبك باستخدام رقم الطلب أعلاه',
            
            // ====== الفوتر ======
            'Quick Links' => 'روابط سريعة',
            'Contact Info' => 'معلومات الاتصال',
            'Follow Us' => 'تابعنا',
            'All rights reserved.' => 'جميع الحقوق محفوظة.',
            
            // ====== آراء العملاء ======
            'Submit Your Testimonial' => 'أضف رأيك',
            'Your Name' => 'اسمك',
            'Your Review' => 'رأيك',
            'Rating' => 'التقييم',
            'Happy Clients' => 'عملاء سعداء',
            'Machines Installed' => 'ماكينات مركبة',
            'Countries Exported' => 'دول تم التصدير إليها',
            
            // ====== المدونة ======
            'Back to Blog' => 'رجوع للمدونة',
            'Post not found' => 'المقال غير موجود',
            'Product not found' => 'المنتج غير موجود',
            
            // ====== لوحة التحكم ======
            'Admin Dashboard' => 'لوحة تحكم المشرف',
            'Welcome' => 'مرحباً',
            'Leads' => 'العملاء المحتملين',
            'Total Products' => 'إجمالي المنتجات',
            'Total Leads' => 'إجمالي العملاء',
            'Total Visitors' => 'إجمالي الزوار',
            'new' => 'جديد',
            'Page Views' => 'عدد الزيارات',
            'Today' => 'اليوم',
            'Unique Visitors' => 'الزوار الفريدون',
            'All time' => 'كل الوقت',
            'Last 7 Days - Page Views' => 'آخر 7 أيام - عدد الزيارات',
            'Top Traffic Sources' => 'أعلى مصادر الزيارات',
            'No referrer data yet.' => 'لا توجد بيانات للإحالات بعد.',
            'visits' => 'زيارة',
            'Slides' => 'السلايدرات',
            'Users' => 'المستخدمين',
            'Production' => 'الإنتاج',
            'Maintenance' => 'الصيانة',
            'Maintenance Requests' => 'طلبات الصيانة',
            'FAQs' => 'الأسئلة الشائعة',
            'Sales Management' => 'إدارة المبيعات',
            'Sales Employees' => 'مندوبي المبيعات',
            'Sales Targets' => 'أهداف المبيعات',
            'KPIs & Overview' => 'لوحة المؤشرات',
            'Sales Dashboard' => 'لوحة تحكم المبيعات',
            'Total Sales' => 'إجمالي المبيعات',
            'Sales Count' => 'عدد المبيعات',
            'Total Customers' => 'عدد العملاء',
            'Total Products (Sales)' => 'إجمالي المنتجات',
            'Pending Quotations' => 'طلبات عروض الأسعار',
            'Sales Overview' => 'نظرة عامة على المبيعات',
            'Sales by Month' => 'المبيعات حسب الشهر',
            'Recent Sales' => 'أحدث المبيعات',
            'Recent Quotations' => 'أحدث طلبات عروض الأسعار',
            'Invoice #' => 'رقم الفاتورة',
            'Amount' => 'المبلغ',
            'Payment Status' => 'حالة الدفع',
            'Create Sale' => 'إضافة مبيعات',
            'Products Management' => 'إدارة المنتجات',
            'Quotations' => 'طلبات عروض الأسعار',
            'Sales List' => 'قائمة المبيعات',
            'Add New Product' => 'إضافة منتج جديد',
            'Product Name' => 'اسم المنتج',
            'Stock' => 'الكمية',
            'Reply' => 'رد',
            'Customer Email' => 'البريد الإلكتروني للعميل',
            'Product Details' => 'تفاصيل المنتج',
            'Request Date' => 'تاريخ الطلب',
            'Filter by Status' => 'تصفية حسب الحالة',
            'Paid' => 'مدفوع',
            'Partially Paid' => 'مدفوع جزئياً',
            'Select Product' => 'اختر المنتج',
            'Discount' => 'خصم',
            'Payment Method' => 'طريقة الدفع',
            'Cash' => 'نقدي',
            'Bank Transfer' => 'تحويل بنكي',
            'Check' => 'شيك',
            'Remove' => 'إزالة',
            'Add Another Product' => 'إضافة منتج آخر',
            'Watch Video' => 'شاهد الفيديو',
            'Production Videos' => 'فيديوهات الإنتاج',
            'Maintenance Services' => 'خدمات الصيانة',
            'Our Production Facilities' => 'مرافق الإنتاج لدينا',
            'Professional Maintenance' => 'صيانة احترافية',
            'No production content yet.' => 'لا يوجد محتوى إنتاج بعد.',
            'No maintenance content yet.' => 'لا يوجد محتوى صيانة بعد.',
            'Request Maintenance' => 'طلب صيانة',
            'Submit Maintenance Request' => 'تقديم طلب صيانة',
            'Phone Number' => 'رقم الهاتف',
            'Issue Title' => 'عنوان المشكلة',
            'Issue Description' => 'وصف المشكلة',
            'Upload Images (Optional)' => 'رفع صور (اختياري)',
            'Your request has been submitted successfully.' => 'تم إرسال طلبك بنجاح.',
            'No maintenance requests found.' => 'لا توجد طلبات صيانة.',
            'Export to Excel' => 'تصدير إلى إكسل',
            'Are you sure you want to delete this request?' => 'هل أنت متأكد من حذف هذا الطلب؟',
            'Request deleted successfully.' => 'تم حذف الطلب بنجاح.',
            'Request updated successfully.' => 'تم تحديث الطلب بنجاح.',
            'Please fill all required fields.' => 'يرجى ملء جميع الحقول المطلوبة.',
            'An error occurred. Please try again.' => 'حدث خطأ. يرجى المحاولة مرة أخرى.',
            'In Progress' => 'قيد المعالجة',
            'Replied' => 'تم الرد',
            'Resolved' => 'تم الحل',
            'Scheduled' => 'تم تحديد موعد',
            'Conversation History' => 'سجل المحادثة',
            'Reply sent successfully.' => 'تم إرسال الرد بنجاح.',
            'Status updated successfully.' => 'تم تحديث الحالة بنجاح.',
            'Request Details' => 'تفاصيل الطلب',
            'Submitted on' => 'تاريخ الإرسال',
            'Images' => 'الصور',
            'Edit Request' => 'تعديل الطلب',
            'Save Changes' => 'حفظ التغييرات',
            'Back to Site' => 'العودة للموقع',
            'Name, email or title' => 'الاسم، البريد أو العنوان',
            'No replies yet.' => 'لا توجد ردود بعد.',
            'Admin' => 'المسؤول',
            'Write your reply...' => 'اكتب ردك...',
            'Customer' => 'العميل',
            'Actions' => 'إجراءات',
            'Preferred Date & Time' => 'التاريخ والوقت المفضل',
            'Additional Message (Optional)' => 'رسالة إضافية (اختياري)',
            'Already have a request?' => 'لديك طلب مسبق؟',
            'Track your request status here' => 'تتبع حالة طلبك هنا',
            'Track Your Maintenance Request' => 'تتبع طلب الصيانة الخاص بك',
            'Enter your Request ID and Email to view the status and any updates.' => 'أدخل رقم الطلب والبريد الإلكتروني لعرض الحالة وأي تحديثات.',
            'Request ID' => 'رقم الطلب',
            'Track Request' => 'تتبع الطلب',
            'No request found with these details.' => 'لم يتم العثور على طلب بهذه البيانات.',
            'Scheduled Date' => 'الموعد المحدد',
            'Set Scheduled Date' => 'تحديد موعد',
            'Update Schedule' => 'تحديث الموعد',
            'Your Request ID is: ' => 'رقم طلبك هو: ',
            'You can track your request status using the tracking page.' => 'يمكنك تتبع حالة طلبك من خلال صفحة التتبع.',
            'Not specified' => 'غير محدد',
            'Not set' => 'لم يتم التحديد',
            'Admin Reply' => 'رد الإدارة',
            'You' => 'أنت',
            'Check another request' => 'فحص طلب آخر',
            'Your Message' => 'رسالتك',
            'Last Update' => 'آخر تحديث',
            'Fill out the form below to request a quotation for our products.' => 'املأ النموذج أدناه لطلب عرض سعر لمنتجاتنا.',
            'Company Name' => 'اسم الشركة',
            'Additional Message' => 'رسالة إضافية',
            'Please describe the product(s) you are interested in...' => 'الرجاء وصف المنتج (المنتجات) التي تهمك...',
            'Any extra information...' => 'أي معلومات إضافية...',
            'Sale created successfully. Invoice #: ' => 'تم إنشاء عملية البيع بنجاح. رقم الفاتورة: ',
            'Back to Site' => 'العودة للموقع',
            
            // ====== الإشعارات ======
            'New Notification' => 'إشعار جديد',
            'You have a new notification' => 'لديك إشعار جديد',
            'Just now' => 'الآن',
            'Now' => 'الآن',
            'year' => 'سنة',
            'years' => 'سنوات',
            'month' => 'شهر',
            'months' => 'أشهر',
            'day' => 'يوم',
            'days' => 'أيام',
            'hour' => 'ساعة',
            'hours' => 'ساعات',
            'minute' => 'دقيقة',
            'minutes' => 'دقائق',
            'Mark all as read' => 'تحديد الكل كمقروء',
            'You have new notifications' => 'لديك إشعارات جديدة',
            'New Maintenance' => 'صيانة جديدة',
            'New Quotation' => 'عرض سعر جديد',
            'New Lead' => 'عميل محتمل جديد',
            'New Order' => 'طلب جديد',
            'All Notifications' => 'جميع الإشعارات',
            'No notifications found' => 'لا توجد إشعارات',
            'Mark all as read?' => 'تأكيد تحديد الكل كمقروء؟',
            'All notifications marked as read' => 'تم تحديد جميع الإشعارات كمقروءة',
            'Error updating notifications' => 'حدث خطأ أثناء تحديث الإشعارات',
            'All quiet!' => 'كل شيء هادئ!',
            'New' => 'جديد',
            'View all notifications' => 'عرض جميع الإشعارات',
            'Notifications' => 'الإشعارات',
            'Main' => 'الرئيسية',
            'Content' => 'المحتوى',
            'Account' => 'الحساب',
            'Remember me' => 'تذكرني',
            'Forgot password?' => 'نسيت كلمة المرور؟',
            'Enter your username' => 'أدخل اسم المستخدم',
            'Enter your password' => 'أدخل كلمة المرور',
            'Enter your email' => 'أدخل البريد الإلكتروني',
            'Demo Credentials' => 'بيانات الدخول التجريبية',
            'Role' => 'الصلاحية',
            'Manage' => 'إدارة',
            'Quick Access' => 'وصول سريع',
            'Recent Activity' => 'آخر النشاطات',
            'No recent activity' => 'لا توجد نشاطات حديثة',
            'Last 7 Days' => 'آخر 7 أيام',
            'Last 6 Months' => 'آخر 6 شهور',
            'Views' => 'زيارات',
            'Sales' => 'المبيعات',
            'Settings' => 'الإعدادات',
            'Users Management' => 'إدارة المستخدمين',
            'Products Management' => 'إدارة المنتجات',
            'User Shifts' => 'شيفتات المستخدمين',
            'Shift Log' => 'سجل الشيفتات',
            'Maintenance Dashboard' => 'لوحة الصيانة',
            'Sales Dashboard' => 'لوحة المبيعات',
            'Production Dashboard' => 'لوحة الإنتاج',
            'Production Management' => 'إدارة الإنتاج',
            
            // ====== تتبع عروض الأسعار ======
            'Track Quotation' => 'تتبع عرض السعر',
            'Track your quotation status' => 'تتبع حالة عرض السعر الخاص بك',
            'Enter your email or quotation ID to track your quotation status' => 'أدخل بريدك الإلكتروني أو رقم الطلب لتتبع حالة عرض السعر الخاص بك',
            'Track Quotation Request' => 'تتبع طلب عرض السعر',
            'Quotation ID' => 'رقم الطلب',
            'Quotation Details' => 'تفاصيل طلب عرض السعر',
            'Customer Tracking Link' => 'رابط تتبع الطلب للعميل',
            'No email for this request' => 'لا يوجد بريد إلكتروني لهذا الطلب',
            'Tracking by ID' => 'التتبع برقم الطلب',
            'Tracking by Email' => 'التتبع بالبريد الإلكتروني',
            
            // ====== المزيد ======
            'Add New Quotation Request' => 'إضافة طلب عرض سعر جديد',
            'Quotation Request Details' => 'تفاصيل طلب عرض السعر',
            'Reply to Quotation Request' => 'الرد على طلب عرض السعر',
            'View Quotation Request' => 'عرض طلب عرض السعر',
            'Quotation Requests' => 'طلبات عروض الأسعار',
            'No quotation requests' => 'لا توجد طلبات عروض أسعار',
            'New Quotation Request' => 'طلب عرض سعر جديد',
            'Quotation Request' => 'طلب عرض سعر',
            'Customer Quotation' => 'عرض سعر للعميل',
        ];
    }
    
    // ====== الترجمات الإنجليزية ======
    return [
        // ====== القائمة الرئيسية ======
        'Home' => 'Home',
        'About Us' => 'About Us',
        'Products' => 'Products',
        'Industries' => 'Industries',
        'Testimonials' => 'Testimonials',
        'FAQ' => 'FAQ',
        'Blog' => 'Blog',
        'Contact' => 'Contact',
        'Contact Us' => 'Contact Us',
        'Get a Quote' => 'Get a Quote',
        
        // ====== الصفحة الرئيسية ======
        'Our Products' => 'Our Products',
        'Discover our wide range of industrial printing and coding solutions.' => 'Discover our wide range of industrial printing and coding solutions.',
        'Industries We Serve' => 'Industries We Serve',
        'Discover the industries where our printing solutions make a difference.' => 'Discover the industries where our printing solutions make a difference.',
        'What Our Clients Say About IEGCO' => 'What Our Clients Say About IEGCO',
        'What Our Clients Say' => 'What Our Clients Say',
        
        // ====== الحساب ======
        'Login' => 'Login',
        'Register' => 'Register',
        'Logout' => 'Logout',
        'My Profile' => 'My Profile',
        'Dashboard' => 'Dashboard',
        'Admin Login' => 'Admin Login',
        'Email' => 'Email',
        'Password' => 'Password',
        'Confirm Password' => 'Confirm Password',
        'Username' => 'Username',
        "Don't have an account?" => "Don't have an account?",
        'Already have an account?' => 'Already have an account?',
        'Invalid email or password' => 'Invalid email or password',
        'Passwords do not match' => 'Passwords do not match',
        'Username or email already exists' => 'Username or email already exists',
        'Registration successful' => 'Registration successful',
        
        // ====== أزرار ======
        'Learn More' => 'Learn More',
        'Discover More' => 'Discover More',
        'Read More' => 'Read More',
        'Submit' => 'Submit',
        'Save' => 'Save',
        'Edit' => 'Edit',
        'Delete' => 'Delete',
        'View' => 'View',
        'Back' => 'Back',
        'Search' => 'Search',
        'Filter' => 'Filter',
        'All' => 'All',
        'Submit Request' => 'Submit Request',
        'Send Reply' => 'Send Reply',
        'Update' => 'Update',
        'Change Status' => 'Change Status',
        'Update Status' => 'Update Status',
        'Add to Cart' => 'Add to Cart',
        'Buy Now' => 'Buy Now',
        'Request Quotation' => 'Request Quotation',
        'Submit Quotation Request' => 'Submit Quotation Request',
        'Place Order' => 'Place Order',
        'Proceed to Checkout' => 'Proceed to Checkout',
        'Clear Cart' => 'Clear Cart',
        'Continue Shopping' => 'Continue Shopping',
        'Checkout' => 'Checkout',
        'Shopping Cart' => 'Shopping Cart',
        'Order Summary' => 'Order Summary',
        'Customer Information' => 'Customer Information',
        'Full Name' => 'Full Name',
        'Address' => 'Address',
        'Order Notes' => 'Order Notes',
        'Back to Cart' => 'Back to Cart',
        'Your cart is empty.' => 'Your cart is empty.',
        'Product added to cart successfully!' => 'Product added to cart successfully!',
        'Failed to add product to cart.' => 'Failed to add product to cart.',
        'Failed to update cart.' => 'Failed to update cart.',
        'Are you sure you want to remove this item?' => 'Are you sure you want to remove this item?',
        'Are you sure you want to clear your cart?' => 'Are you sure you want to clear your cart?',
        'Failed to remove item.' => 'Failed to remove item.',
        'Failed to clear cart.' => 'Failed to clear cart.',
        'An error occurred.' => 'An error occurred.',
        'EGP' => 'EGP',
        'Total' => 'Total',
        'Product' => 'Product',
        'Price' => 'Price',
        'Quantity' => 'Quantity',
        'Action' => 'Action',
        'Notes' => 'Notes',
        'Orders' => 'Orders',
        'Order Details' => 'Order Details',
        'Order Information' => 'Order Information',
        'Status' => 'Status',
        'Date' => 'Date',
        'Pending' => 'Pending',
        'Processing' => 'Processing',
        'Completed' => 'Completed',
        'Cancelled' => 'Cancelled',
        'Order #' => 'Order #',
        'Customer Name' => 'Customer Name',
        'Phone' => 'Phone',
        'Order Number' => 'Order Number',
        'Order Items' => 'Order Items',
        'Order Status' => 'Order Status',
        'Order Date' => 'Order Date',
        'Track Order' => 'Track Order',
        'Track Your Order' => 'Track Your Order',
        'Check another order' => 'Check another order',
        'Enter your order number and email to check the status of your order.' => 'Enter your order number and email to check the status of your order.',
        'No order found with these details' => 'No order found with these details',
        'Please enter order number and email' => 'Please enter order number and email',
        'Order found' => 'Order found',
        'You can track your order using the order number above' => 'You can track your order using the order number above',
        
        // ====== الفوتر ======
        'Quick Links' => 'Quick Links',
        'Contact Info' => 'Contact Info',
        'Follow Us' => 'Follow Us',
        'All rights reserved.' => 'All rights reserved.',
        
        // ====== آراء العملاء ======
        'Submit Your Testimonial' => 'Submit Your Testimonial',
        'Your Name' => 'Your Name',
        'Your Review' => 'Your Review',
        'Rating' => 'Rating',
        'Happy Clients' => 'Happy Clients',
        'Machines Installed' => 'Machines Installed',
        'Countries Exported' => 'Countries Exported',
        
        // ====== المدونة ======
        'Back to Blog' => 'Back to Blog',
        'Post not found' => 'Post not found',
        'Product not found' => 'Product not found',
        
        // ====== لوحة التحكم ======
        'Admin Dashboard' => 'Admin Dashboard',
        'Welcome' => 'Welcome',
        'Leads' => 'Leads',
        'Total Products' => 'Total Products',
        'Total Leads' => 'Total Leads',
        'Total Visitors' => 'Total Visitors',
        'new' => 'new',
        'Page Views' => 'Page Views',
        'Today' => 'Today',
        'Unique Visitors' => 'Unique Visitors',
        'All time' => 'All time',
        'Last 7 Days - Page Views' => 'Last 7 Days - Page Views',
        'Top Traffic Sources' => 'Top Traffic Sources',
        'No referrer data yet.' => 'No referrer data yet.',
        'visits' => 'visits',
        'Slides' => 'Slides',
        'Users' => 'Users',
        'Production' => 'Production',
        'Maintenance' => 'Maintenance',
        'Maintenance Requests' => 'Maintenance Requests',
        'FAQs' => 'FAQs',
        'Sales Management' => 'Sales Management',
        'Sales Employees' => 'Sales Employees',
        'Sales Targets' => 'Sales Targets',
        'KPIs & Overview' => 'KPIs & Overview',
        'Sales Dashboard' => 'Sales Dashboard',
        'Total Sales' => 'Total Sales',
        'Sales Count' => 'Sales Count',
        'Total Customers' => 'Total Customers',
        'Total Products (Sales)' => 'Total Products',
        'Pending Quotations' => 'Pending Quotations',
        'Sales Overview' => 'Sales Overview',
        'Sales by Month' => 'Sales by Month',
        'Recent Sales' => 'Recent Sales',
        'Recent Quotations' => 'Recent Quotations',
        'Invoice #' => 'Invoice #',
        'Amount' => 'Amount',
        'Payment Status' => 'Payment Status',
        'Create Sale' => 'Create Sale',
        'Products Management' => 'Products Management',
        'Quotations' => 'Quotations',
        'Sales List' => 'Sales List',
        'Add New Product' => 'Add New Product',
        'Product Name' => 'Product Name',
        'Stock' => 'Stock',
        'Reply' => 'Reply',
        'Customer Email' => 'Customer Email',
        'Product Details' => 'Product Details',
        'Request Date' => 'Request Date',
        'Filter by Status' => 'Filter by Status',
        'Paid' => 'Paid',
        'Partially Paid' => 'Partially Paid',
        'Select Product' => 'Select Product',
        'Discount' => 'Discount',
        'Payment Method' => 'Payment Method',
        'Cash' => 'Cash',
        'Bank Transfer' => 'Bank Transfer',
        'Check' => 'Check',
        'Remove' => 'Remove',
        'Add Another Product' => 'Add Another Product',
        'Watch Video' => 'Watch Video',
        'Production Videos' => 'Production Videos',
        'Maintenance Services' => 'Maintenance Services',
        'Our Production Facilities' => 'Our Production Facilities',
        'Professional Maintenance' => 'Professional Maintenance',
        'No production content yet.' => 'No production content yet.',
        'No maintenance content yet.' => 'No maintenance content yet.',
        'Request Maintenance' => 'Request Maintenance',
        'Submit Maintenance Request' => 'Submit Maintenance Request',
        'Phone Number' => 'Phone Number',
        'Issue Title' => 'Issue Title',
        'Issue Description' => 'Issue Description',
        'Upload Images (Optional)' => 'Upload Images (Optional)',
        'Your request has been submitted successfully.' => 'Your request has been submitted successfully.',
        'No maintenance requests found.' => 'No maintenance requests found.',
        'Export to Excel' => 'Export to Excel',
        'Are you sure you want to delete this request?' => 'Are you sure you want to delete this request?',
        'Request deleted successfully.' => 'Request deleted successfully.',
        'Request updated successfully.' => 'Request updated successfully.',
        'Please fill all required fields.' => 'Please fill all required fields.',
        'An error occurred. Please try again.' => 'An error occurred. Please try again.',
        'In Progress' => 'In Progress',
        'Replied' => 'Replied',
        'Resolved' => 'Resolved',
        'Scheduled' => 'Scheduled',
        'Conversation History' => 'Conversation History',
        'Reply sent successfully.' => 'Reply sent successfully.',
        'Status updated successfully.' => 'Status updated successfully.',
        'Request Details' => 'Request Details',
        'Submitted on' => 'Submitted on',
        'Images' => 'Images',
        'Edit Request' => 'Edit Request',
        'Save Changes' => 'Save Changes',
        'Back to Site' => 'Back to Site',
        'Name, email or title' => 'Name, email or title',
        'No replies yet.' => 'No replies yet.',
        'Admin' => 'Admin',
        'Write your reply...' => 'Write your reply...',
        'Customer' => 'Customer',
        'Actions' => 'Actions',
        'Preferred Date & Time' => 'Preferred Date & Time',
        'Additional Message (Optional)' => 'Additional Message (Optional)',
        'Already have a request?' => 'Already have a request?',
        'Track your request status here' => 'Track your request status here',
        'Track Your Maintenance Request' => 'Track Your Maintenance Request',
        'Enter your Request ID and Email to view the status and any updates.' => 'Enter your Request ID and Email to view the status and any updates.',
        'Request ID' => 'Request ID',
        'Track Request' => 'Track Request',
        'No request found with these details.' => 'No request found with these details.',
        'Scheduled Date' => 'Scheduled Date',
        'Set Scheduled Date' => 'Set Scheduled Date',
        'Update Schedule' => 'Update Schedule',
        'Your Request ID is: ' => 'Your Request ID is: ',
        'You can track your request status using the tracking page.' => 'You can track your request status using the tracking page.',
        'Not specified' => 'Not specified',
        'Not set' => 'Not set',
        'Admin Reply' => 'Admin Reply',
        'You' => 'You',
        'Check another request' => 'Check another request',
        'Your Message' => 'Your Message',
        'Last Update' => 'Last Update',
        'Fill out the form below to request a quotation for our products.' => 'Fill out the form below to request a quotation for our products.',
        'Company Name' => 'Company Name',
        'Additional Message' => 'Additional Message',
        'Please describe the product(s) you are interested in...' => 'Please describe the product(s) you are interested in...',
        'Any extra information...' => 'Any extra information...',
        'Sale created successfully. Invoice #: ' => 'Sale created successfully. Invoice #: ',
        'Back to Site' => 'Back to Site',
        
        // ====== الإشعارات ======
        'New Notification' => 'New Notification',
        'You have a new notification' => 'You have a new notification',
        'Just now' => 'Just now',
        'Now' => 'Now',
        'year' => 'year',
        'years' => 'years',
        'month' => 'month',
        'months' => 'months',
        'day' => 'day',
        'days' => 'days',
        'hour' => 'hour',
        'hours' => 'hours',
        'minute' => 'minute',
        'minutes' => 'minutes',
        'Mark all as read' => 'Mark all as read',
        'You have new notifications' => 'You have new notifications',
        'New Maintenance' => 'New Maintenance',
        'New Quotation' => 'New Quotation',
        'New Lead' => 'New Lead',
        'New Order' => 'New Order',
        'All Notifications' => 'All Notifications',
        'No notifications found' => 'No notifications found',
        'Mark all as read?' => 'Mark all as read?',
        'All notifications marked as read' => 'All notifications marked as read',
        'Error updating notifications' => 'Error updating notifications',
        'All quiet!' => 'All quiet!',
        'New' => 'New',
        'View all notifications' => 'View all notifications',
        'Notifications' => 'Notifications',
        'Main' => 'Main',
        'Content' => 'Content',
        'Account' => 'Account',
        'Remember me' => 'Remember me',
        'Forgot password?' => 'Forgot password?',
        'Enter your username' => 'Enter your username',
        'Enter your password' => 'Enter your password',
        'Enter your email' => 'Enter your email',
        'Demo Credentials' => 'Demo Credentials',
        'Role' => 'Role',
        'Manage' => 'Manage',
        'Quick Access' => 'Quick Access',
        'Recent Activity' => 'Recent Activity',
        'No recent activity' => 'No recent activity',
        'Last 7 Days' => 'Last 7 Days',
        'Last 6 Months' => 'Last 6 Months',
        'Views' => 'Views',
        'Sales' => 'Sales',
        'Settings' => 'Settings',
        'Users Management' => 'Users Management',
        'Products Management' => 'Products Management',
        'User Shifts' => 'User Shifts',
        'Shift Log' => 'Shift Log',
        'Maintenance Dashboard' => 'Maintenance Dashboard',
        'Sales Dashboard' => 'Sales Dashboard',
        'Production Dashboard' => 'Production Dashboard',
        'Production Management' => 'Production Management',
        
        // ====== تتبع عروض الأسعار ======
        'Track Quotation' => 'Track Quotation',
        'Track your quotation status' => 'Track your quotation status',
        'Enter your email or quotation ID to track your quotation status' => 'Enter your email or quotation ID to track your quotation status',
        'Track Quotation Request' => 'Track Quotation Request',
        'Quotation ID' => 'Quotation ID',
        'Quotation Details' => 'Quotation Details',
        'Customer Tracking Link' => 'Customer Tracking Link',
        'No email for this request' => 'No email for this request',
        'Tracking by ID' => 'Tracking by ID',
        'Tracking by Email' => 'Tracking by Email',
        
        // ====== المزيد ======
        'Add New Quotation Request' => 'Add New Quotation Request',
        'Quotation Request Details' => 'Quotation Request Details',
        'Reply to Quotation Request' => 'Reply to Quotation Request',
        'View Quotation Request' => 'View Quotation Request',
        'Quotation Requests' => 'Quotation Requests',
        'No quotation requests' => 'No quotation requests',
        'New Quotation Request' => 'New Quotation Request',
        'Quotation Request' => 'Quotation Request',
        'Customer Quotation' => 'Customer Quotation',
    ];
}

if (!function_exists('__')) {
    function __($key) {
        static $translations = null;
        if ($translations === null) {
            $translations = loadTranslations();
        }
        return isset($translations[$key]) ? $translations[$key] : $key;
    }
}

if (!function_exists('__e')) {
    function __e($key) {
        echo __($key);
    }
}

// ============================================================
// ====== دوال المستخدمين والصلاحيات ======
// ============================================================

function isLoggedIn() { 
    return isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0; 
}

function getCurrentUser() { 
    global $pdo; 
    if (!isLoggedIn()) return null; 
    try { 
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?"); 
        $stmt->execute([$_SESSION['user_id']]); 
        return $stmt->fetch(); 
    } catch (PDOException $e) { 
        return null; 
    } 
}

function getUserRole($user_id = null) {
    global $pdo;
    if ($user_id === null) {
        if (!isLoggedIn()) return null;
        $user_id = $_SESSION['user_id'];
    }
    try {
        $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        return $user ? $user['role'] : null;
    } catch (PDOException $e) {
        return null;
    }
}

function isAdmin() {
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
        return true;
    }
    if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
        return false;
    }
    $user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'];
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        if ($user && isset($user['role'])) {
            $_SESSION['role'] = $user['role'];
            return $user['role'] === 'admin';
        }
        return false;
    } catch (Exception $e) {
        return false;
    }
}

function isSalesManager() {
    if (!isLoggedIn()) return false;
    $role = getUserRole($_SESSION['user_id']);
    return $role === 'admin' || $role === 'sales_manager' || $role === 'sales';
}

function isMaintenanceManager() {
    if (!isLoggedIn()) return false;
    $role = getUserRole($_SESSION['user_id']);
    return $role === 'admin' || $role === 'maintenance_manager' || $role === 'maintenance';
}

function isProductionManager() {
    if (!isLoggedIn()) return false;
    $role = getUserRole($_SESSION['user_id']);
    return $role === 'admin' || $role === 'production_manager' || $role === 'production';
}

function canAccessMaintenance() {
    return isAdmin() || isMaintenanceManager();
}

function canAccessSales() {
    return isAdmin() || isSalesManager();
}

function canAccessProduction() {
    return isAdmin() || isProductionManager();
}

function isViewer() {
    if (!isLoggedIn()) return false;
    $role = getUserRole($_SESSION['user_id']);
    return $role === 'viewer';
}

function loginUser($username, $password) { 
    global $pdo; 
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?"); 
    $stmt->execute([$username, $username]); 
    $user = $stmt->fetch(); 
    if ($user && password_verify($password, $user['password'])) { 
        $_SESSION['user_id'] = $user['id']; 
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'] ?? $user['username'];
        $_SESSION['admin_id'] = $user['id'];
        return true; 
    } 
    return false; 
}

function registerUser($username, $email, $password, $role = 'viewer') { 
    global $pdo; 
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?"); 
    $stmt->execute([$username]); 
    if ($stmt->fetch()) return 'username_exists'; 
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?"); 
    $stmt->execute([$email]); 
    if ($stmt->fetch()) return 'email_exists'; 
    $hash = password_hash($password, PASSWORD_DEFAULT); 
    try { 
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)"); 
        $stmt->execute([$username, $email, $hash, $role]); 
        return true; 
    } catch (PDOException $e) { 
        return false; 
    } 
}

function logoutUser() { 
    session_destroy(); 
}

// ============================================================
// ====== دوال المنتجات ======
// ============================================================
function getAllProducts($limit = null) { 
    global $pdo; 
    $lang = getCurrentLanguage(); 
    $sql = "SELECT * FROM products WHERE lang = ? ORDER BY id DESC"; 
    if ($limit) $sql .= " LIMIT " . (int)$limit; 
    $stmt = $pdo->prepare($sql); 
    $stmt->execute([$lang]); 
    return $stmt->fetchAll(); 
}

function getProductBySlug($slug) { 
    global $pdo; 
    $lang = getCurrentLanguage(); 
    $stmt = $pdo->prepare("SELECT * FROM products WHERE slug = ? AND lang = ?"); 
    $stmt->execute([$slug, $lang]); 
    $product = $stmt->fetch(); 
    if (!$product && $lang != 'ar') { 
        $stmt = $pdo->prepare("SELECT * FROM products WHERE slug = ? AND lang = 'ar'"); 
        $stmt->execute([$slug]); 
        $product = $stmt->fetch(); 
    } 
    return $product; 
}

function incrementProductViews($product_id) { 
    global $pdo; 
    try { 
        $stmt = $pdo->prepare("UPDATE products SET views = views + 1 WHERE id = ?"); 
        $stmt->execute([$product_id]); 
    } catch (PDOException $e) {} 
}

// ============================================================
// ====== دوال المدونة ======
// ============================================================
function getBlogPosts($limit = null) { 
    global $pdo; 
    $lang = getCurrentLanguage(); 
    $sql = "SELECT * FROM blog_posts WHERE lang = ? ORDER BY created_at DESC"; 
    if ($limit) $sql .= " LIMIT " . (int)$limit; 
    $stmt = $pdo->prepare($sql); 
    $stmt->execute([$lang]); 
    return $stmt->fetchAll(); 
}

function getPostBySlug($slug) { 
    global $pdo; 
    $lang = getCurrentLanguage(); 
    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE slug = ? AND lang = ?"); 
    $stmt->execute([$slug, $lang]); 
    $post = $stmt->fetch(); 
    if (!$post && $lang != 'ar') { 
        $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE slug = ? AND lang = 'ar'"); 
        $stmt->execute([$slug]); 
        $post = $stmt->fetch(); 
    } 
    return $post; 
}

function incrementPostViews($post_id) { 
    global $pdo; 
    try { 
        $stmt = $pdo->prepare("UPDATE blog_posts SET views = views + 1 WHERE id = ?"); 
        $stmt->execute([$post_id]); 
    } catch (PDOException $e) {} 
}

// ============================================================
// ====== دوال السلايدر ======
// ============================================================
function getActiveSlides() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM slides WHERE status = 1 ORDER BY `order` ASC");
        $slides = $stmt->fetchAll();
        foreach ($slides as &$slide) {
            if (!empty($slide['image_path'])) {
                $path = $slide['image_path'];
                if (strpos($path, 'http://') !== 0 && strpos($path, 'https://') !== 0 && strpos($path, '/') !== 0 && strpos($path, 'assets/') !== 0) {
                    $slide['image_path'] = 'assets/uploads/slides/' . $path;
                }
            }
        }
        return $slides;
    } catch (PDOException $e) {
        return [];
    }
}

// ============================================================
// ====== دوال القطاعات ======
// ============================================================
function getAllIndustries() { 
    global $pdo; 
    $lang = getCurrentLanguage(); 
    $stmt = $pdo->prepare("SELECT * FROM industries WHERE status = 1 AND lang = ? ORDER BY `order` ASC"); 
    $stmt->execute([$lang]); 
    return $stmt->fetchAll(); 
}

// ============================================================
// ====== دوال الأسئلة الشائعة ======
// ============================================================
function getActiveFaqs($limit = null) { 
    global $pdo; 
    $lang = getCurrentLanguage(); 
    $sql = "SELECT * FROM faqs WHERE status = 1 AND lang = ? ORDER BY `order` ASC"; 
    if ($limit) $sql .= " LIMIT " . (int)$limit; 
    $stmt = $pdo->prepare($sql); 
    $stmt->execute([$lang]); 
    return $stmt->fetchAll(); 
}

// ============================================================
// ====== دوال آراء العملاء ======
// ============================================================
function getActiveTestimonials($limit = null) { 
    global $pdo; 
    $lang = getCurrentLanguage(); 
    $sql = "SELECT * FROM testimonials WHERE status = 1 AND lang = ? ORDER BY `order` ASC"; 
    if ($limit) $sql .= " LIMIT " . (int)$limit; 
    $stmt = $pdo->prepare($sql); 
    $stmt->execute([$lang]); 
    return $stmt->fetchAll(); 
}

function addSubmittedTestimonial($data) { 
    global $pdo; 
    $lang = getCurrentLanguage(); 
    $stmt = $pdo->prepare("INSERT INTO testimonials (client_name, client_position, client_company, content, rating, status, `order`, lang) VALUES (?, ?, ?, ?, ?, 0, 0, ?)"); 
    return $stmt->execute([$data['name'], $data['position'], $data['company'], $data['content'], $data['rating'], $lang]); 
}

// ============================================================
// ====== دوال محتويات الصفحات ======
// ============================================================
function getPageContent($page, $section, $default = '') { 
    global $pdo; 
    $lang = getCurrentLanguage(); 
    try { 
        $stmt = $pdo->prepare("SELECT content FROM page_contents WHERE page = ? AND section = ? AND language_code = ?"); 
        $stmt->execute([$page, $section, $lang]); 
        $row = $stmt->fetch(); 
        if ($row) return $row['content']; 
        if ($lang != 'en') { 
            $stmt = $pdo->prepare("SELECT content FROM page_contents WHERE page = ? AND section = ? AND language_code = 'en'"); 
            $stmt->execute([$page, $section]); 
            $row = $stmt->fetch(); 
            if ($row) return $row['content']; 
        } 
        return $default; 
    } catch (PDOException $e) { 
        return $default; 
    } 
}

// ============================================================
// ====== دوال الإعدادات ======
// ============================================================
function getSetting($key, $default = '') { 
    global $pdo; 
    try { 
        $stmt = $pdo->prepare("SELECT value FROM settings WHERE key_name = ?"); 
        $stmt->execute([$key]); 
        $result = $stmt->fetch(); 
        return $result ? $result['value'] : $default; 
    } catch (PDOException $e) { 
        return $default; 
    } 
}

function updateSetting($key, $value) { 
    global $pdo; 
    $stmt = $pdo->prepare("INSERT INTO settings (key_name, value) VALUES (?, ?) ON DUPLICATE KEY UPDATE value = ?"); 
    return $stmt->execute([$key, $value, $value]); 
}

function getActiveSections() { 
    global $pdo; 
    try { 
        $stmt = $pdo->query("SELECT * FROM page_sections WHERE status = 1 ORDER BY `order` ASC"); 
        return $stmt->fetchAll(); 
    } catch (PDOException $e) { 
        return []; 
    } 
}

// ============================================================
// ====== دوال الإنتاج والصيانة ======
// ============================================================
function getAllProduction($limit = null) { 
    global $pdo; 
    try { 
        $check = $pdo->query("SHOW TABLES LIKE 'production'"); 
        if ($check->rowCount() == 0) return []; 
    } catch (PDOException $e) { 
        return []; 
    } 
    $sql = "SELECT * FROM production WHERE status = 1 ORDER BY `order` ASC"; 
    if ($limit) $sql .= " LIMIT " . (int)$limit; 
    $stmt = $pdo->prepare($sql); 
    $stmt->execute(); 
    return $stmt->fetchAll(); 
}

function getAllMaintenance($limit = null) { 
    global $pdo; 
    try { 
        $check = $pdo->query("SHOW TABLES LIKE 'maintenance'"); 
        if ($check->rowCount() == 0) return []; 
    } catch (PDOException $e) { 
        return []; 
    } 
    $sql = "SELECT * FROM maintenance WHERE status = 1 ORDER BY `order` ASC"; 
    if ($limit) $sql .= " LIMIT " . (int)$limit; 
    $stmt = $pdo->prepare($sql); 
    $stmt->execute(); 
    return $stmt->fetchAll(); 
}

// ============================================================
// ====== دوال الإحصائيات ======
// ============================================================
function initVisitorStats() {
    global $pdo;
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS `visitor_stats` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `visit_date` date NOT NULL,
            `page_views` int(11) DEFAULT 0,
            `unique_visitors` int(11) DEFAULT 0,
            PRIMARY KEY (`id`),
            UNIQUE KEY `visit_date` (`visit_date`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    } catch (PDOException $e) { }
    
    $today = date('Y-m-d');
    $session_key = 'visitor_' . $today;
    
    if (!isset($_SESSION[$session_key])) {
        $_SESSION[$session_key] = true;
        try {
            $stmt = $pdo->prepare("INSERT INTO visitor_stats (visit_date, unique_visitors, page_views) VALUES (?, 1, 1) ON DUPLICATE KEY UPDATE unique_visitors = unique_visitors + 1, page_views = page_views + 1");
            $stmt->execute([$today]);
        } catch (PDOException $e) { }
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE visitor_stats SET page_views = page_views + 1 WHERE visit_date = ?");
            $stmt->execute([$today]);
        } catch (PDOException $e) { }
    }
}

function getTotalPageViews() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT SUM(page_views) as total FROM visitor_stats");
        $row = $stmt->fetch();
        return $row['total'] ?? 0;
    } catch (PDOException $e) {
        return 0;
    }
}

function getTodayPageViews() {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT page_views FROM visitor_stats WHERE visit_date = ?");
        $stmt->execute([date('Y-m-d')]);
        $row = $stmt->fetch();
        return $row['page_views'] ?? 0;
    } catch (PDOException $e) {
        return 0;
    }
}

function getTotalUniqueVisitors() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT SUM(unique_visitors) as total FROM visitor_stats");
        $row = $stmt->fetch();
        return $row['total'] ?? 0;
    } catch (PDOException $e) {
        return 0;
    }
}

function getTodayUniqueVisitors() {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT unique_visitors FROM visitor_stats WHERE visit_date = ?");
        $stmt->execute([date('Y-m-d')]);
        $row = $stmt->fetch();
        return $row['unique_visitors'] ?? 0;
    } catch (PDOException $e) {
        return 0;
    }
}

// ============================================================
// ====== دوال العملاء المحتملين ======
// ============================================================
function sendLeadNotification($lead) { 
    $to = 'info@iegco.com'; 
    $subject = 'New lead from IEGCO website'; 
    $message = "New lead received:\n\nName: " . $lead['name'] . "\nEmail: " . $lead['email'] . "\nPhone: " . ($lead['phone'] ?? 'Not provided') . "\nMessage: " . $lead['message']; 
    $headers = "From: noreply@iegco.com\r\nReply-To: " . $lead['email']; 
    return mail($to, $subject, $message, $headers); 
}

// ============================================================
// ====== دوال الإشعارات ======
// ============================================================

function clearNotification($type) {
    global $pdo;
    
    try {
        if (!$pdo) return false;
        
        switch ($type) {
            case 'maintenance':
                $pdo->exec("UPDATE maintenance_requests SET status = 'read' WHERE status IN ('new', 'pending')");
                break;
            case 'quotations':
                $pdo->exec("UPDATE quotation_requests SET status = 'read' WHERE status IN ('new', 'pending')");
                break;
            case 'leads':
                $pdo->exec("UPDATE leads SET status = 'read' WHERE status = 'new'");
                break;
            case 'orders':
                $pdo->exec("UPDATE orders SET status = 'read' WHERE status = 'pending'");
                break;
            case 'all':
            default:
                $pdo->exec("UPDATE maintenance_requests SET status = 'read' WHERE status IN ('new', 'pending')");
                $pdo->exec("UPDATE quotation_requests SET status = 'read' WHERE status IN ('new', 'pending')");
                $pdo->exec("UPDATE leads SET status = 'read' WHERE status = 'new'");
                $pdo->exec("UPDATE orders SET status = 'read' WHERE status = 'pending'");
                break;
        }
        
        $_SESSION['notifications_cleared'] = true;
        $_SESSION['last_clear_time'] = time();
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

function getNotificationCounts() {
    global $pdo;
    try {
        if (!$pdo) {
            return ['maintenance' => 0, 'quotations' => 0, 'leads' => 0, 'orders' => 0, 'total' => 0];
        }
        
        $tables = [];
        try {
            $stmt = $pdo->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            return ['maintenance' => 0, 'quotations' => 0, 'leads' => 0, 'orders' => 0, 'total' => 0];
        }
        
        $counts = ['maintenance' => 0, 'quotations' => 0, 'leads' => 0, 'orders' => 0];
        
        if (in_array('maintenance_requests', $tables)) {
            $stmt = $pdo->query("SELECT COUNT(*) FROM maintenance_requests WHERE status IN ('new', 'pending')");
            if ($stmt) $counts['maintenance'] = (int)$stmt->fetchColumn();
        }
        if (in_array('quotation_requests', $tables)) {
            $stmt = $pdo->query("SELECT COUNT(*) FROM quotation_requests WHERE status IN ('new', 'pending')");
            if ($stmt) $counts['quotations'] = (int)$stmt->fetchColumn();
        }
        if (in_array('leads', $tables)) {
            $stmt = $pdo->query("SELECT COUNT(*) FROM leads WHERE status = 'new'");
            if ($stmt) $counts['leads'] = (int)$stmt->fetchColumn();
        }
        if (in_array('orders', $tables)) {
            $stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
            if ($stmt) $counts['orders'] = (int)$stmt->fetchColumn();
        }
        
        $counts['total'] = array_sum($counts);
        return $counts;
    } catch (PDOException $e) {
        return ['maintenance' => 0, 'quotations' => 0, 'leads' => 0, 'orders' => 0, 'total' => 0];
    }
}

function getTotalNotifications() {
    $counts = getNotificationCounts();
    return $counts['total'] ?? 0;
}

function getNotificationDetails($limit = 5) {
    global $pdo;
    $items = [];
    $lang = getCurrentLanguage();
    
    try {
        if (!$pdo) return [];
        
        try {
            $stmt = $pdo->prepare("SELECT id, name, created_at FROM maintenance_requests WHERE status IN ('new', 'pending') ORDER BY created_at DESC LIMIT " . (int)$limit);
            if ($stmt) {
                $stmt->execute();
                while ($row = $stmt->fetch()) {
                    $items[] = [
                        'id' => $row['id'],
                        'type' => 'maintenance',
                        'icon' => 'fa-tools',
                        'text' => ($lang == 'ar' ? 'طلب صيانة جديد: ' : 'New Maintenance: ') . htmlspecialchars($row['name']),
                        'link' => 'admin/maintenance-requests.php?id=' . $row['id'],
                        'time' => time_elapsed($row['created_at']),
                        'time_raw' => $row['created_at']
                    ];
                }
            }
        } catch (PDOException $e) {}
        
        try {
            $stmt = $pdo->prepare("SELECT id, company_name, created_at FROM quotation_requests WHERE status IN ('new', 'pending') ORDER BY created_at DESC LIMIT " . (int)$limit);
            if ($stmt) {
                $stmt->execute();
                while ($row = $stmt->fetch()) {
                    $items[] = [
                        'id' => $row['id'],
                        'type' => 'quotation',
                        'icon' => 'fa-file-invoice',
                        'text' => ($lang == 'ar' ? 'طلب عرض سعر جديد: ' : 'New Quotation: ') . htmlspecialchars($row['company_name']),
                        'link' => 'admin/quotation-requests.php?id=' . $row['id'],
                        'time' => time_elapsed($row['created_at']),
                        'time_raw' => $row['created_at']
                    ];
                }
            }
        } catch (PDOException $e) {}
        
        try {
            $stmt = $pdo->prepare("SELECT id, name, created_at FROM leads WHERE status = 'new' ORDER BY created_at DESC LIMIT " . (int)$limit);
            if ($stmt) {
                $stmt->execute();
                while ($row = $stmt->fetch()) {
                    $items[] = [
                        'id' => $row['id'],
                        'type' => 'lead',
                        'icon' => 'fa-user-tie',
                        'text' => ($lang == 'ar' ? 'عميل محتمل جديد: ' : 'New Lead: ') . htmlspecialchars($row['name']),
                        'link' => 'admin/leads.php?id=' . $row['id'],
                        'time' => time_elapsed($row['created_at']),
                        'time_raw' => $row['created_at']
                    ];
                }
            }
        } catch (PDOException $e) {}
        
        try {
            $stmt = $pdo->prepare("SELECT id, order_number, customer_name, created_at FROM orders WHERE status = 'pending' ORDER BY created_at DESC LIMIT " . (int)$limit);
            if ($stmt) {
                $stmt->execute();
                while ($row = $stmt->fetch()) {
                    $items[] = [
                        'id' => $row['id'],
                        'type' => 'order',
                        'icon' => 'fa-shopping-bag',
                        'text' => ($lang == 'ar' ? 'طلب جديد: ' : 'New Order: ') . htmlspecialchars($row['order_number']),
                        'link' => 'admin/orders.php?id=' . $row['id'],
                        'time' => time_elapsed($row['created_at']),
                        'time_raw' => $row['created_at']
                    ];
                }
            }
        } catch (PDOException $e) {}
        
        usort($items, function($a, $b) {
            return strtotime($b['time_raw']) - strtotime($a['time_raw']);
        });
        
        return array_slice($items, 0, $limit);
    } catch (PDOException $e) {
        return [];
    }
}

function time_elapsed($datetime) {
    if (empty($datetime)) return 'الآن';
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);
    $lang = getCurrentLanguage();
    
    if ($diff->y > 0) {
        return $diff->y . ' ' . ($lang == 'ar' ? ($diff->y > 1 ? 'سنوات' : 'سنة') : ($diff->y > 1 ? 'years' : 'year'));
    }
    if ($diff->m > 0) {
        return $diff->m . ' ' . ($lang == 'ar' ? ($diff->m > 1 ? 'أشهر' : 'شهر') : ($diff->m > 1 ? 'months' : 'month'));
    }
    if ($diff->d > 0) {
        return $diff->d . ' ' . ($lang == 'ar' ? ($diff->d > 1 ? 'أيام' : 'يوم') : ($diff->d > 1 ? 'days' : 'day'));
    }
    if ($diff->h > 0) {
        return $diff->h . ' ' . ($lang == 'ar' ? ($diff->h > 1 ? 'ساعات' : 'ساعة') : ($diff->h > 1 ? 'hours' : 'hour'));
    }
    if ($diff->i > 0) {
        return $diff->i . ' ' . ($lang == 'ar' ? ($diff->i > 1 ? 'دقائق' : 'دقيقة') : ($diff->i > 1 ? 'minutes' : 'minute'));
    }
    return $lang == 'ar' ? 'الآن' : 'Now';
}

function markNotificationsAsRead($type = 'all') {
    global $pdo;
    try {
        if (!$pdo) return false;
        
        switch ($type) {
            case 'maintenance':
                $pdo->exec("UPDATE maintenance_requests SET status = 'read' WHERE status IN ('new', 'pending')");
                break;
            case 'quotations':
                $pdo->exec("UPDATE quotation_requests SET status = 'read' WHERE status IN ('new', 'pending')");
                break;
            case 'leads':
                $pdo->exec("UPDATE leads SET status = 'read' WHERE status = 'new'");
                break;
            case 'orders':
                $pdo->exec("UPDATE orders SET status = 'read' WHERE status = 'pending'");
                break;
            case 'all':
            default:
                $pdo->exec("UPDATE maintenance_requests SET status = 'read' WHERE status IN ('new', 'pending')");
                $pdo->exec("UPDATE quotation_requests SET status = 'read' WHERE status IN ('new', 'pending')");
                $pdo->exec("UPDATE leads SET status = 'read' WHERE status = 'new'");
                $pdo->exec("UPDATE orders SET status = 'read' WHERE status = 'pending'");
                break;
        }
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

function hasNewNotifications() {
    $counts = getNotificationCounts();
    return ($counts['total'] ?? 0) > 0;
}

// ========== نهاية الملف ==========
?>