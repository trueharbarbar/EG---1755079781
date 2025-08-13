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
<div id="cookiePolicyContainer" class="policyWrapper">
    <div class="policyHeader">
        <h2 class="policyTitle">سياسة ملفات تعريف الارتباط</h2>
        <p class="policyDate">تاريخ السريان: 2025-07-16</p>
    </div>

    <div class="policyContent">
        <p class="introductionText">
            في Pyramid Game Studio S.A.E.، نولي أهمية قصوى لخصوصية زوارنا ومستخدمي خدماتنا. تهدف هذه السياسة إلى توضيح كيفية استخدامنا لملفات تعريف الارتباط (الكوكيز) والتقنيات المشابهة على موقعنا الإلكتروني، ولماذا نستخدمها، وكيف يمكنك التحكم فيها. نؤمن بالشفافية الكاملة ونلتزم بتوفير تجربة آمنة وموثوقة لك، مع ضمان حماية بياناتك الشخصية بما يتوافق مع أحدث الممارسات والمعايير العالمية لحماية البيانات. يرجى قراءة هذه السياسة بعناية لفهم ممارساتنا المتعلقة بملفات تعريف الارتباط.
        </p>

        <div class="whatAreCookies">
            <h3 class="sectionHeading">ما هي ملفات تعريف الارتباط (الكوكيز)؟</h3>
            <p class="sectionParagraph">
                ملفات تعريف الارتباط هي ملفات نصية صغيرة يتم تخزينها على جهاز الكمبيوتر الخاص بك أو جهازك اللوحي أو هاتفك المحمول عند زيارتك لموقع إلكتروني. تُستخدم هذه الملفات على نطاق واسع لجعل المواقع الإلكترونية تعمل بشكل أكثر كفاءة، ولتوفير معلومات لأصحاب الموقع حول كيفية تفاعل المستخدمين مع الموقع. يمكن لملفات تعريف الارتباط أن تتذكر تفضيلاتك، وتسجيل دخولك، وتحليل كيفية استخدامك للموقع، مما يساعدنا على تحسين تجربتك بشكل مستمر وتقديم خدمات أكثر تخصيصًا وملاءمة لاحتياجاتك.
            </p>
            <p class="sectionParagraph">
                تُعد ملفات تعريف الارتباط جزءًا لا يتجزأ من بيئة الويب الحديثة، حيث تساهم في تقديم تجربة مستخدم سلسة وشخصية. بدونها، قد تكون العديد من الوظائف الأساسية للمواقع الإلكترونية، مثل تذكر عناصر سلة التسوق أو تسجيل الدخول، غير ممكنة. نحن نستخدم هذه الملفات بمسؤولية لضمان عمل موقعنا بكامل طاقته وتقديم أفضل خدمة ممكنة لك.
            </p>
        </div>

        <div class="howWeUseCookies">
            <h3 class="sectionHeading">كيف نستخدم ملفات تعريف الارتباط؟</h3>
            <p class="sectionParagraph">
                نستخدم ملفات تعريف الارتباط لأغراض متعددة، جميعها تهدف إلى تحسين تجربتك على موقعنا وتقديم خدماتنا بفعالية. تشمل هذه الأغراض:
            </p>
            <ul class="purposeList">
                <li class="purposeItem">
                    <span class="purposeTitle">تحسين وظائف الموقع:</span> تمكين الوظائف الأساسية للموقع، مثل التنقل بين الصفحات، الوصول إلى المناطق الآمنة، وتذكر تفضيلاتك.
                </li>
                <li class="purposeItem">
                    <span class="purposeTitle">تحليل الأداء:</span> فهم كيفية تفاعل الزوار مع موقعنا، وتحديد الأقسام الأكثر شعبية، وتحسين الأداء العام للموقع.
                </li>
                <li class="purposeItem">
                    <span class="purposeTitle">التخصيص:</span> تذكر تفضيلاتك وإعداداتك (مثل اللغة أو المنطقة) لتقديم تجربة مخصصة ومريحة.
                </li>
                <li class="purposeItem">
                    <span class="purposeTitle">الإعلانات المستهدفة:</span> عرض إعلانات ذات صلة باهتماماتك على موقعنا وعلى مواقع أخرى، وقياس فعالية حملاتنا الإعلانية.
                </li>
                <li class="purposeItem">
                    <span class="purposeTitle">الأمان:</span> المساعدة في الحفاظ على أمان موقعنا واكتشاف أي نشاط احتيالي محتمل.
                </li>
            </ul>
        </div>

        <div class="typesOfCookies">
            <h3 class="sectionHeading">أنواع ملفات تعريف الارتباط التي نستخدمها</h3>
            <p class="sectionParagraph">
                نصنف ملفات تعريف الارتباط التي نستخدمها إلى الفئات التالية:
            </p>

            <div class="cookieCategory">
                <h4 class="categoryTitle">1. ملفات تعريف الارتباط الضرورية للغاية (Strictly Necessary Cookies)</h4>
                <p class="categoryDescription">
                    هذه الملفات ضرورية لتمكينك من التنقل في الموقع واستخدام ميزاته الأساسية، مثل الوصول إلى المناطق الآمنة أو استخدام عربة التسوق. بدون هذه الملفات، لا يمكن توفير الخدمات التي طلبتها، مثل معالجة الدفع أو تسجيل الدخول إلى حسابك. لا تقوم هذه الملفات بجمع أي معلومات تعريفية عنك يمكن استخدامها للتسويق أو لتذكر المواقع التي زرتها على الإنترنت. يُعد استخدام هذه الملفات أساسيًا لضمان عمل موقعنا بشكل صحيح وآمن.
                </p>
            </div>

            <div class="cookieCategory">
                <h4 class="categoryTitle">2. ملفات تعريف الارتباط الخاصة بالأداء والتحليل (Performance and Analytics Cookies)</h4>
                <p class="categoryDescription">
                    تجمع هذه الملفات معلومات حول كيفية استخدام الزوار لموقعنا، على سبيل المثال، الصفحات التي يزورونها في أغلب الأحيان، وما إذا كانوا يتلقون رسائل خطأ من صفحات الويب. تساعدنا هذه المعلومات على تحسين طريقة عمل موقعنا وتقديم تجربة أفضل للمستخدم. لا تجمع هذه الملفات معلومات تحدد هويتك؛ جميع المعلومات التي تجمعها تكون مجمعة ومجهولة الهوية. نستخدم هذه البيانات لفهم أنماط الاستخدام، وتحسين تصميم الموقع، وتحديد المشكلات التقنية التي قد تواجه المستخدمين، مما يساهم في تطوير خدماتنا بشكل مستمر.
                </p>
            </div>

            <div class="cookieCategory">
                <h4 class="categoryTitle">3. ملفات تعريف الارتباط الوظيفية (Functionality Cookies)</h4>
                <p class="categoryDescription">
                    تسمح هذه الملفات لموقعنا بتذكر الخيارات التي تحددها (مثل اسم المستخدم، اللغة، أو المنطقة التي تتواجد فيها) وتوفير ميزات محسنة وأكثر تخصيصًا. على سبيل المثال، يمكن لملف تعريف الارتباط الوظيفي أن يتذكر أنك قمت بتسجيل الدخول، بحيث لا تضطر إلى إعادة إدخال بيانات الاعتماد في كل مرة تزور فيها صفحة جديدة. يمكن أيضًا استخدام هذه الملفات لتذكر التغييرات التي أجريتها على حجم النص والخطوط وأجزاء أخرى من صفحات الويب التي يمكنك تخصيصها. الهدف من هذه الملفات هو جعل تجربتك أكثر ملاءمة وشخصية.
                </p>
            </div>

            <div class="cookieCategory">
                <h4 class="categoryTitle">4. ملفات تعريف الارتباط الخاصة بالاستهداف والإعلان (Targeting and Advertising Cookies)</h4>
                <p class="categoryDescription">
                    تُستخدم هذه الملفات لتقديم إعلانات أكثر صلة بك وبتفضيلاتك. كما تُستخدم للحد من عدد مرات مشاهدتك للإعلان الواحد ولقياس فعالية الحملات الإعلانية. عادةً ما يتم وضعها بواسطة شبكات إعلانية بموافقتنا. تتذكر هذه الملفات أنك زرت موقعًا إلكترونيًا، وتتم مشاركة هذه المعلومات مع منظمات أخرى، مثل المعلنين. غالبًا ما ترتبط ملفات تعريف الارتباط الخاصة بالاستهداف أو الإعلان بوظائف الموقع التي توفرها المنظمة الأخرى. تساعدنا هذه الملفات على فهم اهتماماتك بشكل أفضل وتقديم محتوى إعلاني يتوافق معها، مما يعود بالنفع عليك وعلى المعلنين.
                </p>
            </div>
        </div>

        <div class="thirdPartyCookies">
            <h3 class="sectionHeading">ملفات تعريف الارتباط للجهات الخارجية</h3>
            <p class="sectionParagraph">
                بالإضافة إلى ملفات تعريف الارتباط الخاصة بنا (ملفات تعريف الارتباط للطرف الأول)، قد نستخدم أيضًا ملفات تعريف ارتباط من جهات خارجية لأغراض متنوعة، مثل تحليل بيانات الموقع، وتقديم إعلانات، ودعم وظائف معينة. على سبيل المثال، قد نستخدم خدمات مثل Google Analytics لجمع معلومات حول كيفية استخدام الزوار لموقعنا، أو خدمات إعلانية مثل Google Ads لعرض إعلانات ذات صلة. تخضع ملفات تعريف الارتباط للجهات الخارجية لسياسات الخصوصية الخاصة بتلك الجهات، ونحن لا نتحكم في كيفية استخدامها لبياناتك. ننصحك بالاطلاع على سياسات الخصوصية الخاصة بالجهات الخارجية لفهم كيفية تعاملهم مع بياناتك.
            </p>
            <p class="sectionParagraph">
                تُعد هذه الملفات جزءًا لا يتجزأ من بيئة الويب الحديثة وتساعدنا على تقديم تجربة متكاملة ومحسّنة. نحن نختار شركاءنا بعناية لضمان التزامهم بالمعايير الأمنية والخصوصية.
            </p>
        </div>

        <div class="managingCookies">
            <h3 class="sectionHeading">كيفية إدارة ملفات تعريف الارتباط الخاصة بك</h3>
            <p class="sectionParagraph">
                لديك الحق في قبول أو رفض ملفات تعريف الارتباط. يمكنك ممارسة حقوقك المتعلقة بملفات تعريف الارتباط من خلال إدارة تفضيلاتك في متصفح الويب الخاص بك. معظم متصفحات الويب تسمح لك بالتحكم في ملفات تعريف الارتباط من خلال إعدادات المتصفح. يمكنك عادةً تعديل إعدادات متصفحك لرفض جميع ملفات تعريف الارتباط، أو لقبول ملفات تعريف الارتباط من مواقع معينة فقط، أو لإعلامك عندما يتم إرسال ملف تعريف ارتباط.
            </p>
            <p class="sectionParagraph">
                يرجى العلم أن تعطيل ملفات تعريف الارتباط قد يؤثر على وظائف معينة في موقعنا، وقد لا تتمكن من الاستفادة الكاملة من جميع الميزات والخدمات التي نقدمها. على سبيل المثال، قد لا تتمكن من تسجيل الدخول إلى حسابك أو قد لا تعمل بعض أجزاء الموقع بشكل صحيح.
            </p>
            <p class="sectionParagraph">
                فيما يلي بعض الإرشادات العامة لإدارة ملفات تعريف الارتباط في المتصفحات الشائعة:
            </p>
            <ul class="managementOptionsList">
                <li class="optionItem">
                    <span class="optionTitle">متصفح Google Chrome:</span> يمكنك الانتقال إلى "الإعدادات" > "الخصوصية والأمان" > "إعدادات الموقع" > "ملفات تعريف الارتباط وبيانات الموقع".
                </li>
                <li class="optionItem">
                    <span class="optionTitle">متصفح Mozilla Firefox:</span> يمكنك الانتقال إلى "الخيارات" > "الخصوصية والأمان" > "ملفات تعريف الارتباط وبيانات الموقع".
                </li>
                <li class="optionItem">
                    <span class="optionTitle">متصفح Microsoft Edge:</span> يمكنك الانتقال إلى "الإعدادات" > "الخصوصية والبحث والخدمات" > "ملفات تعريف الارتباط وأذونات الموقع".
                </li>
                <li class="optionItem">
                    <span class="optionTitle">متصفح Apple Safari:</span> يمكنك الانتقال إلى "التفضيلات" > "الخصوصية" > "إدارة بيانات الموقع".
                </li>
            </ul>
            <p class="sectionParagraph">
                للحصول على معلومات أكثر تفصيلاً حول كيفية التحكم في ملفات تعريف الارتباط، يمكنك زيارة قسم المساعدة في متصفحك أو البحث عن إرشادات محددة عبر الإنترنت.
            </p>
        </div>

        <div class="dataRetention">
            <h3 class="sectionHeading">الاحتفاظ بالبيانات</h3>
            <p class="sectionParagraph">
                تختلف مدة الاحتفاظ بملفات تعريف الارتباط على جهازك. بعض ملفات تعريف الارتباط (ملفات تعريف الارتباط المؤقتة) يتم حذفها تلقائيًا بمجرد إغلاق متصفحك، بينما تبقى ملفات أخرى (ملفات تعريف الارتباط الدائمة) على جهازك لفترة زمنية محددة أو حتى تقوم بحذفها يدويًا. تعتمد مدة بقاء ملف تعريف الارتباط على الغرض منه ونوع ملف تعريف الارتباط نفسه. نحن نحرص على ألا يتم الاحتفاظ ببياناتك لفترة أطول من اللازم لتحقيق الأغراض التي جمعت من أجلها.
            </p>
        </div>

        <div class="policyUpdates">
            <h3 class="sectionHeading">تعديلات على سياسة ملفات تعريف الارتباط</h3>
            <p class="sectionParagraph">
                قد نقوم بتحديث سياسة ملفات تعريف الارتباط هذه من وقت لآخر لتعكس التغييرات في ممارساتنا أو لأسباب تشغيلية أو قانونية أو تنظيمية. سنقوم بنشر أي تعديلات على هذه الصفحة، وسيشير تاريخ "تاريخ السريان" في الجزء العلوي من هذه السياسة إلى متى تم إجراء آخر تحديث. نشجعك على مراجعة هذه السياسة بشكل دوري لتظل على اطلاع دائم بكيفية استخدامنا لملفات تعريف الارتباط. استمرارك في استخدام موقعنا بعد نشر أي تعديلات يعني موافقتك على هذه التعديلات.
            </p>
        </div>

        <div class="contactUs">
            <h3 class="sectionHeading">للتواصل معنا</h3>
            <p class="sectionParagraph">
                إذا كانت لديك أي أسئلة أو استفسارات حول سياسة ملفات تعريف الارتباط هذه أو ممارساتنا المتعلقة بالخصوصية، فلا تتردد في التواصل معنا عبر قنوات الاتصال المتاحة على موقعنا. فريقنا متاح للإجابة على جميع استفساراتك وتقديم الدعم اللازم لضمان راحتك وثقتك في خدماتنا.
            </p>
        </div>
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