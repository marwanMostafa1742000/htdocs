<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

initVisitorStats();

$lang = getCurrentLanguage();
$page_title = getSetting('site_title', 'IEGCO - Industrial Printing Solutions');
$slides = getActiveSlides();
$testimonials = getActiveTestimonials(6);
$faqs = getActiveFaqs(5);

// ====== جلب العملاء النشطين ======
$clients = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM clients WHERE status = 1 ORDER BY `order` ASC LIMIT 12");
    $stmt->execute();
    $clients = $stmt->fetchAll();
} catch (PDOException $e) {
    // تجاهل الخطأ لو الجدول مش موجود
}

// ====== جلب الحملات الإعلانية النشطة ======
$campaigns = [];
try {
    $stmt = $pdo->prepare("
        SELECT c.*, cl.name as client_name, cl.logo as client_logo 
        FROM ad_campaigns c 
        LEFT JOIN clients cl ON c.client_id = cl.id 
        WHERE c.status = 1 
        ORDER BY c.is_featured DESC, c.order ASC 
        LIMIT 6
    ");
    $stmt->execute();
    $campaigns = $stmt->fetchAll();
} catch (PDOException $e) {
    // تجاهل الخطأ لو الجدول مش موجود
}

// ====== جلب النصوص الديناميكية حسب اللغة ======
$about_text = ($lang == 'ar') 
    ? getSetting('about_text_ar', 'مجموعة IEGCO للهندسة المتكاملة هي شركة رائدة في مجال توفير طابعات الحبر الصناعي وماكينات الترميز، تخدم الأسواق المصرية والشرق أوسطية بأحدث التقنيات ودعم ما بعد البيع الاستثنائي.')
    : getSetting('about_text_en', 'Integrated Engineering Group (IEGCO) is a leading provider of industrial inkjet printers and coding machines, serving the Egyptian and Middle Eastern markets with cutting-edge technology and exceptional after-sales support.');

// ====== جلب الإحصائيات من الإعدادات ======
$stat_happy_clients = getSetting('stat_happy_clients', '1250+');
$stat_machines_installed = getSetting('stat_machines_installed', '3800+');
$stat_countries_exported = getSetting('stat_countries_exported', '28+');
$stat_support = getSetting('stat_support', '24/7');

// استخراج الأرقام من النصوص (مثلاً 1250+ → 1250)
$happy_clients_num = (int) preg_replace('/[^0-9]/', '', $stat_happy_clients);
$machines_num = (int) preg_replace('/[^0-9]/', '', $stat_machines_installed);
$countries_num = (int) preg_replace('/[^0-9]/', '', $stat_countries_exported);
$support_num = (int) preg_replace('/[^0-9]/', '', $stat_support);

// استخراج اللاحقة (مثلاً + أو /7)
$happy_suffix = str_replace($happy_clients_num, '', $stat_happy_clients);
$machines_suffix = str_replace($machines_num, '', $stat_machines_installed);
$countries_suffix = str_replace($countries_num, '', $stat_countries_exported);
$support_suffix = str_replace($support_num, '', $stat_support);

include 'inc/header.php';
?>

<!-- Hero Slider -->
<?php if (!empty($slides)): ?>
<section class="relative">
    <div class="relative h-[400px] md:h-[500px] lg:h-[600px] overflow-hidden">
        <?php foreach ($slides as $index => $slide): ?>
        <div class="slide-item absolute inset-0 transition-opacity duration-500 ease-in-out <?= $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' ?>" data-index="<?= $index ?>">
            <img src="<?= htmlspecialchars($slide['image_path']) ?>" alt="<?= htmlspecialchars($slide['title'] ?? 'Slide') ?>" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/50"></div>
            <div class="relative container mx-auto px-4 h-full flex flex-col items-center justify-center text-center">
                <div class="text-white max-w-4xl px-4">
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4 drop-shadow-lg leading-tight"><?= htmlspecialchars($slide['title'] ?? 'IEGCO') ?></h1>
                    <?php if (!empty($slide['subtitle'])): ?>
                        <p class="text-base md:text-lg lg:text-xl mb-8 drop-shadow-md leading-relaxed"><?= htmlspecialchars($slide['subtitle']) ?></p>
                    <?php endif; ?>
                    <a href="contact.php" 
                       class="inline-block bg-red-iegco hover:bg-red-700 text-white font-bold px-6 py-3 md:px-8 md:py-4 rounded-full text-base md:text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition duration-300">
                        <?= __('Learn More') ?> <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <button class="slider-prev absolute left-2 md:left-4 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-red-iegco text-white w-8 h-8 md:w-10 md:h-10 rounded-full z-30 transition flex items-center justify-center text-sm md:text-base"><i class="fas fa-chevron-left"></i></button>
        <button class="slider-next absolute right-2 md:right-4 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-red-iegco text-white w-8 h-8 md:w-10 md:h-10 rounded-full z-30 transition flex items-center justify-center text-sm md:text-base"><i class="fas fa-chevron-right"></i></button>
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-30">
            <?php foreach ($slides as $index => $slide): ?>
            <button class="slider-dot w-2 h-2 md:w-3 md:h-3 rounded-full bg-white/50 hover:bg-white transition <?= $index === 0 ? 'bg-white w-4 md:w-6' : '' ?>" data-index="<?= $index ?>"></button>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- About Section -->
<section class="py-12 md:py-16 bg-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-red-iegco"><?= __('About Us') ?></h2>
        <div class="w-16 md:w-20 h-1 bg-red-iegco mx-auto my-3 md:my-4"></div>
        <p class="text-gray-700 text-base md:text-lg max-w-3xl mx-auto leading-relaxed">
            <?= $about_text ?>
        </p>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-12 md:py-16 bg-gray-100" id="statsSection">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 text-center">
            <div class="bg-white p-4 md:p-6 rounded-lg shadow hover:shadow-lg transition">
                <div class="text-3xl md:text-4xl font-bold text-red-iegco mb-1 md:mb-2">
                    <span class="counter" data-target="<?= $happy_clients_num ?>" data-suffix="<?= $happy_suffix ?>">0</span>
                </div>
                <div class="text-gray-700 font-semibold text-sm md:text-base"><?= __('Happy Clients') ?></div>
            </div>
            <div class="bg-white p-4 md:p-6 rounded-lg shadow hover:shadow-lg transition">
                <div class="text-3xl md:text-4xl font-bold text-red-iegco mb-1 md:mb-2">
                    <span class="counter" data-target="<?= $machines_num ?>" data-suffix="<?= $machines_suffix ?>">0</span>
                </div>
                <div class="text-gray-700 font-semibold text-sm md:text-base"><?= __('Machines Installed') ?></div>
            </div>
            <div class="bg-white p-4 md:p-6 rounded-lg shadow hover:shadow-lg transition">
                <div class="text-3xl md:text-4xl font-bold text-red-iegco mb-1 md:mb-2">
                    <span class="counter" data-target="<?= $countries_num ?>" data-suffix="<?= $countries_suffix ?>">0</span>
                </div>
                <div class="text-gray-700 font-semibold text-sm md:text-base"><?= __('Countries Exported') ?></div>
            </div>
            <div class="bg-white p-4 md:p-6 rounded-lg shadow hover:shadow-lg transition">
                <div class="text-3xl md:text-4xl font-bold text-red-iegco mb-1 md:mb-2">
                    <span class="counter" data-target="<?= $support_num ?>" data-suffix="<?= $support_suffix ?>">0</span>
                </div>
                <div class="text-gray-700 font-semibold text-sm md:text-base"><?= __('Technical Support') ?></div>
            </div>
        </div>
    </div>
</section>

<!-- ====== قسم العملاء ====== -->
<?php if (!empty($clients)): ?>
<section class="py-12 md:py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8 md:mb-10">
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-800">
                <i class="fas fa-handshake text-red-600 mr-2"></i>
                <?= ($lang == 'ar') ? 'عملاؤنا' : 'Our Clients' ?>
            </h2>
            <div class="w-16 md:w-20 h-1 bg-red-iegco mx-auto mt-2 md:mt-3"></div>
            <p class="text-gray-600 mt-3 max-w-2xl mx-auto text-sm md:text-base">
                <?= ($lang == 'ar') ? 'نفخر بثقة عملائنا في مختلف القطاعات الصناعية' : 'We are proud of our clients trust across various industrial sectors' ?>
            </p>
        </div>
        
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 md:gap-6">
            <?php foreach ($clients as $client): ?>
            <div class="group flex flex-col items-center bg-gray-50 rounded-xl p-4 md:p-6 transition-all duration-300 hover:shadow-lg hover:bg-white border border-transparent hover:border-red-200">
                <?php if (!empty($client['logo'])): ?>
                    <div class="w-20 h-20 md:w-24 md:h-24 flex items-center justify-center bg-white rounded-lg shadow-sm p-3 transition-transform duration-300 group-hover:scale-110 group-hover:shadow-md">
                        <img src="assets/uploads/clients/<?= htmlspecialchars($client['logo']) ?>" 
                             alt="<?= htmlspecialchars($client['name']) ?>" 
                             class="max-w-full max-h-full object-contain"
                             onerror="this.style.display='none'">
                    </div>
                <?php else: ?>
                    <div class="w-20 h-20 md:w-24 md:h-24 flex items-center justify-center bg-white rounded-lg shadow-sm p-3 transition-transform duration-300 group-hover:scale-110 group-hover:shadow-md">
                        <i class="fas fa-building text-3xl md:text-4xl text-gray-300"></i>
                    </div>
                <?php endif; ?>
                <p class="text-xs md:text-sm text-gray-700 mt-3 text-center font-medium group-hover:text-red-600 transition">
                    <?= htmlspecialchars($client['name']) ?>
                </p>
                <?php if (!empty($client['website'])): ?>
                    <a href="<?= htmlspecialchars($client['website']) ?>" target="_blank" class="text-[10px] md:text-xs text-blue-600 hover:underline mt-1 opacity-0 group-hover:opacity-100 transition duration-300">
                        <i class="fas fa-external-link-alt mr-1"></i> <?= ($lang=='ar')?'زيارة':'Visit' ?>
                    </a>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ====== قسم الحملات الإعلانية ====== -->
<?php if (!empty($campaigns)): ?>
<section class="py-12 md:py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-10">
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-800">
                <i class="fas fa-bullhorn text-red-600 mr-2"></i>
                <?= ($lang == 'ar') ? 'حملاتنا الإعلانية' : 'Our Campaigns' ?>
            </h2>
            <div class="w-16 md:w-20 h-1 bg-red-iegco mx-auto mt-2"></div>
            <p class="text-gray-600 mt-3 max-w-2xl mx-auto text-sm md:text-base">
                <?= ($lang == 'ar') ? 'اكتشف أحدث العروض والحلول المقدمة من شركائنا' : 'Discover the latest offers and solutions from our partners' ?>
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($campaigns as $campaign): ?>
            <div class="group bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 hover:border-red-200">
                <?php if (!empty($campaign['image'])): ?>
                    <div class="relative h-48 overflow-hidden">
                        <img src="assets/uploads/campaigns/<?= htmlspecialchars($campaign['image']) ?>" 
                             alt="<?= htmlspecialchars($campaign['title']) ?>" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <?php if ($campaign['is_featured']): ?>
                            <span class="absolute top-3 right-3 bg-yellow-400 text-yellow-900 text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                                <i class="fas fa-star mr-1"></i> <?= ($lang=='ar')?'مميز':'Featured' ?>
                            </span>
                        <?php endif; ?>
                        <?php if ($campaign['client_name']): ?>
                            <div class="absolute bottom-3 left-3 bg-black/60 text-white text-xs px-3 py-1 rounded-full flex items-center gap-2">
                                <i class="fas fa-building"></i>
                                <?= htmlspecialchars($campaign['client_name']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="h-48 bg-gradient-to-r from-red-100 to-gray-100 flex items-center justify-center">
                        <i class="fas fa-bullhorn text-6xl text-gray-300"></i>
                    </div>
                <?php endif; ?>
                
                <div class="p-5">
                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-red-600 transition">
                        <?= htmlspecialchars($campaign['title']) ?>
                    </h3>
                    <?php if (!empty($campaign['subtitle'])): ?>
                        <p class="text-sm text-gray-500 mt-1"><?= htmlspecialchars($campaign['subtitle']) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($campaign['description'])): ?>
                        <p class="text-gray-600 text-sm mt-2 line-clamp-2"><?= htmlspecialchars($campaign['description']) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($campaign['link'])): ?>
                        <a href="<?= htmlspecialchars($campaign['link']) ?>" class="inline-block mt-4 text-red-600 font-semibold hover:text-red-700 transition group-hover:translate-x-1">
                            <?= htmlspecialchars($campaign['link_text'] ?? ($lang=='ar'?'اكتشف المزيد':'Learn More')) ?>
                            <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Testimonials Section -->
