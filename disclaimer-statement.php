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
<div id="disclaimerContainer" class="policyWrapper">
    <div id="generalStatement" class="policyIntro">
        <h2 class="introHeading">إخلاء المسؤولية والشروط العامة لـ Pyramid Game Studio S.A.E.</h2>
        <p class="introParagraph">
            توضح هذه الوثيقة الشاملة، التي تشمل إخلاء المسؤولية، وشروط الاستخدام، وسياسة الخصوصية، القواعد والإرشادات التي تحكم استخدامك للموقع الإلكتروني والخدمات المقدمة من قبل Pyramid Game Studio S.A.E.. يُرجى قراءة هذه الشروط بعناية فائقة قبل استخدام خدماتنا أو تصفح موقعنا. إن وصولك إلى الموقع أو استخدامه يعني موافقتك الصريحة والكاملة على جميع البنود والشروط المذكورة هنا، والتي قد يتم تحديثها أو تعديلها من وقت لآخر. يُعد استمرارك في استخدام الموقع بعد أي تعديلات بمثابة موافقة منك على تلك التغييرات. تهدف هذه الوثيقة إلى توفير الشفافية التامة وحماية حقوق جميع الأطراف، مع التأكيد على مسؤوليات المستخدمين وPyramid Game Studio S.A.E. فيما يتعلق بتقديم الخدمات والتعامل مع البيانات.
        </p>
    </div>

    <div id="liabilityLimitation" class="policyElement disclaimerContent">
        <h3 class="elementHeading">تحديد المسؤولية</h3>
        <p class="elementText">
            تُقدم الخدمات والمعلومات المتاحة عبر موقع Pyramid Game Studio S.A.E. "كما هي" و"حسب توفرها"، دون أي ضمانات من أي نوع، سواء كانت صريحة أو ضمنية. لا تضمن Pyramid Game Studio S.A.E. أن الخدمات ستكون خالية من الأخطاء أو الانقطاعات، أو أن العيوب سيتم تصحيحها، أو أن الموقع أو الخوادم التي تستضيفه خالية من الفيروسات أو المكونات الضارة الأخرى. نحن نبذل قصارى جهدنا لضمان دقة المعلومات المقدمة، ولكن لا نتحمل أي مسؤولية عن أي أخطاء أو سهو أو عدم دقة قد تظهر في المحتوى. يقع على عاتق المستخدم وحده مسؤولية تقييم دقة واكتمال وفائدة جميع الآراء والنصائح والخدمات والمعلومات الأخرى المقدمة عبر الموقع.
        </p>
        <p class="elementText">
            لن تكون Pyramid Game Studio S.A.E.، أو مديريها، أو موظفيها، أو وكلائها، أو الشركات التابعة لها، مسؤولة بأي حال من الأحوال عن أي أضرار مباشرة أو غير مباشرة، عرضية، خاصة، تبعية، أو تأديبية، بما في ذلك، على سبيل المثال لا الحصر، الأضرار الناجمة عن خسارة الأرباح، أو البيانات، أو الاستخدام، أو الشهرة، أو غير ذلك من الخسائر غير الملموسة، الناتجة عن: (أ) وصولك أو عدم قدرتك على الوصول إلى الموقع أو استخدامه؛ (ب) أي سلوك أو محتوى لأي طرف ثالث على الموقع؛ (ج) أي محتوى تم الحصول عليه من الموقع؛ و (د) الوصول غير المصرح به أو استخدام أو تغيير عمليات الإرسال أو المحتوى الخاص بك، سواء كان ذلك بناءً على الضمان، أو العقد، أو الضرر (بما في ذلك الإهمال)، أو أي نظرية قانونية أخرى، سواء تم إبلاغنا بإمكانية حدوث مثل هذه الأضرار أم لا.
        </p>
    </div>

    <div id="infoAccuracy" class="policyElement contentAccuracy">
        <h3 class="elementHeading">دقة المحتوى والمعلومات</h3>
        <p class="elementText">
            تُقدم جميع المعلومات والمواد المنشورة على موقع Pyramid Game Studio S.A.E. لأغراض معلوماتية عامة فقط. بينما نسعى جاهدين للحفاظ على تحديث المعلومات ودقتها، لا نقدم أي تعهدات أو ضمانات من أي نوع، صريحة أو ضمنية، بشأن اكتمال، دقة، موثوقية، ملاءمة، أو توفر الموقع أو المعلومات، المنتجات، الخدمات، أو الرسومات ذات الصلة الواردة في الموقع لأي غرض. أي اعتماد تضعه على هذه المعلومات هو على مسؤوليتك الخاصة تمامًا. يجب على المستخدمين التحقق من أي معلومات هامة قبل اتخاذ قرارات بناءً عليها. نحن لا نتحمل أي مسؤولية عن أي خسارة أو ضرر ينشأ عن الاعتماد على المعلومات المقدمة على هذا الموقع.
        </p>
    </div>

    <div id="thirdPartyLinks" class="policyElement externalLinks">
        <h3 class="elementHeading">روابط ومحتوى الأطراف الثالثة</h3>
        <p class="elementText">
            قد يحتوي موقع Pyramid Game Studio S.A.E. على روابط لمواقع ويب أو خدمات تابعة لأطراف ثالثة لا تملكها أو تسيطر عليها Pyramid Game Studio S.A.E.. لا تملك Pyramid Game Studio S.A.E. أي سيطرة على محتوى أو سياسات الخصوصية أو ممارسات أي مواقع ويب أو خدمات تابعة لأطراف ثالثة ولا تتحمل أي مسؤولية عنها. أنت تقر وتوافق على أن Pyramid Game Studio S.A.E. لن تكون مسؤولة، بشكل مباشر أو غير مباشر، عن أي ضرر أو خسارة ناجمة أو يُزعم أنها ناجمة عن أو فيما يتعلق باستخدام أو الاعتماد على أي محتوى أو سلع أو خدمات متاحة على أو عبر أي من هذه المواقع أو الخدمات. ننصحك بشدة بقراءة الشروط والأحكام وسياسات الخصوصية لأي مواقع ويب أو خدمات تابعة لأطراف ثالثة تزورها.
        </p>
    </div>

    <div id="intellectualProperty" class="policyElement ipRights">
        <h3 class="elementHeading">حقوق الملكية الفكرية</h3>
        <p class="elementText">
            جميع المحتوى الموجود على هذا الموقع، بما في ذلك النصوص، الرسومات، الشعارات، الأيقونات، الصور، المقاطع الصوتية، التنزيلات الرقمية، تجميعات البيانات، والبرمجيات، هو ملك لـ Pyramid Game Studio S.A.E. أو لموردي المحتوى الخاص بها ومحمي بموجب قوانين حقوق النشر والملكية الفكرية. لا يجوز نسخ أي جزء من هذا الموقع أو إعادة إنتاجه أو توزيعه أو نشره أو عرضه أو تعديله أو تخزينه في نظام استرجاع أو نقله بأي شكل أو بأي وسيلة دون موافقة خطية مسبقة من Pyramid Game Studio S.A.E.. يُسمح لك بتنزيل أو طباعة مقتطفات من المواد لأغراضك الشخصية وغير التجارية فقط، بشرط عدم تعديل أي إشعارات خاصة بحقوق النشر أو الملكية الأخرى.
        </p>
    </div>

    <div id="userObligations" class="policyElement userConduct">
        <h3 class="elementHeading">التزامات المستخدم وسلوكه</h3>
        <p class="elementText">
            بصفتك مستخدمًا لخدماتنا، فإنك توافق على الالتزام بالآتي:
        </p>
        <ul class="obligationList">
            <li class="listItem">
                <span class="listPoint">الاستخدام المشروع:</span> استخدام الموقع والخدمات لأغراض مشروعة فقط وبطريقة لا تنتهك حقوق الآخرين أو تقيد أو تمنع استخدامهم واستمتاعهم بالموقع.
            </li>
            <li class="listItem">
                <span class="listPoint">دقة المعلومات المقدمة:</span> تقديم معلومات دقيقة وصحيحة وكاملة عند التسجيل أو استخدام أي من خدماتنا التي تتطلب إدخال بيانات. تتحمل المسؤولية الكاملة عن صحة ودقة البيانات التي تقدمها.
            </li>
            <li class="listItem">
                <span class="listPoint">حظر الأنشطة الضارة:</span> عدم محاولة الوصول غير المصرح به إلى أي جزء من الموقع أو الخدمات، أو التدخل في عمل الموقع، أو إرسال فيروسات، أو أي رموز ضارة أخرى.
            </li>
            <li class="listItem">
                <span class="listPoint">الامتثال للقوانين:</span> الامتثال لجميع القوانين واللوائح المعمول بها عند استخدامك للموقع والخدمات، بما في ذلك قوانين حماية البيانات والخصوصية.
            </li>
            <li class="listItem">
                <span class="listPoint">عدم إساءة الاستخدام:</span> عدم استخدام الموقع أو الخدمات بأي طريقة قد تضر بـ Pyramid Game Studio S.A.E. أو بسمعتها أو بمستخدمين آخرين.
            </li>
        </ul>
    </div>

    <div id="privacyPolicy" class="policyElement dataPrivacy">
        <h3 class="elementHeading">سياسة الخصوصية</h3>
        <p class="elementText">
            تلتزم Pyramid Game Studio S.A.E. بحماية خصوصية بياناتك الشخصية. توضح هذه السياسة كيفية جمعنا، استخدامنا، معالجتنا، وحمايتنا للمعلومات التي تقدمها لنا عند استخدامك لخدماتنا. نؤكد على التزامنا بالشفافية والامتثال للمبادئ العامة لحماية البيانات لضمان أعلى مستويات الأمان والخصوصية لمعلوماتك.
        </p>

        <div id="dataCollection" class="privacySubElement">
            <h4 class="subElementHeading">1. أنواع البيانات التي نجمعها</h4>
            <p class="subElementText">
                نقوم بجمع أنواع مختلفة من المعلومات لتقديم وتحسين خدماتنا لك. قد تشمل هذه المعلومات ما يلي:
            </p>
            <ul class="dataList">
                <li class="dataItem">
                    <span class="dataPoint">بيانات التعريف الشخصية:</span> مثل اسمك، رقم هاتفك، وعنوان بريدك الإلكتروني، والتي تقدمها لنا طواعية عند التسجيل، طلب خدمة، أو التواصل معنا.
                </li>
                <li class="dataItem">
                    <span class="dataPoint">بيانات الاستخدام:</span> معلومات حول كيفية وصولك واستخدامك للموقع، مثل صفحات الموقع التي تزورها، الوقت المستغرق في تلك الصفحات، عناوين بروتوكول الإنترنت (IP)، نوع المتصفح، ومعلومات الجهاز.
                </li>
                <li class="dataItem">
                    <span class="dataPoint">بيانات المعاملات:</span> تفاصيل حول الخدمات التي تطلبها أو تشتريها منا.
                </li>
                <li class="dataItem">
                    <span class="dataPoint">بيانات الاتصال:</span> أي معلومات تقدمها لنا عند التواصل معنا عبر نماذج الاتصال أو قنوات الدعم الأخرى.
                </li>
            </ul>
        </div>

        <div id="purposeOfCollection" class="privacySubElement">
            <h4 class="subElementHeading">2. الغرض من جمع البيانات</h4>
            <p class="subElementText">
                نجمع معلوماتك لأغراض متعددة، تشمل:
            </p>
            <ul class="purposeList">
                <li class="purposeItem">
                    <span class="purposePoint">تقديم وتحسين الخدمات:</span> لتشغيل، صيانة، وتوفير وظائف خدماتنا، ولتحسين تجربة المستخدم.
                </li>
                <li class="purposeItem">
                    <span class="purposePoint">التواصل معك:</span> للرد على استفساراتك، وتقديم الدعم الفني، وإرسال تحديثات حول خدماتنا.
                </li>
                <li class="purposeItem">
                    <span class="purposePoint">التسويق والإعلان:</span> لإرسال معلومات تسويقية وعروض ترويجية قد تهمك، بناءً على موافقتك الصريحة. يمكنك إلغاء الاشتراك في أي وقت.
                </li>
                <li class="purposeItem">
                    <span class="purposePoint">الأمان ومنع الاحتيال:</span> لحماية أمن موقعنا وخدماتنا واكتشاف ومنع الأنشطة الاحتيالية أو غير القانونية.
                </li>
                <li class="purposeItem">
                    <span class="purposePoint">التحليلات والإحصائيات:</span> لفهم كيفية استخدام المستخدمين لخدماتنا وتحليل الاتجاهات لتحسين الأداء والمحتوى.
                </li>
            </ul>
        </div>

        <div id="dataUsage" class="privacySubElement">
            <h4 class="subElementHeading">3. كيفية استخدام بياناتك</h4>
            <p class="subElementText">
                نستخدم البيانات التي نجمعها بطرق تتوافق مع الأغراض المذكورة أعلاه. على سبيل المثال، نستخدم بيانات الاتصال لتزويدك بالخدمات التي طلبتها، وبيانات الاستخدام لتحسين وظائف الموقع. يتم التعامل مع جميع البيانات بسرية تامة وتُستخدم فقط لتحقيق الأهداف المشروعة لـ Pyramid Game Studio S.A.E. وتقديم أفضل تجربة ممكنة للمستخدمين.
            </p>
        </div>

        <div id="dataSharing" class="privacySubElement">
            <h4 class="subElementHeading">4. مشاركة البيانات والإفصاح عنها</h4>
            <p class="subElementText">
                لا نبيع، نتاجر، أو نؤجر معلومات التعريف الشخصية الخاصة بك لأطراف ثالثة. ومع ذلك، قد نشارك معلوماتك في الحالات التالية:
            </p>
            <ul class="sharingList">
                <li class="sharingItem">
                    <span class="sharingPoint">مع مقدمي الخدمات:</span> قد نشارك بياناتك مع شركات أو أفراد من الأطراف الثالثة الذين يقدمون خدمات نيابة عنا، مثل استضافة المواقع، تحليل البيانات، معالجة الدفع، وخدمة العملاء. يلتزم هؤلاء الأطراف بحماية بياناتك وفقًا لسياسات الخصوصية الخاصة بنا.
                </li>
                <li class="sharingItem">
                    <span class="sharingPoint">لأغراض قانونية:</span> قد نكشف عن معلوماتك إذا كان ذلك مطلوبًا بموجب القانون أو استجابة لطلبات قانونية صالحة من السلطات الحكومية، أو لحماية حقوقنا، أو ممتلكاتنا، أو سلامتنا، أو سلامة الآخرين.
                </li>
                <li class="sharingItem">
                    <span class="sharingPoint">في حالة نقل الأعمال:</span> في حالة الاندماج، الاستحواذ، إعادة الهيكلة، أو بيع جميع أو جزء من أصولنا، قد يتم نقل معلوماتك كجزء من تلك الصفقة. سنضمن في هذه الحالة أن الطرف المستلم يلتزم بنفس مستوى حماية البيانات.
                </li>
                <li class="sharingItem">
                    <span class="sharingPoint">بموافقتك:</span> قد نشارك معلوماتك مع أطراف ثالثة لأي غرض آخر بموافقتك الصريحة.
                </li>
            </ul>
        </div>

        <div id="dataSecurity" class="privacySubElement">
            <h4 class="subElementHeading">5. أمن البيانات</h4>
            <p class="subElementText">
                نحن نتخذ تدابير أمنية تقنية وتنظيمية مناسبة لحماية بياناتك الشخصية من الوصول غير المصرح به، التغيير، الإفصاح، أو التدمير. تشمل هذه التدابير استخدام التشفير، جدران الحماية، والتحكم في الوصول، بالإضافة إلى المراجعات الأمنية المنتظمة. على الرغم من أننا نسعى جاهدين لحماية معلوماتك، لا يمكن ضمان أمان أي نقل للبيانات عبر الإنترنت بنسبة 100%. لذلك، لا يمكننا ضمان الأمن المطلق لبياناتك المرسلة إلى موقعنا.
            </p>
        </div>

        <div id="userRights" class="privacySubElement">
            <h4 class="subElementHeading">6. حقوق المستخدم</h4>
            <p class="subElementText">
                بموجب القوانين واللوائح المعمول بها، لديك حقوق معينة فيما يتعلق ببياناتك الشخصية. وتشمل هذه الحقوق:
            </p>
            <ul class="rightsList">
                <li class="rightsItem">
                    <span class="rightsPoint">الحق في الوصول:</span> الحق في طلب نسخة من البيانات الشخصية التي نحتفظ بها عنك.
                </li>
                <li class="rightsItem">
                    <span class="rightsPoint">الحق في التصحيح:</span> الحق في طلب تصحيح أي بيانات شخصية غير دقيقة أو غير كاملة.
                </li>
                <li class="rightsItem">
                    <span class="rightsPoint">الحق في الحذف (الحق في النسيان):</span> الحق في طلب حذف بياناتك الشخصية في ظروف معينة، مثل عندما لم تعد البيانات ضرورية للغرض الذي جمعت من أجله.
                </li>
                <li class="rightsItem">
                    <span class="rightsPoint">الحق في الاعتراض:</span> الحق في الاعتراض على معالجة بياناتك الشخصية في ظروف معينة، مثل المعالجة لأغراض التسويق المباشر.
                </li>
                <li class="rightsItem">
                    <span class="rightsPoint">الحق في سحب الموافقة:</span> إذا كنا نعتمد على موافقتك لمعالجة بياناتك الشخصية، فلديك الحق في سحب هذه الموافقة في أي وقت. لن يؤثر سحب الموافقة على قانونية المعالجة التي تمت قبل السحب.
                </li>
            </ul>
            <p class="subElementText">
                لممارسة أي من هذه الحقوق، يُرجى التواصل معنا عبر قنوات الاتصال المتاحة على موقعنا. سنقوم بالرد على طلبك وفقًا للمتطلبات القانونية.
            </p>
        </div>

        <div id="dataRetention" class="privacySubElement">
            <h4 class="subElementHeading">7. الاحتفاظ بالبيانات</h4>
            <p class="subElementText">
                نحتفظ ببياناتك الشخصية فقط للمدة الضرورية لتحقيق الأغراض التي تم جمعها من أجلها، بما في ذلك لأغراض تلبية أي متطلبات قانونية، محاسبية، أو تقارير. بعد انتهاء هذه المدة، سنقوم بحذف بياناتك بطريقة آمنة أو إخفاء هويتها بحيث لا يمكن ربطها بك مرة أخرى.
            </p>
        </div>

        <div id="policyChanges" class="privacySubElement">
            <h4 class="subElementHeading">8. التغييرات على هذه السياسة</h4>
            <p class="subElementText">
                قد نقوم بتحديث سياسة الخصوصية هذه من وقت لآخر لتعكس التغييرات في ممارساتنا أو لأسباب تشغيلية، قانونية، أو تنظيمية. سيتم نشر أي تغييرات على هذه الصفحة، وسيتم تحديث "تاريخ السريان" في أسفل الوثيقة. ننصحك بمراجعة هذه السياسة بشكل دوري للاطلاع على أي تحديثات. يُعد استمرارك في استخدام خدماتنا بعد نشر أي تعديلات بمثابة موافقة منك على هذه التغييرات.
            </p>
        </div>
    </div>

    <div id="governingLaw" class="policyElement legalFramework">
        <h3 class="elementHeading">القانون الحاكم</h3>
        <p class="elementText">
            تخضع هذه الشروط والأحكام وتُفسر وفقًا للقوانين المعمول بها في الدولة التي تُقدم فيها الخدمات، دون اعتبار لتضارب مبادئ القانون. أي نزاعات تنشأ عن أو تتعلق بهذه الشروط والأحكام ستكون خاضعة للاختصاص القضائي للمحاكم المختصة في تلك الدولة.
        </p>
    </div>

    <div id="acceptanceTerms" class="policyElement userAcceptance">
        <h3 class="elementHeading">الموافقة على الشروط</h3>
        <p class="elementText">
            باستخدامك لموقع Pyramid Game Studio S.A.E.، فإنك تقر بأنك قد قرأت وفهمت ووافقت على الالتزام بجميع الشروط والأحكام وسياسة الخصوصية الموضحة في هذه الوثيقة. إذا كنت لا توافق على أي جزء من هذه الشروط، يُرجى عدم استخدام خدماتنا.
        </p>
    </div>

    <div id="effectiveDateInfo" class="policyElement dateInfo">
        <p class="effectiveDate">تاريخ السريان: 2025-06-15</p>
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