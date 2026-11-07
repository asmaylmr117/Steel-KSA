<?php
require_once 'db.php';
$stmt = $pdo->query("SELECT * FROM articles ORDER BY id DESC");
$articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ستيل للمعدات التجارية | بيع وشراء المعدات المستعملة</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
</head>
<body>

    <div id="loading-screen">
        <img src="images/IMG-20260825-WA0000-removebg-preview.png" alt="Steel Logo">
    </div>
    <div class="site-wrapper">
        <div class="luxury-pattern"></div>
        <div class="glow-orb orb-1"></div>
        <div class="glow-orb orb-2"></div>
    </div>
    <header class="top-header">
        <nav class="glass-navigation">
            <div class="nav-inside">
                <div class="brand-identity">
                    <img src="images/IMG-20260825-WA0000-removebg-preview.png" alt="ستيل">
                    <div class="brand-titles">
                        <span class="main-title-text">ستيل</span>
                        <span class="sub-title-text">للمعدات التجارية المستعملة</span>
                    </div>
                </div>

                <ul class="desktop-links">
                    <li><a href="#home" class="nav-item active" data-nav="home">الرئيسية</a></li>
                    <li><a href="#about" class="nav-item" data-nav="about">عننا</a></li>
                    <li><a href="#services" class="nav-item" data-nav="services">خدماتنا</a></li>
                    <li><a href="#gallery" class="nav-item" data-nav="gallery">معرض أعمالنا</a></li>
                    <li><a href="#blog" class="nav-item" data-nav="blog">المدونة</a></li>
                    <li><a href="#testimonials" class="nav-item" data-nav="testimonials">آراء العملاء</a></li>
                    <li><a href="#why-us" class="nav-item" data-nav="why-us">لماذا نحن</a></li>
                    <li><a href="#contact" class="nav-item" data-nav="contact">تواصل معنا</a></li>
                </ul>

                <div class="nav-actions">
                    <a href="tel:0508627965" class="premium-call-btn">
                        <span>0508627965</span>
                    </a>
                    <div class="hamburger-icon" id="open-sidebar">
                        <span></span><span></span><span></span>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    <aside class="compact-sidebar" id="sidebar-menu">
        <div class="sidebar-header">
            <button class="close-sidebar-btn" id="close-sidebar">&times;</button>
        </div>
        <div class="sidebar-links-wrapper">
            <a href="#home" class="sidebar-link active" data-nav="home">الرئيسية</a>
            <a href="#about" class="sidebar-link" data-nav="about">عننا</a>
            <a href="#services" class="sidebar-link" data-nav="services">خدماتنا</a>
            <a href="#gallery" class="sidebar-link" data-nav="gallery">معرض أعمالنا</a>
            <a href="#blog" class="sidebar-link" data-nav="blog">المدونة</a>
            <a href="#testimonials" class="sidebar-link" data-nav="testimonials">آراء العملاء</a>
            <a href="#why-us" class="sidebar-link" data-nav="why-us">لماذا نحن</a>
            <a href="#contact" class="sidebar-link" data-nav="contact">تواصل معنا</a>
        </div>
    </aside>
    <section id="home" class="hero-section">
        <div class="hero-container">
            <div class="hero-content-left">
                <h1 class="main-heading">أفضل شركة <span>بيع وشراء المعدات التجارية المستعملة</span> في جدة</h1>
                <p class="main-paragraph">
                    نحن في <strong>ستيل للمعدات التجارية</strong> فخورون بكوننا الوجهة الأولى في المملكة العربية السعودية لخدمات شراء المعدات التجارية المستعملة وبيعها بأعلى معايير الجودة. سواء كنت تبحث عن معدات مطاعم مستعملة، معدات كافيهات مستعملة، أو تجهيز مخابز وملاحم وسوبر ماركت، فنحن نوفر لك كل ما تحتاجه. متخصصون في أفران المطاعم المستعملة، أفران البيتزا، مكائن البروست، ثلاجات العرض، و غرف التبريد. نحن نغطي كافة احتياجاتكم من مكيفات مستعملة و رفوف مستودعات مع خدمات الفك والتركيب والتقييم العادل.
                </p>
                <div class="keyword-tags">
                    <span class="tag-item">#معدات_مطاعم_جدة</span>
                    <span class="tag-item">#شراء_مكيفات_مستعملة</span>
                    <span class="tag-item">#معدات_فنادق</span>
                </div>
            </div>

            <div class="hero-content-right">
                <div class="action-card-glass">
                    <h2 class="card-title">تواصل مباشر معنا</h2>
                    <div class="action-buttons-stack">
                        <a href="tel:0508627965" class="hero-btn-call">إتصال هاتفي</a>
                        <a href="https://wa.me/966508627965" class="hero-btn-whatsapp">واتساب مباشر</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="about" class="about-ultra-section">
    <div class="luxury-container">
        <div class="about-top-branding">
            <span class="badge">الرائد الأول في المملكة</span>
            <h2 class="section-title-bold">لماذا تختار <span>ستيل للمعدات التجارية</span>؟</h2>
            <div class="accent-line"><span></span></div>
        </div>

        <div class="about-main-wrapper">
            <div class="about-info-box">
                <h3 class="about-sub-heading">نحن ستيل للمعدات التجارية المستعملة، متخصصون في شراء وبيع المعدات المستعملة في جميع أنحاء المملكة.</h3>
                <p class="about-text-content">
                    تعتبر شركة <strong>ستيل للمعدات التجارية</strong> الوجهة الأكثر ثقة في <strong>المملكة العربية السعودية</strong> وتحديداً في <strong>جدة</strong> لتقديم خدمات <span>بيع وشراء المعدات التجارية المستعملة للمطاعم والكافيهات والمخابز والملاحم والسوبر ماركت</span>. نحن نمتلك خبرة واسعة في <span>شراء المعدات التجارية المستعملة</span> و<span>بيع معدات المطاعم</span> وتجهيز المحلات التجارية بأعلى معايير الجودة وأنسب الأسعار التي لا تقبل المنافسة.
                </p>
                <p class="about-text-content">
                    في <strong>ستيل</strong>، نوفر لعملائنا تشكيلة شاملة من <span>معدات المطاعم والكافيهات المستعملة</span>، بما في ذلك <span>أفران مطاعم مستعملة</span>، <span>أفران مخابز مستعملة</span>، <span>أفران دوارة مستعملة</span>، <span>أفران بيتزا مستعملة</span>، بالإضافة إلى <span>مكائن بروست مستعملة</span>، <span>قلايات مستعملة</span>، <span>قريل مستعمل</span>، و<span>معدات شاورما مستعملة</span>. نحن ندرك أهمية التبريد، لذا نوفر <span>ثلاجات عرض مستعملة</span>، <span>فريزرات مستعملة</span>، و<span>غرف تبريد مستعملة</span> بأداء ممتاز.
                </p>
                <p class="about-text-content">
                    لا تقتصر خدماتنا على معدات الطبخ، بل نعد الخيار الأول عند <span>شراء المكيفات المستعملة</span> و<span>بيع وشراء المكيفات المستعملة</span> بجميع أنواعها مثل <span>مكيفات سبليت مستعملة</span>، <span>مكيفات شباك مستعملة</span>، و<span>مكيفات تجارية مستعملة</span>. كما نتميز في توفير <span>مكائن قهوة مستعملة</span>، <span>مطاحن قهوة</span>، <span>عجانات مستعملة</span>، <span>خلاطات</span>، و<span>فرامات ومناشير لحم مستعملة</span>، مع خدماتنا المتكاملة في <span>رفوف المستودعات</span> وفك وتركيب الرفوف والسكراب، مع الالتزام بالتقييم العادل والسرعة القصوى.
                </p>
            </div>

            <div class="about-visual-box">
                <div class="stats-dynamic-grid">
                    <div class="stat-item-card color-blue">
                        <div class="stat-circle">
                            <h4 class="counter" data-target="10000">0</h4>
                        </div>
                        <h5>عميل راضٍ</h5>
                        <p>ثقة متبادلة في كافة مدن المملكة</p>
                    </div>
                    <div class="stat-item-card color-orange">
                        <div class="stat-circle">
                            <h4 class="counter" data-target="24">0</h4>
                        </div>
                        <h5>ساعة / 7 أيام</h5>
                        <p>استجابة فورية ودعم فني متواصل</p>
                    </div>
                    <div class="stat-item-card color-dark">
                        <div class="stat-circle">
                            <h4 class="counter" data-target="100">0</h4>
                        </div>
                        <h5>تغطية شاملة</h5>
                        <p>نصلكم في أي مكان داخل المملكة</p>
                    </div>
                    <div class="stat-item-card color-blue-light">
                        <div class="stat-circle">
                            <h4 class="counter" data-target="15">0</h4>
                        </div>
                        <h5>عام من الخبرة</h5>
                        <p>احترافية في التقييم والفك والنقل</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="about-footer-features">
            <div class="feat-card">
                <div class="f-icon">🚚</div>
                <h6>سرعة التنفيذ</h6>
                <p>نلتزم بمواعيد الفك والنقل في وقت قياسي</p>
            </div>
            <div class="feat-card">
                <div class="f-icon">💰</div>
                <h6>تقييم عادل</h6>
                <p>نضمن لك أفضل سعر عند بيع معداتك لنا</p>
            </div>
            <div class="feat-card">
                <div class="f-icon">🛠</div>
                <h6>فريق محترف</h6>
                <p>خبراء في فك وتركيب كافة المعدات التجارية</p>
            </div>
        </div>
    </div>