<?php if (!empty($testimonials)): ?>
<section class="py-12 md:py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8 md:mb-10">
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-red-iegco"><?= __('What Our Clients Say About IEGCO') ?></h2>
            <div class="w-16 md:w-20 h-1 bg-red-iegco mx-auto mt-2 md:mt-3 mb-3 md:mb-4"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            <?php foreach ($testimonials as $t): ?>
            <div class="bg-gray-50 p-4 md:p-5 rounded-lg shadow hover:shadow-md transition">
                <div class="text-yellow-400 mb-2 text-sm md:text-base"><?php for ($i=1; $i<=5; $i++): echo $i <= $t['rating'] ? '★' : '☆'; endfor; ?></div>
                <p class="text-gray-600 italic text-sm md:text-base mb-3">“<?= htmlspecialchars(substr($t['content'], 0, 120)) ?>”</p>
                <h4 class="font-bold mt-2 text-base md:text-lg"><?= htmlspecialchars($t['client_name']) ?></h4>
                <p class="text-sm text-gray-500"><?= htmlspecialchars($t['client_position'] ?? '') ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- FAQ Section -->
<?php if (!empty($faqs)): ?>
<section class="py-12 md:py-16 bg-gray-100">
    <div class="container mx-auto px-4 max-w-3xl">
        <div class="text-center mb-8 md:mb-10">
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-red-iegco"><?= __('FAQ') ?></h2>
            <div class="w-16 md:w-20 h-1 bg-red-iegco mx-auto mt-2 md:mt-3 mb-3 md:mb-4"></div>
        </div>
        <div class="space-y-3 md:space-y-4">
            <?php foreach ($faqs as $faq): ?>
            <div class="bg-white rounded-lg shadow hover:shadow-md transition">
                <button class="faq-btn w-full text-left p-3 md:p-4 font-semibold flex justify-between items-center hover:bg-gray-50 transition text-sm md:text-base">
                    <span class="pr-2"><?= htmlspecialchars($faq['question']) ?></span>
                    <i class="fas fa-chevron-down text-red-iegco transition-transform duration-300 flex-shrink-0 ml-2"></i>
                </button>
                <div class="faq-answer hidden p-3 md:p-4 pt-0 text-gray-600 border-t text-sm md:text-base leading-relaxed"><?= nl2br(htmlspecialchars($faq['answer'])) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ====== السلايدر - تشغيل تلقائي ======
    const slides = document.querySelectorAll('.slide-item');
    if (slides.length) {
        let current = 0;
        let interval;
        let isTransitioning = false;
        
        const showSlide = (index) => {
            if (isTransitioning) return;
            isTransitioning = true;
            
            slides.forEach((s, i) => { 
                s.style.opacity = i === index ? '1' : '0'; 
                s.style.zIndex = i === index ? '10' : '0'; 
                s.style.transition = 'opacity 0.5s ease';
            });
            
            document.querySelectorAll('.slider-dot').forEach((dot, i) => {
                if (i === index) { 
                    dot.classList.add('bg-white', 'w-4', 'md:w-6'); 
                    dot.classList.remove('bg-white/50', 'w-2', 'md:w-3'); 
                } else { 
                    dot.classList.remove('bg-white', 'w-4', 'md:w-6'); 
                    dot.classList.add('bg-white/50', 'w-2', 'md:w-3'); 
                }
            });
            
            current = index;
            
            setTimeout(() => {
                isTransitioning = false;
            }, 600);
        };
        
        const nextSlide = () => { 
            const next = (current + 1) % slides.length; 
            showSlide(next); 
        };
        
        const prevSlide = () => { 
            const prev = (current - 1 + slides.length) % slides.length; 
            showSlide(prev); 
        };
        
        const startAutoPlay = () => { 
            if (interval) clearInterval(interval); 
            interval = setInterval(nextSlide, 4000); 
        };
        
        const stopAutoPlay = () => { 
            if (interval) { 
                clearInterval(interval); 
                interval = null; 
            } 
        };
        
        // أزرار التحكم
        document.querySelector('.slider-prev')?.addEventListener('click', (e) => {
            e.stopPropagation();
            stopAutoPlay();
            prevSlide();
            setTimeout(startAutoPlay, 100);
        });
        
        document.querySelector('.slider-next')?.addEventListener('click', (e) => {
            e.stopPropagation();
            stopAutoPlay();
            nextSlide();
            setTimeout(startAutoPlay, 100);
        });
        
        document.querySelectorAll('.slider-dot').forEach(dot => {
            dot.addEventListener('click', (e) => {
                e.stopPropagation();
                const idx = parseInt(e.target.dataset.index);
                stopAutoPlay();
                showSlide(idx);
                setTimeout(startAutoPlay, 100);
            });
        });
        
        // بدء التشغيل التلقائي
        startAutoPlay();
        
        // إيقاف التشغيل عند hover
        const sliderContainer = document.querySelector('.relative.h-\\[400px\\]');
        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', stopAutoPlay);
            sliderContainer.addEventListener('mouseleave', startAutoPlay);
        }
    }
    
    // ====== الأسئلة الشائعة ======
    document.querySelectorAll('.faq-btn').forEach(btn => btn.addEventListener('click', () => { 
        btn.nextElementSibling.classList.toggle('hidden'); 
        btn.querySelector('i').classList.toggle('rotate-180'); 
    }));
    
    // ====== عداد الأرقام (Counter Animation) ======
    const counters = document.querySelectorAll('.counter');
    
    const startCounter = (counter) => {
        const target = parseInt(counter.dataset.target);
        const suffix = counter.dataset.suffix || '';
        const duration = 2000;
        const step = Math.max(1, Math.floor(target / 60));
        
        let current = 0;
        const increment = () => {
            current += step;
            if (current >= target) {
                counter.textContent = target + suffix;
                return;
            }
            counter.textContent = current + suffix;
            requestAnimationFrame(increment);
        };
        
        setTimeout(() => {
            increment();
        }, 300);
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                if (!counter.classList.contains('counted')) {
                    counter.classList.add('counted');
                    startCounter(counter);
                }
            }
        });
    }, { threshold: 0.3 });
    
    counters.forEach(counter => {
        observer.observe(counter);
    });
});
</script>

<?php include 'inc/footer.php'; ?>