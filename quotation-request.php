<?php
// ====== quotation-request.php ======
// صفحة طلب عرض سعر للموقع العام
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lang = getCurrentLanguage();
$page_title = ($lang == 'ar') ? 'طلب عرض سعر' : 'Quotation Request';
$page_description = ($lang == 'ar') ? 'طلب عرض سعر لمنتجات IEGCO' : 'Request a quotation for IEGCO products';

// ====== جلب المنتجات ======
$products = [];
try {
    $stmt = $pdo->prepare("SELECT id, name, price FROM products WHERE lang = ? ORDER BY name LIMIT 50");
    $stmt->execute([$lang]);
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    // تجاهل الخطأ
}

// ====== معالجة إرسال الطلب ======
$success_message = null;
$error_message = null;
$quotation_id = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $company_name = trim($_POST['company_name'] ?? '');
    $product = trim($_POST['product'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 1);
    $message = trim($_POST['message'] ?? '');
    $status = 'new';

    if (empty($customer_name) || empty($email) || empty($product)) {
        $error_message = ($lang == 'ar') ? 'الرجاء ملء جميع الحقول المطلوبة' : 'Please fill all required fields';
    } else {
        try {
            $sql = "INSERT INTO quotation_requests 
                    (customer_name, company_name, email, phone, product, quantity, message, status, lang, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
            
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
                $customer_name,
                $company_name,
                $email,
                $phone,
                $product,
                $quantity,
                $message,
                $status,
                $lang
            ]);
            
            if ($result) {
                $quotation_id = $pdo->lastInsertId();
                $success_message = ($lang == 'ar') 
                    ? 'تم إرسال طلب عرض السعر بنجاح! رقم تتبع الطلب: #' . $quotation_id 
                    : 'Quotation request sent successfully! Tracking number: #' . $quotation_id;
            } else {
                $error_message = ($lang == 'ar') ? 'حدث خطأ أثناء إرسال الطلب' : 'An error occurred while sending the request';
            }
        } catch (PDOException $e) {
            $error_message = ($lang == 'ar') ? 'حدث خطأ في قاعدة البيانات' : 'Database error occurred';
            error_log('Quotation Request Error: ' . $e->getMessage());
        }
    }
}

include __DIR__ . '/inc/header.php';
?>