</section>
<section id="services" class="services-ultra">
    <div class="services-container">
        <div class="services-intro">
            <span class="label">خدمات ستيل الاحترافية</span>
            <h2 class="section-title-light">دليل خدمات <span>بيع وشراء المعدات التجارية</span> الشامل</h2>
            <div class="luxury-separator"></div>
            <p class="intro-desc">نحن في ستيل للمعدات التجارية نوفر حلولاً متكاملة لتجهيز المشاريع بأفضل المعدات المستعملة في جدة وكافة أنحاء المملكة العربية السعودية.</p>
        </div>

        <div class="services-grid-two-cols">
            <div class="service-card-premium">
                <div class="card-glow"></div>
                <div class="card-icon-box">🍱</div>
                <h3>بيع وشراء معدات المطاعم والكافيهات المستعملة</h3>
                <p>نحن الخبراء الأوائل في <span>بيع وشراء المعدات التجارية المستعملة للمطاعم والكافيهات</span> بجدة. نوفر تشكيلة ضخمة من <span>معدات مطاعم مستعملة</span> و<span>معدات كافيهات مستعملة</span>، بما في ذلك <span>طاولات ستانلس مستعملة</span> وكافة تجهيزات المطابخ المركزية. خدماتنا في <span>شراء المعدات التجارية المستعملة</span> تضمن لك أفضل تقييم سعري في المملكة، حيث نشتري ونبيع كافة أدوات الطبخ والتحضير والتقديم، مع ضمان الجودة العالية لجميع <span>معدات المطاعم والكافيهات المستعملة</span> التي نوفرها لدعم مشروعك الجديد أو القائم بأقل التكاليف.</p>
                <ul class="card-list">
                    <li>تجهيز مطابخ الفنادق والمطاعم</li>
                    <li>توفير أدوات التحضير الستانلس ستيل</li>
                    <li>بيع وشراء معدات تقديم الطعام</li>
                </ul>
            </div>

            <div class="service-card-premium">
                <div class="card-glow"></div>
                <div class="card-icon-box">🔥</div>
                <h3>تجهيزات الأفران (دوارة، بيتزا، مخابز)</h3>
                <p>نقدم حلولاً متكاملة في <span>معدات مخابز مستعملة</span>، حيث نوفر <span>أفران مطاعم مستعملة</span> و<span>أفران مخابز مستعملة</span> بمواصفات فنية ممتازة. تشمل خدماتنا <span>أفران دوارة مستعملة</span> للإنتاج الكثيف، و<span>أفران بيتزا مستعملة</span> بأنواعها الحجرية والسير. نحن متخصصون في <span>بيع وشراء المعدات التجارية المستعملة</span> الخاصة بالمخابز، ونوفر <span>عجانات مستعملة</span> و<span>خلاطات مستعملة</span> ضخمة. نضمن لك الحصول على فرن مخبز مستعمل يعمل بكفاءة المصنع لتوفير الوقت والجهد، مع تغطية شاملة لخدماتنا في كافة مدن المملكة.</p>
                <ul class="card-list">
                    <li>أفران دوارة وحجرية وكهربائية</li>
                    <li>عجانات ومخمرّات وقطاعات عجين</li>
                    <li>تجهيزات حلواني ومعجنات متكاملة</li>
                </ul>
            </div>

            <div class="service-card-premium">
                <div class="card-glow"></div>
                <div class="card-icon-box">🍗</div>
                <h3>مكائن البروست والقلايات ومعدات الشاورما</h3>
                <p>نوفر أقوى <span>مكائن بروست مستعملة</span> (هني بيني وضغط) و<span>قلايات مستعملة</span> زيت وكهرباء بماركات عالمية. تشمل خدماتنا توفير <span>قريل مستعمل</span> (صاج وشبكة) و<span>معدات شاورما مستعملة</span> (شوايات غاز وكهرباء) وسكاكين تقطيع احترافية. إذا كنت تبحث عن <span>بيع معدات المطاعم</span> الخاصة بالوجبات السريعة، فإننا نوفر لك <span>معدات المطاعم والكافيهات المستعملة</span> التي تتحمل ضغط العمل العالي، مع فحص دقيق لجميع التوصيلات والقطع لضمان أمان وسلامة التشغيل في مطعمك بجدة.</p>
                <ul class="card-list">
                    <li>مكائن بروست ضغط ماركات عالمية</li>
                    <li>قلايات بطاطس مفردة ومزدوجة</li>
                    <li>شوايات شاورما وقريلات ستانلس</li>
                </ul>
            </div>

            <div class="service-card-premium">
                <div class="card-glow"></div>
                <div class="card-icon-box">❄️</div>
                <h3>ثلاجات العرض وفريزرات وغرف التبريد</h3>
                <p>نحن متخصصون في <span>شراء الثلاجات المستعملة</span> وتوفير <span>ثلاجات عرض مستعملة</span> للسوبر ماركت والمطاعم. نوفر <span>فريزرات مستعملة</span> (أرضي وعمودي) و<span>غرف تبريد مستعملة</span> (تبريد وتجميد) بمساحات متنوعة تناسب احتياجات المستودعات. خدماتنا في <span>غرف التبريد</span> تشمل الفك والتركيب والنقل بجدة والمملكة. نضمن لك كفاءة عالية في أنظمة التبريد والمواتير، حيث نعد الأفضل في <span>بيع وشراء المعدات التجارية المستعملة</span> الخاصة بقطاع التجزئة والغذائيات، مع توفير حلول ذكية لحفظ المنتجات.</p>
                <ul class="card-list">
                    <li>ثلاجات عرض حلويات وأجبان</li>
                    <li>تصميم وتركيب غرف تبريد متكاملة</li>
                    <li>فريزرات تخزين وتجميد عميق</li>
                </ul>
            </div>

            <div class="service-card-premium">
                <div class="card-glow"></div>
                <div class="card-icon-box">☕</div>
                <h3>مكائن ومطاحن القهوة ومعدات الكافيهات</h3>
                <p>نوفر لعشاق الكافيهات <span>مكائن قهوة مستعملة</span> (إسبريسو وقهوة مختصة) و<span>مطاحن قهوة مستعملة</span> من أشهر الماركات الإيطالية. تشمل مجموعتنا <span>خلاطات مستعملة</span> للعصائر و<span>عجانات مستعملة</span> صغيرة للحلويات. نحن نقوم بعملية <span>تجهيز الكافيهات</span> بالكامل عبر توفير <span>معدات كافيهات مستعملة</span> مضمونة الأداء. سواء كنت ترغب في <span>بيع وشراء المعدات التجارية المستعملة</span> لستار بكس أو كافيه محلي، ستجد لدينا كافة التجهيزات من مكائن ثلج ومبردات حليب، مع خدمة فحص شاملة للمكائن.</p>
                <ul class="card-list">
                    <li>مكائن إسبريسو نصف وأوتوماتيكية</li>
                    <li>مطاحن بن ومعدات تحضير باردة</li>
                    <li>خلاطات ومكائن ثلج احترافية</li>
                </ul>
            </div>

            <div class="service-card-premium">
                <div class="card-glow"></div>
                <div class="card-icon-box">🥩</div>
                <h3>معدات الملاحم وفرامات ومناشير اللحوم</h3>
                <p>نوفر كافة <span>معدات ملاحم مستعملة</span> و<span>معدات سوبر ماركت مستعملة</span> بجودة عالية. يتوفر لدينا <span>فرامات لحم مستعملة</span> بأحجام مختلفة و<span>مناشير لحم مستعملة</span> قوية وحادة جداً لتقطيع العظم. خدماتنا في <span>شراء المعدات التجارية المستعملة</span> للملاحم تضمن لك توفير معدات ستانلس ستيل مضادة للصدأ وسهلة التنظيف. نساعدك في <span>تجهيز المحلات التجارية</span> وتوفير قطاعات مرتديلا وأدوات الوزن والتغليف، مما يضمن لك انطلاقة احترافية لمشروعك في جدة أو أي مدينة في المملكة العربية السعودية.</p>
                <ul class="card-list">
                    <li>فرامات لحم ومناشير عظم ستانلس</li>
                    <li>قطاعات أجبان ومرتديلا</li>
                    <li>موازين إلكترونية وأنظمة تغليف</li>
                </ul>
            </div>

            <div class="service-card-premium">
                <div class="card-glow"></div>
                <div class="card-icon-box">🌀</div>
                <h3>بيع وشراء المكيفات المستعملة (سبليت وشباك)</h3>
                <p>نحن شركة رائدة في <span>بيع وشراء المكيفات المستعملة</span> في جدة والمملكة. نتميز في <span>شراء المكيفات المستعملة</span> بجميع أنواعها وحالاتها، ونوفر <span>مكيفات مستعملة</span>، <span>مكيفات سبليت مستعملة</span>، <span>مكيفات شباك مستعملة</span>، و<span>مكيفات تجارية مستعملة</span> مركزية للمطاعم والمحلات. خدماتنا تشمل الفك والنقل السريع والتقييم العادل للسعر. سواء كنت ترغب في <span>شراء مكيفات مستعملة</span> لمشروعك أو بيع وحداتك القديمة، فنحن نضمن لك أفضل سعر في السوق السعودي مع فريق فني متخصص للتعامل مع كافة الموديلات.</p>
                <ul class="card-list">
                    <li>مكيفات سبليت وشباك ودولابي</li>
                    <li>وحدات تكييف مركزية وتجارية</li>
                    <li>شراء مكيفات الخردة والسكراب</li>
                </ul>
            </div>

            <div class="service-card-premium">
                <div class="card-glow"></div>
                <div class="card-icon-box">🏗️</div>
                <h3>رفوف المستودعات وتجهيز المحلات والسكراب</h3>
                <p>نقدم خدمات <span>رفوف المستودعات</span> و<span>تجهيز المحلات التجارية</span> بأحدث أنظمة التخزين والعرض. تشمل خدماتنا <span>بيع وشراء المعدات التجارية المستعملة</span> الخاصة بالمخازن، مع توفير عمالة لخدمات <span>فك وتركيب الرفوف</span> ونقلها. كما نشتري جميع أنواع <span>السكراب</span> والمعدات التالفة الناتجة عن إغلاق الأنشطة التجارية. نحن نوفر لك حلولاً متكاملة لاستغلال المساحات، مع توفير رفوف أحمال ثقيلة ومتوسطة، وخدمة إخلاء المواقع بسرعة واحترافية في جميع أنحاء المملكة العربية السعودية.</p>
                <ul class="card-list">
                    <li>رفوف تخزين أحمال ثقيلة للمخازن</li>
                    <li>تجهيز أرفف السوبر ماركت والصيدليات</li>
                    <li>شراء السكراب والمعدات الخارجة عن الخدمة</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<section id="gallery" class="gallery-premium-section">
    <div class="gallery-container">
        <div class="gallery-intro">
            <span class="gallery-badge">معرض أعمالنا</span>
            <h2 class="gallery-title">أحدث التجهيزات من <span>مستودعات ستيل</span></h2>
            <div class="gallery-line"></div>
        </div>

        <div class="gallery-grid">
            <div class="gallery-item"><img src="images/IMG-20260823-WA0001.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260823-WA0002.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260823-WA0003.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260823-WA0004.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260823-WA0005.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260823-WA0006.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260823-WA0007.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260823-WA0008.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260823-WA0009.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260823-WA0010.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260823-WA0011.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260823-WA0012.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260823-WA0013.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260823-WA0014.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260823-WA0015.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260824-WA0000.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260824-WA0001.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260824-WA0002.jpg" alt="معدات ستيل"></div>
            <div class="gallery-item"><img src="images/IMG-20260824-WA0003.jpg" alt="معدات ستيل"></div>
        </div>
    </div>
