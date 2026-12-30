# SkillSpan Backend

هذا الملف مرجع لفهم الباك إند وتسليم العمل لمطوّر أو مساعد AI. يغطي تشغيل المشروع، أماكن الكود، تدفق البيانات، الاختبار، النشر، والعمل المنفّذ على تقييم التوصيات. المراجع النسبية تُقرأ من جذر مستودع الباك إند.

## 1. موقع المشروع ونطاقه

- المستودع [SkillSpan/SkillSpan-Backend-API](https://github.com/SkillSpan/SkillSpan-Backend-API)، وفرع الإنتاج هو **main**.
- في مساحة العمل الحالية، جذر هذا المستودع هو **newnn/Back-End**. مجلد **frontend/Front** يحتوي مستودع الواجهة. توجد نسخ منفصلة من خدمة Data Science في مساحة العمل، وإصدار الخدمة المستخدم تحدده بيئة التشغيل.
- الباك إند مبني بـ **PHP 8.2+، Laravel 12، Sanctum 4، Eloquent**. التوثيق بـ **L5-Swagger وOpenAPI**، والاختبارات بـ **PHPUnit 11**، والتنسيق بـ **Laravel Pint**. راجع [composer.json](composer.json) للإصدارات الدقيقة.
- التطبيق يخدم واجهات الطالب، الشركة، المرشد، ولوحة الإدارة والدعم. Laravel يدير الهوية والصلاحيات وحالة الأعمال والتخزين، ويستدعي الخدمات الخارجية للعمليات المدعومة بإعدادات البيئة.
- واجهة JSON الفعلية تبدأ بـ **/api/v1**. يدخل **/api** من إعداد Laravel في [bootstrap/app.php](bootstrap/app.php) ويدخل **/v1** من [routes/api.php](routes/api.php). في ملف OpenAPI، المسار نسبي إلى عنوان الخادم وقد يبدأ بـ **/v1**.
- حالات الـ API، الحقول، الصلاحيات، والقيود تُراجع في المسار والـ controller والاختبار وملفات migrations. ملف الخطة يشرح طريقة الوصول لهذا السلوك.

## 2. كيف يمر الطلب داخل Laravel

1. نقطة الدخول [public/index.php](public/index.php) تحمّل التطبيق. [bootstrap/app.php](bootstrap/app.php) يربط مسارات API وWeb وConsole، ويسجّل middleware ومعالجة أخطاء JSON.
2. [routes/api.php](routes/api.php) يختار الـ controller ويطبق الحماية الخاصة بالمسار، مثل **auth:sanctum** و**account.active** ودور المستخدم أو اعتماد الشركة.
3. الـ controller يتحقق من المدخلات عبر [Form Requests](app/Http/Requests) أو دالة **validate**، ويفحص ملكية السجل وحق المستخدم في تنفيذ الفعل عند الحاجة.
4. [app/Services](app/Services) تنفذ قواعد المجال والتكاملات. [app/Models](app/Models) تعرف العلاقات والـ casts والـ scopes. العمليات المترابطة قد تُكتب داخل transaction.
5. [app/Http/Resources](app/Http/Resources) أو الـ controller يشكّل رد JSON. اقرأ شكل الرد لكل مسار؛ بعض المسارات ترجع **data** فقط، وبعضها يضيف **success** و**message** و**meta** و**request_id**.
6. لوحة الإدارة مبنية بـ Blade عبر [routes/web.php](routes/web.php)، [Web Controllers](app/Http/Controllers/Web) و[resources/views/admin](resources/views/admin). لها جلسة ويب، كما أن Swagger له تسجيل دخول خاص به.

| المكان | ما الذي تبحث عنه فيه |
| --- | --- |
| [routes/api.php](routes/api.php) | HTTP method، المسار، أبعاد الحماية، والـ controller الفعلي. |
| [app/Http/Controllers/Api](app/Http/Controllers/Api) | المدخلات، أوامر الأعمال التي يناديها المسار، شكل الرد، ورموز HTTP. |
| [app/Http/Middleware](app/Http/Middleware) | تهيئة Cookie/Bearer، الحساب النشط، الأدوار، اعتماد الشركة، وجلسات الإدارة والتوثيق. |
| [app/Services](app/Services) | قواعد المجال، الترتيب والتصفية، بناء طلبات الخدمات الخارجية، وحفظ النتائج. |
| [database/migrations](database/migrations) و[database/seeders](database/seeders) | شكل الجداول الفعلي، الفهارس، القيود، وبيانات الكتالوج والتهيئة. |
| [app/Providers/AppServiceProvider.php](app/Providers/AppServiceProvider.php) | تسجيل الخدمات ومحددات المعدل وإعداد التطبيق. |
| [app/OpenApi](app/OpenApi) و[storage/api-docs/api-docs.json](storage/api-docs/api-docs.json) | تعريفات Swagger ومخرجات التوليد التي يقرأها الخادم. |
| [tests/Feature](tests/Feature) و[tests/Unit](tests/Unit) | عقود المسارات، حالات الصلاحيات، وقواعد المجال. |
| [app/Console/Commands](app/Console/Commands) | أوامر تشخيص النشر والـ migrations وفحوص الإدارة وإصلاح بيانات الذكاء والتقييم. |

## 3. خريطة وحدات الباك إند

المسارات في هذا الجدول مجموعات للتوجيه. اعرض قائمة Laravel لمعرفة كل فعل ومسار كامل.

| المجال | نقطة البداية في الكود | تدفق العمل |
| --- | --- | --- |
| الحسابات والهوية | [AuthController](app/Http/Controllers/Api/AuthController.php)، [AuthService](app/Services/AuthService.php) | تسجيل طالب أو مؤسسة، التحقق عبر OTP، تسجيل الدخول بما فيه Google، استعادة كلمة المرور، والجلسات. افحص **User** وعلاقاته مع roles وorganizations وملفات المستخدم. |
| الملف الشخصي والمرجعيات | **Api/ProfileController**، **ReferenceController**، [Services/Profile](app/Services/Profile) | ملف الطالب والهدف المهني والإعدادات. مجموعات **profile** و**reference** تعرض بيانات الملف ومرجعيات الجامعات والدول والتخصصات. |
| المسارات المهنية والكتالوج | **CareerRoleController**، **SavedCareerRoleController**، [Services/CareerRoles](app/Services/CareerRoles) | عرض المسارات والمهارات التابعة لها، قابلية الاختيار، وحفظ المسارات للطالب. ابدأ بـ **CareerRoleCatalogService** عند تغيير قواعد ظهور الأدوار. |
| المهارات والأدلة | **SkillsController**، **EvidenceController**، [Services/Skills](app/Services/Skills) و[Services/Evidence](app/Services/Evidence) | taxonomy ومصفوفة المهارات، إدخال الأدلة ومراجعتها، واحتساب أثر التقييمات الموثقة. **GithubRepoAnalyzer** يتعامل مع تحليل مستودع GitHub كدليل. |
| التقييم الأساسي | **BaselineAssessmentController**، [Services/Baseline](app/Services/Baseline)، [Services/Assessment](app/Services/Assessment) | اختيار أسئلة الـ baseline، بدء محاولة، حفظ تقدم، تسليم، وتمرير المدخلات لخدمة التحليل وفق الإعدادات. إدارة الأسئلة لها مسارات ولوحة إدارية. |
| الجاهزية والذكاء والـ Roadmap | **ReadinessController**، **SkillMatchController**، **IntelligenceController**، **RoadmapLearningController** | بناء المدخلات من ملف الطالب وأدلته وهدفه المهني، التحقق من نتائج التحليل وحفظها، ثم إرجاع أحدث نتيجة أو متابعة إجراء تعلّم. راجع [Services/Readiness](app/Services/Readiness) و[Services/Intelligence](app/Services/Intelligence). |
| التوصيات | **RecommendationController**، **Sprint6RecommendationController**، [Services/Recommendations](app/Services/Recommendations) | قوائم حسب النوع، شرح النتائج، حفظ وإخفاء، أحداث التفاعل والتقييم، وتقارير المشكلات. يوجد أيضاً مسار تغذية راجعة للمطابقة له controller وخدمة مستقلان. |
| المشاريع والمطابقة والتقديم | **ProjectController**، **ProjectMatchingController**، **ApplicationController**، [Services/Projects](app/Services/Projects) | الوصول والأهلية والسعة، مطابقة الطالب للمشروع، إرسال الطلب ومراجعته، إدارة دورة حياة المشروع، إدارة الفريق والدعوات. |
| تنفيذ المشروع | **ProjectWorkspaceController**، **SubmissionController**، [Services/Projects](app/Services/Projects) | مساحة المشروع، milestones، طلبات تمديد، تسليمات وملفات وفحوص أولية. صلاحيات مساحة العمل تُراجع في **ProjectWorkspaceAccess**. |
| التقييم المهني | **EvaluationController**، **ModerationController**، **EvaluationDisputeController**، **ProfessionalRecordController** | rubrics، مهام التقييم والنتائج، الإشراف والاعتراضات والتأمل الذاتي والسجل المهني. منطق المجال في [Services/Evaluation](app/Services/Evaluation). |
| المؤسسات | **OrganizationAccountController**، **OrganizationProfileController**، **CompanyDashboardController**، **CompanyProjectController** | بيانات المؤسسة ووثائقها وشعارها واعتمادها، لوحة الشركة ومشاريعها. راجع [Services/Company](app/Services/Company). |
| بحث الشركات عن المواهب | **TalentDiscoveryController**، **TalentEngagementController**، **TalentInvitationController**، [Services/Talent](app/Services/Talent) | خصوصية وموافقة الطالب، الفلاتر والمقارنة والقوائم والملاحظات والتواصل والدعوات. **CompanyCandidateRankingService** يدعم ترتيباً مرتبطاً بمشروع عندما تكون الميزة مفعّلة. |
| المرشد والمحادثات والإشعارات | **MentorStudentController**، **ConversationController**، **NotificationController** | روابط المرشد والطالب، المحادثات والرسائل وحالة القراءة، وإشعارات المستخدم. ابدأ بـ **MentorStudentService** و**ConversationService** و**NotificationService**. |
| المساعد والدعم | **AssistantController**، **SupportRequestController**، **AdminSupportController** | سياق المساعد واستدعاء خدمته والتبليغ عن تفاعل، طلب دعم وتبادل رسائل ومعالجة الطلب إدارياً. راجع [Services/Assistant](app/Services/Assistant) و[Services/Support](app/Services/Support). |
| الإدارة والتوثيق | [Web Controllers](app/Http/Controllers/Web)، **ApiDocsAuthController**، **AdminAuthController** | صفحات ويب لإدارة المؤسسات والمشاريع والأسئلة والتخصصات والمسارات والدعم، وتسجيل دخول Swagger. يوجد أيضاً **/api/v1/admin** لبعض عمليات الإدارة عبر JSON. |

## 4. البيانات والصلاحيات والتكاملات

- **الهوية والملكية.** ابدأ من [User.php](app/Models/User.php) وعلاقاته مع StudentProfile وOrganization. الدور وحده ما بكفي لبعض المسارات؛ افحص الحساب النشط، اعتماد الشركة، ملكية المورد، أو موافقة الطالب حسب العملية. في الاختبارات جهّز الدور والملكية والحالة معاً.
- **المصادقة.** Sanctum يقبل Bearer token. [AuthenticateFromHttpOnlyCookie](app/Http/Middleware/AuthenticateFromHttpOnlyCookie.php) يهيئ مصادقة Cookie للـ API. عند تغيير تسجيل الدخول أو جلسات المتصفح، افحص منطق trusted login وCORS وإعدادات الكوكيز، واختبارات [Auth](tests/Feature/Auth) و[Security](tests/Feature/Security).
- **قاعدة البيانات.** بيئة المثال تستخدم MySQL واختبارات PHPUnit تستخدم SQLite في الذاكرة. افحص توافق الاثنين عند تغيير الفهارس وJSON والاستعلامات وعمليات الترحيل. للحقول والأسماء اعتمد على تاريخ migrations والـ model معاً. **DatabaseSeeder** ينسق بيانات الأدوار والصلاحيات والبلدان والجامعات والتخصصات والمهارات والأدوار المهنية وبنك الـ baseline وإعدادات الخوارزميات والكتالوج.
- **Data Science.** [config/services.php](config/services.php) يحتوي عنوان FastAPI وtimeouts واسم متغير التوكن والمسارات والـ flags. من الميزات **DATA_SCIENCE_BASELINE_ENABLED** و**DATA_SCIENCE_COMPOSITE_READINESS_ENABLED** و**DATA_SCIENCE_ROADMAP_ENABLED** و**DATA_SCIENCE_PROJECT_MATCHING_ENABLED** و**DATA_SCIENCE_RECOMMENDATIONS_ENABLED** و**DATA_SCIENCE_COMPANY_RANKING_ENABLED**. طابق إصدار العقد والبيانات المطلوبة والـ flag مع الخدمة المنشورة. راجع [ملاحظات Sprint 6](docs/sprint6-intelligence-integration.txt) لتوليد التوصيات وترتيب المواهب.
- **المساعد وGitHub والبريد.** إعدادات المساعد تحت **services.assistant** ويُستدعى عبر **AssistantClient** عند تفعيل الميزة. إعدادات GitHub وتحليل المستودعات تحت **services.github** و**services.github_analysis**، وإعدادات Gemini في [config/gemini.php](config/gemini.php). افحص [config/mail.php](config/mail.php) و[app/Notifications](app/Notifications) و[resources/views/emails](resources/views/emails) عند تعديل رسائل الحساب أو المراجعة.
- **ملفات البيئة.** استخدم [.env.example](.env.example) لمعرفة أسماء المفاتيح المطلوبة وكيفية تشغيل نسخة محلية. قيم إعدادات الإنتاج وبيانات الدخول والتوكنات تبقى في مخزن إعدادات البيئة.

## 5. التوصيات وتقييمها من 1 إلى 5

### قراءة التوصيات وتوليدها

- **GET /api/v1/recommendations** يبدأ من [RecommendationController](app/Http/Controllers/Api/RecommendationController.php). بدون **type** يعيد عقد توصيات المشاريع القديم. مع **type=project|resource|assessment|role** ينتقل إلى [Sprint6RecommendationController](app/Http/Controllers/Api/Sprint6RecommendationController.php).
- عند تفعيل **DATA_SCIENCE_RECOMMENDATIONS_ENABLED**، تستدعي قراءة تبويب النوع [RecommendationGenerationService](app/Services/Recommendations/RecommendationGenerationService.php). الـ service يبني مدخلات الطالب والمرشحين، يستدعي FastAPI، يتحقق من المخرجات ومكونات الدرجة، يحفظ النتائج في transaction، ويستخدم cache لمدة خمس دقائق للنتيجة الموافقة للمدخلات.
- **recommendations** تحمل عناصر التوصية ونسخة الخوارزمية والإعدادات والدرجة وعناصر التفسير وحالة العنصر. قوائم Sprint 6 تتحقق من أهلية العنصر وإمكانية الوصول وحالته ووقت الانتهاء. **saved** و**hidden** و**explanation** لها مسارات خاصة.
- **rating_options** في بطاقة Sprint 6 تساوي **[1, 2, 3, 4, 5]**. كل عنصر في **GET /api/v1/recommendations**، مع **type** أو بدونه، يعيد **rating** من آخر حدث تقييم محفوظ للطالب على التوصية نفسها، أو **null** قبل أول تقييم. نفس الحقل موجود في قائمتي **saved** و**hidden**. عند إعادة تحميل الصفحة تستخدم الواجهة **data[].rating** لاختيار الزر المناسب.
- لتصحيح حالة مشروع، ميّز بين **POST /recommendations/{recommendation}/events** لأحداث Sprint 6 و**POST /recommendations/{recommendation}/feedback** الذي يعالجه [RecommendationFeedbackController](app/Http/Controllers/Api/RecommendationFeedbackController.php).

### عقد تسجيل الحدث

**POST /api/v1/recommendations/{recommendation}/events** يتطلب حساب طالب نشطاً يملك التوصية. استعمل **id** الخاص بالتوصية من القائمة. **item_id** يخص العنصر المقترح مثل الدور المهني أو المشروع.

ترويسة الطلب **Idempotency-Key: rating-example-01** يجب أن تطابق **idempotency_key** في JSON. خذ **version** من **algorithm_version** في التوصية الفعلية. هذا مثال توضيحي للطلب:

~~~json
{
  "event_type": "rating",
  "version": "recommendation-engine-v1",
  "idempotency_key": "rating-example-01",
  "timestamp": "2026-12-27T12:00:00Z",
  "rating": 4
}
~~~

مثال الرد الأول **201 Created**:

~~~json
{
  "data": {
    "id": 30,
    "status": "generated",
    "rating": 4
  }
}
~~~

| الجزء | السلوك الحالي |
| --- | --- |
| **event_type** | يقبل **view / click / apply / save / hide / rating / restore**. يطلب **apply** وجود طلب تقديم مرتبط بالتوصية والمستخدم. |
| **rating** | مطلوب في حدث **rating**، عدد صحيح من 1 إلى 5. يدخل metadata ويظهر **data.rating** كعدد في رد حدث التقييم. |
| **data.id** | معرّف صف الحدث في **recommendation_events**. |
| **data.status** | حالة التوصية. حدث التقييم يبقيها على حالتها الحالية. |
| إعادة الإرسال | نفس المفتاح مع نفس التوصية ونوع الحدث يرجع **200 OK**، نفس معرّف الحدث، والتقييم المسجل أول مرة. عند إرسال طلب تقييم جديد فعلياً يولد العميل مفتاحاً جديداً. |
| **404 / 409 / 422** | **404** للتوصية غير المتاحة للمستخدم. **409** لاختلاف نسخة الخوارزمية أو إعادة استخدام المفتاح مع توصية أو نوع حدث مختلف أو محاولة **apply** قبل التقديم. **422** لفشل التحقق أو عدم تطابق الترويسة مع مفتاح الجسم. |

التخزين في **recommendation_events.metadata.rating**. [ترحيل أحداث التوصية](database/migrations/2026_12_16_000002_add_sprint6_recommendation_feedback.php) يعرّف جدول الأحداث والتقارير وقيد uniqueness على **(user_id, idempotency_key)**. المسار يحدّث التوصية ويسجل الحدث والتدقيق داخل transaction، ويستخدم صف الحدث المحفوظ عند إعادة الإرسال. الكود يتحقق من صيغة **timestamp** المطلوبة، ويسجّل **occurred_at** بتوقيت الخادم.

### ما تم إنجازه في هذه المحادثة

| الكومِت | التغيير والتحقق |
| --- | --- |
| [6ef3836](https://github.com/SkillSpan/SkillSpan-Backend-API/commit/6ef3836) | أضاف **data.rating** إلى رد التسجيل الأول ورد إعادة الإرسال. قبل التعديل كان الرقم محفوظاً والرد يقتصر على **id** و**status**. أضيف اختبار يتحقق من تسجيل 4 ثم إعادة استخدام المفتاح مع إرسال 5 فيبقى الرد 4 ويظل في الجدول حدث واحد. |
| [133c53c](https://github.com/SkillSpan/SkillSpan-Backend-API/commit/133c53c) | حدّث عقد Swagger ومخرجات JSON لحقل التقييم وحدوده ومثال 4، وردود **200** و**201** وترويسة **Idempotency-Key**. |

نُشر الكومِتان على **main** وسُحبا إلى Alwaysdata. في نشر إصلاح الكود لم تكن هناك migrations معلقة، ونجح **MvpCatalogSeeder** بتطبيق 9 تخصصات نشطة و4 أدوار مهنية نشطة، ونجحت إعادة بناء الكاش. على السيرفر تم التحقق من تسجيل المسار بالـ Laravel ومن **data.rating** في ملف Swagger المنشور للردّين **200** و**201**. إرسال تقييم فعلي جرى في اختبار محلي؛ التحقق الإنتاجي اقتصر على النسخة والمسار والتوثيق.

## 6. التشغيل المحلي والاختبار

من جذر الباك إند، بعد تثبيت PHP وComposer وNode وGit، جهّز ملف البيئة مرة واحدة واضبط قاعدة تطوير محلية. مثال لـ PowerShell على نسخة جديدة:

~~~powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
php artisan migrate
php artisan db:seed
npm install
npm run build
php artisan serve
~~~

اضبط اتصال قاعدة البيانات في **.env** قبل تشغيل الترحيل. شغّل **key:generate** وقت تهيئة البيئة الجديدة. محلياً، العنوان الافتراضي لـ **artisan serve** هو **http://localhost:8000** وLaravel health check على **/up**. يتوفر تشغيل Docker عبر [docker-compose.yml](docker-compose.yml) و[Dockerfile](Dockerfile) كما يشرح [README.md](README.md). Composer يوفر أيضاً **composer setup** و**composer dev**.

~~~powershell
php artisan route:list --path=api/v1 -v
php artisan route:list --path=recommendations -v
php artisan migrate:status
php artisan test
php vendor/bin/pint --test
~~~

اختبار تعديل التقييم في [Sprint6RecommendationTest.php](tests/Feature/Talent/Sprint6RecommendationTest.php). حالة الإخفاء في الملف تتوقع **503** عند تعطيل التوليد وفراغ قائمة توصيات التقييم الأساسي. عند تفعيل التوليد في **.env** المحلي، اجعل الـ flag مضبوطاً لهذه المجموعة أثناء الاختبار:

~~~powershell
$env:DATA_SCIENCE_RECOMMENDATIONS_ENABLED = 'false'
php vendor/bin/phpunit tests/Feature/Talent/Sprint6RecommendationTest.php
Remove-Item Env:DATA_SCIENCE_RECOMMENDATIONS_ENABLED
~~~

هذه المجموعة نجحت بـ **3 اختبارات و15 assertion**. يحدد [phpunit.xml](phpunit.xml) بيئة الاختبار، SQLite في الذاكرة وإعدادات cache/session/mail. استخدم [مجموعات Feature](tests/Feature) للتحقق من المسار بصلاحيات حقيقية في الاختبار وفحص الحالات المشابهة قبل تغيير العقد. يوفر [postman_collection.json](postman_collection.json) أمثلة للطلبات و[postman_environment_local.json](postman_environment_local.json) إعداداً محلياً؛ قارن الطلب المراد استخدامه بعقد المسار الحالي.

## 7. تحديث توثيق Swagger مع كل تغيير في الـ API

**تحديث التوثيق جزء من تنفيذ أي تغيير يلاحظه عميل الـ API.** ينطبق هذا على إضافة مسار أو تعديله أو إزالته أو إعلان إيقافه، وعلى إصلاح خلل يغيّر السلوك الفعلي حتى لو بقي عنوان المسار وشكل الطلب كما هما. راجع كل المسارات والـ schemas المتأثرة ضمن نفس التغيير.

| ما الذي يوثّق | التفاصيل المطلوبة عند انطباقها |
| --- | --- |
| المسار والغرض | HTTP method، المسار والإصدار، ما تفعله العملية، وأي أثر على حالة البيانات. |
| المصادقة والصلاحيات | طريقة المصادقة، الدور، ملكية المورد، وأي شروط مثل حساب نشط أو مؤسسة معتمدة. |
| الطلب | معاملات المسار والاستعلام، الترويسات، نوع المحتوى، وحقول الجسم. لكل حقل اذكر النوع، الإلزام أو السماح بـ **null**، القيم والحدود والصيغة، والقيمة الافتراضية وشروط وجوده إن وجدت. أضف مثالاً صالحاً للطلب. |
| ردود النجاح | كل حالة HTTP ممكنة ومعنى كل حالة، شكل JSON والحقول وأنواعها ومتى تظهر، والترويسات المفيدة مثل معرّف الطلب عند وجودها. أضف أمثلة توضح الردود التي يختلف شكلها أو معناها. |
| الأخطاء | حالات HTTP التي يتوقعها العميل، رمز الخطأ وشكل الجسم إن وجدا، والشرط الذي يؤدي لكل خطأ وكيف يتصرف العميل عنده. |
| سلوك التشغيل | التصفية والترتيب والتقسيم إلى صفحات، حدود الطلبات، إعادة المحاولة و**Idempotency-Key**، وتغير السلوك بحسب حالة المورد أو تشغيل الميزة. وثّق ما يؤثر على العميل منها. |
| توافق العملاء | إن كان التغيير يكسر التوافق أو يعلن إيقاف ميزة، اذكر ما تغيّر، المقابل الذي يستخدمه العميل، وخطوات الانتقال والموعد عند تحديده. حدّث أمثلة Postman وأي دليل متأثر. |

1. ابحث عن المسار أو **operationId** في [app/OpenApi/Paths](app/OpenApi/Paths) وعن الـ schema في [app/OpenApi/Schemas](app/OpenApi/Schemas) أو ملف تعريف المسار. مثال التقييم في [RouteInventoryEndpoints.php](app/OpenApi/Paths/RouteInventoryEndpoints.php) تحت **routeInventory0105** ويشير إلى **RecommendationEventResponse**.
2. حدّث تعريفات OpenAPI مع التنفيذ، وطابق الأمثلة وحالات HTTP مع ردود المسار الفعلية واختباراته. عند استخدام schema مشترك، راجع المسارات الأخرى التي تشير إليه.
3. نفّذ **php artisan l5-swagger:generate**. افحص diff ملف [api-docs.json](storage/api-docs/api-docs.json)، وتأكد من ظهور المسار والردود والأمثلة كما هو متوقع، ومن أن مراجع **responses** تصل إلى الـ schemas الصحيحة تحت **components.schemas**.
4. ضم التنفيذ وتعريفات OpenAPI وملف JSON المولّد إلى نفس التغيير. بعد النشر، تحقق من توثيق المسارات المتأثرة على السيرفر. واجهة Swagger على **/api/documentation** والتسجيل على **/api/documentation/login**. إعدادات الحماية والتخزين في [config/l5-swagger.php](config/l5-swagger.php) و[config/api_docs.php](config/api_docs.php).

## 8. نشر الباك إند على Alwaysdata

في هذا المشروع GitHub هو مصدر كود **main**، ونشر التطبيق الذي تم هنا جرى بالسحب يدوياً عبر SSH في **~/www/skillspan**. [CI](.github/workflows/ci.yml) يفحص PHP ويجهّز SQLite ويبني assets ويشغّل Pint والاختبارات. يوجد workflow منفصل لـ[نسخ قاعدة البيانات](.github/workflows/db-backup.yml).

قبل السحب، تحقّق من الفرع والكومِت المتوقع وحالة الملفات على السيرفر. عند وجود نسخة Swagger مولّدة محلياً على السيرفر، اتُّبع هذا التسلسل في النشر:

~~~sh
cd ~/www/skillspan
git status --short --branch
if [ -f storage/api-docs/api-docs.json ]; then
  cp storage/api-docs/api-docs.json "$HOME/api-docs.json.bak"
fi
git checkout -- storage/api-docs/api-docs.json
git pull --ff-only origin main
php artisan migrate --force
php artisan db:seed --class=MvpCatalogSeeder --force
php artisan optimize:clear
php artisan config:cache
git rev-parse --short HEAD
~~~

طبّق أوامر قاعدة البيانات حسب محتوى النشر. في نشر Swagger وحده تم السحب وتحديث الكاش وفحص JSON المنشور. في حال طلب Git التحقق من ملكية المستودع تحت حساب SSH الفرعي، تم التحقق من مسار ومجموعة ملكية المجلد واستخدام **git -c safe.directory="$PWD" ...** لأوامر هذا المستودع فقط.

بعد السحب، طابق **HEAD** مع الكومِت المنشور، افحص **/up** أو المسار المعني، وتحقق من Swagger إذا تغيّر العقد. عند الحاجة توجد أدوات **php artisan app:deployment-check** و**php artisan db:migration-doctor**؛ استخدم **--help** لمراجعة طريقة التشغيل. [docs/notes.md](docs/notes.md) يوثّق تجربة VPS الأقدم، وإجراءات Alwaysdata هنا هي التي استُخدمت فعلياً لهذه التغييرات.

## 9. مسار عمل لأي تعديل لاحق

1. حدد المتطلب من ناحية المستخدم وأي شاشة أو عميل يرسل الطلب. افحص **git status** والفرع قبل لمس الملفات.
2. اعثر على تعريف المسار بـ **rg** أو **artisan route:list**. اقرأ الـ middleware والـ controller والـ resource أو المكان الذي يبني JSON. تتبع الخدمات التي يناديها حتى الاستعلام أو التكامل الخارجي.
3. عند مشكلة بيانات، راجع الـ model والـ migrations وملفات الـ seed المرتبطة. عند مشكلة ميزة أو تكامل افحص **config** والـ flags وعقد الخدمة التابعة.
4. راجع تبعيات التعديل: المستهلكون، الإصدارات السابقة للعقد، الحقول الاختيارية، الملكية، وإعادة المحاولة. مثلاً مشكلة التقييم احتاجت تعديل فرع إنشاء الحدث وفرع إعادة الإرسال معاً.
5. نفّذ الاختبار الأقرب للمسار مع إعدادات البيئة التي يتوقعها. طبّق متطلبات القسم 7 لأي إضافة أو تعديل لسلوك الـ API. راجع **git diff --check** والـ diff النهائي.
6. بعد النشر، تحقق من نسخة السيرفر ومن الأثر عند نقطة الدخول الصحيحة. دوّن ما اختُبر محلياً وما تم التأكد منه على السيرفر.
