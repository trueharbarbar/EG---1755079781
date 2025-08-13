<?php
// Query params are: external_id={clickId}&ad_campaign_id={campaignId}&source={networkSource}&sub1={sn_sub1}&sub2={sn_sub2}&sub3={sn_sub3}&sub4={sn_sub4}&sub5={sn_sub5}&sub6={sn_sub6}&campaign_name={campaignName}&app_num={appNum}&app_bundle={appBundle}&adset_id={adsetId}&adset_name={adsetName}&ad_id={adId}&ad_name={adName}&network_channel={networkChannel}&is_organic={isOrganic}&gaid={gaid}&isBackUrl={isBackUrl}&fbp={fbp}&ttp={ttp}&bgp={bgp}&os_name={osName}&os_ver={osVer}&language={language}&country={country}

// Получаем токен из URL (?token=...) или используем дефолтный
$token = isset($_GET['token']) && !empty($_GET['token']) 
    ? $_GET['token'] 
    : '2rzdKpM9Grs1DXrK';

require_once dirname(__FILE__) . '/kclient.php';

$client = new KClient('https://trackerlab.org/', $token);

$client->sendAllParams();        // to send all params from page query
$client->forceRedirectOffer();   // redirect to offer if an offer is chosen
// $client->param('sub_id_5', '123'); // you can send any params
// $client->keyword('PASTE_KEYWORD');  // send custom keyword
// $client->currentPageAsReferrer(); // to send current page URL as click referrer
// $client->disableSessions(); // to disable using session cookie (without this cookie restoreFromSession wouldn't work)
// $client->debug();              // to enable debug mode and show the errors
// $client->execute();           // request to api, show the output and continue
$client->param('sub_id_9', $_SERVER['HTTP_HOST']);
$client->executeAndBreak();      // to stop page execution if there is redirect or some output
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Pyramid Game Studio S.A.E. - شريكك في تطوير ألعاب Match-3 المبتكرة والمخصصة لأجهزة iOS و Android. نصمم تجارب لعب فريدة وجذابة.">
    <meta name="keywords" content="تطوير ألعاب Match-3, ألعاب جوال, iOS, Android, استوديو ألعاب, تصميم ألعاب, برمجة ألعاب, تطوير ألعاب مخصصة, ألعاب أحجية, مصر, القاهرة, Pyramid Game Studio">
    <title>Pyramid Game Studio S.A.E. - تطوير ألعاب Match-3</title>
    <!-- External CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="files/layout.css">
