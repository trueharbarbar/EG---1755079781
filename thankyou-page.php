<?php

ob_start();

function getFormValue(array $post, array $possibleNames): string {
    foreach ($possibleNames as $name) {
        if (isset($post[$name])) {
            return trim($post[$name]);
        }
    }
    return '';
}

// Возможные имена полей
$serviceNames = ['service-name', 'service', 'nameService', 'title_service', 'service_name', 'selected-service'];
$tariffNames = ['selected-tariff', 'tariff', 'selected_tariff', 'my-tariff', 'tariff-name'];
$hotelNames = ['name_hotel', 'hotel-title', 'title_hotel', 'selected-hotel'];

// Извлечение значений
$selectedService = getFormValue($_POST, $serviceNames);
$selectedTariff = getFormValue($_POST, $tariffNames);
$selectedHotel = getFormValue($_POST, $hotelNames);

$data = implode("\n", $_POST);
$domain = $_SERVER["HTTP_HOST"];
$to = "lead@" . $domain;
$subject = "Lead";
$message = $data;
$headers = "From: sender@" . $domain;

if (mail($to, $subject, $message, $headers)) {
    // echo "The message has been sent successfully!";
}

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
                        <a class="nav-link active" aria-current="page" href="index.php#hero">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#about">عنّا</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#services">خدماتنا</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#features">الميزات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#team">فريقنا</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#industries">القطاعات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#faq">الأسئلة الشائعة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact-form">اتصل بنا</a>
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

        <div class="container py-5">
            <div class="thank-container" id="thanksBlock">
  <p>شكرًا لك على تعبئة النموذج والتواصل معنا. نؤكد لك أننا استلمنا رسالتك بنجاح.</p>
  <p>سيتم مراجعة محتوى رسالتك وسنتواصل معك في أقرب وقت ممكن. نتمنى لك يومًا سعيدًا.</p>
</div>
        </div>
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
<?php
$page = ob_get_clean();

$page = str_replace('{{service-name-policy}}', htmlspecialchars($selectedService), $page);
$page = str_replace('{{tariff-name-policy}}', htmlspecialchars($selectedTariff), $page);
$page = str_replace('{{hotel-name-policy}}', htmlspecialchars($selectedHotel), $page);

echo $page;
?>