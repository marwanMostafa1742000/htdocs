<?php
// ====== track-quotation.php ======
// صفحة تتبع عروض الأسعار للموقع العام
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lang = getCurrentLanguage();
$page_title = ($lang == 'ar') ? 'تتبع عرض السعر' : 'Track Quotation';
$page_description = ($lang == 'ar') ? 'تتبع حالة عرض السعر الخاص بك' : 'Track your quotation status';

include __DIR__ . '/inc/header.php';

// ====== معالجة البحث ======
$quotation = null;
$error = null;
$search_email = '';
$search_id = '';

// التحقق من وجود parameters في الرابط
if (isset($_GET['email']) && !empty($_GET['email'])) {
    $search_email = trim($_GET['email']);
} elseif (isset($_GET['id']) && !empty($_GET['id'])) {
    $search_id = (int)$_GET['id'];
}

// ====== معالجة البحث من الفورم ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['track'])) {
    $search_email = trim($_POST['email'] ?? '');
    $search_id = trim($_POST['quotation_id'] ?? '');
    
    if (empty($search_email) && empty($search_id)) {
        $error = ($lang == 'ar') ? 'الرجاء إدخال البريد الإلكتروني أو رقم الطلب' : 'Please enter email or quotation ID';
    }
}

// ====== البحث في قاعدة البيانات ======
if (!empty($search_email) || !empty($search_id)) {
    try {
        // ====== التحقق من أسماء الأعمدة الصحيحة ======
        $sql = "SELECT * FROM quotation_requests WHERE ";
        $params = [];
        
        if (!empty($search_email) && !empty($search_id)) {
            $sql .= "customer_email = ? AND id = ?";
            $params = [$search_email, $search_id];
        } elseif (!empty($search_email)) {
            $sql .= "customer_email = ?";
            $params = [$search_email];
        } elseif (!empty($search_id)) {
            $sql .= "id = ?";
            $params = [$search_id];
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $quotation = $stmt->fetch();
        
        if (!$quotation) {
            $error = ($lang == 'ar') ? 'لم يتم العثور على طلب بهذه البيانات' : 'No quotation found with these details';
        }
    } catch (PDOException $e) {
        $error = ($lang == 'ar') ? 'حدث خطأ أثناء البحث' : 'An error occurred while searching';
        error_log('Track Quotation Error: ' . $e->getMessage());
    }
}
?>

<style>
    .track-container {
        max-width: 800px;
        margin: 40px auto;
        padding: 0 20px;
    }
    .track-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid #e5e7eb;
    }
    .track-card .title {
        font-size: 24px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 8px;
    }
    .track-card .title i {
        color: #E31E24;
    }
    .track-card .subtitle {
        color: #6b7280;
        font-size: 14px;
        margin-bottom: 24px;
    }
    
    .form-group {
        margin-bottom: 16px;
    }
    .form-label {
        display: block;
        font-weight: 600;
        color: #4b5563;
        margin-bottom: 6px;
        font-size: 14px;
    }
    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        transition: border-color 0.3s;
    }
    .form-control:focus {
        outline: none;
        border-color: #E31E24;
        box-shadow: 0 0 0 3px rgba(227,30,36,0.1);
    }
    .btn-track {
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
    .btn-track:hover {
        background: #b3181d;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(227,30,36,0.3);
    }
    
    .result-card {
        margin-top: 24px;
        background: #f9fafb;
        border-radius: 12px;
        padding: 24px;
        border: 1px solid #e5e7eb;
        animation: fadeIn 0.5s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .result-card .status-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e5e7eb;
    }
    .result-card .status-header .id {
        font-size: 14px;
        color: #6b7280;
    }
    .result-card .status-header .id strong {
        color: #1a1a2e;
    }
    
    .status-badge {
        display: inline-block;
        padding: 4px 16px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
    }
    .status-new { background: #fef3c7; color: #92400e; }
    .status-processing { background: #dbeafe; color: #1e40af; }
    .status-completed { background: #dcfce7; color: #166534; }
    .status-cancelled { background: #fee2e2; color: #991b1b; }
    
    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #f3f4f6;
    }
    .info-row:last-child {
        border-bottom: none;
    }
    .info-row .label {
        color: #6b7280;
        font-size: 14px;
    }
    .info-row .value {
        color: #1a1a2e;
        font-weight: 500;
        font-size: 14px;
        text-align: left;
    }
    
    .reply-box {
        background: #dbeafe;
        border: 1px solid #3b82f6;
        border-radius: 8px;
        padding: 16px;
        margin-top: 12px;
    }
    .reply-box .reply-label {
        font-weight: 600;
        color: #1e40af;
        font-size: 13px;
        margin-bottom: 6px;
    }
    .reply-box .reply-text {
        color: #1a1a2e;
        font-size: 14px;
        line-height: 1.6;
        white-space: pre-wrap;
    }
    
    .error-message {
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
    .error-message i {
        font-size: 20px;
    }
    
    .example-hint {
        font-size: 13px;
        color: #9ca3af;
        margin-top: 4px;
    }
    
    .step-indicator {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .step-indicator .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        opacity: 0.4;
    }
    .step-indicator .step.active {
        opacity: 1;
    }
    .step-indicator .step .circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
        color: #6b7280;
    }
    .step-indicator .step.active .circle {
        background: #E31E24;
        color: white;
    }
    .step-indicator .step.completed .circle {
        background: #10b981;
        color: white;
    }
    .step-indicator .step .label {
        font-size: 11px;
        color: #6b7280;
        font-weight: 500;
    }
    .step-indicator .step.active .label {
        color: #E31E24;
    }
    .step-indicator .step.completed .label {
        color: #10b981;
    }
    
    @media (max-width: 768px) {
        .track-card { padding: 20px; }
        .info-row { flex-direction: column; gap: 4px; }
        .info-row .value { text-align: right; }
        .result-card .status-header { flex-direction: column; align-items: flex-start; }
        .step-indicator { gap: 10px; }
        .step-indicator .step .circle { width: 32px; height: 32px; font-size: 12px; }
    }
</style>

<div class="container mx-auto px-4 py-8">
    <div class="track-container">
        <div class="track-card">
            <h1 class="title">
                <i class="fas fa-search text-red-600 mr-2"></i>
                <?= ($lang == 'ar') ? 'تتبع عرض السعر' : 'Track Quotation' ?>
            </h1>
            <p class="subtitle">
                <i class="fas fa-info-circle"></i>
                <?= ($lang == 'ar') ? 'أدخل بريدك الإلكتروني أو رقم الطلب لتتبع حالة عرض السعر الخاص بك' : 'Enter your email or quotation ID to track your quotation status' ?>
            </p>

            <?php if (isset($error)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <?= $error ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope mr-1"></i>
                        <?= ($lang == 'ar') ? 'البريد الإلكتروني' : 'Email Address' ?>
                    </label>
                    <input type="email" name="email" class="form-control" 
                           placeholder="<?= ($lang == 'ar') ? 'أدخل بريدك الإلكتروني' : 'Enter your email address' ?>"
                           value="<?= htmlspecialchars($search_email) ?>">
                    <div class="example-hint">
                        <?= ($lang == 'ar') ? 'مثال: customer@example.com' : 'Example: customer@example.com' ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-hashtag mr-1"></i>
                        <?= ($lang == 'ar') ? 'رقم الطلب (اختياري)' : 'Quotation ID (Optional)' ?>
                    </label>
                    <input type="number" name="quotation_id" class="form-control" 
                           placeholder="<?= ($lang == 'ar') ? 'أدخل رقم الطلب' : 'Enter quotation ID' ?>"
                           value="<?= htmlspecialchars($search_id) ?>"
                           min="1">
                    <div class="example-hint">
                        <?= ($lang == 'ar') ? 'يمكنك إدخال رقم الطلب بدلاً من البريد الإلكتروني' : 'You can enter quotation ID instead of email' ?>
                    </div>
                </div>

                <button type="submit" name="track" class="btn-track">
                    <i class="fas fa-search mr-2"></i>
                    <?= ($lang == 'ar') ? 'تتبع الطلب' : 'Track Quotation' ?>
                </button>
            </form>

            <?php if ($quotation): 
                $status_steps = [
                    'new' => ['label' => ($lang=='ar')?'جديد':'New', 'step' => 1],
                    'processing' => ['label' => ($lang=='ar')?'قيد المعالجة':'Processing', 'step' => 2],
                    'completed' => ['label' => ($lang=='ar')?'مكتمل':'Completed', 'step' => 3],
                    'cancelled' => ['label' => ($lang=='ar')?'ملغي':'Cancelled', 'step' => 4],
                ];
                $current_step = $status_steps[$quotation['status']]['step'] ?? 1;
            ?>
            <div class="result-card">
                <div class="status-header">
                    <div>
                        <span class="id">
                            <strong><?= ($lang == 'ar') ? 'رقم الطلب' : 'Quotation ID' ?>:</strong> #<?= $quotation['id'] ?>
                        </span>
                        <span class="id ml-3">
                            <strong><?= ($lang == 'ar') ? 'التاريخ' : 'Date' ?>:</strong> 
                            <?= date('Y-m-d', strtotime($quotation['created_at'])) ?>
                        </span>
                    </div>
                    <span class="status-badge <?= 'status-'.$quotation['status'] ?>">
                        <?php 
                            $status_labels = [
                                'new' => ($lang=='ar')?'جديد':'New',
                                'processing' => ($lang=='ar')?'قيد المعالجة':'Processing',
                                'completed' => ($lang=='ar')?'مكتمل':'Completed',
                                'cancelled' => ($lang=='ar')?'ملغي':'Cancelled'
                            ];
                            echo $status_labels[$quotation['status']] ?? $quotation['status'];
                        ?>
                    </span>
                </div>

                <div class="step-indicator">
                    <?php 
                    $steps = [
                        1 => ['label' => ($lang=='ar')?'استلام الطلب':'Received', 'icon' => 'fa-inbox'],
                        2 => ['label' => ($lang=='ar')?'قيد المراجعة':'Reviewing', 'icon' => 'fa-search'],
                        3 => ['label' => ($lang=='ar')?'تم الرد':'Replied', 'icon' => 'fa-reply'],
                        4 => ['label' => ($lang=='ar')?'مكتمل':'Completed', 'icon' => 'fa-check-circle'],
                    ];
                    foreach ($steps as $num => $step):
                        $status_class = ($num < $current_step) ? 'completed' : (($num == $current_step) ? 'active' : '');
                    ?>
                    <div class="step <?= $status_class ?>">
                        <div class="circle">
                            <?php if ($num < $current_step): ?>
                                <i class="fas fa-check"></i>
                            <?php else: ?>
                                <i class="fas <?= $step['icon'] ?>"></i>
                            <?php endif; ?>
                        </div>
                        <div class="label"><?= $step['label'] ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="info-row">
                    <span class="label"><?= ($lang == 'ar') ? 'اسم العميل' : 'Customer Name' ?></span>
                    <span class="value"><?= htmlspecialchars($quotation['customer_name'] ?? '-') ?></span>
                </div>
                <div class="info-row">
                    <span class="label"><?= ($lang == 'ar') ? 'البريد الإلكتروني' : 'Email' ?></span>
                    <span class="value"><?= htmlspecialchars($quotation['customer_email'] ?? '-') ?></span>
                </div>
                <div class="info-row">
                    <span class="label"><?= ($lang == 'ar') ? 'الشركة' : 'Company' ?></span>
                    <span class="value"><?= htmlspecialchars($quotation['company_name'] ?? '-') ?></span>
                </div>
                <div class="info-row">
                    <span class="label"><?= ($lang == 'ar') ? 'المنتج' : 'Product' ?></span>
                    <span class="value"><?= htmlspecialchars($quotation['product_details'] ?? '-') ?></span>
                </div>
                <div class="info-row">
                    <span class="label"><?= ($lang == 'ar') ? 'الكمية' : 'Quantity' ?></span>
                    <span class="value"><?= $quotation['quantity'] ?? 1 ?></span>
                </div>
                <div class="info-row">
                    <span class="label"><?= ($lang == 'ar') ? 'الحالة' : 'Status' ?></span>
                    <span class="value">
                        <span class="status-badge <?= 'status-'.$quotation['status'] ?>">
                            <?php echo $status_labels[$quotation['status']] ?? $quotation['status']; ?>
                        </span>
                    </span>
                </div>

                <?php if (!empty($quotation['message'])): ?>
                <div class="info-row" style="flex-direction:column; gap:4px;">
                    <span class="label"><?= ($lang == 'ar') ? 'رسالتك' : 'Your Message' ?></span>
                    <span class="value" style="background:#f3f4f6; padding:10px; border-radius:6px; width:100%;">
                        <?= nl2br(htmlspecialchars($quotation['message'])) ?>
                    </span>
                </div>
                <?php endif; ?>

                <?php if (!empty($quotation['admin_reply'])): ?>
                <div class="reply-box">
                    <div class="reply-label">
                        <i class="fas fa-reply mr-1"></i>
                        <?= ($lang == 'ar') ? 'رد الإدارة' : 'Admin Reply' ?>
                    </div>
                    <div class="reply-text"><?= nl2br(htmlspecialchars($quotation['admin_reply'])) ?></div>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/inc/footer.php'; ?>