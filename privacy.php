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
<div class="policyContainer" id="mainPolicy">
    <div class="policyHeader" id="headerOne">
        <h2 class="policyTitle" id="titleOne">سياسة الخصوصية</h2>
        <p class="policyDate" id="dateInfo">تاريخ السريان: 2025-07-03</p>
    </div>

    <div class="policyIntro" id="introBlock">
        <p class="introParagraph" id="introParaOne">
            في Pyramid Game Studio S.A.E.، نولي اهتمامًا بالغًا لخصوصية زوارنا وعملائنا الكرام. ندرك تمامًا أهمية المعلومات الشخصية التي تشاركها معنا، ونلتزم بحمايتها والحفاظ على سريتها التامة وفقًا لأعلى معايير الأمان والشفافية. هذه السياسة تحدد كيفية جمعنا للمعلومات، واستخدامها، وحمايتها، والإفصاح عنها، بالإضافة إلى حقوقك فيما يتعلق ببياناتك الشخصية. نحن نسعى جاهدين لضمان أن تكون تجربتك معنا آمنة وموثوقة، وأن تظل بياناتك في أيدٍ أمينة ومستخدمة فقط للأغراض المحددة بوضوح هنا.
        </p>
        <p class="introParagraph" id="introParaTwo">
            تهدف هذه الوثيقة إلى توضيح ممارساتنا المتعلقة بالبيانات في سياق الخدمات التي نقدمها على صفحة الخدمة الخاصة بنا. يرجى قراءة هذه السياسة بعناية لفهم كيفية تعاملنا مع معلوماتك. باستخدامك لخدماتنا، فإنك توافق على الممارسات الموضحة في هذه السياسة.
        </p>
    </div>

    <div class="dataCollection" id="collectionSection">
        <h3 class="sectionHeading" id="collectionHeading">المعلومات التي نجمعها</h3>
        <p class="collectionParagraph" id="collectionParaOne">
            نقوم بجمع أنواع مختلفة من المعلومات لتقديم وتحسين خدماتنا لك. يمكن تقسيم هذه المعلومات إلى فئتين رئيسيتين:
        </p>
        <ul class="infoList" id="collectedInfoList">
            <li class="listItem" id="itemOne">
                <strong class="listTitle">المعلومات التي تقدمها لنا مباشرة:</strong>
                <p class="listDescription">
                    عندما تتفاعل مع صفحة خدمتنا، قد نطلب منك تقديم معلومات شخصية طواعية. يشمل ذلك، على سبيل المثال لا الحصر:
                </p>
                <ul class="subList" id="directInfo">
                    <li class="subListItem"><strong>معلومات الاتصال:</strong> مثل اسمك الكامل، وعنوان بريدك الإلكتروني، ورقم هاتفك. هذه المعلومات ضرورية للتواصل معك بشأن الخدمات التي تطلبها أو للاستجابة لاستفساراتك.</li>
                    <li class="subListItem"><strong>معلومات الحساب:</strong> إذا كانت الخدمة تتطلب إنشاء حساب، فقد نجمع اسم المستخدم وكلمة المرور (المشفرة) وأي تفاصيل أخرى متعلقة بملفك الشخصي.</li>
                    <li class="subListItem"><strong>معلومات المعاملات:</strong> تفاصيل حول الخدمات التي تطلبها أو المنتجات التي تشتريها، بما في ذلك تفاصيل الدفع (على الرغم من أننا لا نقوم بتخزين تفاصيل بطاقة الائتمان الحساسة بشكل مباشر، بل نعتمد على بوابات دفع آمنة تابعة لجهات خارجية).</li>
                    <li class="subListItem"><strong>المراسلات:</strong> أي معلومات تقدمها لنا عند التواصل معنا عبر البريد الإلكتروني، أو نماذج الاتصال، أو الدردشة المباشرة، أو أي وسيلة أخرى.</li>
                    <li class="subListItem"><strong>الاستبيانات والتقييمات:</strong> المعلومات التي تقدمها عند المشاركة في استبيانات رضا العملاء أو عند تقديم تقييمات ومراجعات لخدماتنا.</li>
                </ul>
            </li>
            <li class="listItem" id="itemTwo">
                <strong class="listTitle">المعلومات التي نجمعها تلقائيًا:</strong>
                <p class="listDescription">
                    عندما تزور صفحة خدمتنا، قد نقوم بجمع معلومات معينة تلقائيًا من جهازك. تساعدنا هذه البيانات في فهم كيفية استخدام الزوار لصفحتنا وتحسين تجربتهم. تشمل هذه المعلومات:
                </p>
                <ul class="subList" id="automaticInfo">
                    <li class="subListItem"><strong>معلومات الجهاز:</strong> مثل نوع الجهاز، ونظام التشغيل، ومعرفات الجهاز الفريدة، وعنوان IP.</li>
                    <li class="subListItem"><strong>بيانات الاستخدام:</strong> معلومات حول كيفية تفاعلك مع صفحتنا، بما في ذلك الصفحات التي تزورها، والوقت الذي تقضيه عليها، والروابط التي تنقر عليها، وتواريخ وأوقات الوصول.</li>
                    <li class="subListItem"><strong>بيانات الموقع:</strong> إذا قمت بتمكين خدمات الموقع على جهازك، فقد نجمع معلومات حول موقعك الجغرافي التقريبي.</li>
                </ul>
            </li>
        </ul>
    </div>

    <div class="dataUsage" id="usageSection">
        <h3 class="sectionHeading" id="usageHeading">كيف نستخدم معلوماتك</h3>
        <p class="usageParagraph" id="usageParaOne">
            نستخدم المعلومات التي نجمعها لأغراض متنوعة ومشروعة، تهدف جميعها إلى تقديم خدمة أفضل لك وضمان تجربة سلسة وآمنة. تشمل هذه الأغراض:
        </p>
        <ul class="usageList" id="infoUsageList">
            <li class="usageItem"><strong>تقديم وتوفير الخدمات:</strong> لاستلام ومعالجة طلباتك، وإدارة حسابك، وتقديم الخدمات التي طلبتها أو التي أنت مهتم بها.</li>
            <li class="usageItem"><strong>تحسين الخدمات وتطويرها:</strong> لتحليل كيفية استخدام خدماتنا وتحديد الاتجاهات، مما يساعدنا في تحسين وظائف صفحتنا وتصميمها ومحتواها، وتطوير خدمات جديدة تلبي احتياجاتك بشكل أفضل.</li>
            <li class="usageItem"><strong>التواصل معك:</strong> للرد على استفساراتك، وتقديم الدعم الفني، وإرسال إشعارات مهمة حول خدماتنا، مثل تحديثات السياسة أو التغييرات في الخدمة.</li>
            <li class="usageItem"><strong>التسويق والإعلانات (بموافقتك):</strong> لإرسال عروض ترويجية، ومعلومات عن منتجات وخدمات جديدة، وأخبار قد تهمك، وذلك فقط إذا كنت قد وافقت على تلقي هذه الاتصالات. يمكنك إلغاء الاشتراك في أي وقت.</li>
            <li class="usageItem"><strong>الأمان ومنع الاحتيال:</strong> لحماية Pyramid Game Studio S.A.E. وعملائنا من الاحتيال، والوصول غير المصرح به، والأنشطة غير القانونية الأخرى، وضمان أمن بياناتك.</li>
            <li class="usageItem"><strong>الامتثال القانوني:</strong> للامتثال للمتطلبات القانونية والتنظيمية المعمول بها، والأوامر القضائية، وعمليات إنفاذ القانون.</li>
        </ul>
    </div>

    <div class="dataSharing" id="sharingSection">
        <h3 class="sectionHeading" id="sharingHeading">كيف نشارك معلوماتك</h3>
        <p class="sharingParagraph" id="sharingParaOne">
            نحن لا نبيع، أو نتاجر، أو نؤجر معلوماتك الشخصية لأطراف ثالثة. ومع ذلك، قد نشارك معلوماتك مع فئات معينة من الأطراف الثالثة في الظروف التالية، مع ضمان حماية خصوصيتك:
        </p>
        <ul class="sharingList" id="infoSharingList">
            <li class="sharingItem">
                <strong class="sharingTitle">مقدمو الخدمات:</strong>
                <p class="sharingDescription">
                    قد نتعاون مع شركات وأفراد من جهات خارجية لتقديم خدمات نيابة عنا أو لمساعدتنا في تحليل كيفية استخدام خدمتنا. يشمل ذلك، على سبيل المثال، معالجة الدفع، واستضافة الويب، وتحليل البيانات، وخدمات دعم العملاء. يلتزم مقدمو الخدمات هؤلاء بحماية بياناتك وفقًا لاتفاقيات سرية صارمة ولا يُسمح لهم باستخدام معلوماتك لأي غرض آخر غير تقديم الخدمات التي تعاقدوا عليها معنا.
                </p>
            </li>
            <li class="sharingItem">
                <strong class="sharingTitle">الامتثال القانوني وإنفاذ القانون:</strong>
                <p class="sharingDescription">
                    قد نكشف عن معلوماتك الشخصية إذا كان ذلك مطلوبًا بموجب القانون، أو استجابة لأمر قضائي صالح، أو مذكرة تفتيش، أو أي طلب قانوني آخر من السلطات الحكومية أو الهيئات التنظيمية، أو لحماية حقوقنا وممتلكاتنا وأمننا، أو أمن مستخدمينا والجمهور.
                </p>
            </li>
            <li class="sharingItem">
                <strong class="sharingTitle">تحويلات الأعمال:</strong>
                <p class="sharingDescription">
                    في حالة الاندماج، أو الاستحواذ، أو بيع الأصول، أو إعادة تنظيم الشركة، قد يتم نقل معلوماتك الشخصية كجزء من الأصول المنقولة. سنقوم بإخطارك قبل نقل معلوماتك الشخصية وتصبح خاضعة لسياسة خصوصية مختلفة.
                </p>
            </li>
            <li class="sharingItem">
                <strong class="sharingTitle">بموافقتك:</strong>
                <p class="sharingDescription">
                    قد نشارك معلوماتك الشخصية مع أطراف ثالثة لأي غرض آخر بموافقتك الصريحة.
                </p>
            </li>
        </ul>
    </div>

    <div class="dataSecurity" id="securitySection">
        <h3 class="sectionHeading" id="securityHeading">أمن البيانات</h3>
        <p class="securityParagraph" id="securityParaOne">
            نحن نولي أمن معلوماتك الشخصية أهمية قصوى. نتخذ تدابير أمنية مادية، وتقنية، وإدارية مناسبة لحماية المعلومات التي نجمعها من الوصول غير المصرح به، أو الكشف عنها، أو تغييرها، أو إتلافها. تشمل هذه التدابير:
        </p>
        <ul class="securityList" id="securityMeasuresList">
            <li class="securityItem"><strong>التشفير:</strong> استخدام تقنيات التشفير (مثل SSL/TLS) لحماية البيانات أثناء النقل.</li>
            <li class="securityItem"><strong>ضوابط الوصول:</strong> تقييد الوصول إلى المعلومات الشخصية للموظفين الذين يحتاجون إليها لأداء مهامهم الوظيفية فقط.</li>
            <li class="securityItem"><strong>أنظمة آمنة:</strong> تخزين البيانات على خوادم آمنة ومحمية بجدران حماية قوية.</li>
            <li class="securityItem"><strong>المراجعات المنتظمة:</strong> إجراء مراجعات أمنية منتظمة وتقييمات للثغرات الأمنية لضمان فعالية تدابيرنا الأمنية.</li>
        </ul>
        <p class="securityParagraph" id="securityParaTwo">
            على الرغم من أننا نبذل قصارى جهدنا لحماية بياناتك، إلا أنه لا توجد طريقة نقل عبر الإنترنت أو طريقة تخزين إلكتروني آمنة بنسبة 100%. لذلك، لا يمكننا ضمان أمانها المطلق.
        </p>
    </div>

    <div class="userRights" id="rightsSection">
        <h3 class="sectionHeading" id="rightsHeading">حقوقك المتعلقة ببياناتك الشخصية</h3>
        <p class="rightsParagraph" id="rightsParaOne">
            نحن نلتزم بتمكينك من ممارسة حقوقك المتعلقة ببياناتك الشخصية التي نحتفظ بها. وفقًا للقوانين واللوائح المعمول بها، يحق لك ما يلي:
        </p>
        <ul class="rightsList" id="customerRightsList">
            <li class="rightsItem">
                <strong class="rightsTitle">حق الوصول:</strong>
                <p class="rightsDescription">
                    يحق لك طلب نسخة من المعلومات الشخصية التي نحتفظ بها عنك. عند تقديم طلب صالح، سنقوم بتزويدك بتقرير يوضح البيانات التي جمعناها، والغرض من جمعها، وكيفية استخدامها، ومن تم مشاركتها معه، إن وجد. نلتزم بالرد على طلبات الوصول في غضون فترة زمنية معقولة، مع مراعاة أي قيود قانونية أو إجرائية.
                </p>
            </li>
            <li class="rightsItem">
                <strong class="rightsTitle">حق التعديل (التصحيح):</strong>
                <p class="rightsDescription">
                    إذا وجدت أن المعلومات الشخصية التي نحتفظ بها عنك غير دقيقة أو غير مكتملة، يحق لك طلب تصحيحها. يرجى تزويدنا بالتفاصيل الصحيحة، وسنقوم بتحديث بياناتك في سجلاتنا في أقرب وقت ممكن. من المهم الحفاظ على دقة معلوماتك لضمان تقديم خدمة فعالة.
                </p>
            </li>
            <li class="rightsItem">
                <strong class="rightsTitle">حق الحذف (النسيان):</strong>
                <p class="rightsDescription">
                    يحق لك طلب حذف معلوماتك الشخصية من سجلاتنا في ظروف معينة، مثل عندما لم تعد البيانات ضرورية للغرض الذي جمعت من أجله، أو عندما تسحب موافقتك على معالجتها. ومع ذلك، قد تكون هناك بعض الحالات التي لا يمكننا فيها تلبية طلب الحذف على الفور بسبب التزامات قانونية أو تنظيمية، أو لأغراض الاحتفاظ بالسجلات الضرورية لتقديم الخدمات. سنقوم بإخطارك بأي قيود تنطبق على طلبك.
                </p>
            </li>
            <li class="rightsItem">
                <strong class="rightsTitle">حق سحب الموافقة:</strong>
                <p class="rightsDescription">
                    إذا كنا نعتمد على موافقتك لمعالجة معلوماتك الشخصية، فيحق لك سحب هذه الموافقة في أي وقت. لن يؤثر سحب الموافقة على شرعية أي معالجة تمت قبل السحب.
                </p>
            </li>
            <li class="rightsItem">
                <strong class="rightsTitle">كيفية ممارسة حقوقك:</strong>
                <p class="rightsDescription">
                    لممارسة أي من هذه الحقوق، يرجى التواصل معنا عبر القنوات المحددة في قسم "اتصل بنا" أدناه. قد نطلب منك تقديم معلومات إضافية للتحقق من هويتك قبل معالجة طلبك لضمان أمان بياناتك.
                </p>
            </li>
        </ul>
    </div>

    <div class="dataRetention" id="retentionSection">
        <h3 class="sectionHeading" id="retentionHeading">الاحتفاظ بالبيانات</h3>
        <p class="retentionParagraph" id="retentionParaOne">
            نحتفظ بمعلوماتك الشخصية فقط للمدة اللازمة لتحقيق الأغراض التي جمعت من أجلها، بما في ذلك لأغراض تلبية أي متطلبات قانونية أو محاسبية أو إعداد التقارير. تحدد فترة الاحتفاظ المناسبة بالبيانات من خلال النظر في كمية وطبيعة وحساسية البيانات الشخصية، والمخاطر المحتملة للضرر من الاستخدام غير المصرح به أو الكشف عن بياناتك الشخصية، والأغراض التي نعالج من أجلها بياناتك الشخصية، وما إذا كان بإمكاننا تحقيق هذه الأغراض بوسائل أخرى، والمتطلبات القانونية المعمول بها.
        </p>
        <p class="retentionParagraph" id="retentionParaTwo">
            بمجرد انتهاء فترة الاحتفاظ، سنقوم إما بحذف معلوماتك بشكل آمن أو إخفاء هويتها بطريقة لا يمكن معها ربطها بك.
        </p>
    </div>

    <div class="childrenPrivacy" id="childrenSection">
        <h3 class="sectionHeading" id="childrenHeading">خصوصية الأطفال</h3>
        <p class="childrenParagraph" id="childrenParaOne">
            خدماتنا ليست موجهة للأشخاص الذين تقل أعمارهم عن 18 عامًا. نحن لا نجمع عن علم معلومات شخصية من الأطفال دون سن 18 عامًا. إذا كنت والدًا أو وصيًا واكتشفت أن طفلك قد زودنا بمعلومات شخصية، يرجى الاتصال بنا. إذا علمنا أننا جمعنا معلومات شخصية من طفل دون موافقة الوالدين، سنتخذ خطوات لإزالة تلك المعلومات من خوادمنا.
        </p>
    </div>

    <div class="policyChanges" id="changesSection">
        <h3 class="sectionHeading" id="changesHeading">التغييرات على سياسة الخصوصية هذه</h3>
        <p class="changesParagraph" id="changesParaOne">
            قد نقوم بتحديث سياسة الخصوصية هذه من وقت لآخر لتعكس التغييرات في ممارساتنا أو لأسباب تشغيلية أو قانونية أو تنظيمية. سيتم نشر أي تغييرات على هذه الصفحة، وسيتم تحديث "تاريخ السريان" في الجزء العلوي من السياسة. ننصحك بمراجعة هذه السياسة بشكل دوري لأي تغييرات. يعتبر استمرارك في استخدام خدماتنا بعد نشر أي تعديلات بمثابة موافقة منك على هذه التغييرات.
        </p>
    </div>

    <div class="contactInfo" id="contactSection">
        <h3 class="sectionHeading" id="contactHeading">اتصل بنا</h3>
        <p class="contactParagraph" id="contactParaOne">
            إذا كان لديك أي أسئلة أو استفسارات حول سياسة الخصوصية هذه أو ممارساتنا المتعلقة بالبيانات، أو إذا كنت ترغب في ممارسة أي من حقوقك المذكورة أعلاه، يرجى التواصل معنا عبر قنوات الدعم المتاحة على موقعنا الإلكتروني الرسمي Pyramid Game Studio S.A.E.. نحن هنا لمساعدتك والإجابة على استفساراتك.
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