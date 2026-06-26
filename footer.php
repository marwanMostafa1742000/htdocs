<?php
// ========== inc/footer.php ==========
// Footer الموقع - نسخة أمازون/نون مع رابط Admin Login مخفي
?>
<footer class="bg-[#131921] text-white">
    <!-- ====== زر العودة للأعلى ====== -->
    <div class="bg-[#37475a] hover:bg-[#485769] transition text-center py-2.5 cursor-pointer" onclick="window.scrollTo({top:0,behavior:'smooth'})">
        <span class="text-xs text-white uppercase tracking-wider font-medium"><?= ($lang=='ar')?'العودة إلى الأعلى':'Back to top' ?></span>
    </div>

    <!-- ====== القسم الرئيسي ====== -->
    <div class="bg-[#232f3e]">
        <div class="container mx-auto px-4 py-10 md:py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-6xl mx-auto">
                
                <!-- ====== العمود 1 ====== -->
                <div class="text-center md:text-left">
                    <h4 class="font-bold text-sm md:text-base mb-3 text-white">
                        <?= ($lang=='ar')?'تعرف علينا':'Get to Know Us' ?>
                    </h4>
                    <ul class="space-y-1.5">
                        <li><a href="about.php" class="text-gray-400 hover:text-white text-xs md:text-sm transition"><?= __('About Us') ?></a></li>
                        <li><a href="contact.php" class="text-gray-400 hover:text-white text-xs md:text-sm transition"><?= __('Contact') ?></a></li>
                        <li><a href="blog.php" class="text-gray-400 hover:text-white text-xs md:text-sm transition"><?= __('Blog') ?></a></li>
                    </ul>
                </div>

                <!-- ====== العمود 2 ====== -->
                <div class="text-center md:text-left">
                    <h4 class="font-bold text-sm md:text-base mb-3 text-white">
                        <?= ($lang=='ar')?'منتجاتنا':'Our Products' ?>
                    </h4>
                    <ul class="space-y-1.5">
                        <li><a href="products.php" class="text-gray-400 hover:text-white text-xs md:text-sm transition"><?= __('Products') ?></a></li>
                        <li><a href="industries.php" class="text-gray-400 hover:text-white text-xs md:text-sm transition"><?= __('Industries') ?></a></li>
                        <li><a href="quotation-request.php" class="text-gray-400 hover:text-white text-xs md:text-sm transition"><?= __('Request Quotation') ?></a></li>
                    </ul>
                </div>

                <!-- ====== العمود 3 ====== -->
                <div class="text-center md:text-left">
                    <h4 class="font-bold text-sm md:text-base mb-3 text-white">
                        <?= ($lang=='ar')?'خدمات العملاء':'Customer Service' ?>
                    </h4>
                    <ul class="space-y-1.5">
                        <li><a href="track-quotation.php" class="text-gray-400 hover:text-white text-xs md:text-sm transition"><?= __('Track Quotation') ?></a></li>
                        <li><a href="maintenance-request.php" class="text-gray-400 hover:text-white text-xs md:text-sm transition"><?= __('Request Maintenance') ?></a></li>
                        <li><a href="faq.php" class="text-gray-400 hover:text-white text-xs md:text-sm transition"><?= __('FAQ') ?></a></li>
                    </ul>
                </div>

                <!-- ====== العمود 4 ====== -->
                <div class="text-center md:text-left">
                    <h4 class="font-bold text-sm md:text-base mb-3 text-white">
                        <?= ($lang=='ar')?'تابعنا':'Follow Us' ?>
                    </h4>
                    <ul class="space-y-1.5">
                        <li class="flex items-center justify-center md:justify-start gap-2">
                            <i class="fas fa-phone text-red-500 text-xs"></i>
                            <a href="tel:01220997663" class="text-gray-400 hover:text-white text-xs md:text-sm transition">01220997663</a>
                        </li>
                        <li class="flex items-center justify-center md:justify-start gap-2">
                            <i class="fab fa-whatsapp text-green-500 text-xs"></i>
                            <a href="https://wa.me/201220997663" target="_blank" class="text-gray-400 hover:text-white text-xs md:text-sm transition">WhatsApp</a>
                        </li>
                        <li class="flex items-center justify-center md:justify-start gap-2">
                            <i class="fas fa-envelope text-red-500 text-xs"></i>
                            <a href="mailto:info@iegco.com" class="text-gray-400 hover:text-white text-xs md:text-sm transition">info@iegco.com</a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    <!-- ====== القسم السفلي ====== -->
    <div class="bg-[#131921] border-t border-gray-800">
        <div class="container mx-auto px-4 py-6">
            <div class="flex flex-col items-center gap-4">
                <!-- الشعار -->
                <div class="text-center">
                    <span class="text-xl font-bold text-white">IEG<span class="text-red-500">CO</span></span>
                    <span class="text-[10px] text-gray-500 uppercase tracking-widest ml-1">®</span>
                </div>
                
                <!-- الروابط السفلية -->
                <div class="flex flex-wrap justify-center gap-x-6 gap-y-1 text-[10px] md:text-xs">
                    <a href="#" class="text-gray-500 hover:text-white transition"><?= ($lang=='ar')?'سياسة الخصوصية':'Privacy Policy' ?></a>
                    <a href="#" class="text-gray-500 hover:text-white transition"><?= ($lang=='ar')?'الشروط والأحكام':'Terms & Conditions' ?></a>
                    <a href="#" class="text-gray-500 hover:text-white transition"><?= ($lang=='ar')?'الأسئلة الشائعة':'FAQ' ?></a>
                    <a href="contact.php" class="text-gray-500 hover:text-white transition"><?= ($lang=='ar')?'اتصل بنا':'Contact Us' ?></a>
                </div>
                
                <!-- الحقوق -->
                <p class="text-gray-600 text-[10px] md:text-xs text-center">
                    &copy; <?= date('Y') ?> IEGCO. <?= ($lang=='ar')?'جميع الحقوق محفوظة.' : 'All rights reserved.' ?>
                </p>
            </div>
        </div>
    </div>

    <!-- ====== رابط تسجيل دخول المشرفين (مخفي) ====== -->
    <div class="text-center py-1 opacity-10 hover:opacity-100 transition duration-300">
        <a href="login.php" class="text-[8px] text-gray-600 hover:text-red-500 uppercase tracking-widest">
            <i class="fas fa-user-shield mr-1"></i> 
            <?= ($lang=='ar')?'دخول المشرفين':'Admin Login' ?>
        </a>
    </div>
</footer>

<script>
document.getElementById('menuToggle')?.addEventListener('click', function() {
    document.getElementById('mobileMenu').classList.toggle('open');
    const icon = this.querySelector('i');
    icon.classList.toggle('fa-bars');
    icon.classList.toggle('fa-times');
});

function updateCartCount(count) {
    const badge = document.getElementById('cartCount');
    const mobileBadge = document.getElementById('mobileCartCount');
    if (badge) { badge.textContent = count; badge.classList.toggle('hidden', count <= 0); }
    if (mobileBadge) mobileBadge.textContent = count;
}
</script>

</body>
</html>