</section>

<section id="blog" class="blog-dark-section">
    <div class="blog-container">
        <div class="blog-header">
            <span class="blog-label">المدونة المعرفية</span>
            <h2 class="blog-main-title">أحدث المقالات في عالم <span>المعدات التجارية</span></h2>
            <div class="blog-divider"></div>
        </div>

        <div class="blog-grid">
            <?php foreach($articles as $art): ?>
            <div class="blog-card">
                <div class="blog-img-box">
                    <img src="<?= htmlspecialchars($art['image']) ?>" alt="<?= htmlspecialchars($art['title']) ?>">
                </div>
                <div class="blog-info">
                    <h3><?= htmlspecialchars($art['title']) ?></h3>
                    <p><?= htmlspecialchars($art['excerpt']) ?></p>
                    <a href="article.php?id=<?= htmlspecialchars($art['slug']) ?>" class="read-more-btn">اقرأ المزيد</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="testimonials" class="testimonials-artistic">
    <div class="t-container">
        <div class="t-header-box">
            <span class="t-badge">ثقة عملائنا</span>
            <h2 class="t-main-title">آراء شركاء النجاح في <span>ستيل للمعدات</span></h2>
            <div class="t-accent-line"></div>
        </div>

        <div class="t-grid">
            <div class="t-card-art">
                <div class="t-quote">"</div>
                <p class="t-comment">تعاملت مع ستيل للمعدات التجارية لتجهيز مطعمي بالكامل، كانت معدات المطاعم المستعملة بحالة ممتازة والأسعار كانت فعلاً منافسة جداً. أنصح بالتعامل معهم بشدة في جدة.</p>
                <h4 class="t-author">أحمد الغامدي</h4>
            </div>

            <div class="t-card-art">
                <div class="t-quote">"</div>
                <p class="t-comment">بعت لهم مكيفات الشركة المستعملة، وكان التقييم السعري عادلاً جداً. فريق الفك والنقل كان سريعاً ومحترفاً في العمل. تجربة ممتازة في بيع وشراء المكيفات المستعملة.</p>
                <h4 class="t-author">محمد السلطان</h4>
            </div>

            <div class="t-card-art">
                <div class="t-quote">"</div>
                <p class="t-comment">تجهيز السوبر ماركت الخاص بي تم عبر رفوف المستودعات من ستيل. الجودة ممتازة والفك والتركيب تم باحترافية عالية جداً وفي وقت قياسي.</p>
                <h4 class="t-author">ياسر الشهري</h4>
            </div>

            <div class="t-card-art">
                <div class="t-quote">"</div>
                <p class="t-comment">ثلاجات العرض وغرف التبريد التي اشتريتها من ستيل تعمل بكفاءة عالية جداً. ستيل للمعدات التجارية وجهة موثوقة فعلاً لكل صاحب مشروع ناجح.</p>
                <h4 class="t-author">سلطان القحطاني</h4>
            </div>

            <div class="t-card-art">
                <div class="t-quote">"</div>
                <p class="t-comment">مكائن البروست وأفران البيتزا المستعملة بحالة رائعة جداً ونظيفة. وفرت الكثير من المال مع ضمان الجودة والأداء القوي من خلال تعاملي مع ستيل.</p>
                <h4 class="t-author">إبراهيم العنزي</h4>
            </div>

            <div class="t-card-art">
                <div class="t-quote">"</div>
                <p class="t-comment">خدمة شراء المعدات التجارية المستعملة لديهم سريعة جداً ومذهلة. اتصلت بهم لبيع معدات مطعمي وتم التقييم والتحميل في نفس اليوم وبسعر ممتاز.</p>
                <h4 class="t-author">حمد الدوسري</h4>
            </div>

            <div class="t-card-art">
                <div class="t-quote">"</div>
                <p class="t-comment">مكائن القهوة والمطاحن التي اشتريتها للكافيه كانت نظيفة جداً وتعمل بكفاءة المكائن الجديدة. شكراً لفريق ستيل على المصداقية والاحترافية.</p>
                <h4 class="t-author">علي الزهراني</h4>
            </div>

            <div class="t-card-art">
                <div class="t-quote">"</div>
                <p class="t-comment">مناشير اللحم وفرامات اللحم المستعملة من ستيل تعمل بقوة جبارة. تجهيز الملاحم من خلالهم هو الخيار الأذكى لأي مستثمر في هذا المجال.</p>
                <h4 class="t-author">صالح المطيري</h4>
            </div>

            <div class="t-card-art">
                <div class="t-quote">"</div>
                <p class="t-comment">أفضل تجربة في بيع معدات المطاعم المستعملة في المملكة. التقييم كان ممتازاً والتعامل احترافي للغاية من لحظة الاتصال وحتى إتمام البيع.</p>
                <h4 class="t-author">فهد العتيبي</h4>
            </div>
        </div>
    </div>
