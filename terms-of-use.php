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
            
<div class="dataClauseFrame">
<div id="mainContent" class="agreement-wrapper">
    <div id="introductionSection" class="policy-segment">
        <h2 class="section-box-heading">مقدمة حول اتفاقية المستخدم</h2>
        <p class="paragraph-text">
            نرحب بكم في Pyramid Game Studio S.A.E.. تشكل هذه الوثيقة اتفاقية ملزمة قانونًا بينك، المستخدم أو الكيان الذي تمثله، وبين Pyramid Game Studio S.A.E.، فيما يتعلق بالوصول إلى واستخدام الخدمات والمنتجات والمحتوى المقدمة عبر موقعنا الإلكتروني. من خلال الوصول إلى أو استخدام أي جزء من خدماتنا، فإنك تقر بأنك قد قرأت وفهمت ووافقت على الالتزام بجميع الشروط والأحكام المنصوص عليها هنا. إذا كنت لا توافق على هذه الشروط، فيرجى عدم استخدام خدماتنا. نحن نسعى جاهدين لتوفير بيئة آمنة وشفافة لجميع مستخدمينا، وتوضح هذه الاتفاقية حقوقك وواجباتك، بالإضافة إلى كيفية تعاملنا مع بياناتك الشخصية.
        </p>
        <p class="paragraph-text">
            تهدف هذه الاتفاقية إلى تحديد إطار واضح للتفاعل بينك وبين Pyramid Game Studio S.A.E.، لضمان تجربة سلسة وعادلة. يرجى قراءة هذه الوثيقة بعناية فائقة قبل الشروع في استخدام أي من خدماتنا. يعتبر استخدامك المستمر لخدماتنا بمثابة موافقة منك على أي تحديثات أو تعديلات قد تطرأ على هذه الاتفاقية في المستقبل.
        </p>
    </div>

    <div id="termsOfService" class="policy-segment">
        <h2 class="section-wrap-heading">شروط الخدمة والاستخدام</h2>
        <div id="acceptanceTerms" class="sub-section-box">
            <h3 class="sub-heading">الموافقة على الشروط</h3>
            <p class="paragraph-text">
                باستخدامك لخدمات Pyramid Game Studio S.A.E.، فإنك تقر وتوافق على أنك قد بلغت السن القانوني الذي يسمح لك بإبرام عقود ملزمة وفقًا للقوانين المعمول بها، أو أنك حصلت على موافقة ولي الأمر أو الوصي القانوني إذا كنت قاصرًا. إن موافقتك هذه تمتد لتشمل جميع الشروط والأحكام المذكورة في هذه الاتفاقية، بما في ذلك سياسة الخصوصية التي تعتبر جزءًا لا يتجزأ منها. إذا كنت تستخدم خدماتنا نيابة عن كيان تجاري، فإنك تقر بأن لديك السلطة القانونية لإلزام هذا الكيان بهذه الشروط.
            </p>
        </div>
        <div id="serviceDescription" class="sub-section-wrap">
            <h3 class="sub-heading">وصف الخدمات</h3>
            <p class="paragraph-text">
                تقدم Pyramid Game Studio S.A.E. مجموعة من الخدمات المتخصصة التي تهدف إلى تلبية احتياجات عملائنا في مجالات متنوعة. تشمل هذه الخدمات، على سبيل المثال لا الحصر، [اذكر هنا أمثلة عامة للخدمات مثل: الاستشارات، الحلول الرقمية، الدعم الفني، الدورات التدريبية، إلخ]. نحن نسعى جاهدين لتقديم خدمات عالية الجودة وذات قيمة مضافة. قد نقوم بتحديث أو تعديل أو إيقاف أي جزء من خدماتنا في أي وقت دون إشعار مسبق، ولكننا سنبذل قصارى جهدنا لإبلاغك بأي تغييرات جوهرية تؤثر على استخدامك.
            </p>
        </div>
        <div id="userObligations" class="sub-section-wrap">
            <h3 class="sub-heading">التزامات المستخدم</h3>
            <p class="paragraph-text">
                يتعهد المستخدم بالالتزام بالآتي عند استخدام خدماتنا:
            </p>
            <ul class="list-items">
                <li class="list-item">توفير معلومات دقيقة وكاملة وصحيحة عند التسجيل أو استخدام الخدمات.</li>
                <li class="list-item">عدم استخدام الخدمات لأي غرض غير قانوني أو محظور بموجب هذه الشروط أو القوانين المعمول بها.</li>
                <li class="list-item">عدم محاولة الوصول غير المصرح به إلى أنظمة Pyramid Game Studio S.A.E. أو شبكاتها أو بياناتها.</li>
                <li class="list-item">عدم التدخل في عمل الخدمات أو تعطيلها أو إلحاق الضرر بها أو بالخوادم أو الشبكات المتصلة بالخدمات.</li>
                <li class="list-item">المحافظة على سرية بيانات اعتماد تسجيل الدخول الخاصة بك والمسؤولية عن جميع الأنشطة التي تتم تحت حسابك.</li>
                <li class="list-item">الامتناع عن نشر أو نقل أي محتوى غير قانوني أو ضار أو تشهيري أو مسيء أو عنصري أو ينتهك حقوق الملكية الفكرية للآخرين.</li>
            </ul>
        </div>
        <div id="intellectualProperty" class="sub-section-block">
            <h3 class="sub-heading">الملكية الفكرية</h3>
            <p class="paragraph-text">
                جميع المحتويات الموجودة على موقع Pyramid Game Studio S.A.E.، بما في ذلك النصوص والرسومات والشعارات والأيقونات والصور ومقاطع الفيديو والبرامج والتصميمات، هي ملكية حصرية لـ Pyramid Game Studio S.A.E. أو مرخصيها، ومحمية بموجب قوانين حقوق النشر والعلامات التجارية وبراءات الاختراع وغيرها من قوانين الملكية الفكرية. لا يجوز لك استخدام أو نسخ أو إعادة إنتاج أو توزيع أو تعديل أو إنشاء أعمال مشتقة من أي جزء من محتوى الموقع دون الحصول على إذن كتابي صريح ومسبق منا.
            </p>
        </div>
        <div id="disclaimerLiability" class="sub-section-container">
            <h3 class="sub-heading">إخلاء المسؤولية وتحديدها</h3>
            <p class="paragraph-text">
                يتم تقديم خدمات Pyramid Game Studio S.A.E. "كما هي" و"حسب توفرها" دون أي ضمانات من أي نوع، سواء كانت صريحة أو ضمنية. نحن لا نضمن أن الخدمات ستكون خالية من الأخطاء أو غير منقطعة أو آمنة أو خالية من الفيروسات أو أن أي عيوب سيتم تصحيحها. أنت توافق على أن استخدامك للخدمات يقع على مسؤوليتك وحدك.
            </p>
            <p class="paragraph-text">
                إلى أقصى حد يسمح به القانون، لن تكون Pyramid Game Studio S.A.E. مسؤولة عن أي أضرار مباشرة أو غير مباشرة أو عرضية أو خاصة أو تبعية أو تأديبية، بما في ذلك على سبيل المثال لا الحصر، الأضرار الناجمة عن خسارة الأرباح أو البيانات أو الاستخدام أو الشهرة أو غيرها من الخسائر غير الملموسة، الناتجة عن:
            </p>
            <ul class="list-items">
                <li class="list-item">استخدام أو عدم القدرة على استخدام الخدمات.</li>
                <li class="list-item">الوصول غير المصرح به إلى بياناتك أو تغييرها.</li>
                <li class="list-item">سلوك أي طرف ثالث على الخدمات.</li>
                <li class="list-item">أي مسألة أخرى تتعلق بالخدمات.</li>
            </ul>
        </div>
        <div id="terminationPolicy" class="sub-section-container">
            <h3 class="sub-heading">إنهاء الخدمة</h3>
            <p class="paragraph-text">
                تحتفظ Pyramid Game Studio S.A.E. بالحق في إنهاء أو تعليق وصولك إلى جميع أو جزء من الخدمات في أي وقت، لأي سبب أو بدون سبب، بإشعار أو بدون إشعار، ويسري هذا الإنهاء فورًا. قد يشمل ذلك، على سبيل المثال لا الحصر، انتهاكك لهذه الشروط. عند الإنهاء، ستتوقف جميع الحقوق والتراخيص الممنوحة لك بموجب هذه الشروط فورًا. ستظل جميع أحكام هذه الشروط التي بطبيعتها يجب أن تستمر سارية بعد الإنهاء سارية المفعول، بما في ذلك، على سبيل المثال لا الحصر، أحكام الملكية وإخلاء المسؤولية عن الضمان وتحديد المسؤولية.
            </p>
        </div>
    </div>

    <div id="privacyPolicy" class="policy-segment">
        <h2 class="section-block-heading">سياسة الخصوصية</h2>
        <p class="paragraph-text">
            تلتزم Pyramid Game Studio S.A.E. بحماية خصوصية مستخدميها. توضح سياسة الخصوصية هذه كيفية جمعنا واستخدامنا والكشف عن المعلومات الشخصية التي تقدمها لنا عند استخدامك لخدماتنا. نحن نتبع أفضل الممارسات والمعايير الدولية المعمول بها في حماية البيانات، مع الأخذ في الاعتبار المتطلبات القانونية والتنظيمية في المنطقة.
        </p>
        <div id="dataCollection" class="sub-section-container">
            <h3 class="sub-heading">المعلومات التي نجمعها</h3>
            <p class="paragraph-text">
                نقوم بجمع أنواع مختلفة من المعلومات لتقديم وتحسين خدماتنا لك:
            </p>
            <ul class="list-items">
                <li class="list-item">
                    <strong>المعلومات الشخصية:</strong> تتضمن هذه المعلومات اسمك، عنوان بريدك الإلكتروني، رقم هاتفك، معلومات الاتصال الأخرى التي تقدمها طواعية عند التسجيل أو استخدام خدماتنا، أو عند التواصل معنا. قد نجمع أيضًا معلومات الدفع إذا كنت تستخدم خدمات تتطلب ذلك، ولكننا لا نقوم بتخزين تفاصيل بطاقة الائتمان بشكل مباشر على خوادمنا.
                </li>
                <li class="list-item">
                    <strong>معلومات الاستخدام:</strong> نجمع معلومات حول كيفية وصولك إلى الخدمات واستخدامها. قد تتضمن هذه المعلومات عنوان بروتوكول الإنترنت (IP) لجهاز الكمبيوتر الخاص بك، نوع المتصفح، إصدار المتصفح، الصفحات التي تزورها على موقعنا، وقت وتاريخ زيارتك، الوقت المستغرق في تلك الصفحات، معرفات الجهاز الفريدة، وغيرها من بيانات التشخيص.
                </li>
                <li class="list-item">
                    <strong>معلومات مقدمة من خلال التفاعلات:</strong> أي معلومات تقدمها لنا عبر استبيانات، نماذج اتصال، أو محادثات الدعم الفني.
                </li>
            </ul>
        </div>
        <div id="dataUsagePurposes" class="sub-section-container">
            <h3 class="sub-heading">كيف نستخدم معلوماتك</h3>
            <p class="paragraph-text">
                نستخدم المعلومات التي نجمعها لأغراض متعددة، تشمل:
            </p>
            <ul class="list-items">
                <li class="list-item">تقديم وتشغيل وصيانة خدماتنا.</li>
                <li class="list-item">تحسين وتخصيص وتوسيع خدماتنا.</li>
                <li class="list-item">فهم وتحليل كيفية استخدامك لخدماتنا.</li>
                <li class="list-item">تطوير منتجات وخدمات وميزات ووظائف جديدة.</li>
                <li class="list-item">التواصل معك، إما بشكل مباشر أو من خلال أحد شركائنا، بما في ذلك لخدمة العملاء، لتزويدك بالتحديثات والمعلومات الأخرى المتعلقة بالخدمات، ولأغراض التسويق والترويج.</li>
                <li class="list-item">معالجة معاملاتك وإدارة حسابك.</li>
                <li class="list-item">إرسال رسائل بريد إلكتروني إليك.</li>
                <li class="list-item">اكتشاف ومنع الاحتيال والمشكلات الأمنية والتقنية ومعالجتها.</li>
                <li class="list-item">الامتثال للالتزامات القانونية والتنظيمية.</li>
            </ul>
        </div>
        <div id="dataSharingDisclosure" class="sub-section-box">
            <h3 class="sub-heading">مشاركة المعلومات والكشف عنها</h3>
            <p class="paragraph-text">
                قد نشارك معلوماتك الشخصية في الحالات التالية:
            </p>
            <ul class="list-items">
                <li class="list-item">
                    <strong>مع مقدمي الخدمات:</strong> قد نشارك معلوماتك مع شركات وأفراد من جهات خارجية لتسهيل خدماتنا، أو لتقديم الخدمات نيابة عنا، أو لأداء خدمات متعلقة بالخدمات، أو لمساعدتنا في تحليل كيفية استخدام خدماتنا. يلتزم هؤلاء الأطراف الثالثة بالحفاظ على سرية معلوماتك.
                </li>
                <li class="list-item">
                    <strong>للامتثال القانوني:</strong> قد نكشف عن معلوماتك الشخصية إذا كان ذلك مطلوبًا بموجب القانون أو استجابة لطلبات صحيحة من السلطات العامة (مثل أمر محكمة أو طلب حكومي)، أو لحماية حقوقنا أو ممتلكاتنا، أو لضمان سلامة مستخدمينا أو الجمهور.
                </li>
                <li class="list-item">
                    <strong>في حالة نقل الأعمال:</strong> إذا شاركت Pyramid Game Studio S.A.E. في دمج أو استحواذ أو بيع أصول، فقد يتم نقل معلوماتك الشخصية كجزء من تلك الصفقة. سنقدم إشعارًا قبل نقل معلوماتك الشخصية وتصبح خاضعة لسياسة خصوصية مختلفة.
                </li>
                <li class="list-item">
                    <strong>بموافقتك:</strong> قد نكشف عن معلوماتك الشخصية لأي غرض آخر بموافقتك.
                </li>
            </ul>
        </div>
        <div id="dataSecurityMeasures" class="sub-section-wrap">
            <h3 class="sub-heading">أمن البيانات</h3>
            <p class="paragraph-text">
                إن أمن بياناتك أمر بالغ الأهمية بالنسبة لنا. نحن نتخذ تدابير أمنية تقنية وتنظيمية مناسبة لحماية معلوماتك الشخصية من الوصول غير المصرح به أو التغيير أو الكشف أو التدمير. تشمل هذه التدابير التشفير، وجدران الحماية، والضوابط الصارمة للوصول إلى البيانات، ومراجعات الأمان المنتظمة. ومع ذلك، يرجى العلم أنه لا توجد طريقة نقل عبر الإنترنت أو طريقة تخزين إلكتروني آمنة بنسبة 100%. بينما نسعى جاهدين لاستخدام وسائل مقبولة تجاريًا لحماية معلوماتك الشخصية، لا يمكننا ضمان أمانها المطلق.
            </p>
        </div>
        <div id="dataRetentionPolicy" class="sub-section-box">
            <h3 class="sub-heading">الاحتفاظ بالبيانات</h3>
            <p class="paragraph-text">
                سنحتفظ ببياناتك الشخصية فقط للمدة اللازمة للأغراض الموضحة في سياسة الخصوصية هذه. سنحتفظ ببياناتك ونستخدمها بالقدر اللازم للامتثال لالتزاماتنا القانونية (على سبيل المثال، إذا كنا مطالبين بالاحتفاظ ببياناتك للامتثال للقوانين المعمول بها)، وحل النزاعات، وإنفاذ اتفاقياتنا القانونية وسياساتنا.
            </p>
            <p class="paragraph-text">
                سنحتفظ أيضًا ببيانات الاستخدام لأغراض التحليل الداخلي. يتم الاحتفاظ ببيانات الاستخدام بشكل عام لفترة زمنية أقصر، باستثناء عندما يتم استخدام هذه البيانات لتعزيز الأمان أو لتحسين وظائف خدمتنا، أو عندما نكون ملزمين قانونًا بالاحتفاظ بهذه البيانات لفترات زمنية أطول.
            </p>
        </div>
        <div id="userRights" class="sub-section-wrap">
            <h3 class="sub-heading">حقوقك المتعلقة بالبيانات</h3>
            <p class="paragraph-text">
                وفقًا للقوانين المعمول بها، قد تتمتع بالحقوق التالية فيما يتعلق ببياناتك الشخصية:
            </p>
            <ul class="list-items">
                <li class="list-item">
                    <strong>حق الوصول:</strong> الحق في طلب نسخة من المعلومات الشخصية التي نحتفظ بها عنك.
                </li>
                <li class="list-item">
                    <strong>حق التصحيح:</strong> الحق في طلب تصحيح أي معلومات شخصية غير دقيقة أو غير مكتملة.
                </li>
                <li class="list-item">
                    <strong>حق الحذف:</strong> الحق في طلب حذف بياناتك الشخصية في ظروف معينة.
                </li>
                <li class="list-item">
                    <strong>حق الاعتراض:</strong> الحق في الاعتراض على معالجة بياناتك الشخصية في ظروف معينة.
                </li>
                <li class="list-item">
                    <strong>حق تقييد المعالجة:</strong> الحق في طلب تقييد معالجة بياناتك الشخصية في ظروف معينة.
                </li>
            </ul>
            <p class="paragraph-text">
                لممارسة أي من هذه الحقوق، يرجى التواصل معنا عبر القنوات المخصصة لذلك. سنبذل قصارى جهدنا للاستجابة لطلبك في غضون فترة زمنية معقولة ووفقًا للمتطلبات القانونية.
            </p>
        </div>
        <div id="childrenPrivacy" class="sub-section-container">
            <h3 class="sub-heading">خصوصية الأطفال</h3>
            <p class="paragraph-text">
                لا تستهدف خدماتنا أي شخص يقل عمره عن 18 عامًا ("الأطفال"). نحن لا نجمع عن عمد معلومات تعريف شخصية من أي شخص يقل عمره عن 18 عامًا. إذا كنت والدًا أو وصيًا وكنت على علم بأن طفلك قد زودنا ببيانات شخصية، يرجى التواصل معنا. إذا علمنا أننا جمعنا بيانات شخصية من أطفال دون التحقق من موافقة الوالدين، فإننا نتخذ خطوات لإزالة تلك المعلومات من خوادمنا.
            </p>
        </div>
    </div>

    <div id="generalProvisions" class="policy-segment">
        <h2 class="section-wrap-heading">أحكام عامة</h2>
        <div id="governingLaw" class="sub-section-box">
            <h3 class="sub-heading">القانون الحاكم</h3>
            <p class="paragraph-text">
                تخضع هذه الشروط وتفسر وفقًا للقوانين المعمول بها في الولاية القضائية التي يتم فيها تقديم الخدمات، دون اعتبار لتضارب أحكام القانون. أنت توافق بشكل لا رجعة فيه على الاختصاص القضائي الحصري للمحاكم في تلك الولاية القضائية لأي إجراءات تنشأ عن هذه الشروط أو تتعلق بها.
            </p>
        </div>
        <div id="severabilityClause" class="sub-section-container">
            <h3 class="sub-heading">قابلية الفصل</h3>
            <p class="paragraph-text">
                إذا تم اعتبار أي بند من بنود هذه الاتفاقية غير صالح أو غير قابل للتنفيذ بموجب أي قانون أو قاعدة، فإن هذا البند سيعتبر منفصلاً عن هذه الشروط ولن يؤثر على صلاحية وقابلية تنفيذ أي أحكام أخرى.
            </p>
        </div>
        <div id="entireAgreement" class="sub-section-block">
            <h3 class="sub-heading">الاتفاقية الكاملة</h3>
            <p class="paragraph-text">
                تشكل هذه الشروط، جنبًا إلى جنب مع سياسة الخصوصية وأي إشعارات قانونية أخرى منشورة بواسطة Pyramid Game Studio S.A.E. على الخدمات، الاتفاقية الكاملة بينك وبين Pyramid Game Studio S.A.E. فيما يتعلق بالخدمات، وتحل محل جميع الاتفاقيات والمراسلات والتفاهمات السابقة أو المعاصرة، سواء كانت شفهية أو مكتوبة، بينك وبين Pyramid Game Studio S.A.E..
            </p>
        </div>
        <div id="changesUpdates" class="sub-section-box">
            <h3 class="sub-heading">التغييرات على هذه الاتفاقية</h3>
            <p class="paragraph-text">
                قد نقوم بتحديث اتفاقية المستخدم وسياسة الخصوصية الخاصة بنا من وقت لآخر. سنقوم بإخطارك بأي تغييرات عن طريق نشر الاتفاقية الجديدة على هذه الصفحة. سيتم تحديد تاريخ "تاريخ السريان" في الجزء العلوي من هذه الاتفاقية. يُنصح بمراجعة هذه الاتفاقية بشكل دوري لأي تغييرات. تعتبر التغييرات على هذه الاتفاقية سارية المفعول عند نشرها على هذه الصفحة. استمرارك في استخدام الخدمات بعد نشر أي تعديلات على هذه الاتفاقية يشكل موافقتك على هذه التعديلات.
            </p>
        </div>
        <div id="contactInfo" class="sub-section-block">
            <h3 class="sub-heading">التواصل معنا</h3>
            <p class="paragraph-text">
                إذا كانت لديك أي أسئلة حول هذه الاتفاقية أو سياسة الخصوصية، يرجى التواصل معنا من خلال القنوات المتاحة على موقعنا الإلكتروني. نحن نرحب دائمًا باستفساراتكم وملاحظاتكم لضمان تقديم أفضل تجربة ممكنة.
            </p>
        </div>
    </div>

    <div id="effectiveDate" class="policy-segment">
        <p class="paragraph-text">
            <strong>تاريخ السريان:</strong> 2025-06-29
        </p>
    </div>
</div>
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