<style>
    .quote-container {
        max-width: 800px;
        margin: 40px auto;
        padding: 0 20px;
    }
    .quote-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid #e5e7eb;
    }
    .quote-card .title {
        font-size: 24px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 8px;
    }
    .quote-card .title i {
        color: #E31E24;
    }
    .quote-card .subtitle {
        color: #6b7280;
        font-size: 14px;
        margin-bottom: 24px;
    }
    
    .form-group {
        margin-bottom: 18px;
    }
    .form-label {
        display: block;
        font-weight: 600;
        color: #4b5563;
        margin-bottom: 6px;
        font-size: 14px;
    }
    .form-label .required {
        color: #ef4444;
    }
    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        transition: border-color 0.3s;
        background: white;
    }
    .form-control:focus {
        outline: none;
        border-color: #E31E24;
        box-shadow: 0 0 0 3px rgba(227,30,36,0.1);
    }
    .form-control.textarea {
        min-height: 120px;
        resize: vertical;
        font-family: inherit;
        line-height: 1.6;
    }
    .btn-submit {
        background: #E31E24;
        color: white;
        padding: 12px 36px;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        width: 100%;
    }
    .btn-submit:hover {
        background: #b3181d;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(227,30,36,0.3);
    }
    
    .success-box {
        background: #dcfce7;
        border: 2px solid #22c55e;
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        animation: fadeIn 0.5s ease;
    }
    .success-box .icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #22c55e;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: white;
        font-size: 24px;
    }
    .success-box .content .title {
        font-size: 18px;
        font-weight: 700;
        color: #166534;
        margin-bottom: 4px;
    }
    .success-box .content .text {
        color: #166534;
        font-size: 15px;
        line-height: 1.6;
    }
    .success-box .content .tracking-number {
        display: inline-block;
        background: white;
        color: #E31E24;
        font-weight: 700;
        font-size: 18px;
        padding: 4px 16px;
        border-radius: 8px;
        margin-top: 8px;
        border: 1px solid #22c55e;
    }
    .success-box .content .tracking-link {
        display: inline-block;
        margin-top: 12px;
        color: #E31E24;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s;
    }
    .success-box .content .tracking-link:hover {
        text-decoration: underline;
        color: #b3181d;
    }
    
    .error-box {
        background: #fee2e2;
        border: 1px solid #ef4444;
        color: #991b1b;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .error-box i {
        font-size: 20px;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .already-have {
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #e5e7eb;
        text-align: center;
        color: #6b7280;
        font-size: 14px;
    }
    .already-have a {
        color: #E31E24;
        font-weight: 600;
        text-decoration: none;
    }
    .already-have a:hover {
        text-decoration: underline;
    }
    
    @media (max-width: 768px) {
        .quote-card { padding: 20px; }
        .success-box { flex-direction: column; align-items: center; text-align: center; }
    }
</style>

<div class="container mx-auto px-4 py-8">
    <div class="quote-container">
        <div class="quote-card">
            <h1 class="title">
                <i class="fas fa-file-invoice text-red-600 mr-2"></i>
                <?= ($lang == 'ar') ? 'طلب عرض سعر' : 'Request Quotation' ?>
            </h1>
            <p class="subtitle">
                <i class="fas fa-info-circle"></i>
                <?= ($lang == 'ar') ? 'املأ النموذج أدناه لطلب عرض سعر لمنتجاتنا' : 'Fill out the form below to request a quotation for our products' ?>
            </p>

            <?php if ($success_message): ?>
            <div class="success-box">
                <div class="icon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="content">
                    <div class="title">✅ <?= ($lang == 'ar') ? 'تم إرسال الطلب بنجاح!' : 'Request Sent Successfully!' ?></div>
                    <div class="text">
                        <?php if ($quotation_id): ?>
                            <?= ($lang == 'ar') ? 'رقم تتبع الطلب الخاص بك هو:' : 'Your tracking number is:' ?>
                            <div class="tracking-number">#<?= $quotation_id ?></div>
                            <br>
                            <a href="track-quotation.php?id=<?= $quotation_id ?>" class="tracking-link">
                                <i class="fas fa-search mr-1"></i>
                                <?= ($lang == 'ar') ? 'تتبع طلبك الآن' : 'Track your request now' ?>
                                <i class="fas fa-arrow-right mr-1"></i>
                            </a>
                        <?php else: ?>
                            <?= ($lang == 'ar') ? 'شكراً لك! سيتم التواصل معك قريباً.' : 'Thank you! We will contact you soon.' ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
            <div class="error-box">
                <i class="fas fa-exclamation-circle"></i>
                <?= $error_message ?>
            </div>
            <?php endif; ?>

            <?php if (!$success_message): ?>
            <form method="POST" action="">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-group">
                        <label class="form-label">
                            <?= ($lang == 'ar') ? 'الاسم الكامل' : 'Full Name' ?>
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="customer_name" class="form-control" 
                               placeholder="<?= ($lang == 'ar') ? 'أدخل اسمك' : 'Enter your name' ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <?= ($lang == 'ar') ? 'اسم الشركة' : 'Company Name' ?>
                        </label>
                        <input type="text" name="company_name" class="form-control" 
                               placeholder="<?= ($lang == 'ar') ? 'أدخل اسم الشركة' : 'Enter company name' ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <?= ($lang == 'ar') ? 'البريد الإلكتروني' : 'Email' ?>
                            <span class="required">*</span>
                        </label>
                        <input type="email" name="email" class="form-control" 
                               placeholder="<?= ($lang == 'ar') ? 'أدخل بريدك الإلكتروني' : 'Enter your email' ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <?= ($lang == 'ar') ? 'رقم الهاتف' : 'Phone Number' ?>
                        </label>
                        <input type="text" name="phone" class="form-control" 
                               placeholder="<?= ($lang == 'ar') ? 'أدخل رقم هاتفك' : 'Enter your phone number' ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <?= ($lang == 'ar') ? 'المنتج المطلوب' : 'Product' ?>
                            <span class="required">*</span>
                        </label>
                        <select name="product" class="form-control" required>
                            <option value=""><?= ($lang == 'ar') ? 'اختر المنتج' : 'Select Product' ?></option>
                            <?php if (!empty($products)): ?>
                                <?php foreach ($products as $p): ?>
                                <option value="<?= htmlspecialchars($p['name']) ?>">
                                    <?= htmlspecialchars($p['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <option value="other"><?= ($lang == 'ar') ? 'أخرى' : 'Other' ?></option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <?= ($lang == 'ar') ? 'الكمية' : 'Quantity' ?>
                        </label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1">
                    </div>
                    <div class="form-group md:col-span-2">
                        <label class="form-label">
                            <?= ($lang == 'ar') ? 'الرسالة' : 'Message' ?>
                        </label>
                        <textarea name="message" class="form-control textarea" 
                                  placeholder="<?= ($lang == 'ar') ? 'أدخل تفاصيل طلبك...' : 'Enter your request details...' ?>"></textarea>
                    </div>
                </div>

                <button type="submit" name="submit" class="btn-submit mt-4">
                    <i class="fas fa-paper-plane mr-2"></i>
                    <?= ($lang == 'ar') ? 'إرسال الطلب' : 'Submit Request' ?>
                </button>
            </form>
            <?php endif; ?>
            
            <div class="already-have">
                <?= ($lang == 'ar') ? 'هل لديك طلب سابق؟' : 'Already have a request?' ?>
                <a href="track-quotation.php">
                    <?= ($lang == 'ar') ? 'تتبع طلبك الآن' : 'Track your request now' ?>
                    <i class="fas fa-arrow-right mr-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/inc/footer.php'; ?>