</section>
<section id="faq" class="faq-section-premium">
    <div class="faq-container">
        <div class="faq-header">
            <span class="faq-badge">مركز المساعدة</span>
            <h2 class="faq-title">الأسئلة <span>الشائعة</span></h2>
            <div class="faq-divider"></div>
        </div>

        <div class="faq-wrapper">
            <div class="faq-item">
                <div class="faq-question">
                    <h3>هل تقومون بشراء المعدات من جميع مدن المملكة؟</h3>
                    <span class="faq-arrow">▼</span>
                </div>
                <div class="faq-answer">
                    <p>نعم، نحن في ستيل للمعدات التجارية نغطي مدينة جدة وكافة أنحاء المملكة العربية السعودية. نوفر خدمات التقييم والفك والنقل السريع أينما كان موقع نشاطك التجاري.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>كيف يتم تقييم سعر المعدات التجارية المستعملة؟</h3>
                    <span class="faq-arrow">▼</span>
                </div>
                <div class="faq-answer">
                    <p>يعتمد تقييمنا على عدة معايير احترافية تشمل: الحالة الفنية للمعدة، العلامة التجارية (Brand)، مدة الاستخدام، ومدى توفر قطع الغيار. نضمن لك دائماً التقييم العادل والأعلى في السوق.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>هل توفرون خدمة فك وتركيب الرفوف والمكيفات؟</h3>
                    <span class="faq-arrow">▼</span>
                </div>
                <div class="faq-answer">
                    <p>بكل تأكيد، لدينا فريق فني متخصص في فك وتركيب رفوف المستودعات وجميع أنواع المكيفات (سبليت، شباك، مركزي)، مما يضمن لك سلامة المعدات أثناء النقل وإعادة التركيب.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>ما هي أنواع المكيفات التي تقومون بشرائها؟</h3>
                    <span class="faq-arrow">▼</span>
                </div>
                <div class="faq-answer">
                    <p>نشتري جميع أنواع المكيفات المستعملة، بما في ذلك مكيفات السبليت، مكيفات الشباك، والمكيفات التجارية المركزية (Package) والدولابي، سواء كانت تعمل أو تالفة (سكراب).</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>هل تشترون معدات المطاعم والمخابز التالفة أو السكراب؟</h3>
                    <span class="faq-arrow">▼</span>
                </div>
                <div class="faq-answer">
                    <p>نعم، نشتري المعدات التي خرجت عن الخدمة أو التالفة كـ "سكراب"، بالإضافة إلى بقايا المعادن من المطابخ المركزية والمخازن، ونقوم بإخلاء المواقع بالكامل فوراً.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="why-us" class="why-steel-master">
    <div class="why-bg-fx"></div>
    <div class="why-container">
        <div class="why-header-top">
            <span class="badge-glow">التزامنا تجاهكم</span>
            <h2 class="why-title-fx">لماذا يفضل أصحاب الأعمال <span>ستيل؟</span></h2>
            <div class="title-accent-glow"></div>
        </div>

        <div class="why-creative-layout">
            <div class="why-node node-1">
                <div class="node-content">
                    <div class="node-icon">💰</div>
                    <h3>دفع فوري وتقييم نقدي</h3>
                    <p>نحن نقدر قيمة وقتك وسيولتك، لذا نلتزم بتقديم تقييم عادل وسعر منافس يتم دفعه فوراً عند إتمام عملية الشراء، دون مماطلة أو تأخير في المستحقات.</p>
                </div>
                <div class="node-glow"></div>
            </div>

            <div class="why-node node-2">
                <div class="node-content">
                    <div class="node-icon">👨‍🔧</div>
                    <h3>احترافية الفك والتحميل</h3>
                    <p>نمتلك فريقاً من الفنيين الخبراء القادرين على فك أعقد المعدات التجارية (كغرف التبريد والأفران الضخمة) باحترافية تضمن سلامة المكان والمعدات.</p>
                </div>
                <div class="node-glow"></div>
            </div>

            <div class="why-node node-3">
                <div class="node-content">
                    <div class="node-icon">⏱️</div>
                    <h3>سرعة الاستجابة القصوى</h3>
                    <p>ندرك أن سرعة إخلاء المواقع أو توفير المعدات أمر ضروري، لذا نلتزم بالحضور للمعاينة فور اتصالكم وتدبير كافة الأمور اللوجستية في أسرع وقت ممكن.</p>
                </div>
                <div class="node-glow"></div>
            </div>

            <div class="why-node node-4">
                <div class="node-content">
                    <div class="node-icon">🌍</div>
                    <h3>تغطية شاملة لكل التجهيزات</h3>
                    <p>نحن خيارك المتكامل؛ نشتري ونبيع كل شيء من مكيفات سبليت ورفوف مستودعات إلى أدق معدات المطاعم والكافيهات، مما يغنيك عن التعامل مع عدة أطراف.</p>
                </div>
                <div class="node-glow"></div>
            </div>
        </div>
    </div>