<link rel="icon" type="image/svg+xml" href="files/graphics/favicon.svg">
</head>
<body>
    <!-- Cookie Consent Modal -->
    <div class="modal fade" id="cookieConsentModal" tabindex="-1" aria-labelledby="cookieConsentModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-white">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title" id="cookieConsentModalLabel">إعدادات ملفات تعريف الارتباط</h5>
                </div>
                <div class="modal-body pt-0">
                    <p class="mb-3">نحن نستخدم ملفات تعريف الارتباط لتحسين تجربتك على موقعنا. يمكنك إدارة تفضيلاتك أدناه.</p>
                    <div id="cookieCategories">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="mandatoryCookies" checked disabled>
                            <label class="form-check-label" for="mandatoryCookies">ملفات تعريف الارتباط الضرورية <small>(مطلوبة)</small></label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="analyticsCookies">
                            <label class="form-check-label" for="analyticsCookies">ملفات تعريف الارتباط التحليلية</label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="marketingCookies">
                            <label class="form-check-label" for="marketingCookies">ملفات تعريف الارتباط التسويقية</label>
                        </div>
                    </div>
                    <p class="mt-3 mb-0"><small>لمزيد من المعلومات، يرجى الاطلاع على <a href="cookie-declaration.php" class="text-info">سياسة ملفات تعريف الارتباط</a> الخاصة بنا.</small></p>
                </div>
                <div class="modal-footer border-0 pt-0 justify-content-between">
                    <button type="button" class="btn btn-secondary" id="rejectCookiesBtn">رفض الكل</button>
                    <div>
                        <button type="button" class="btn btn-outline-info me-2" id="customizeCookiesBtn">تخصيص</button>
                        <button type="button" class="btn btn-primary" id="acceptAllCookiesBtn">قبول الكل</button>
                        <button type="button" class="btn btn-primary d-none" id="saveCustomCookiesBtn">حفظ الاختيار</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <header class="bg-dark-overlay py-3">
        <nav class="navbar navbar-expand-lg navbar-dark container">
            <a class="navbar-brand d-flex align-items-center" href="./">
                <img src="files/graphics/logo.svg" alt="Pyramid Game Studio Logo" class="logo-img me-2">
                <span class="fw-bold fs-4">Pyramid Game Studio S.A.E.</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#hero">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">عنّا</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">خدماتنا</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">الميزات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#team">فريقنا</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#industries">القطاعات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#faq">الأسئلة الشائعة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact-form">اتصل بنا</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <!-- Hero Section -->
        <section id="hero" class="hero-section text-white text-center d-flex align-items-center py-5" style="background-image: url('files/graphics/media/hero-match3-bg.jpg'); background-size: cover; background-position: center;">
            <div class="overlay"></div>
            <div class="container position-relative z-1">
                <div class="row align-items-center">
                    <div class="col-lg-8 mx-auto">
                        <h1 class="display-3 fw-bold mb-4">نصنع السحر في ألعاب Match-3</h1>
                        <p class="lead mb-5">
                            Pyramid Game Studio S.A.E. هو استوديو رائد في تطوير ألعاب Match-3 المبتكرة والمخصصة لأجهزة iOS و Android. نحول أفكارك إلى تجارب لعب آسرة.
                        </p>
                    </div>
                </div>
               <div class="row justify-content-center mt-5">
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="card hero-card h-100 p-3">
                            <div class="card-body text-center">
                                <i class="bi bi-controller display-4 text-primary mb-3"></i>
                                <h5 class="card-title fw-bold">أكثر من 50 لعبة</h5>
                                <p class="card-text text-muted">تم تطويرها بنجاح</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="card hero-card h-100 p-3">
                            <div class="card-body text-center">
                                <i class="bi bi-people display-4 text-primary mb-3"></i>
                                <h5 class="card-title fw-bold">150+ مليون</h5>
                                <p class="card-text text-muted">لاعب حول العالم</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="card hero-card h-100 p-3">
                            <div class="card-body text-center">
                                <i class="bi bi-star display-4 text-primary mb-3"></i>
                                <h5 class="card-title fw-bold">تقييم 4.8 نجوم</h5>
                                <p class="card-text text-muted">متوسط تقييمات الألعاب</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="card hero-card h-100 p-3">
                            <div class="card-body text-center">
                                <i class="bi bi-calendar-check display-4 text-primary mb-3"></i>
                                <h5 class="card-title fw-bold">أكثر من 10 سنوات</h5>
                                <p class="card-text text-muted">من الخبرة في المجال</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="about-section py-5 text-white">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 class="h2 fw-bold text-primary mb-3">من نحن</h2>
                        <p class="lead text-muted">Pyramid Game Studio S.A.E. هو قلب الإبداع في عالم ألعاب Match-3.</p>
                    </div>
                    <div class="col-12 col-md-10 mx-auto text-center">
                        <p class="mb-4">
                            نحن فريق من المطورين والمصممين والفنانين الشغوفين، ملتزمون بتقديم تجارب لعب Match-3 استثنائية. منذ تأسيسنا في عام 2014، ركزنا على الجمع بين الابتكار التقني والتصميم الفني لإنشاء ألعاب ليست فقط ممتعة، بل تبقى في الذاكرة.
                        </p>
                        <p class="mb-4">
                            نؤمن بأن كل لعبة هي قصة، وكل لغز هو فرصة للإبداع. من الفكرة الأولية إلى الإطلاق وما بعده، نعمل عن كثب مع عملائنا لضمان أن كل تفصيل يعكس رؤيتهم ويجذب جمهورهم المستهدف.
                        </p>
                        <p class="mb-0">
                            في Pyramid Game Studio، نطور أكثر من مجرد ألعاب؛ نصنع عوالم يمكن للاعبين استكشافها والاستمتاع بها لساعات طويلة.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="services-section py-5 text-white">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="h2 fw-bold text-primary mb-3">خدماتنا المتميزة</h2>
                    <p class="lead text-muted">نقدم مجموعة شاملة من الخدمات لتطوير ألعاب Match-3.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-4 col-lg-3">
                        <div class="service-card p-4 h-100 text-center" style="background-image: url('files/graphics/media/service-bg-custom-dev.webp'); background-size: cover; background-position: center;">
                            <div class="service-overlay"></div>
                            <div class="position-relative z-1">
                                <i class="bi bi-gem display-3 text-info mb-3"></i>
                                <h5 class="fw-bold mb-2">تطوير ألعاب Match-3 مخصصة</h5>
                                <p class="small text-muted">نصمم ونطور ألعابًا فريدة تتناسب مع رؤيتك.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="service-card p-4 h-100 text-center" style="background-image: url('files/graphics/media/service-bg-art-design.webp'); background-size: cover; background-position: center;">
                            <div class="service-overlay"></div>
                            <div class="position-relative z-1">
                                <i class="bi bi-palette display-3 text-info mb-3"></i>
                                <h5 class="fw-bold mb-2">تصميم فني وجرافيك</h5>
                                <p class="small text-muted">رسومات جذابة وشخصيات مبدعة.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="service-card p-4 h-100 text-center" style="background-image: url('files/graphics/media/service-bg-tech-dev.jpg'); background-size: cover; background-position: center;">
                            <div class="service-overlay"></div>
                            <div class="position-relative z-1">
                                <i class="bi bi-code-slash display-3 text-info mb-3"></i>
                                <h5 class="fw-bold mb-2">برمجة وتطوير تقني</h5>
                                <p class="small text-muted">أكواد نظيفة ومنصات قوية (iOS/Android).</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="service-card p-4 h-100 text-center" style="background-image: url('files/graphics/media/service-bg-audio-design.jpg'); background-size: cover; background-position: center;">
                            <div class="service-overlay"></div>
                            <div class="position-relative z-1">
                                <i class="bi bi-soundwave display-3 text-info mb-3"></i>
                                <h5 class="fw-bold mb-2">تصميم صوتي وموسيقى</h5>
                                <p class="small text-muted">تجربة سمعية غامرة للاعبين.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="service-card p-4 h-100 text-center" style="background-image: url('files/graphics/media/service-bg-ux-design.jpg'); background-size: cover; background-position: center;">
                            <div class="service-overlay"></div>
                            <div class="position-relative z-1">
                                <i class="bi bi-lightbulb display-3 text-info mb-3"></i>
                                <h5 class="fw-bold mb-2">تصميم تجربة المستخدم (UX)</h5>
                                <p class="small text-muted">واجهات سهلة الاستخدام وتفاعلية.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="service-card p-4 h-100 text-center" style="background-image: url('files/graphics/media/service-bg-qa-testing.jpg'); background-size: cover; background-position: center;">
                            <div class="service-overlay"></div>
                            <div class="position-relative z-1">
                                <i class="bi bi-bug display-3 text-info mb-3"></i>
                                <h5 class="fw-bold mb-2">اختبار الجودة (QA)</h5>
                                <p class="small text-muted">ضمان خلو اللعبة من الأخطاء.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="service-card p-4 h-100 text-center" style="background-image: url('files/graphics/media/service-bg-post-launch.jpg'); background-size: cover; background-position: center;">
                            <div class="service-overlay"></div>
                            <div class="position-relative z-1">
                                <i class="bi bi-graph-up display-3 text-info mb-3"></i>
                                <h5 class="fw-bold mb-2">تحليل ما بعد الإطلاق</h5>
                                <p class="small text-muted">مراقبة الأداء وتحسينات مستمرة.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="service-card p-4 h-100 text-center" style="background-image: url('files/graphics/media/service-bg-localization.jpg'); background-size: cover; background-position: center;">
                            <div class="service-overlay"></div>
                            <div class="position-relative z-1">
                                <i class="bi bi-globe display-3 text-info mb-3"></i>
                                <h5 class="fw-bold mb-2">توطين اللعبة</h5>
                                <p class="small text-muted">تكييف اللعبة للأسواق العالمية.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="features-section py-5 text-white">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="h2 fw-bold text-primary mb-3">ميزات ألعابنا</h2>
                    <p class="lead text-muted">نحن ندمج أحدث التقنيات مع الإبداع الفني لتقديم تجارب لا تُنسى.</p>
                </div>
                <div class="row">
                    <div class="col-12">
                        <ul class="nav nav-tabs nav-justified mb-4" id="featureTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="gameplay-tab" data-bs-toggle="tab" data-bs-target="#gameplay" type="button" role="tab" aria-controls="gameplay" aria-selected="true">اللعب التفاعلي</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="graphics-tab" data-bs-toggle="tab" data-bs-target="#graphics" type="button" role="tab" aria-controls="graphics" aria-selected="false">رسومات مذهلة</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="monetization-tab" data-bs-toggle="tab" data-bs-target="#monetization" type="button" role="tab" aria-controls="monetization" aria-selected="false">نموذج أعمال مستدام</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="updates-tab" data-bs-toggle="tab" data-bs-target="#updates" type="button" role="tab" aria-controls="updates" aria-selected="false">تحديثات مستمرة</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="featureTabsContent">
                            <div class="tab-pane fade show active" id="gameplay" role="tabpanel" aria-labelledby="gameplay-tab">
                                <div class="row align-items-center">
                                    <div class="col-md-6 mb-4 mb-md-0">
                                        <img src="files/graphics/media/feature-gameplay.png" class="img-fluid rounded shadow-lg" alt="Interactive Gameplay">
                                    </div>
                                    <div class="col-md-6">
                                        <h3 class="fw-bold text-info mb-3">اللعب التفاعلي والمسلي</h3>
                                        <p>
                                            نصمم آليات لعب Match-3 مبتكرة تتجاوز مجرد مطابقة ثلاثة عناصر. ألعابنا تتميز بألغاز فريدة، معززات قوية، وتحديات متجددة تحافظ على تفاعل اللاعبين لساعات طويلة.
                                        </p>
                                        <p>
                                            كل مستوى مصمم بعناية لتقديم تحدٍ جديد، مع تقديم مكافآت مجزية تزيد من رغبة اللاعبين في الاستمرار.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="graphics" role="tabpanel" aria-labelledby="graphics-tab">
                                <div class="row align-items-center">
                                    <div class="col-md-6 mb-4 mb-md-0">
                                        <img src="files/graphics/media/feature-graphics.jpeg" class="img-fluid rounded shadow-lg" alt="Stunning Graphics">
                                    </div>
                                    <div class="col-md-6">
                                        <h3 class="fw-bold text-info mb-3">رسومات مذهلة وتصميم فني غامر</h3>
                                        <p>
                                            الجانب البصري هو مفتاح الانغماس في ألعاب Match-3. فريقنا الفني يخلق عوالم غنية بالتفاصيل، وشخصيات جذابة، ومؤثرات بصرية مبهرة تجعل كل حركة ومطابقة متعة بصرية.
                                        </p>
                                        <p>
                                            من تصميم الواجهة إلى الرسوم المتحركة للعناصر، كل جانب من جوانب اللعبة مصقول بعناية لتقديم تجربة بصرية لا تُنسى.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="monetization" role="tabpanel" aria-labelledby="monetization-tab">
                                <div class="row align-items-center">
                                    <div class="col-md-6 mb-4 mb-md-0">
                                        <img src="files/graphics/media/feature-monetization.png" class="img-fluid rounded shadow-lg" alt="Sustainable Business Model">
                                    </div>
                                    <div class="col-md-6">
                                        <h3 class="fw-bold text-info mb-3">نموذج أعمال مستدام وعادل</h3>
                                        <p>
                                            نحن نساعدك على دمج استراتيجيات تحقيق الدخل بذكاء، مثل عمليات الشراء داخل التطبيق (IAP) والإعلانات المدمجة، بطريقة لا تعيق تجربة اللاعب. نركز على القيمة التي نقدمها للاعبين لضمان استمرارية الإيرادات.
                                        </p>
                                        <p>
                                            هدفنا هو إنشاء ألعاب مربحة تحترم اللاعب وتوفر له خيارات واضحة.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="updates" role="tabpanel" aria-labelledby="updates-tab">
                                <div class="row align-items-center">
                                    <div class="col-md-6 mb-4 mb-md-0">
                                        <img src="files/graphics/media/feature-updates.jpg" class="img-fluid rounded shadow-lg" alt="Continuous Updates">
                                    </div>
                                    <div class="col-md-6">
                                        <h3 class="fw-bold text-info mb-3">تحديثات مستمرة ومحتوى جديد</h3>
                                        <p>
                                            للحفاظ على تفاعل اللاعبين، نخطط وننفذ تحديثات منتظمة تضيف مستويات جديدة، أحداثًا موسمية، وميزات مبتكرة. هذا يضمن أن اللعبة تظل حيوية وجذابة بمرور الوقت.
                                        </p>
                                        <p>
                                            نحن نؤمن بأن اللعبة الناجحة هي تلك التي تستمر في التطور وتقديم الجديد لجمهورها.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section id="team" class="team-section py-5 text-white">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="h2 fw-bold text-primary mb-3">فريقنا المبدع</h2>
                    <p class="lead text-muted">نخبة من الخبراء والشغوفين في عالم تطوير الألعاب.</p>
                </div>
                <div class="timeline-container">
                    <div class="timeline-line"></div>
                    <div class="d-flex flex-nowrap overflow-auto py-3 timeline-scroll">
                        <div class="timeline-item text-center flex-shrink-0 mx-4">
                            <img src="files/graphics/ahmed-gamal.jpg" class="img-fluid rounded-circle mb-3 team-avatar" alt="Ahmed Gamal">
                            <h5 class="fw-bold mb-1">أحمد جمال</h5>
                            <p class="small text-muted mb-0">الرئيس التنفيذي</p>
                            <span class="badge bg-primary mt-2">انضم في: يناير 2014</span>
                        </div>
                        <div class="timeline-item text-center flex-shrink-0 mx-4">
                            <img src="files/graphics/fatima-zahra.jpg" class="img-fluid rounded-circle mb-3 team-avatar" alt="Fatima Zahra">
                            <h5 class="fw-bold mb-1">فاطمة الزهراء</h5>
                            <p class="small text-muted mb-0">مديرة الإبداع</p>
                            <span class="badge bg-primary mt-2">انضمت في: مارس 2014</span>
                        </div>
                        <div class="timeline-item text-center flex-shrink-0 mx-4">
                            <img src="files/graphics/khaled-mansour.jpg" class="img-fluid rounded-circle mb-3 team-avatar" alt="Khaled Mansour">
                            <h5 class="fw-bold mb-1">خالد منصور</h5>
                            <p class="small text-muted mb-0">رئيس قسم البرمجة</p>
                            <span class="badge bg-primary mt-2">انضم في: يوليو 2015</span>
                        </div>
                        <div class="timeline-item text-center flex-shrink-0 mx-4">
                            <img src="files/graphics/mona-ali.jpg" class="img-fluid rounded-circle mb-3 team-avatar" alt="Mona Ali">
                            <h5 class="fw-bold mb-1">منى علي</h5>
                            <p class="small text-muted mb-0">رئيسة قسم الفن</p>
                            <span class="badge bg-primary mt-2">انضمت في: نوفمبر 2015</span>
                        </div>
                        <div class="timeline-item text-center flex-shrink-0 mx-4">
                            <img src="files/graphics/tarek-hassan.jpg" class="img-fluid rounded-circle mb-3 team-avatar" alt="Tarek Hassan">
                            <h5 class="fw-bold mb-1">طارق حسن</h5>
                            <p class="small text-muted mb-0">مصمم ألعاب أول</p>
                            <span class="badge bg-primary mt-2">انضم في: أبريل 2016</span>
                        </div>
                        <div class="timeline-item text-center flex-shrink-0 mx-4">
                            <img src="files/graphics/nour-el-din.jpg" class="img-fluid rounded-circle mb-3 team-avatar" alt="Nour El-Din">
                            <h5 class="fw-bold mb-1">نور الدين</h5>
                            <p class="small text-muted mb-0">مطورة ألعاب</p>
                            <span class="badge bg-primary mt-2">انضمت في: سبتمبر 2017</span>
                        </div>
                        <div class="timeline-item text-center flex-shrink-0 mx-4">
                            <img src="files/graphics/omar-mahmoud.jpg" class="img-fluid rounded-circle mb-3 team-avatar" alt="Omar Mahmoud">
                            <h5 class="fw-bold mb-1">عمر محمود</h5>
                            <p class="small text-muted mb-0">مهندس صوت</p>
                            <span class="badge bg-primary mt-2">انضم في: يناير 2018</span>
                        </div>
                        <div class="timeline-item text-center flex-shrink-0 mx-4">
                            <img src="files/graphics/salma-farid.jpg" class="img-fluid rounded-circle mb-3 team-avatar" alt="Salma Farid">
                            <h5 class="fw-bold mb-1">سلمى فريد</h5>
                            <p class="small text-muted mb-0">أخصائية ضمان الجودة</p>
                            <span class="badge bg-primary mt-2">انضمت في: مارس 2019</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Industries Section -->
        <section id="industries" class="industries-section py-5 text-white">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="h2 fw-bold text-primary mb-3">القطاعات التي نخدمها</h2>
                    <p class="lead text-muted">نقدم حلول تطوير ألعاب Match-3 لمجموعة واسعة من الصناعات.</p>
                </div>
                <div class="row g-4 justify-content-center">
                    <div class="col-sm-12 col-md-6 col-lg-2">
                        <div class="industry-item text-center p-3 rounded position-relative overflow-hidden">
                            <i class="bi bi-shop display-4 text-info mb-2"></i>
                            <h6 class="fw-bold mb-0">التجارة الإلكترونية</h6>
                            <div class="industry-hover-info p-3 rounded text-center">
                                <p class="small mb-0">ألعاب تسويقية لزيادة التفاعل مع المنتجات.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-2">
                        <div class="industry-item text-center p-3 rounded position-relative overflow-hidden">
                            <i class="bi bi-building display-4 text-info mb-2"></i>
                            <h6 class="fw-bold mb-0">الشركات</h6>
                            <div class="industry-hover-info p-3 rounded text-center">
                                <p class="small mb-0">ألعاب لتعزيز العلامة التجارية والولاء.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-2">
                        <div class="industry-item text-center p-3 rounded position-relative overflow-hidden">
                            <i class="bi bi-mortarboard display-4 text-info mb-2"></i>
                            <h6 class="fw-bold mb-0">التعليم</h6>
                            <div class="industry-hover-info p-3 rounded text-center">
                                <p class="small mb-0">ألعاب تعليمية تفاعلية وممتعة.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-2">
                        <div class="industry-item text-center p-3 rounded position-relative overflow-hidden">
                            <i class="bi bi-heart-pulse display-4 text-info mb-2"></i>
                            <h6 class="fw-bold mb-0">الصحة والعافية</h6>
                            <div class="industry-hover-info p-3 rounded text-center">
                                <p class="small mb-0">ألعاب تشجع على العادات الصحية.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-2">
                        <div class="industry-item text-center p-3 rounded position-relative overflow-hidden">
                            <i class="bi bi-airplane display-4 text-info mb-2"></i>
                            <h6 class="fw-bold mb-0">السياحة والضيافة</h6>
                            <div class="industry-hover-info p-3 rounded text-center">
                                <p class="small mb-0">ألعاب ترويجية للوجهات السياحية.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-2">
                        <div class="industry-item text-center p-3 rounded position-relative overflow-hidden">
                            <i class="bi bi-wallet display-4 text-info mb-2"></i>
                            <h6 class="fw-bold mb-0">الخدمات المالية</h6>
                            <div class="industry-hover-info p-3 rounded text-center">
                                <p class="small mb-0">ألعاب لتثقيف العملاء حول الخدمات المالية.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section id="faq" class="faq-section py-5 text-white">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="h2 fw-bold text-primary mb-3">الأسئلة الشائعة</h2>
                    <p class="lead text-muted">اسأل سؤالاً، وسنجيبك بأكثر الأسئلة ذات الصلة.</p>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card p-4 bg-dark-card border-0">
                            <h4 class="mb-4 text-center">اختر اهتمامك:</h4>
                            <div class="d-flex justify-content-center flex-wrap gap-3 mb-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input faq-filter-radio" type="radio" name="faqFilter" id="filterGeneral" value="general" checked>
                                    <label class="form-check-label" for="filterGeneral">عام</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input faq-filter-radio" type="radio" name="faqFilter" id="filterDevelopment" value="development">
                                    <label class="form-check-label" for="filterDevelopment">تطوير الألعاب</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input faq-filter-radio" type="radio" name="faqFilter" id="filterPricing" value="pricing">
                                    <label class="form-check-label" for="filterPricing">التسعير</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input faq-filter-radio" type="radio" name="faqFilter" id="filterSupport" value="support">
                                    <label class="form-check-label" for="filterSupport">الدعم</label>
                                </div>
                            </div>

                            <div class="accordion accordion-flush" id="faqAccordion">
                                <!-- General FAQs -->
                                <div class="accordion-item faq-item general-faq">
                                    <h2 class="accordion-header" id="headingGeneralOne">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGeneralOne" aria-expanded="false" aria-controls="collapseGeneralOne">
                                            ما هي Pyramid Game Studio S.A.E.؟
                                        </button>
                                    </h2>
                                    <div id="collapseGeneralOne" class="accordion-collapse collapse" aria-labelledby="headingGeneralOne" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            نحن استوديو متخصص في تطوير ألعاب Match-3 للهواتف المحمولة (iOS و Android)، نقدم حلولاً شاملة من الفكرة إلى الإطلاق.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item faq-item general-faq">
                                    <h2 class="accordion-header" id="headingGeneralTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGeneralTwo" aria-expanded="false" aria-controls="collapseGeneralTwo">
                                            ما هي أنواع ألعاب Match-3 التي تطورونها؟
                                        </button>
                                    </h2>
                                    <div id="collapseGeneralTwo" class="accordion-collapse collapse" aria-labelledby="headingGeneralTwo" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            نطور مجموعة واسعة من ألعاب Match-3، بما في ذلك الألعاب القائمة على القصص، وألعاب الألغاز، وألعاب البناء، وغيرها، جميعها مصممة لتكون جذابة ومبتكرة.
                                        </div>
                                    </div>
                                </div>

                                <!-- Development FAQs -->
                                <div class="accordion-item faq-item development-faq d-none">
                                    <h2 class="accordion-header" id="headingDevelopmentOne">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDevelopmentOne" aria-expanded="false" aria-controls="collapseDevelopmentOne">
                                            كم يستغرق تطوير لعبة Match-3؟
                                        </button>
                                    </h2>
                                    <div id="collapseDevelopmentOne" class="accordion-collapse collapse" aria-labelledby="headingDevelopmentOne" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            يعتمد الوقت المستغرق على تعقيد اللعبة والميزات المطلوبة، ولكن عادة ما تتراوح المدة من 6 إلى 12 شهرًا للمشاريع الكبيرة.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item faq-item development-faq d-none">
                                    <h2 class="accordion-header" id="headingDevelopmentTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDevelopmentTwo" aria-expanded="false" aria-controls="collapseDevelopmentTwo">
                                            هل تقدمون خدمات ما بعد الإطلاق؟
                                        </button>
                                    </h2>
                                    <div id="collapseDevelopmentTwo" class="accordion-collapse collapse" aria-labelledby="headingDevelopmentTwo" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            نعم، نقدم خدمات الدعم والصيانة والتحديثات المستمرة لضمان استمرارية نجاح اللعبة بعد إطلاقها.
                                        </div>
                                    </div>
                                </div>

                                <!-- Pricing FAQs -->
                                <div class="accordion-item faq-item pricing-faq d-none">
                                    <h2 class="accordion-header" id="headingPricingOne">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePricingOne" aria-expanded="false" aria-controls="collapsePricingOne">
                                            كيف يتم تحديد تكلفة تطوير اللعبة؟
                                        </button>
                                    </h2>
                                    <div id="collapsePricingOne" class="accordion-collapse collapse" aria-labelledby="headingPricingOne" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            تعتمد التكلفة على نطاق المشروع، الميزات المطلوبة، تعقيد التصميم، والجدول الزمني. نقدم عروض أسعار مخصصة بعد مناقشة متطلباتك.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item faq-item pricing-faq d-none">
                                    <h2 class="accordion-header" id="headingPricingTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePricingTwo" aria-expanded="false" aria-controls="collapsePricingTwo">
                                            هل توجد خيارات دفع مرنة؟
                                        </button>
                                    </h2>
                                    <div id="collapsePricingTwo" class="accordion-collapse collapse" aria-labelledby="headingPricingTwo" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            نعم، نناقش مع عملائنا خيارات دفع مرنة تتناسب مع ميزانياتهم وجداولهم الزمنية، بما في ذلك الدفع على مراحل.
                                        </div>
                                    </div>
                                </div>

                                <!-- Support FAQs -->
                                <div class="accordion-item faq-item support-faq d-none">
                                    <h2 class="accordion-header" id="headingSupportOne">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSupportOne" aria-expanded="false" aria-controls="collapseSupportOne">
                                            كيف يمكنني الحصول على الدعم الفني؟
                                        </button>
                                    </h2>
                                    <div id="collapseSupportOne" class="accordion-collapse collapse" aria-labelledby="headingSupportOne" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            يمكنك التواصل مع فريق الدعم الفني لدينا عبر البريد الإلكتروني أو الهاتف الموضح في قسم التواصل، وسنكون سعداء بمساعدتك.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item faq-item support-faq d-none">
                                    <h2 class="accordion-header" id="headingSupportTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSupportTwo" aria-expanded="false" aria-controls="collapseSupportTwo">
                                            ما هي ساعات عمل الدعم؟
                                        </button>
                                    </h2>
                                    <div id="collapseSupportTwo" class="accordion-collapse collapse" aria-labelledby="headingSupportTwo" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            فريق الدعم لدينا متاح من الأحد إلى الخميس، من الساعة 9 صباحًا حتى 5 مساءً بتوقيت القاهرة.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Form Section -->
        <section id="contact-form" class="contact-form-section py-5 text-white">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="h2 fw-bold text-primary mb-3">ابدأ مشروعك اليوم</h2>
                    <p class="lead text-muted">املأ النموذج أدناه لتقديم طلب تطوير لعبة Match-3 مخصصة.</p>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-7">
                        <div class="card p-4 bg-dark-card border-0 shadow-lg">
                            <form action="service-request-success.php" method="POST" id="developmentRequestForm" novalidate>
                                <input type="hidden" name="service-name" value="تطوير لعبة Match-3 مخصصة">

                                <div class="mb-3">
                                    <label for="fullName" class="form-label">الاسم الكامل:</label>
                                    <input type="text" class="form-control" id="fullName" name="fullName" placeholder="مثال: محمد أحمد" required aria-describedby="fullNameHelp">
                                    <div id="fullNameHelp" class="form-text text-muted">الرجاء إدخال اسمك الكامل.</div>
                                    <div class="invalid-feedback">الرجاء إدخال اسمك الكامل (مثال: محمد أحمد).</div>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">البريد الإلكتروني:</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="مثال: email@example.com" required aria-describedby="emailHelp">
                                    <div id="emailHelp" class="form-text text-muted">الرجاء إدخال بريد إلكتروني صالح.</div>
                                    <div class="invalid-feedback">الرجاء إدخال بريد إلكتروني صالح (مثال: email@example.com).</div>
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">رقم الهاتف (اختياري):</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="مثال: +201012345678" aria-describedby="phoneHelp">
                                    <div id="phoneHelp" class="form-text text-muted">الرجاء إدخال رقم هاتف مع رمز الدولة (مثال: +201012345678).</div>
                                    <div class="invalid-feedback">الرجاء إدخال رقم هاتف صالح (مثال: +201012345678).</div>
                                </div>
                                <div class="mb-3">
                                    <label for="companyName" class="form-label">اسم الشركة (اختياري):</label>
                                    <input type="text" class="form-control" id="companyName" name="companyName" placeholder="مثال: شركة النور للتطوير">
                                </div>
                                <div class="mb-3">
                                    <label for="gameIdea" class="form-label">فكرتك عن اللعبة:</label>
                                    <textarea class="form-control" id="gameIdea" name="gameIdea" rows="5" placeholder="صف فكرتك عن لعبة Match-3 التي ترغب في تطويرها، بما في ذلك أي ميزات فريدة أو مفاهيم ترغب في تضمينها." required aria-describedby="gameIdeaHelp"></textarea>
                                    <div id="gameIdeaHelp" class="form-text text-muted">الرجاء وصف فكرتك عن اللعبة بالتفصيل.</div>
                                    <div class="invalid-feedback">الرجاء وصف فكرتك عن اللعبة.</div>
                                </div>
                                <div class="mb-4">
                                    <label for="budget" class="form-label">الميزانية التقديرية (اختياري):</label>
                                    <select class="form-select" id="budget" name="budget">
                                        <option value="">اختر ميزانية تقديرية</option>
                                        <option value="Less than $10,000">أقل من 10,000 دولار</option>
                                        <option value="$10,000 - $50,000">10,000 - 50,000 دولار</option>
                                        <option value="$50,000 - $100,000">50,000 - 100,000 دولار</option>
                                        <option value="More than $100,000">أكثر من 100,000 دولار</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">إرسال طلب التطوير</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer-section py-5 text-white">
        <div class="container">
            <div class="row align-items-center justify-content-between g-4">
                <div class="col-md-6 col-lg-4 text-center text-md-start">
                    <a class="navbar-brand d-flex align-items-center justify-content-center justify-content-md-start mb-3 mb-md-0" href="./">
                        <img src="files/graphics/logo.svg" alt="Pyramid Game Studio Logo" class="logo-img me-2">
                        <span class="fw-bold fs-5">Pyramid Game Studio S.A.E.</span>
                    </a>
                    <p class="small text-muted mb-0 mt-3">متخصصون في تطوير ألعاب الجوال (iOS & Android)</p>
                </div>
                <div class="col-md-6 col-lg-4 text-center">
                    <ul class="list-unstyled d-flex justify-content-center flex-wrap gap-3 mb-3">
                        <li><a href="./#about" class="text-white text-decoration-none small">عنّا</a></li>
                        <li><a href="./#services" class="text-white text-decoration-none small">خدماتنا</a></li>
                        <li><a href="./#features" class="text-white text-decoration-none small">الميزات</a></li>
                        <li><a href="./#team" class="text-white text-decoration-none small">فريقنا</a></li>
                        <li><a href="./#contact-form" class="text-white text-decoration-none small">اتصل بنا</a></li>
                    </ul>
                </div>
                <div class="col-md-6 col-lg-4 text-center text-md-end">
                    <p class="mb-1 small text-muted">العنوان: محافظة القاهرة، حي المقطم، رمز بريدي 11571</p>
                    <p class="mb-1 small text-muted">هاتف: <a href="tel:+201062271119" class="text-muted text-decoration-none">+20 (106) 227-1119</a></p>
                    <p class="mb-3 small text-muted">البريد الإلكتروني: <a href="mailto:info@pyramidgamestudio.eg" class="text-muted text-decoration-none">info@pyramidgamestudio.eg</a></p>
                    <a href="thankyou-page.php" class="btn btn-primary btn-sm">اطلب عرض سعر</a>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="row">
                <div class="col-12 text-center small text-muted">
                    <p class="mb-2">&copy; 2025 Pyramid Game Studio S.A.E. جميع الحقوق محفوظة.</p>
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item"><a href="privacy.php" class="text-muted text-decoration-none">سياسة الخصوصية</a></li>
                        <li class="list-inline-item">|</li>
                        <li class="list-inline-item"><a href="terms-of-use.php" class="text-muted text-decoration-none">شروط الاستخدام</a></li>
                        <li class="list-inline-item">|</li>
                        <li class="list-inline-item"><a href="disclaimer-statement.php" class="text-muted text-decoration-none">إخلاء المسؤولية</a></li>
                        <li class="list-inline-item">|</li>
                        <li class="list-inline-item"><a href="cookie-declaration.php" class="text-muted text-decoration-none">سياسة ملفات تعريف الارتباط</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <!-- External JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="files/app.js"></script>
</body>
</html>