</section>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<section id="contact" class="contact-final-section">
    <div class="contact-max-width">
        <div class="contact-head">
            <span class="c-top-badge">متاحون الآن</span>
            <h2 class="c-title-main">تواصل مباشر مع <span>ستيل للمعدات</span></h2>
            <div class="c-line-glow"></div>
        </div>

        <div class="contact-master-grid">
            <div class="c-row-split">
                <a href="tel:0508627965" class="solid-c call-theme">
                    <div class="s-icon-box"><i class="fa-solid fa-phone-volume"></i></div>
                    <div class="s-info-box">
                        <h3>اتصال هاتفي</h3>
                        <span>0508627965</span>
                    </div>
                </a>
                <a href="https://wa.me/966508627965" class="solid-c wa-theme">
                    <div class="s-icon-box"><i class="fa-brands fa-whatsapp"></i></div>
                    <div class="s-info-box">
                        <h3>واتساب مباشر</h3>
                        <span>0508627965</span>
                    </div>
                </a>
            </div>

            <div class="c-row-split">
                <a href="https://www.facebook.com/share/1JKCT4b6zE/" target="_blank" class="solid-c fb-theme">
                    <div class="s-icon-box"><i class="fa-brands fa-facebook-f"></i></div>
                    <div class="s-info-box">
                        <h3>فيسبوك</h3>
                        <span>Steel Equipment</span>
                    </div>
                </a>
                <a href="https://www.tiktok.com/@user916168042590364" target="_blank" class="solid-c tt-theme">
                    <div class="s-icon-box"><i class="fa-brands fa-tiktok"></i></div>
                    <div class="s-info-box">
                        <h3>تيك توك</h3>
                        <span>@steel_equipment</span>
                    </div>
                </a>
            </div>

            <div class="c-row-single">
                <div class="solid-c loc-theme">
                    <div class="s-icon-box"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="s-info-box">
                        <h3>موقعنا الرئيسي</h3>
                        <span>المملكة العربية السعودية ، جدة </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="footer-master">
    <div class="footer-container">
        <div class="footer-col">
            <h2 class="f-logo">ستيل للمعدات</h2>
            <p class="f-desc">ستيل للمعدات التجارية متخصص في بيع وشراء المعدات التجارية المستعملة للمطاعم والكافيهات والمخابز والملاحم والسوبر ماركت في كافة أنحاء المملكة العربية السعودية.</p>
        </div>
        <div class="footer-col">
            <h3>روابط سريعة</h3>
            <ul class="f-links">
                <li><a href="#home">الرئيسية</a></li>
                <li><a href="#about">عننا</a></li>
                <li><a href="#gallery">معرض الأعمال</a></li>
                <li><a href="#blog">المدونة</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h3>خدماتنا</h3>
            <ul class="f-links">
                <li><a href="#services">معدات مطاعم</a></li>
                <li><a href="#services">معدات كافيهات</a></li>
                <li><a href="#services">شراء مكيفات</a></li>
                <li><a href="#services">رفوف مستودعات</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h3>تواصل معنا</h3>
            <ul class="f-contact">
                <li><i class="fas fa-phone"></i> 0508627965</li>
                <li><i class="fab fa-whatsapp"></i> 0508627965</li>
                <li><i class="fas fa-map-marker-alt"></i> جدة - المملكة العربية السعودية</li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>جميع الحقوق محفوظة © 2026 لشركة ستيل للمعدات التجارية</p>
    </div>
</section>

<div class="floating-actions">
    <a href="https://wa.me/966508627965" class="float-btn wa-float"><i class="fab fa-whatsapp"></i></a>
    <a href="tel:0508627965" class="float-btn call-float"><i class="fas fa-phone-alt"></i></a>
</div>
    <script src="script.js"></script>
</body>
</html>