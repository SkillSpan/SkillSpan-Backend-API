<?php

// Match the frozen prompt and each original option independently of display order.
return [
    // Legacy snapshots use choice codes and rating values as their display labels.
    'What does a PRIMARY KEY constraint guarantee for a column?' => [
        'prompt' => 'ما الذي يضمنه قيد المفتاح الأساسي (PRIMARY KEY) للعمود؟',
        'options' => ['A' => 'A', 'B' => 'B', 'C' => 'C', 'D' => 'D'],
    ],
    'How confident are you writing Python functions that use loops and conditionals?' => [
        'prompt' => 'ما مدى ثقتك بقدرتك على كتابة دوال بلغة Python تستخدم حلقات التكرار والشروط؟',
        'options' => [1 => '1', 2 => '2', 3 => '3', 4 => '4', 5 => '5'],
    ],
    'What is the main purpose of a variable in a program?' => [
        'prompt' => 'ما الغرض الأساسي من المتغير في البرنامج؟',
        'options' => [
            'To store a value that can be reused and changed' => 'تخزين قيمة يمكن إعادة استخدامها وتغييرها',
            'To permanently delete data from memory' => 'حذف البيانات من الذاكرة نهائياً',
            'To define the visual style of the application' => 'تحديد المظهر المرئي للتطبيق',
            'To establish a network connection' => 'إنشاء اتصال بالشبكة',
        ],
    ],
    'What is the purpose of a primary key in a database table?' => [
        'prompt' => 'ما وظيفة المفتاح الأساسي في جدول قاعدة البيانات؟',
        'options' => [
            'To uniquely identify each record in the table' => 'تمييز كل سجل في الجدول بمعرّف فريد',
            'To sort records alphabetically' => 'ترتيب السجلات أبجدياً',
            'To allow duplicate rows' => 'السماح بتكرار الصفوف',
            'To store the largest value in the table' => 'تخزين أكبر قيمة في الجدول',
        ],
    ],
    'What is the main difference between the GET and POST HTTP methods?' => [
        'prompt' => 'ما الفرق الأساسي بين طريقتي GET وPOST في HTTP؟',
        'options' => [
            'GET retrieves data, while POST is commonly used to submit or create data' => 'تجلب GET البيانات، وتُستخدم POST عادة لإرسال البيانات أو إنشائها',
            'GET creates data, while POST only reads data' => 'تنشئ GET البيانات بينما تقرأ POST البيانات فقط',
            'Both methods behave identically' => 'تعمل الطريقتان بالطريقة نفسها',
            'GET is only used for authentication' => 'تُستخدم GET للمصادقة فقط',
        ],
    ],
    'What is the difference between authentication and authorization?' => [
        'prompt' => 'ما الفرق بين المصادقة والتفويض؟',
        'options' => [
            'Authentication verifies identity, while authorization determines permissions' => 'تتحقق المصادقة من الهوية ويحدد التفويض الصلاحيات',
            'They are two names for the same process' => 'اسمان للعملية نفسها',
            'Authentication grants permissions, while authorization verifies identity' => 'تمنح المصادقة الصلاحيات ويتحقق التفويض من الهوية',
            'Both only apply to databases' => 'يقتصر استخدامهما على قواعد البيانات',
        ],
    ],
    'What is the role of middleware in a backend application?' => [
        'prompt' => 'ما دور البرمجيات الوسيطة في تطبيق الخادم؟',
        'options' => [
            'It processes requests between the client and the application logic' => 'معالجة الطلبات بين العميل ومنطق التطبيق',
            'It stores the static images of the application' => 'تخزين الصور الثابتة للتطبيق',
            'It replaces the database' => 'استبدال قاعدة البيانات',
            'It renders the user interface' => 'عرض واجهة المستخدم',
        ],
    ],
    'What is the main purpose of HTML?' => [
        'prompt' => 'ما الغرض الأساسي من HTML؟',
        'options' => [
            'To define the structure and content of a web page' => 'تحديد بنية صفحة الويب ومحتواها',
            'To style a web page' => 'تنسيق مظهر صفحة الويب',
            'To store data in a database' => 'تخزين البيانات في قاعدة بيانات',
            'To run server-side logic' => 'تشغيل منطق الخادم',
        ],
    ],
    'What is the main purpose of CSS?' => [
        'prompt' => 'ما الغرض الأساسي من CSS؟',
        'options' => [
            'To control the presentation and layout of a web page' => 'التحكم في مظهر صفحة الويب وتخطيطها',
            'To define the data model of a page' => 'تحديد نموذج بيانات الصفحة',
            'To handle HTTP requests' => 'معالجة طلبات HTTP',
            'To store user credentials' => 'تخزين بيانات اعتماد المستخدم',
        ],
    ],
    'What is the difference between let and const in JavaScript?' => [
        'prompt' => 'ما الفرق بين let وconst في JavaScript؟',
        'options' => [
            'let allows reassignment, while const does not' => 'تسمح let بإعادة الإسناد بينما لا تسمح const بذلك',
            'const allows reassignment, while let does not' => 'تسمح const بإعادة الإسناد بينما لا تسمح let بذلك',
            'They are identical' => 'لا فرق بينهما',
            'Both are only used for styling' => 'تُستخدمان للتنسيق فقط',
        ],
    ],
    'What does responsive web design mean?' => [
        'prompt' => 'ماذا يعني تصميم الويب المتجاوب؟',
        'options' => [
            'The layout adapts to different screen sizes and devices' => 'يتكيف التخطيط مع اختلاف أحجام الشاشات والأجهزة',
            'The page reloads on every click' => 'تُعاد تهيئة الصفحة عند كل نقرة',
            'The site only works on desktops' => 'يعمل الموقع على الحواسيب المكتبية فقط',
            'The page uses only images' => 'تستخدم الصفحة الصور فقط',
        ],
    ],
    'What is a component in a frontend framework such as React?' => [
        'prompt' => 'ما المكوّن في إطار عمل للواجهات الأمامية مثل React؟',
        'options' => [
            'A reusable, self-contained piece of the user interface' => 'جزء مستقل وقابل لإعادة الاستخدام من واجهة المستخدم',
            'A database table' => 'جدول في قاعدة بيانات',
            'A network protocol' => 'بروتوكول شبكة',
            'A type of CSS file' => 'نوع من ملفات CSS',
        ],
    ],
    'What is the purpose of an Activity in Android?' => [
        'prompt' => 'ما وظيفة Activity في Android؟',
        'options' => [
            'It represents a single screen with a user interface' => 'تمثيل شاشة واحدة بواجهة مستخدم',
            'It stores the application database' => 'تخزين قاعدة بيانات التطبيق',
            'It defines the application icon' => 'تحديد أيقونة التطبيق',
            'It manages the network hardware of the device' => 'إدارة عتاد الشبكة في الجهاز',
        ],
    ],
    'What does the Android application lifecycle describe?' => [
        'prompt' => 'ماذا تصف دورة حياة تطبيق Android؟',
        'options' => [
            'The states an application moves through from launch to termination' => 'الحالات التي يمر بها التطبيق من التشغيل إلى الإنهاء',
            'The order of database migrations' => 'ترتيب ترحيلات قاعدة البيانات',
            'The process of uploading to an app store' => 'عملية رفع التطبيق إلى المتجر',
            'The design of the application icon' => 'تصميم أيقونة التطبيق',
        ],
    ],
    'What is RecyclerView used for in Android?' => [
        'prompt' => 'فيم يُستخدم RecyclerView في Android؟',
        'options' => [
            'To efficiently display scrollable lists of items' => 'عرض قوائم قابلة للتمرير بكفاءة',
            'To store data locally' => 'تخزين البيانات محلياً',
            'To send HTTP requests' => 'إرسال طلبات HTTP',
            'To define the application theme' => 'تحديد سمة التطبيق',
        ],
    ],
    'Why would a mobile application use a REST API?' => [
        'prompt' => 'لماذا قد يستخدم تطبيق هاتف واجهة REST البرمجية؟',
        'options' => [
            'To exchange data with a remote server' => 'لتبادل البيانات مع خادم بعيد',
            'To render HTML on the server' => 'لعرض HTML على الخادم',
            'To compile the application' => 'لتجميع التطبيق',
            'To store files on the device only' => 'لتخزين الملفات على الجهاز فقط',
        ],
    ],
    'Why is local data storage useful in a mobile application?' => [
        'prompt' => 'ما فائدة تخزين البيانات محلياً في تطبيق الهاتف؟',
        'options' => [
            'It lets the application keep data available offline' => 'إبقاء البيانات متاحة دون اتصال بالإنترنت',
            'It replaces the need for a backend' => 'الاستغناء عن الخادم',
            'It increases the screen resolution' => 'زيادة دقة الشاشة',
            'It removes the need for user login' => 'الاستغناء عن تسجيل دخول المستخدم',
        ],
    ],
    'What is Git used for?' => [
        'prompt' => 'فيم يُستخدم Git؟',
        'options' => [
            'Tracking changes to source code over time' => 'تتبع تغييرات الشيفرة المصدرية بمرور الوقت',
            'Compressing images' => 'ضغط الصور',
            'Managing database indexes' => 'إدارة فهارس قاعدة البيانات',
            'Configuring firewalls' => 'إعداد جدران الحماية',
        ],
    ],
    'Which SQL statement is used to retrieve data from a table?' => [
        'prompt' => 'أي تعليمة SQL تُستخدم لجلب البيانات من جدول؟',
        'options' => [
            'SELECT' => 'SELECT',
            'INSERT' => 'INSERT',
            'UPDATE' => 'UPDATE',
            'DELETE' => 'DELETE',
        ],
    ],
    'Which SQL clause is used to filter the rows a query returns?' => [
        'prompt' => 'أي عبارة SQL تُستخدم لتصفية الصفوف التي يعيدها الاستعلام؟',
        'options' => [
            'WHERE' => 'WHERE',
            'ORDER BY' => 'ORDER BY',
            'GROUP BY' => 'GROUP BY',
            'LIMIT' => 'LIMIT',
        ],
    ],
    'What does a JOIN do in SQL?' => [
        'prompt' => 'ما وظيفة JOIN في SQL؟',
        'options' => [
            'Combines rows from two or more related tables' => 'دمج صفوف من جدولين مرتبطين أو أكثر',
            'Deletes rows from a table' => 'حذف صفوف من جدول',
            'Creates a new database' => 'إنشاء قاعدة بيانات جديدة',
            'Encrypts the table' => 'تشفير الجدول',
        ],
    ],
    'What is a foreign key?' => [
        'prompt' => 'ما المفتاح الخارجي؟',
        'options' => [
            'A column that references the primary key of another table' => 'عمود يشير إلى المفتاح الأساسي لجدول آخر',
            'A key used to encrypt the database' => 'مفتاح لتشفير قاعدة البيانات',
            'A unique identifier for the whole database' => 'معرّف فريد لقاعدة البيانات بأكملها',
            'A backup copy of a table' => 'نسخة احتياطية من جدول',
        ],
    ],
    'Why is an index used in a database?' => [
        'prompt' => 'لماذا تُستخدم الفهارس في قواعد البيانات؟',
        'options' => [
            'To speed up data retrieval' => 'لتسريع استرجاع البيانات',
            'To reduce the number of tables' => 'لتقليل عدد الجداول',
            'To encrypt stored data' => 'لتشفير البيانات المخزنة',
            'To back up the data automatically' => 'لنسخ البيانات احتياطياً بصورة تلقائية',
        ],
    ],
    'What is password hashing used for?' => [
        'prompt' => 'ما الغرض من تجزئة كلمات المرور؟',
        'options' => [
            'Storing passwords so the original cannot be recovered' => 'تخزين كلمات المرور بحيث لا يمكن استرجاع النص الأصلي منها',
            'Sending passwords over the network' => 'إرسال كلمات المرور عبر الشبكة',
            'Generating usernames automatically' => 'إنشاء أسماء المستخدمين تلقائياً',
            'Encrypting the whole database' => 'تشفير قاعدة البيانات بأكملها',
        ],
    ],
    'What is a session in web authentication?' => [
        'prompt' => 'ما الجلسة في مصادقة الويب؟',
        'options' => [
            'A server-side record that keeps a user logged in across requests' => 'سجل على الخادم يحافظ على تسجيل دخول المستخدم بين الطلبات',
            'A type of database index' => 'نوع من فهارس قواعد البيانات',
            'A network protocol for file transfer' => 'بروتوكول شبكة لنقل الملفات',
            'A backup of the user profile' => 'نسخة احتياطية من الملف الشخصي',
        ],
    ],
    'What is an access token used for?' => [
        'prompt' => 'ما الغرض من رمز الوصول؟',
        'options' => [
            'Proving a user identity to an API without resending credentials' => 'إثبات هوية المستخدم لواجهة برمجية دون إعادة إرسال بيانات الاعتماد',
            'Compressing API responses' => 'ضغط ردود الواجهة البرمجية',
            'Storing the database password' => 'تخزين كلمة مرور قاعدة البيانات',
            'Rendering the user interface' => 'عرض واجهة المستخدم',
        ],
    ],
    'What is a role in an access control system?' => [
        'prompt' => 'ما الدور في نظام التحكم بالوصول؟',
        'options' => [
            'A named set of permissions assigned to users' => 'مجموعة صلاحيات ذات اسم تُسند إلى المستخدمين',
            'A type of encryption key' => 'نوع من مفاتيح التشفير',
            'A database backup' => 'نسخة احتياطية من قاعدة بيانات',
            'A network address' => 'عنوان شبكة',
        ],
    ],
    'What does access control decide?' => [
        'prompt' => 'ماذا يحدد التحكم بالوصول؟',
        'options' => [
            'Which resources a user is allowed to use' => 'الموارد التي يُسمح للمستخدم باستعمالها',
            'How fast the database runs' => 'سرعة عمل قاعدة البيانات',
            'Which theme is applied to the interface' => 'السمة المطبقة على الواجهة',
            'How files are compressed' => 'كيفية ضغط الملفات',
        ],
    ],
    'What is the difference between the mean and the median?' => [
        'prompt' => 'ما الفرق بين المتوسط الحسابي والوسيط؟',
        'options' => [
            'The mean is the average, while the median is the middle value' => 'المتوسط هو مجموع القيم مقسوماً على عددها والوسيط هو القيمة الوسطى',
            'The median is the average, while the mean is the middle value' => 'الوسيط هو المتوسط الحسابي والمتوسط هو القيمة الوسطى',
            'They are always identical' => 'يتطابقان دائماً',
            'The mean only applies to text data' => 'يقتصر المتوسط على النصوص',
        ],
    ],
    'What does the SQL GROUP BY clause do?' => [
        'prompt' => 'ما وظيفة GROUP BY في SQL؟',
        'options' => [
            'It groups rows that share a value so aggregates can be computed' => 'تجميع الصفوف المتشابهة في قيمة لإجراء حسابات تجميعية',
            'It deletes duplicate tables' => 'حذف الجداول المكررة',
            'It renames a column' => 'إعادة تسمية عمود',
            'It connects to a remote server' => 'الاتصال بخادم بعيد',
        ],
    ],
    'Why is data cleaning important before analysis?' => [
        'prompt' => 'لماذا ننظف البيانات قبل التحليل؟',
        'options' => [
            'It removes errors and inconsistencies that would distort results' => 'لإزالة الأخطاء والتناقضات التي تشوه النتائج',
            'It makes the dataset smaller by deleting all rows' => 'لتقليص البيانات بحذف كل الصفوف',
            'It encrypts the data' => 'لتشفير البيانات',
            'It is only required for text data' => 'التنظيف مطلوب للنصوص فقط',
        ],
    ],
    'Why is data visualization useful?' => [
        'prompt' => 'ما فائدة تصور البيانات؟',
        'options' => [
            'It makes patterns and trends easier to understand' => 'تسهيل فهم الأنماط والاتجاهات',
            'It permanently stores raw data' => 'حفظ البيانات الخام بشكل دائم',
            'It replaces the need for data cleaning' => 'الاستغناء عن تنظيف البيانات',
            'It guarantees that the data is correct' => 'ضمان صحة البيانات',
        ],
    ],
    'What is the difference between correlation and causation?' => [
        'prompt' => 'ما الفرق بين الارتباط والسببية؟',
        'options' => [
            'Correlation shows a relationship, while causation means one thing causes another' => 'الارتباط يدل على علاقة والسببية تعني أن أحد الأمرين يسبب الآخر',
            'They mean exactly the same thing' => 'لهما المعنى نفسه تماماً',
            'Causation is only about numbers' => 'السببية تختص بالأرقام فقط',
            'Correlation proves causation' => 'الارتباط يثبت السببية',
        ],
    ],
    'Why is Python commonly used in AI and data work?' => [
        'prompt' => 'لماذا يشيع استخدام Python في الذكاء الاصطناعي والبيانات؟',
        'options' => [
            'It has a rich ecosystem of data and machine-learning libraries' => 'لتنوع مكتبات البيانات والتعلم الآلي فيها',
            'It is the only language that supports loops' => 'هي اللغة الوحيدة التي تدعم الحلقات',
            'It cannot be used for scripting' => 'لا يمكن استخدامها لكتابة السكربتات',
            'It compiles directly to machine code only' => 'تُترجم مباشرة إلى لغة الآلة فقط',
        ],
    ],
    'What is the difference between supervised and unsupervised learning?' => [
        'prompt' => 'ما الفرق بين التعلم الخاضع للإشراف وغير الخاضع له؟',
        'options' => [
            'Supervised learning uses labelled data, while unsupervised learning does not' => 'يستخدم الأول بيانات موسومة بخلاف الثاني',
            'Unsupervised learning always uses labels' => 'يستخدم التعلم غير الخاضع للإشراف وسوماً دائماً',
            'Supervised learning never uses data' => 'لا يستخدم التعلم الخاضع للإشراف بيانات أبداً',
            'They are the same technique' => 'هما تقنية واحدة',
        ],
    ],
    'What is a neural network?' => [
        'prompt' => 'ما الشبكة العصبية؟',
        'options' => [
            'A set of connected layers of nodes that learn patterns from data' => 'طبقات مترابطة من العقد تتعلم الأنماط من البيانات',
            'A database of labelled records' => 'قاعدة بيانات لسجلات موسومة',
            'A type of network cable' => 'نوع من كابلات الشبكة',
            'A programming language' => 'لغة برمجة',
        ],
    ],
    'What is overfitting?' => [
        'prompt' => 'ما فرط التكيّف؟',
        'options' => [
            'When a model performs well on training data but poorly on new data' => 'نجاح النموذج في بيانات التدريب وضعف أدائه على بيانات جديدة',
            'When a model is too simple to learn anything' => 'بساطة النموذج لدرجة تمنعه من التعلم',
            'When the dataset is empty' => 'خلو مجموعة البيانات',
            'When training is stopped too early' => 'إيقاف التدريب مبكراً جداً',
        ],
    ],
    'What is the difference between Artificial Intelligence and Machine Learning?' => [
        'prompt' => 'ما الفرق بين الذكاء الاصطناعي والتعلم الآلي؟',
        'options' => [
            'AI is the broader goal, while Machine Learning is one approach to achieve it' => 'الذكاء الاصطناعي هو الهدف الأوسع والتعلم الآلي أحد سبل تحقيقه',
            'Machine Learning is broader than AI' => 'التعلم الآلي أوسع من الذكاء الاصطناعي',
            'They are unrelated fields' => 'مجالان غير مرتبطين',
            'AI only refers to hardware' => 'الذكاء الاصطناعي يقتصر على العتاد',
        ],
    ],
    'What is an outlier in a dataset?' => [
        'prompt' => 'ما القيمة الشاذة في البيانات؟',
        'options' => [
            'A value that differs significantly from the other observations' => 'قيمة تختلف كثيراً عن بقية المشاهدات',
            'The average of all values' => 'متوسط القيم كلها',
            'The most frequent value' => 'القيمة الأكثر تكراراً',
            'The smallest possible number' => 'أصغر عدد ممكن',
        ],
    ],
    'What is feature engineering?' => [
        'prompt' => 'ما هندسة الخصائص؟',
        'options' => [
            'Creating and selecting input variables that improve a model' => 'إنشاء واختيار متغيرات إدخال تحسن النموذج',
            'Writing the user interface' => 'كتابة واجهة المستخدم',
            'Deploying the model to production' => 'نشر النموذج في بيئة الإنتاج',
            'Labelling the dataset' => 'وسم البيانات',
        ],
    ],
    'What is the difference between model training and inference?' => [
        'prompt' => 'ما الفرق بين تدريب النموذج والاستدلال به؟',
        'options' => [
            'Training learns parameters from data, while inference uses the trained model to make predictions' => 'يتعلم النموذج المعاملات أثناء التدريب ويستخدمها في الاستدلال للتنبؤ',
            'Inference learns the parameters from data' => 'يتعلم الاستدلال المعاملات من البيانات',
            'They are the same step' => 'هما الخطوة نفسها',
            'Training only applies to databases' => 'التدريب خاص بقواعد البيانات',
        ],
    ],
    'What is model deployment?' => [
        'prompt' => 'ما نشر النموذج؟',
        'options' => [
            'Making a trained model available for use in production' => 'إتاحة النموذج المدرّب للاستخدام في بيئة الإنتاج',
            'Labelling the training data' => 'وسم بيانات التدريب',
            'Choosing the number of layers' => 'اختيار عدد الطبقات',
            'Cleaning the dataset' => 'تنظيف البيانات',
        ],
    ],
    'Why should a deployed machine-learning model be monitored?' => [
        'prompt' => 'لماذا نراقب نموذج التعلم الآلي بعد نشره؟',
        'options' => [
            'To detect performance degradation and data drift over time' => 'لرصد تراجع الأداء وتغير توزيع البيانات بمرور الوقت',
            'To make it train faster' => 'لتسريع تدريبه',
            'To reduce the dataset size' => 'لتقليص البيانات',
            'To change the programming language' => 'لتغيير لغة البرمجة',
        ],
    ],
    'What is Natural Language Processing?' => [
        'prompt' => 'ما معالجة اللغات الطبيعية؟',
        'options' => [
            'A field of AI that enables computers to understand human language' => 'مجال من الذكاء الاصطناعي يمكّن الحاسوب من فهم لغة البشر',
            'A database engine' => 'محرك قواعد بيانات',
            'A network protocol' => 'بروتوكول شبكة',
            'A frontend framework' => 'إطار عمل للواجهات الأمامية',
        ],
    ],
    'What is tokenization in Natural Language Processing?' => [
        'prompt' => 'ما التجزئة في معالجة اللغات الطبيعية؟',
        'options' => [
            'Splitting text into smaller units such as words or subwords' => 'تقسيم النص إلى وحدات كالكلمات أو أجزائها',
            'Encrypting text for security' => 'تشفير النص لحمايته',
            'Compressing images' => 'ضغط الصور',
            'Sorting a database' => 'فرز قاعدة بيانات',
        ],
    ],
    'What is a word embedding?' => [
        'prompt' => 'ما التمثيل المتجهي للكلمة؟',
        'options' => [
            'A dense numeric vector that represents the meaning of a word' => 'متجه عددي كثيف يمثل معنى الكلمة',
            'A type of database index' => 'نوع من فهارس قواعد البيانات',
            'A network address' => 'عنوان شبكة',
            'A CSS rule' => 'قاعدة CSS',
        ],
    ],
    'What does TF-IDF measure?' => [
        'prompt' => 'ماذا يقيس TF-IDF؟',
        'options' => [
            'How important a word is to a document relative to a collection of documents' => 'أهمية الكلمة في مستند نسبةً إلى مجموعة مستندات',
            'The speed of a network' => 'سرعة الشبكة',
            'The size of a database' => 'حجم قاعدة البيانات',
            'The colour of a web page' => 'لون صفحة الويب',
        ],
    ],
    'What is sentiment analysis an example of?' => [
        'prompt' => 'على ماذا يُعد تحليل المشاعر مثالاً؟',
        'options' => [
            'Text classification' => 'تصنيف النصوص',
            'Image segmentation' => 'تجزئة الصور',
            'Database indexing' => 'فهرسة قواعد البيانات',
            'Network routing' => 'توجيه الشبكات',
        ],
    ],
    'What is the difference between RAM and storage?' => [
        'prompt' => 'ما الفرق بين ذاكرة RAM والتخزين؟',
        'options' => [
            'RAM is volatile working memory, while storage keeps data persistently' => 'ذاكرة RAM مؤقتة للعمل والتخزين يحتفظ بالبيانات بصورة دائمة',
            'Storage is volatile, while RAM is persistent' => 'التخزين مؤقت وذاكرة RAM دائمة',
            'They are the same component' => 'هما المكوّن نفسه',
            'RAM is used only for networking' => 'تُستخدم RAM للشبكات فقط',
        ],
    ],
    'What is the main purpose of an operating system?' => [
        'prompt' => 'ما الغرض الأساسي من نظام التشغيل؟',
        'options' => [
            'To manage hardware and provide services for applications' => 'إدارة العتاد وتوفير خدمات للتطبيقات',
            'To browse the internet' => 'تصفح الإنترنت',
            'To design web pages' => 'تصميم صفحات الويب',
            'To store backups only' => 'حفظ النسخ الاحتياطية فقط',
        ],
    ],
    'What is a server?' => [
        'prompt' => 'ما الخادم؟',
        'options' => [
            'A computer that provides services or resources to other computers' => 'حاسوب يقدم خدمات أو موارد لحواسيب أخرى',
            'A type of printer' => 'نوع من الطابعات',
            'A mobile application' => 'تطبيق هاتف',
            'A database row' => 'صف في قاعدة بيانات',
        ],
    ],
    'What is the difference between a normal user and an administrator?' => [
        'prompt' => 'ما الفرق بين المستخدم العادي ومسؤول النظام؟',
        'options' => [
            'An administrator has elevated privileges to manage the system' => 'للمسؤول صلاحيات أعلى لإدارة النظام',
            'A normal user can change any system setting' => 'يستطيع المستخدم العادي تغيير أي إعداد للنظام',
            'They have identical permissions' => 'لهما الصلاحيات نفسها',
            'Administrators cannot log in' => 'لا يستطيع المسؤولون تسجيل الدخول',
        ],
    ],
    'Why are backups important?' => [
        'prompt' => 'ما أهمية النسخ الاحتياطية؟',
        'options' => [
            'They allow data to be restored after loss or failure' => 'إتاحة استعادة البيانات بعد فقدانها أو تعطل النظام',
            'They make the system run faster' => 'تسريع النظام',
            'They replace antivirus software' => 'الاستغناء عن مضاد الفيروسات',
            'They are only needed once' => 'نحتاج إليها مرة واحدة فقط',
        ],
    ],
    'What is system monitoring?' => [
        'prompt' => 'ما مراقبة النظام؟',
        'options' => [
            'Continuously observing system health and performance' => 'المتابعة المستمرة لسلامة النظام وأدائه',
            'Deleting old files automatically' => 'حذف الملفات القديمة تلقائياً',
            'Designing the user interface' => 'تصميم واجهة المستخدم',
            'Writing database queries' => 'كتابة استعلامات قواعد البيانات',
        ],
    ],
    'What should you check first when a computer cannot access the internet?' => [
        'prompt' => 'ما أول ما تفحصه عند تعذر اتصال الحاسوب بالإنترنت؟',
        'options' => [
            'The physical connection and network settings' => 'التوصيلات وإعدادات الشبكة',
            'The colour scheme of the desktop' => 'ألوان سطح المكتب',
            'The size of the hard drive' => 'حجم القرص الصلب',
            'The installed fonts' => 'الخطوط المثبتة',
        ],
    ],
    'What is DHCP used for?' => [
        'prompt' => 'ما وظيفة DHCP؟',
        'options' => [
            'To automatically assign IP addresses to devices on a network' => 'تخصيص عناوين IP تلقائياً لأجهزة الشبكة',
            'To encrypt web traffic' => 'تشفير حركة الويب',
            'To resolve domain names' => 'تحليل أسماء النطاقات',
            'To block malicious traffic' => 'حظر حركة البيانات الضارة',
        ],
    ],
    'What is DNS used for?' => [
        'prompt' => 'ما وظيفة DNS؟',
        'options' => [
            'To translate domain names into IP addresses' => 'تحويل أسماء النطاقات إلى عناوين IP',
            'To assign IP addresses automatically' => 'تخصيص عناوين IP تلقائياً',
            'To encrypt files' => 'تشفير الملفات',
            'To compress images' => 'ضغط الصور',
        ],
    ],
    'What is the difference between TCP and UDP?' => [
        'prompt' => 'ما الفرق بين TCP وUDP؟',
        'options' => [
            'TCP is connection-oriented and reliable, while UDP is connectionless' => 'يعتمد TCP على الاتصال ويوفر الموثوقية بينما لا يتطلب UDP إنشاء اتصال',
            'UDP guarantees delivery, while TCP does not' => 'يضمن UDP التسليم بخلاف TCP',
            'They are the same protocol' => 'هما البروتوكول نفسه',
            'TCP only works over Wi-Fi' => 'يعمل TCP عبر Wi-Fi فقط',
        ],
    ],
    'What is an IP address?' => [
        'prompt' => 'ما عنوان IP؟',
        'options' => [
            'A unique numeric identifier for a device on a network' => 'معرّف رقمي فريد لجهاز على شبكة',
            'A type of network cable' => 'نوع من كابلات الشبكة',
            'A web page address' => 'عنوان صفحة ويب',
            'A password for a router' => 'كلمة مرور الموجّه',
        ],
    ],
    'What is the difference between a switch and a router?' => [
        'prompt' => 'ما الفرق بين المبدّل والموجّه؟',
        'options' => [
            'A switch connects devices within a network, while a router connects different networks' => 'يربط المبدّل أجهزة الشبكة الواحدة ويربط الموجّه شبكات مختلفة',
            'A router connects devices within a network only' => 'يربط الموجّه الأجهزة داخل شبكة واحدة فقط',
            'They perform identical functions' => 'لهما الوظيفة نفسها',
            'A switch assigns IP addresses' => 'يخصص المبدّل عناوين IP',
        ],
    ],
    'What is the purpose of a firewall?' => [
        'prompt' => 'ما وظيفة جدار الحماية؟',
        'options' => [
            'To control and filter network traffic based on rules' => 'ضبط حركة الشبكة وتصفيتها وفق قواعد',
            'To assign IP addresses' => 'تخصيص عناوين IP',
            'To store backups' => 'حفظ النسخ الاحتياطية',
            'To resolve domain names' => 'تحليل أسماء النطاقات',
        ],
    ],
    'Which command is commonly used to test connectivity to another host?' => [
        'prompt' => 'أي أمر يشيع استخدامه لاختبار الاتصال بمضيف آخر؟',
        'options' => [
            'ping' => 'ping',
            'format' => 'format',
            'mkdir' => 'mkdir',
            'chmod' => 'chmod',
        ],
    ],
    'What is the difference between functional and non-functional requirements?' => [
        'prompt' => 'ما الفرق بين المتطلبات الوظيفية وغير الوظيفية؟',
        'options' => [
            'Functional requirements describe what the system does, non-functional describe how well it does it' => 'تصف الوظيفية ما يفعله النظام وغير الوظيفية مدى جودة أدائه',
            'Non-functional requirements describe what the system does' => 'تصف غير الوظيفية ما يفعله النظام',
            'They are the same' => 'لا فرق بينهما',
            'Functional requirements are always optional' => 'الوظيفية اختيارية دائماً',
        ],
    ],
    'Who is a stakeholder in a project?' => [
        'prompt' => 'من يُعد من أصحاب المصلحة في مشروع؟',
        'options' => [
            'Anyone affected by or interested in the project outcome' => 'كل من يتأثر بنتيجته أو يهتم بها',
            'Only the software developers' => 'مطورو البرمجيات فقط',
            'Only the end users' => 'المستخدمون النهائيون فقط',
            'Only the project manager' => 'مدير المشروع فقط',
        ],
    ],
    'What is a business requirement?' => [
        'prompt' => 'ما متطلب الأعمال؟',
        'options' => [
            'A high-level statement of what the business needs to achieve' => 'وصف عام لما تحتاج المؤسسة إلى تحقيقه',
            'A line of source code' => 'سطر من الشيفرة المصدرية',
            'A network configuration' => 'إعداد للشبكة',
            'A database index' => 'فهرس قاعدة بيانات',
        ],
    ],
    'What is a use case?' => [
        'prompt' => 'ما حالة الاستخدام؟',
        'options' => [
            'A description of how a user interacts with a system to achieve a goal' => 'وصف لتفاعل المستخدم مع النظام لتحقيق هدف',
            'A type of database' => 'نوع من قواعد البيانات',
            'A programming language' => 'لغة برمجة',
            'A server configuration' => 'إعداد للخادم',
        ],
    ],
    'What is the goal of process analysis?' => [
        'prompt' => 'ما هدف تحليل العمليات؟',
        'options' => [
            'To understand and improve how business processes work' => 'فهم عمليات الأعمال وتحسينها',
            'To design the database schema' => 'تصميم مخطط قاعدة البيانات',
            'To write the user interface' => 'كتابة واجهة المستخدم',
            'To configure the network' => 'إعداد الشبكة',
        ],
    ],
    'What is system analysis?' => [
        'prompt' => 'ما تحليل النظم؟',
        'options' => [
            'Studying a system to understand and improve its behaviour' => 'دراسة نظام لفهم سلوكه وتحسينه',
            'Writing marketing content' => 'كتابة محتوى تسويقي',
            'Designing a logo' => 'تصميم شعار',
            'Installing hardware drivers' => 'تثبيت برامج تشغيل الأجهزة',
        ],
    ],
    'What is the difference between a business requirement and a system requirement?' => [
        'prompt' => 'ما الفرق بين متطلب الأعمال ومتطلب النظام؟',
        'options' => [
            'Business requirements describe needs, while system requirements describe how the system will meet them' => 'تصف متطلبات الأعمال الاحتياجات وتصف متطلبات النظام كيفية تلبيتها',
            'System requirements are written by users only' => 'يكتب المستخدمون وحدهم متطلبات النظام',
            'They are identical' => 'لا فرق بينهما',
            'Business requirements are always technical' => 'متطلبات الأعمال تقنية دائماً',
        ],
    ],
    'What is UML used for?' => [
        'prompt' => 'فيم تستخدم UML؟',
        'options' => [
            'Modelling and documenting software system designs' => 'نمذجة تصاميم الأنظمة البرمجية وتوثيقها',
            'Storing application data' => 'تخزين بيانات التطبيق',
            'Sending network packets' => 'إرسال حزم الشبكة',
            'Styling web pages' => 'تنسيق صفحات الويب',
        ],
    ],
    'What does a data flow diagram represent?' => [
        'prompt' => 'ماذا يمثل مخطط تدفق البيانات؟',
        'options' => [
            'How data moves through a system and its processes' => 'حركة البيانات عبر النظام وعملياته',
            'The visual design of a website' => 'التصميم المرئي لموقع',
            'The physical layout of servers' => 'التوزيع الفعلي للخوادم',
            'The project budget' => 'ميزانية المشروع',
        ],
    ],
    'Why is system documentation important?' => [
        'prompt' => 'ما أهمية توثيق النظام؟',
        'options' => [
            'It helps teams understand, maintain and support the system' => 'يساعد الفرق على فهمه وصيانته ودعمه',
            'It makes the system run faster' => 'يسرّع النظام',
            'It replaces testing' => 'يغني عن الاختبار',
            'It is only needed for marketing' => 'يُستخدم للتسويق فقط',
        ],
    ],
    'What is phishing?' => [
        'prompt' => 'ما التصيد الاحتيالي؟',
        'options' => [
            'A fraudulent attempt to obtain sensitive information by impersonation' => 'محاولة احتيالية للحصول على معلومات حساسة بانتحال الهوية',
            'A method of encrypting files' => 'طريقة لتشفير الملفات',
            'A type of firewall' => 'نوع من جدران الحماية',
            'A database backup' => 'نسخة احتياطية لقاعدة بيانات',
        ],
        'alternative' => [
            'A fraudulent attempt to trick people into revealing sensitive information' => 'محاولة احتيالية لخداع الأشخاص ودفعهم لكشف معلومات حساسة',
            'A method of encrypting files' => 'طريقة لتشفير الملفات',
            'A type of database backup' => 'نوع من النسخ الاحتياطي لقاعدة البيانات',
            'A network routing protocol' => 'بروتوكول توجيه شبكي',
        ],
    ],
    'What is the difference between a threat and a vulnerability?' => [
        'prompt' => 'ما الفرق بين التهديد والثغرة؟',
        'options' => [
            'A threat is a potential cause of harm, while a vulnerability is a weakness that can be exploited' => 'التهديد سبب محتمل للضرر والثغرة ضعف قابل للاستغلال',
            'A vulnerability is a potential attacker' => 'الثغرة مهاجم محتمل',
            'They are the same thing' => 'لا فرق بينهما',
            'A threat only exists in hardware' => 'التهديدات موجودة في العتاد فقط',
        ],
    ],
    'What is authentication?' => [
        'prompt' => 'ما المصادقة؟',
        'options' => [
            'Verifying the identity of a user or system' => 'التحقق من هوية مستخدم أو نظام',
            'Deciding what a user is allowed to do' => 'تحديد ما يسمح به للمستخدم',
            'Encrypting network traffic' => 'تشفير حركة الشبكة',
            'Backing up data' => 'نسخ البيانات احتياطياً',
        ],
    ],
    'What is encryption used for?' => [
        'prompt' => 'فيم يُستخدم التشفير؟',
        'options' => [
            'Protecting data by converting it into an unreadable form' => 'حماية البيانات بتحويلها إلى صيغة غير مقروءة',
            'Assigning IP addresses' => 'تخصيص عناوين IP',
            'Compressing images' => 'ضغط الصور',
            'Sorting records' => 'فرز السجلات',
        ],
    ],
    'What is SIEM?' => [
        'prompt' => 'ما نظام SIEM؟',
        'options' => [
            'A system that collects and analyses security events in real time' => 'نظام يجمع الأحداث الأمنية ويحللها لحظياً',
            'A programming language' => 'لغة برمجة',
            'A type of network cable' => 'نوع من كابلات الشبكة',
            'A database engine' => 'محرك قواعد بيانات',
        ],
    ],
    'Why is log analysis important in security?' => [
        'prompt' => 'ما أهمية تحليل السجلات في الأمن؟',
        'options' => [
            'It helps detect suspicious activity and investigate incidents' => 'يساعد على كشف النشاط المشبوه والتحقيق في الحوادث',
            'It speeds up the network' => 'يسرّع الشبكة',
            'It replaces firewalls' => 'يغني عن جدران الحماية',
            'It designs the user interface' => 'يصمم واجهة المستخدم',
        ],
    ],
    'What is a security incident?' => [
        'prompt' => 'ما الحادث الأمني؟',
        'options' => [
            'An event that threatens the confidentiality, integrity or availability of systems' => 'حدث يهدد سرية الأنظمة أو سلامتها أو توافرها',
            'A routine software update' => 'تحديث برمجي روتيني',
            'A scheduled backup' => 'نسخ احتياطي مجدول',
            'A design meeting' => 'اجتماع تصميم',
        ],
    ],
    'What is incident response?' => [
        'prompt' => 'ما الاستجابة للحوادث؟',
        'options' => [
            'The process of detecting, containing and recovering from a security incident' => 'كشف الحادث الأمني واحتواؤه والتعافي منه',
            'Installing new hardware' => 'تركيب عتاد جديد',
            'Writing marketing copy' => 'كتابة نصوص تسويقية',
            'Designing a database schema' => 'تصميم مخطط قاعدة بيانات',
        ],
    ],
    'What is the difference between an event and an incident?' => [
        'prompt' => 'ما الفرق بين الحدث والحادث؟',
        'options' => [
            'An event is any observable occurrence, while an incident is an event with a negative impact' => 'الحدث أي واقعة قابلة للرصد والحادث حدث ذو أثر سلبي',
            'An incident is any log line' => 'الحادث أي سطر في السجل',
            'They are identical' => 'لا فرق بينهما',
            'An event always causes harm' => 'الحدث يسبب ضرراً دائماً',
        ],
    ],
    'What is vulnerability assessment?' => [
        'prompt' => 'ما تقييم الثغرات؟',
        'options' => [
            'The process of identifying and prioritising weaknesses in a system' => 'تحديد نقاط ضعف النظام وترتيبها حسب الأولوية',
            'The process of writing secure code only' => 'كتابة شيفرة آمنة فقط',
            'A type of backup' => 'نوع من النسخ الاحتياطي',
            'A network cable standard' => 'معيار لكابلات الشبكة',
        ],
    ],
    'What is penetration testing?' => [
        'prompt' => 'ما اختبار الاختراق؟',
        'options' => [
            'Authorised simulated attacks to find exploitable weaknesses' => 'محاكاة هجمات بتصريح لاكتشاف نقاط ضعف قابلة للاستغلال',
            'A method of encrypting data' => 'وسيلة لتشفير البيانات',
            'A database migration' => 'ترحيل قاعدة بيانات',
            'A user interface design technique' => 'تقنية لتصميم واجهة المستخدم',
        ],
    ],
    'Which of these is a common web security risk?' => [
        'prompt' => 'أي مما يلي خطر شائع على أمن الويب؟',
        'options' => [
            'Cross-site scripting (XSS)' => 'البرمجة النصية عبر المواقع (XSS)',
            'Responsive design' => 'التصميم المتجاوب',
            'Database indexing' => 'فهرسة قاعدة البيانات',
            'Image compression' => 'ضغط الصور',
        ],
    ],
    'What is SQL injection?' => [
        'prompt' => 'ما حقن SQL؟',
        'options' => [
            'Injecting malicious SQL through unsanitised user input' => 'إدخال تعليمات SQL ضارة عبر مدخلات مستخدم غير منقّاة',
            'A database backup method' => 'طريقة لنسخ قاعدة البيانات احتياطياً',
            'A type of encryption' => 'نوع من التشفير',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'What is threat modeling?' => [
        'prompt' => 'ما نمذجة التهديدات؟',
        'options' => [
            'Systematically identifying potential threats and mitigations' => 'تحديد التهديدات المحتملة وسبل الحد منها بطريقة منهجية',
            'Designing the database schema' => 'تصميم مخطط قاعدة البيانات',
            'Writing the user interface' => 'كتابة واجهة المستخدم',
            'Assigning IP addresses' => 'تخصيص عناوين IP',
        ],
    ],
    'What is an embedded system?' => [
        'prompt' => 'ما النظام المدمج؟',
        'options' => [
            'A computer system dedicated to a specific function within a larger device' => 'نظام حاسوبي مخصص لوظيفة محددة داخل جهاز أكبر',
            'A web application' => 'تطبيق ويب',
            'A database server' => 'خادم قواعد بيانات',
            'A mobile app store' => 'متجر تطبيقات هاتف',
        ],
    ],
    'What is a microcontroller?' => [
        'prompt' => 'ما المتحكم الدقيق؟',
        'options' => [
            'A compact integrated circuit with a processor, memory and input/output for embedded control' => 'دارة متكاملة صغيرة تضم معالجاً وذاكرة ومداخل ومخارج للتحكم المدمج',
            'A type of network switch' => 'نوع من مبدّلات الشبكة',
            'A database engine' => 'محرك قواعد بيانات',
            'A programming language' => 'لغة برمجة',
        ],
    ],
    'What is GPIO?' => [
        'prompt' => 'ما GPIO؟',
        'options' => [
            'General-purpose input/output pins that can be controlled by software' => 'أطراف إدخال وإخراج عامة يمكن التحكم بها برمجياً',
            'A network protocol' => 'بروتوكول شبكة',
            'A database query' => 'استعلام قاعدة بيانات',
            'A CSS property' => 'خاصية CSS',
        ],
    ],
    'Why is C/C++ commonly used in embedded systems?' => [
        'prompt' => 'لماذا يشيع استخدام C/C++ في الأنظمة المدمجة؟',
        'options' => [
            'It offers low-level control and predictable performance' => 'للتحكم منخفض المستوى والأداء القابل للتوقع',
            'It is the only language with loops' => 'لأنها وحدها تدعم الحلقات',
            'It cannot access hardware' => 'لأنها لا تصل إلى العتاد',
            'It runs only in browsers' => 'لأنها تعمل في المتصفحات فقط',
        ],
    ],
    'What is the difference between RAM and Flash memory?' => [
        'prompt' => 'ما الفرق بين RAM وذاكرة فلاش؟',
        'options' => [
            'RAM is volatile, while Flash retains data without power' => 'تفقد RAM بياناتها بانقطاع الطاقة وتحتفظ فلاش بها',
            'Flash is volatile, while RAM is persistent' => 'فلاش مؤقتة وRAM دائمة',
            'They are identical' => 'لا فرق بينهما',
            'RAM is used only for storage' => 'تُستخدم RAM للتخزين فقط',
        ],
    ],
    'What is the Internet of Things (IoT)?' => [
        'prompt' => 'ما إنترنت الأشياء (IoT)؟',
        'options' => [
            'A network of physical devices that collect and exchange data' => 'شبكة أجهزة مادية تجمع البيانات وتتبادلها',
            'A type of database' => 'نوع من قواعد البيانات',
            'A frontend framework' => 'إطار عمل للواجهات الأمامية',
            'A web browser' => 'متصفح ويب',
        ],
    ],
    'What is the difference between a sensor and an actuator?' => [
        'prompt' => 'ما الفرق بين المستشعر والمشغّل؟',
        'options' => [
            'A sensor measures a physical quantity, while an actuator performs an action' => 'يقيس المستشعر كمية فيزيائية وينفذ المشغّل فعلاً',
            'An actuator measures, while a sensor acts' => 'يقيس المشغّل وينفذ المستشعر',
            'They are the same device' => 'هما الجهاز نفسه',
            'Sensors only work offline' => 'تعمل المستشعرات دون اتصال فقط',
        ],
    ],
    'What is MQTT?' => [
        'prompt' => 'ما MQTT؟',
        'options' => [
            'A lightweight messaging protocol for IoT devices' => 'بروتوكول مراسلة خفيف لأجهزة إنترنت الأشياء',
            'A database engine' => 'محرك قواعد بيانات',
            'A type of sensor' => 'نوع من المستشعرات',
            'A CSS framework' => 'إطار عمل CSS',
        ],
    ],
    'How can an IoT device communicate with a server?' => [
        'prompt' => 'كيف يتواصل جهاز إنترنت الأشياء مع خادم؟',
        'options' => [
            'By sending data over a network protocol such as MQTT or HTTP' => 'بإرسال البيانات عبر بروتوكول مثل MQTT أو HTTP',
            'Only by physical cables' => 'بالكابلات المادية فقط',
            'Only through email' => 'بالبريد الإلكتروني فقط',
            'It cannot communicate' => 'لا يمكنه التواصل',
        ],
    ],
    'Why is authentication important in IoT?' => [
        'prompt' => 'ما أهمية المصادقة في إنترنت الأشياء؟',
        'options' => [
            'It ensures that only trusted devices and users can access the system' => 'تحصر الوصول إلى النظام بالأجهزة والمستخدمين الموثوقين',
            'It makes devices run faster' => 'تسرّع الأجهزة',
            'It reduces the device size' => 'تقلل حجم الجهاز',
            'It replaces encryption entirely' => 'تغني عن التشفير تماماً',
        ],
    ],
    'What is PHP mainly used for?' => [
        'prompt' => 'ما الاستخدام الرئيسي للغة PHP؟',
        'options' => [
            'Building server-side web applications' => 'بناء تطبيقات ويب تعمل على الخادم',
            'Styling web pages' => 'تنسيق صفحات الويب',
            'Editing images' => 'تحرير الصور',
            'Managing network routers' => 'إدارة موجّهات الشبكات',
        ],
    ],
    'What is C# primarily used for?' => [
        'prompt' => 'ما الاستخدام الأساسي للغة C#؟',
        'options' => [
            'Building applications on the .NET platform and in Unity' => 'بناء تطبيقات على منصة ‎.NET وفي Unity',
            'Writing database queries only' => 'كتابة استعلامات قواعد البيانات فقط',
            'Styling web pages' => 'تنسيق صفحات الويب',
            'Configuring networks' => 'إعداد الشبكات',
        ],
    ],
    'What is a data structure?' => [
        'prompt' => 'ما هيكل البيانات؟',
        'options' => [
            'A way of organising data so it can be used efficiently' => 'طريقة لتنظيم البيانات تتيح استخدامها بكفاءة',
            'A type of database server' => 'نوع من خوادم قواعد البيانات',
            'A network cable' => 'كابل شبكة',
            'A pattern for user interfaces' => 'نمط لواجهات المستخدم',
        ],
    ],
    'What is an algorithm?' => [
        'prompt' => 'ما الخوارزمية؟',
        'options' => [
            'A step-by-step procedure for solving a problem' => 'إجراء متسلسل الخطوات لحل مشكلة',
            'A programming language' => 'لغة برمجة',
            'A type of database' => 'نوع من قواعد البيانات',
            'A hardware component' => 'مكوّن مادي',
        ],
    ],
    'What is a class in object-oriented programming?' => [
        'prompt' => 'ما الصنف في البرمجة كائنية التوجه؟',
        'options' => [
            'A blueprint for creating objects' => 'قالب لإنشاء الكائنات',
            'A running instance of a program' => 'نسخة قيد التشغيل من برنامج',
            'A database table' => 'جدول في قاعدة بيانات',
            'A network address' => 'عنوان شبكة',
        ],
    ],
    'What is software design mainly concerned with?' => [
        'prompt' => 'بماذا يهتم تصميم البرمجيات أساساً؟',
        'options' => [
            'Structuring a system so it is maintainable and meets its requirements' => 'هيكلة النظام بما يسهّل صيانته ويلبي متطلباته',
            'Choosing the colour scheme of an app' => 'اختيار ألوان تطبيق',
            'Installing an operating system' => 'تثبيت نظام تشغيل',
            'Configuring a router' => 'إعداد موجّه',
        ],
    ],
    'What is debugging?' => [
        'prompt' => 'ما تصحيح الأخطاء؟',
        'options' => [
            'Finding and fixing defects in a program' => 'اكتشاف عيوب البرنامج وإصلاحها',
            'Deleting unused files' => 'حذف الملفات غير المستخدمة',
            'Writing documentation' => 'كتابة التوثيق',
            'Deploying to production' => 'النشر في الإنتاج',
        ],
    ],
    'What is Laravel?' => [
        'prompt' => 'ما Laravel؟',
        'options' => [
            'A PHP web application framework' => 'إطار عمل لتطبيقات الويب بلغة PHP',
            'A JavaScript runtime' => 'بيئة تشغيل JavaScript',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A CSS framework' => 'إطار عمل CSS',
        ],
    ],
    'What is WordPress?' => [
        'prompt' => 'ما WordPress؟',
        'options' => [
            'A content management system for building websites' => 'نظام إدارة محتوى لبناء المواقع',
            'A programming language' => 'لغة برمجة',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'What is a web application?' => [
        'prompt' => 'ما تطبيق الويب؟',
        'options' => [
            'Software that runs in a browser and communicates with a server' => 'برنامج يعمل في متصفح ويتواصل مع خادم',
            'A desktop-only program' => 'برنامج لسطح المكتب فقط',
            'A database engine' => 'محرك قواعد بيانات',
            'A network cable' => 'كابل شبكة',
        ],
    ],
    'Which language is the primary choice for modern iOS development?' => [
        'prompt' => 'ما اللغة الأساسية لتطوير تطبيقات iOS الحديثة؟',
        'options' => [
            'Swift' => 'Swift',
            'Java' => 'Java',
            'PHP' => 'PHP',
            'Go' => 'Go',
        ],
    ],
    'What is Swift?' => [
        'prompt' => 'ما Swift؟',
        'options' => [
            'A programming language for Apple platforms' => 'لغة برمجة لمنصات Apple',
            'A database engine' => 'محرك قواعد بيانات',
            'A web server' => 'خادم ويب',
            'A design tool' => 'أداة تصميم',
        ],
    ],
    'What is Kotlin commonly used for?' => [
        'prompt' => 'فيم تستخدم Kotlin عادةً؟',
        'options' => [
            'Android application development' => 'تطوير تطبيقات Android',
            'Styling web pages' => 'تنسيق صفحات الويب',
            'Managing servers' => 'إدارة الخوادم',
            'Querying data warehouses' => 'الاستعلام عن مستودعات البيانات',
        ],
    ],
    'What is Flutter?' => [
        'prompt' => 'ما Flutter؟',
        'options' => [
            'A framework for building cross-platform mobile apps' => 'إطار لبناء تطبيقات هاتف متعددة المنصات',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A CSS preprocessor' => 'معالج مسبق للغة CSS',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'Which language does Flutter use?' => [
        'prompt' => 'ما اللغة التي يستخدمها Flutter؟',
        'options' => [
            'Dart' => 'Dart',
            'Python' => 'Python',
            'Ruby' => 'Ruby',
            'Perl' => 'Perl',
        ],
    ],
    'What is React Native used for?' => [
        'prompt' => 'فيم يستخدم React Native؟',
        'options' => [
            'Building mobile apps with JavaScript and React' => 'بناء تطبيقات هاتف باستخدام JavaScript وReact',
            'Building relational databases' => 'بناء قواعد بيانات علائقية',
            'Configuring networks' => 'إعداد الشبكات',
            'Designing logos' => 'تصميم الشعارات',
        ],
    ],
    'What does cross-platform development mean?' => [
        'prompt' => 'ما التطوير متعدد المنصات؟',
        'options' => [
            'Building one app that runs on multiple platforms' => 'بناء تطبيق واحد يعمل على منصات متعددة',
            'Building an app for a single device only' => 'بناء تطبيق لجهاز واحد فقط',
            'Porting a database' => 'نقل قاعدة بيانات لمنصة أخرى',
            'Designing hardware' => 'تصميم العتاد',
        ],
    ],
    'What is a data warehouse?' => [
        'prompt' => 'ما مستودع البيانات؟',
        'options' => [
            'A central store optimised for analytics and reporting' => 'مخزن مركزي مهيأ للتحليلات والتقارير',
            'A tool for editing images' => 'أداة لتحرير الصور',
            'A network device' => 'جهاز شبكة',
            'A programming language' => 'لغة برمجة',
        ],
    ],
    'What does ETL stand for?' => [
        'prompt' => 'إلى ماذا يرمز ETL؟',
        'options' => [
            'Extract, Transform, Load' => 'Extract, Transform, Load',
            'Evaluate, Test, Launch' => 'Evaluate, Test, Launch',
            'Encode, Transfer, Log' => 'Encode, Transfer, Log',
            'Edit, Trace, Link' => 'Edit, Trace, Link',
        ],
    ],
    'What is Apache Spark used for?' => [
        'prompt' => 'فيم يستخدم Apache Spark؟',
        'options' => [
            'Large-scale distributed data processing' => 'معالجة موزعة للبيانات على نطاق واسع',
            'Styling web pages' => 'تنسيق صفحات الويب',
            'Managing user accounts' => 'إدارة حسابات المستخدمين',
            'Designing user interfaces' => 'تصميم واجهات المستخدم',
        ],
    ],
    'What characterises big data?' => [
        'prompt' => 'ما الذي يميز البيانات الضخمة؟',
        'options' => [
            'Volume, velocity and variety beyond traditional tools' => 'حجم وسرعة وتنوع تتجاوز قدرات الأدوات التقليدية',
            'Small, well-structured spreadsheets' => 'جداول بيانات صغيرة ومنظمة',
            'A single database row' => 'صف واحد في قاعدة بيانات',
            'A design pattern' => 'نمط تصميم',
        ],
    ],
    'What is data modeling?' => [
        'prompt' => 'ما نمذجة البيانات؟',
        'options' => [
            'Defining the structure and relationships of data' => 'تحديد بنية البيانات والعلاقات بينها',
            'Rendering 3D graphics' => 'عرض رسوم ثلاثية الأبعاد',
            'Configuring a firewall' => 'إعداد جدار حماية',
            'Writing marketing copy' => 'كتابة نصوص تسويقية',
        ],
    ],
    'What is a data pipeline?' => [
        'prompt' => 'ما مسار معالجة البيانات؟',
        'options' => [
            'A series of steps that move and transform data' => 'سلسلة خطوات لنقل البيانات وتحويلها',
            'A network cable' => 'كابل شبكة',
            'A user interface component' => 'مكوّن واجهة مستخدم',
            'A database index' => 'فهرس قاعدة بيانات',
        ],
    ],
    'What is Power BI?' => [
        'prompt' => 'ما Power BI؟',
        'options' => [
            'A business analytics and reporting tool' => 'أداة لتحليلات الأعمال وإعداد التقارير',
            'A programming language' => 'لغة برمجة',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A web server' => 'خادم ويب',
        ],
    ],
    'What is Tableau used for?' => [
        'prompt' => 'فيم يُستخدم Tableau؟',
        'options' => [
            'Data visualisation and business intelligence' => 'تصور البيانات وذكاء الأعمال',
            'Writing backend APIs' => 'كتابة واجهات برمجية للخادم',
            'Managing servers' => 'إدارة الخوادم',
            'Designing mobile apps' => 'تصميم تطبيقات الهاتف',
        ],
    ],
    'What is business intelligence?' => [
        'prompt' => 'ما ذكاء الأعمال؟',
        'options' => [
            'Using data to support business decision-making' => 'استخدام البيانات لدعم قرارات الأعمال',
            'A hardware component' => 'مكوّن مادي',
            'A network protocol' => 'بروتوكول شبكة',
            'A design pattern' => 'نمط تصميم',
        ],
    ],
    'What is a KPI?' => [
        'prompt' => 'ما مؤشر الأداء الرئيسي KPI؟',
        'options' => [
            'A measurable value that shows how well an objective is met' => 'قيمة قابلة للقياس توضح مدى تحقيق هدف',
            'A programming language' => 'لغة برمجة',
            'A database engine' => 'محرك قواعد بيانات',
            'A network device' => 'جهاز شبكة',
        ],
    ],
    'What is deep learning?' => [
        'prompt' => 'ما التعلم العميق؟',
        'options' => [
            'Machine learning using multi-layered neural networks' => 'تعلم آلي بشبكات عصبية متعددة الطبقات',
            'A method of database indexing' => 'طريقة لفهرسة قواعد البيانات',
            'A network routing technique' => 'تقنية لتوجيه الشبكات',
            'A UI design approach' => 'منهج لتصميم واجهات المستخدم',
        ],
    ],
    'What is TensorFlow?' => [
        'prompt' => 'ما TensorFlow؟',
        'options' => [
            'An open-source machine-learning framework' => 'إطار تعلم آلي مفتوح المصدر',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A web server' => 'خادم ويب',
            'A CSS library' => 'مكتبة CSS',
        ],
    ],
    'What is PyTorch?' => [
        'prompt' => 'ما PyTorch؟',
        'options' => [
            'A machine-learning framework popular in research' => 'إطار تعلم آلي شائع في الأبحاث',
            'A network protocol' => 'بروتوكول شبكة',
            'A database engine' => 'محرك قواعد بيانات',
            'A design tool' => 'أداة تصميم',
        ],
    ],
    'What is MLOps?' => [
        'prompt' => 'ما MLOps؟',
        'options' => [
            'Practices for deploying and operating machine-learning models reliably' => 'ممارسات لنشر نماذج التعلم الآلي وتشغيلها بموثوقية',
            'A database backup strategy' => 'استراتيجية لنسخ قواعد البيانات احتياطياً',
            'A UI design system' => 'نظام لتصميم واجهات المستخدم',
            'A network topology' => 'طوبولوجيا شبكة',
        ],
    ],
    'What is model serving?' => [
        'prompt' => 'ما تقديم النموذج كخدمة؟',
        'options' => [
            'Exposing a trained model so applications can call it' => 'إتاحة نموذج مدرّب لتستدعيه التطبيقات',
            'Labelling training data' => 'وسم بيانات التدريب',
            'Cleaning a dataset' => 'تنظيف مجموعة بيانات',
            'Designing a database' => 'تصميم قاعدة بيانات',
        ],
    ],
    'What is reinforcement learning?' => [
        'prompt' => 'ما التعلم المعزز؟',
        'options' => [
            'Learning by interacting with an environment to maximise reward' => 'التعلم بالتفاعل مع بيئة لتعظيم المكافأة',
            'Learning from fully labelled data' => 'التعلم من بيانات موسومة بالكامل',
            'A database technique' => 'تقنية قواعد بيانات',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'What is computer vision?' => [
        'prompt' => 'ما الرؤية الحاسوبية؟',
        'options' => [
            'Teaching machines to interpret images and video' => 'تعليم الآلات تفسير الصور والفيديو',
            'Managing databases' => 'إدارة قواعد البيانات',
            'Designing user interfaces' => 'تصميم واجهات المستخدم',
            'Routing network traffic' => 'توجيه حركة الشبكة',
        ],
    ],
    'What is OpenCV?' => [
        'prompt' => 'ما OpenCV؟',
        'options' => [
            'A library for computer vision and image processing' => 'مكتبة للرؤية الحاسوبية ومعالجة الصور',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A web framework' => 'إطار عمل للويب',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'What is image processing?' => [
        'prompt' => 'ما معالجة الصور؟',
        'options' => [
            'Manipulating and analysing images with algorithms' => 'تعديل الصور وتحليلها بالخوارزميات',
            'Storing images in a database only' => 'تخزين الصور في قاعدة بيانات فقط',
            'Designing logos' => 'تصميم الشعارات',
            'Configuring servers' => 'إعداد الخوادم',
        ],
    ],
    'What is generative AI?' => [
        'prompt' => 'ما الذكاء الاصطناعي التوليدي؟',
        'options' => [
            'AI that creates new content such as text or images' => 'ذكاء اصطناعي ينشئ محتوى جديداً كالنصوص والصور',
            'AI that only classifies existing data' => 'ذكاء اصطناعي يقتصر على تصنيف بيانات موجودة',
            'A database engine' => 'محرك قواعد بيانات',
            'A network device' => 'جهاز شبكة',
        ],
    ],
    'What is a large language model?' => [
        'prompt' => 'ما النموذج اللغوي الكبير؟',
        'options' => [
            'A model trained on large text corpora to generate language' => 'نموذج مدرّب على مجموعات نصية ضخمة لتوليد اللغة',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A UI framework' => 'إطار لواجهات المستخدم',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'What is prompt engineering?' => [
        'prompt' => 'ما هندسة الأوامر النصية؟',
        'options' => [
            'Designing inputs that guide a language model to a useful output' => 'تصميم مدخلات توجّه النموذج اللغوي إلى مخرجات مفيدة',
            'Writing SQL queries' => 'كتابة استعلامات SQL',
            'Designing database schemas' => 'تصميم مخططات قواعد البيانات',
            'Configuring firewalls' => 'إعداد جدران الحماية',
        ],
    ],
    'What does retrieval-augmented generation (RAG) combine?' => [
        'prompt' => 'ماذا يجمع التوليد المعزز بالاسترجاع RAG؟',
        'options' => [
            'A language model with a retrieval step over external knowledge' => 'نموذجاً لغوياً مع خطوة لاسترجاع معرفة خارجية',
            'A database with a firewall' => 'قاعدة بيانات وجدار حماية',
            'Two neural networks only' => 'شبكتين عصبيتين فقط',
            'A UI with a backend' => 'واجهة مستخدم ونظاماً خلفياً',
        ],
    ],
    'What is Windows Server?' => [
        'prompt' => 'ما Windows Server؟',
        'options' => [
            'A Microsoft operating system for server workloads' => 'نظام تشغيل من Microsoft لأعباء عمل الخوادم',
            'A mobile application' => 'تطبيق هاتف',
            'A JavaScript framework' => 'إطار عمل JavaScript',
            'A network cable' => 'كابل شبكة',
        ],
    ],
    'What is Active Directory used for?' => [
        'prompt' => 'فيم يُستخدم Active Directory؟',
        'options' => [
            'Centralised identity and access management in Windows networks' => 'إدارة مركزية للهوية والوصول في شبكات Windows',
            'Rendering web pages' => 'عرض صفحات الويب',
            'Compressing images' => 'ضغط الصور',
            'Writing SQL queries' => 'كتابة استعلامات SQL',
        ],
    ],
    'What is the main goal of help desk operations?' => [
        'prompt' => 'ما الهدف الأساسي لمكتب الدعم؟',
        'options' => [
            'Resolving user issues efficiently and tracking them' => 'حل مشكلات المستخدمين بكفاءة ومتابعتها',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Building mobile apps' => 'بناء تطبيقات الهاتف',
            'Writing marketing copy' => 'كتابة نصوص تسويقية',
        ],
    ],
    'What is IT service management (ITSM)?' => [
        'prompt' => 'ما إدارة خدمات تقنية المعلومات ITSM؟',
        'options' => [
            'Managing IT services to meet agreed levels of delivery' => 'إدارة خدمات التقنية لتحقيق مستويات الخدمة المتفق عليها',
            'Designing user interfaces' => 'تصميم واجهات المستخدم',
            'Writing machine-learning models' => 'كتابة نماذج تعلم آلي',
            'Building games' => 'بناء ألعاب',
        ],
    ],
    'What is virtualization?' => [
        'prompt' => 'ما المحاكاة الافتراضية؟',
        'options' => [
            'Running multiple virtual machines on one physical host' => 'تشغيل عدة آلات افتراضية على مضيف مادي واحد',
            'Compressing files' => 'ضغط الملفات',
            'Encrypting network traffic' => 'تشفير حركة الشبكة',
            'Designing databases' => 'تصميم قواعد البيانات',
        ],
    ],
    'What is a VLAN?' => [
        'prompt' => 'ما الشبكة المحلية الافتراضية VLAN؟',
        'options' => [
            'A logically segmented network within a physical one' => 'شبكة مفصولة منطقياً ضمن شبكة مادية',
            'A type of database' => 'نوع من قواعد البيانات',
            'A programming language' => 'لغة برمجة',
            'A UI component' => 'مكوّن واجهة مستخدم',
        ],
    ],
    'What is OSPF?' => [
        'prompt' => 'ما OSPF؟',
        'options' => [
            'A routing protocol used within an autonomous system' => 'بروتوكول توجيه داخل نظام مستقل',
            'A database engine' => 'محرك قواعد بيانات',
            'A UI framework' => 'إطار لواجهات المستخدم',
            'An image format' => 'صيغة صور',
        ],
    ],
    'What is BGP mainly used for?' => [
        'prompt' => 'فيم يُستخدم BGP أساساً؟',
        'options' => [
            'Exchanging routing information between autonomous systems' => 'تبادل معلومات التوجيه بين الأنظمة المستقلة',
            'Styling web pages' => 'تنسيق صفحات الويب',
            'Compressing images' => 'ضغط الصور',
            'Managing databases' => 'إدارة قواعد البيانات',
        ],
    ],
    'What does network design involve?' => [
        'prompt' => 'ماذا يشمل تصميم الشبكة؟',
        'options' => [
            'Planning the topology, addressing and capacity of a network' => 'تخطيط بنية الشبكة وعناوينها وسعتها',
            'Writing SQL queries' => 'كتابة استعلامات SQL',
            'Designing logos' => 'تصميم الشعارات',
            'Training ML models' => 'تدريب نماذج التعلم الآلي',
        ],
    ],
    'What is a key concern in wireless networking?' => [
        'prompt' => 'ما أحد الاعتبارات الرئيسية في الشبكات اللاسلكية؟',
        'options' => [
            'Signal interference and coverage' => 'تداخل الإشارات والتغطية',
            'Database normalisation' => 'تطبيع قواعد البيانات',
            'Image compression' => 'ضغط الصور',
            'Code compilation' => 'ترجمة الشيفرة',
        ],
    ],
    'What is cloud computing?' => [
        'prompt' => 'ما الحوسبة السحابية؟',
        'options' => [
            'Delivering computing resources over the internet on demand' => 'إتاحة موارد الحوسبة عبر الإنترنت عند الطلب',
            'Storing files only on a local disk' => 'تخزين الملفات على قرص محلي فقط',
            'A programming language' => 'لغة برمجة',
            'A network cable' => 'كابل شبكة',
        ],
    ],
    'What is AWS?' => [
        'prompt' => 'ما AWS؟',
        'options' => [
            'A cloud platform offering computing and storage services' => 'منصة سحابية توفر خدمات حوسبة وتخزين',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A JavaScript framework' => 'إطار عمل JavaScript',
            'A design tool' => 'أداة تصميم',
        ],
    ],
    'What is Microsoft Azure?' => [
        'prompt' => 'ما Microsoft Azure؟',
        'options' => [
            'A cloud computing platform by Microsoft' => 'منصة حوسبة سحابية من Microsoft',
            'A programming language' => 'لغة برمجة',
            'A database engine' => 'محرك قواعد بيانات',
            'A UI library' => 'مكتبة واجهات مستخدم',
        ],
    ],
    'What is Docker mainly used for?' => [
        'prompt' => 'ما الاستخدام الأساسي لـ Docker؟',
        'options' => [
            'Packaging applications into portable containers' => 'تجميع التطبيقات في حاويات قابلة للنقل',
            'Designing user interfaces' => 'تصميم واجهات المستخدم',
            'Managing DNS records' => 'إدارة سجلات DNS',
            'Training ML models' => 'تدريب نماذج التعلم الآلي',
        ],
    ],
    'What is Kubernetes used for?' => [
        'prompt' => 'ما استخدام Kubernetes؟',
        'options' => [
            'Orchestrating containers across a cluster' => 'تنسيق تشغيل الحاويات عبر عنقود حاسوبي',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Editing images' => 'تحرير الصور',
            'Writing marketing copy' => 'كتابة نصوص تسويقية',
        ],
    ],
    'What does Linux administration involve?' => [
        'prompt' => 'ماذا تشمل إدارة Linux؟',
        'options' => [
            'Managing Linux servers, users and services' => 'إدارة خوادم Linux ومستخدميها وخدماتها',
            'Designing user interfaces' => 'تصميم واجهات المستخدم',
            'Writing novels' => 'كتابة روايات',
            'Editing videos' => 'تحرير مقاطع الفيديو',
        ],
    ],
    'What is CI/CD?' => [
        'prompt' => 'ما CI/CD؟',
        'options' => [
            'Automating building, testing and deploying software' => 'أتمتة بناء البرمجيات واختبارها ونشرها',
            'A database design technique' => 'تقنية لتصميم قواعد البيانات',
            'A UI pattern' => 'نمط لواجهة المستخدم',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'What is infrastructure as code?' => [
        'prompt' => 'ما البنية التحتية ككود؟',
        'options' => [
            'Managing infrastructure through versioned configuration files' => 'إدارة البنية التحتية بملفات إعداد تخضع لإدارة الإصدارات',
            'Writing application logic only' => 'كتابة منطق التطبيق فقط',
            'Designing logos' => 'تصميم الشعارات',
            'Compressing images' => 'ضغط الصور',
        ],
    ],
    'What is Terraform used for?' => [
        'prompt' => 'ما استخدام Terraform؟',
        'options' => [
            'Provisioning infrastructure declaratively' => 'توفير البنية التحتية بوصف الحالة المطلوبة',
            'Styling web pages' => 'تنسيق صفحات الويب',
            'Querying databases' => 'الاستعلام عن قواعد البيانات',
            'Training neural networks' => 'تدريب الشبكات العصبية',
        ],
    ],
    'What is observability in operations?' => [
        'prompt' => 'ما قابلية الرصد في التشغيل؟',
        'options' => [
            'Understanding system state from logs, metrics and traces' => 'فهم حالة النظام من السجلات والمقاييس والتتبعات',
            'Encrypting files' => 'تشفير الملفات',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Writing marketing copy' => 'كتابة نصوص تسويقية',
        ],
    ],
    'What is database design concerned with?' => [
        'prompt' => 'بماذا يهتم تصميم قواعد البيانات؟',
        'options' => [
            'Structuring tables and relationships for correct, efficient storage' => 'تنظيم الجداول والعلاقات لتخزين صحيح وفعال',
            'Designing logos' => 'تصميم الشعارات',
            'Configuring routers' => 'إعداد الموجّهات',
            'Writing UI code' => 'كتابة شيفرة الواجهة',
        ],
    ],
    'What is query optimisation?' => [
        'prompt' => 'ما تحسين الاستعلام؟',
        'options' => [
            'Improving a query so it runs faster and uses fewer resources' => 'تعديل الاستعلام ليعمل أسرع ويستهلك موارد أقل',
            'Renaming database columns' => 'إعادة تسمية أعمدة قاعدة البيانات',
            'Encrypting the database' => 'تشفير قاعدة البيانات',
            'Backing up the database' => 'نسخ قاعدة البيانات احتياطياً',
        ],
    ],
    'What is a NoSQL database?' => [
        'prompt' => 'ما قاعدة بيانات NoSQL؟',
        'options' => [
            'A database that does not rely solely on relational tables' => 'قاعدة بيانات لا تعتمد حصراً على الجداول العلائقية',
            'A database without any schema at all ever' => 'قاعدة بيانات لا تستخدم أي مخطط أبداً',
            'A type of network' => 'نوع من الشبكات',
            'A UI framework' => 'إطار لواجهات المستخدم',
        ],
    ],
    'Why is a database index used?' => [
        'prompt' => 'لماذا يُستخدم فهرس قاعدة البيانات؟',
        'options' => [
            'To speed up lookups on a column' => 'لتسريع البحث في عمود',
            'To encrypt the table' => 'لتشفير الجدول',
            'To back up the table' => 'لنسخ الجدول احتياطياً',
            'To design the UI' => 'لتصميم الواجهة',
        ],
    ],
    'What does IT project management involve?' => [
        'prompt' => 'ماذا تشمل إدارة مشاريع تقنية المعلومات؟',
        'options' => [
            'Planning and delivering IT projects on time and within scope' => 'تخطيط مشاريع التقنية وتسليمها في الوقت والنطاق المحددين',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Writing machine-learning models' => 'كتابة نماذج تعلم آلي',
            'Editing images' => 'تحرير الصور',
        ],
    ],
    'What is IT governance?' => [
        'prompt' => 'ما حوكمة تقنية المعلومات؟',
        'options' => [
            'Directing and controlling IT to meet business objectives' => 'توجيه التقنية وضبطها لتحقيق أهداف المؤسسة',
            'A database engine' => 'محرك قواعد بيانات',
            'A network protocol' => 'بروتوكول شبكة',
            'A UI framework' => 'إطار لواجهات المستخدم',
        ],
    ],
    'What is an ERP system?' => [
        'prompt' => 'ما نظام ERP؟',
        'options' => [
            'Integrated software managing core business processes' => 'برنامج متكامل يدير عمليات الأعمال الأساسية',
            'A programming language' => 'لغة برمجة',
            'A network device' => 'جهاز شبكة',
            'An image format' => 'صيغة صور',
        ],
    ],
    'What is a CRM system used for?' => [
        'prompt' => 'فيم يُستخدم نظام CRM؟',
        'options' => [
            'Managing interactions with customers and prospects' => 'إدارة التفاعل مع العملاء الحاليين والمحتملين',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Compiling code' => 'ترجمة الشيفرة',
            'Routing packets' => 'توجيه الحزم',
        ],
    ],
    'What is digital transformation?' => [
        'prompt' => 'ما التحول الرقمي؟',
        'options' => [
            'Using technology to fundamentally change how an organisation works' => 'استخدام التقنية لتغيير طريقة عمل المؤسسة جذرياً',
            'Buying new printers' => 'شراء طابعات جديدة',
            'Rewriting a single web page' => 'إعادة كتابة صفحة ويب واحدة',
            'Replacing a network cable' => 'تغيير كابل شبكة',
        ],
    ],
    'What is process automation?' => [
        'prompt' => 'ما أتمتة العمليات؟',
        'options' => [
            'Using software to perform repetitive tasks without manual effort' => 'استخدام البرمجيات لتنفيذ مهام متكررة دون جهد يدوي',
            'Hiring more staff' => 'توظيف مزيد من العاملين',
            'Designing logos' => 'تصميم الشعارات',
            'Training models' => 'تدريب النماذج',
        ],
    ],
    'Why is change management important?' => [
        'prompt' => 'لماذا تُعد إدارة التغيير مهمة؟',
        'options' => [
            'It helps people adopt changes successfully' => 'تساعد الناس على تبني التغييرات بنجاح',
            'It encrypts data' => 'تشفّر البيانات',
            'It compiles code' => 'تترجم الشيفرة',
            'It designs databases' => 'تصمم قواعد البيانات',
        ],
    ],
    'What does a technology consultant do?' => [
        'prompt' => 'ما دور المستشار التقني؟',
        'options' => [
            'Advises organisations on technology choices and strategy' => 'إرشاد المؤسسات بشأن الخيارات التقنية والاستراتيجية',
            'Writes only database queries' => 'كتابة استعلامات قواعد البيانات فقط',
            'Designs logos' => 'تصميم الشعارات',
            'Installs network cables' => 'تركيب كابلات الشبكة',
        ],
    ],
    'What is security architecture?' => [
        'prompt' => 'ما المعمارية الأمنية؟',
        'options' => [
            'Designing systems so security is built in from the start' => 'تصميم الأنظمة بحيث يكون الأمن جزءاً منها منذ البداية',
            'Installing antivirus only' => 'تثبيت مضاد الفيروسات فقط',
            'Writing marketing copy' => 'كتابة نصوص تسويقية',
            'Designing logos' => 'تصميم الشعارات',
        ],
    ],
    'What is secure coding?' => [
        'prompt' => 'ما البرمجة الآمنة؟',
        'options' => [
            'Writing code that avoids common vulnerabilities' => 'كتابة شيفرة تتجنب الثغرات الشائعة',
            'Writing code as fast as possible' => 'كتابة الشيفرة بأقصى سرعة',
            'Writing documentation only' => 'كتابة التوثيق فقط',
            'Designing databases' => 'تصميم قواعد البيانات',
        ],
    ],
    'What is identity and access management?' => [
        'prompt' => 'ما إدارة الهوية والوصول؟',
        'options' => [
            'Managing who can access which systems and resources' => 'إدارة من يستطيع الوصول إلى الأنظمة والموارد المختلفة',
            'Managing network cables' => 'إدارة كابلات الشبكة',
            'Designing user interfaces' => 'تصميم واجهات المستخدم',
            'Compressing images' => 'ضغط الصور',
        ],
    ],
    'What is ethical hacking?' => [
        'prompt' => 'ما الاختراق الأخلاقي؟',
        'options' => [
            'Authorised testing of systems to find weaknesses' => 'اختبار الأنظمة بتصريح لاكتشاف نقاط الضعف',
            'Attacking systems without permission' => 'مهاجمة أنظمة دون إذن',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Writing documentation' => 'كتابة التوثيق',
        ],
    ],
    'What is red teaming?' => [
        'prompt' => 'ما تمارين الفريق الأحمر؟',
        'options' => [
            'Simulating a real adversary to test defences' => 'محاكاة خصم حقيقي لاختبار الدفاعات',
            'A database design method' => 'طريقة لتصميم قواعد البيانات',
            'A UI framework' => 'إطار لواجهات المستخدم',
            'An image format' => 'صيغة صور',
        ],
    ],
    'What is exploit development?' => [
        'prompt' => 'ما تطوير أدوات استغلال الثغرات؟',
        'options' => [
            'Researching how to turn a vulnerability into an attack' => 'بحث كيفية تحويل ثغرة إلى هجوم',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Writing marketing copy' => 'كتابة نصوص تسويقية',
            'Editing images' => 'تحرير الصور',
        ],
    ],
    'What is digital forensics?' => [
        'prompt' => 'ما التحقيق الجنائي الرقمي؟',
        'options' => [
            'Collecting and analysing digital evidence after an incident' => 'جمع الأدلة الرقمية وتحليلها بعد وقوع حادث',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Building mobile apps' => 'بناء تطبيقات الهاتف',
            'Routing packets' => 'توجيه الحزم',
        ],
    ],
    'What does incident handling cover?' => [
        'prompt' => 'ماذا تشمل معالجة الحوادث؟',
        'options' => [
            'Detecting, containing, eradicating and recovering from incidents' => 'كشف الحوادث واحتواؤها وإزالة أسبابها والتعافي منها',
            'Designing logos' => 'تصميم الشعارات',
            'Writing SQL' => 'كتابة SQL',
            'Training models' => 'تدريب النماذج',
        ],
    ],
    'What is malware analysis?' => [
        'prompt' => 'ما تحليل البرمجيات الخبيثة؟',
        'options' => [
            'Studying malicious software to understand its behaviour' => 'دراسة البرامج الضارة لفهم سلوكها',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Writing marketing copy' => 'كتابة نصوص تسويقية',
            'Building UIs' => 'بناء واجهات المستخدم',
        ],
    ],
    'Why is evidence collection done carefully in forensics?' => [
        'prompt' => 'لماذا تُجمع الأدلة الجنائية بعناية؟',
        'options' => [
            'To preserve integrity so it remains admissible' => 'للحفاظ على سلامتها وقابليتها للقبول',
            'To make files smaller' => 'لتصغير الملفات',
            'To speed up the network' => 'لتسريع الشبكة',
            'To design a database' => 'لتصميم قاعدة بيانات',
        ],
    ],
    'What is cryptography used for?' => [
        'prompt' => 'فيم يُستخدم علم التعمية؟',
        'options' => [
            'Protecting information using mathematical techniques' => 'حماية المعلومات بتقنيات رياضية',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Building UIs' => 'بناء واجهات المستخدم',
            'Routing packets' => 'توجيه الحزم',
        ],
    ],
    'What does UI design focus on?' => [
        'prompt' => 'على ماذا يركز تصميم واجهة المستخدم؟',
        'options' => [
            'The visual and interactive elements of an interface' => 'العناصر المرئية والتفاعلية للواجهة',
            'Database schema' => 'مخطط قاعدة البيانات',
            'Network topology' => 'بنية الشبكة',
            'Server provisioning' => 'تجهيز الخوادم',
        ],
    ],
    'What is UX research?' => [
        'prompt' => 'ما أبحاث تجربة المستخدم؟',
        'options' => [
            'Studying users to inform product design decisions' => 'دراسة المستخدمين لتوجيه قرارات تصميم المنتج',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Writing backend code' => 'كتابة شيفرة الخادم',
            'Configuring servers' => 'إعداد الخوادم',
        ],
    ],
    'What is a wireframe?' => [
        'prompt' => 'ما المخطط الهيكلي للواجهة؟',
        'options' => [
            'A low-fidelity layout of a screen' => 'تخطيط أولي مبسط للشاشة',
            'A finished visual design' => 'تصميم مرئي نهائي',
            'A database table' => 'جدول في قاعدة بيانات',
            'A network diagram' => 'رسم تخطيطي للشبكة',
        ],
    ],
    'What is prototyping in design?' => [
        'prompt' => 'ما بناء النماذج الأولية في التصميم؟',
        'options' => [
            'Creating an early interactive version to test ideas' => 'إنشاء نسخة تفاعلية مبكرة لاختبار الأفكار',
            'Writing production code' => 'كتابة شيفرة الإنتاج',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Routing packets' => 'توجيه الحزم',
        ],
    ],
    'What is Figma?' => [
        'prompt' => 'ما Figma؟',
        'options' => [
            'A collaborative interface design tool' => 'أداة تعاونية لتصميم الواجهات',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A JavaScript framework' => 'إطار عمل JavaScript',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'What is a design system?' => [
        'prompt' => 'ما نظام التصميم؟',
        'options' => [
            'A shared library of components and guidelines' => 'مكتبة مشتركة من المكونات والإرشادات',
            'A database engine' => 'محرك قواعد بيانات',
            'A network topology' => 'طوبولوجيا شبكة',
            'A programming language' => 'لغة برمجة',
        ],
    ],
    'What is interaction design concerned with?' => [
        'prompt' => 'بماذا يهتم تصميم التفاعل؟',
        'options' => [
            'How users interact with a product over time' => 'كيفية تفاعل المستخدمين مع المنتج مع الوقت',
            'Database normalisation' => 'تطبيع قواعد البيانات',
            'Network addressing' => 'عنونة الشبكة',
            'Server hardening' => 'تحصين الخادم',
        ],
    ],
    'Why is accessibility important in design?' => [
        'prompt' => 'لماذا تهم إمكانية الوصول في التصميم؟',
        'options' => [
            'It lets people with disabilities use the product' => 'تتيح للأشخاص ذوي الإعاقة استخدام المنتج',
            'It makes the app faster' => 'تسرّع التطبيق',
            'It reduces database size' => 'تقلل حجم قاعدة البيانات',
            'It encrypts data' => 'تشفّر البيانات',
        ],
    ],
    'What is Unity?' => [
        'prompt' => 'ما Unity؟',
        'options' => [
            'A game engine for building 2D and 3D games' => 'محرك لبناء ألعاب ثنائية وثلاثية الأبعاد',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A web framework' => 'إطار عمل للويب',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'What is Unreal Engine?' => [
        'prompt' => 'ما Unreal Engine؟',
        'options' => [
            'A game engine known for high-fidelity graphics' => 'محرك ألعاب معروف برسومه عالية الدقة',
            'A database engine' => 'محرك قواعد بيانات',
            'A CSS framework' => 'إطار عمل CSS',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'What does game design cover?' => [
        'prompt' => 'ماذا يشمل تصميم الألعاب؟',
        'options' => [
            'Rules, mechanics and player experience' => 'القواعد وآليات اللعب وتجربة اللاعب',
            'Database schema' => 'مخطط قاعدة البيانات',
            'Network routing' => 'توجيه الشبكات',
            'Server provisioning' => 'تجهيز الخوادم',
        ],
    ],
    'What is gameplay programming?' => [
        'prompt' => 'ما برمجة آليات اللعب؟',
        'options' => [
            'Implementing game mechanics and player interactions' => 'تنفيذ آليات اللعب وتفاعلات اللاعب',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Writing marketing copy' => 'كتابة نصوص تسويقية',
            'Configuring firewalls' => 'إعداد جدران الحماية',
        ],
    ],
    'Why is 3D mathematics important in games?' => [
        'prompt' => 'ما أهمية الرياضيات ثلاثية الأبعاد في الألعاب؟',
        'options' => [
            'It underpins transforms, physics and rendering' => 'تقوم عليها التحويلات والفيزياء والإظهار',
            'It speeds up the database' => 'تسرّع قاعدة البيانات',
            'It encrypts traffic' => 'تشفّر حركة البيانات',
            'It designs the UI' => 'تصمم الواجهة',
        ],
    ],
    'What is manual testing?' => [
        'prompt' => 'ما الاختبار اليدوي؟',
        'options' => [
            'A person executing test cases without automation' => 'تنفيذ شخص لحالات الاختبار دون أتمتة',
            'Automated regression only' => 'اختبار الانحدار الآلي فقط',
            'Writing production code' => 'كتابة شيفرة الإنتاج',
            'Designing databases' => 'تصميم قواعد البيانات',
        ],
    ],
    'What is a test case?' => [
        'prompt' => 'ما حالة الاختبار؟',
        'options' => [
            'A set of steps and expected results for verifying behaviour' => 'خطوات ونتائج متوقعة للتحقق من السلوك',
            'A database row' => 'صف في قاعدة بيانات',
            'A network packet' => 'حزمة شبكة',
            'A UI component' => 'مكوّن واجهة مستخدم',
        ],
    ],
    'What makes a good bug report?' => [
        'prompt' => 'ما الذي يميز تقرير الأخطاء الجيد؟',
        'options' => [
            'Clear steps to reproduce and the expected versus actual result' => 'خطوات واضحة لإعادة المشكلة ومقارنة النتيجة المتوقعة بالفعلية',
            'A vague description' => 'وصف مبهم',
            'Only a screenshot' => 'لقطة شاشة فقط',
            'Only the severity' => 'درجة الخطورة فقط',
        ],
    ],
    'What is test automation?' => [
        'prompt' => 'ما أتمتة الاختبارات؟',
        'options' => [
            'Using tools to run tests without manual effort' => 'استخدام أدوات لتشغيل الاختبارات دون جهد يدوي',
            'Writing production features' => 'تطوير ميزات للإنتاج',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Editing images' => 'تحرير الصور',
        ],
    ],
    'What is Selenium used for?' => [
        'prompt' => 'فيم يُستخدم Selenium؟',
        'options' => [
            'Automating web browser tests' => 'أتمتة اختبارات متصفح الويب',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Managing servers' => 'إدارة الخوادم',
            'Training models' => 'تدريب النماذج',
        ],
    ],
    'What is performance testing?' => [
        'prompt' => 'ما اختبار الأداء؟',
        'options' => [
            'Checking how a system behaves under load' => 'فحص سلوك النظام تحت الحمل',
            'Testing the colour scheme' => 'اختبار نظام الألوان',
            'Testing the database schema' => 'اختبار مخطط قاعدة البيانات',
            'Testing documentation' => 'اختبار التوثيق',
        ],
    ],
    'What is API testing?' => [
        'prompt' => 'ما اختبار الواجهات البرمجية؟',
        'options' => [
            'Verifying that an API returns correct responses' => 'التحقق من صحة ردود الواجهة البرمجية',
            'Testing the UI colours' => 'اختبار ألوان الواجهة',
            'Testing the network cable' => 'اختبار كابل الشبكة',
            'Testing the printer' => 'اختبار الطابعة',
        ],
    ],
    'What is a blockchain?' => [
        'prompt' => 'ما سلسلة الكتل؟',
        'options' => [
            'A distributed, append-only ledger' => 'سجل موزع يسمح بالإضافة فقط',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A network protocol' => 'بروتوكول شبكة',
            'A UI framework' => 'إطار لواجهات المستخدم',
        ],
    ],
    'What is Solidity used for?' => [
        'prompt' => 'فيم تُستخدم Solidity؟',
        'options' => [
            'Writing smart contracts on Ethereum' => 'كتابة عقود ذكية على Ethereum',
            'Styling web pages' => 'تنسيق صفحات الويب',
            'Querying relational databases' => 'الاستعلام عن قواعد البيانات العلائقية',
            'Designing logos' => 'تصميم الشعارات',
        ],
    ],
    'What is a smart contract?' => [
        'prompt' => 'ما العقد الذكي؟',
        'options' => [
            'Self-executing code stored on a blockchain' => 'شيفرة ذاتية التنفيذ مخزنة على سلسلة كتل',
            'A legal document only' => 'وثيقة قانونية فقط',
            'A database index' => 'فهرس قاعدة بيانات',
            'A UI component' => 'مكوّن واجهة مستخدم',
        ],
    ],
    'What is Ethereum?' => [
        'prompt' => 'ما Ethereum؟',
        'options' => [
            'A blockchain platform supporting smart contracts' => 'منصة سلاسل كتل تدعم العقود الذكية',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A JavaScript framework' => 'إطار عمل JavaScript',
            'A design tool' => 'أداة تصميم',
        ],
    ],
    'What is Web3 development?' => [
        'prompt' => 'ما تطوير Web3؟',
        'options' => [
            'Building decentralised applications on blockchains' => 'بناء تطبيقات لامركزية على سلاسل الكتل',
            'Building static HTML pages' => 'بناء صفحات HTML ثابتة',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Routing packets' => 'توجيه الحزم',
        ],
    ],
    'What is embedded C used for?' => [
        'prompt' => 'فيم تُستخدم لغة C المدمجة؟',
        'options' => [
            'Programming microcontrollers and embedded devices' => 'برمجة المتحكمات الدقيقة والأجهزة المدمجة',
            'Building web frontends' => 'بناء واجهات الويب الأمامية',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Editing images' => 'تحرير الصور',
        ],
    ],
    'What is an RTOS?' => [
        'prompt' => 'ما RTOS؟',
        'options' => [
            'An operating system designed for real-time constraints' => 'نظام تشغيل مصمم لقيود الزمن الحقيقي',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A network protocol' => 'بروتوكول شبكة',
            'A UI framework' => 'إطار لواجهات المستخدم',
        ],
    ],
    'What is firmware?' => [
        'prompt' => 'ما البرمجيات الثابتة؟',
        'options' => [
            'Low-level software embedded in a hardware device' => 'برمجيات منخفضة المستوى مدمجة في جهاز',
            'A web application' => 'تطبيق ويب',
            'A database engine' => 'محرك قواعد بيانات',
            'A design tool' => 'أداة تصميم',
        ],
    ],
    'What does hardware-software integration involve?' => [
        'prompt' => 'ماذا يشمل تكامل العتاد والبرمجيات؟',
        'options' => [
            'Making software work correctly with the underlying hardware' => 'ضمان عمل البرمجيات بصورة صحيحة مع العتاد الذي يشغّلها',
            'Designing logos' => 'تصميم الشعارات',
            'Writing marketing copy' => 'كتابة نصوص تسويقية',
            'Managing DNS' => 'إدارة DNS',
        ],
    ],
    'What is signal processing?' => [
        'prompt' => 'ما معالجة الإشارات؟',
        'options' => [
            'Analysing and transforming signals such as audio or sensor data' => 'تحليل وتحويل إشارات مثل الصوت وبيانات المستشعرات',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Writing UI code' => 'كتابة شيفرة الواجهة',
            'Routing packets' => 'توجيه الحزم',
        ],
    ],
    'What is PCB design?' => [
        'prompt' => 'ما تصميم لوحات الدوائر المطبوعة PCB؟',
        'options' => [
            'Laying out the physical circuit board for electronics' => 'تخطيط لوحة الدارات المادية للأجهزة الإلكترونية',
            'Designing a database' => 'تصميم قاعدة بيانات',
            'Writing a web page' => 'كتابة صفحة ويب',
            'Training a model' => 'تدريب نموذج',
        ],
    ],
    'What is robotics?' => [
        'prompt' => 'ما علم الروبوتات؟',
        'options' => [
            'Designing and programming machines that sense and act' => 'تصميم وبرمجة آلات تستشعر وتنفذ أفعالاً',
            'A database technique' => 'تقنية قواعد بيانات',
            'A UI pattern' => 'نمط لواجهة المستخدم',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'What is ROS?' => [
        'prompt' => 'ما ROS؟',
        'options' => [
            'A framework for writing robot software' => 'إطار لكتابة برمجيات الروبوتات',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A CSS library' => 'مكتبة CSS',
            'A network cable' => 'كابل شبكة',
        ],
    ],
    'What is a control system?' => [
        'prompt' => 'ما نظام التحكم؟',
        'options' => [
            'A system that regulates behaviour using feedback' => 'نظام يضبط السلوك باستخدام التغذية الراجعة',
            'A database engine' => 'محرك قواعد بيانات',
            'A UI framework' => 'إطار لواجهات المستخدم',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'What is C++ commonly used for?' => [
        'prompt' => 'فيم تُستخدم C++ عادةً؟',
        'options' => [
            'High-performance systems and embedded software' => 'الأنظمة عالية الأداء والبرمجيات المدمجة',
            'Styling web pages' => 'تنسيق صفحات الويب',
            'Managing databases' => 'إدارة قواعد البيانات',
            'Designing logos' => 'تصميم الشعارات',
        ],
    ],
    'What is Tailwind CSS?' => [
        'prompt' => 'ما Tailwind CSS؟',
        'options' => [
            'A utility-first CSS framework' => 'إطار CSS يعتمد أساساً على فئات مساعدة',
            'A JavaScript runtime' => 'بيئة تشغيل JavaScript',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'What is GraphQL?' => [
        'prompt' => 'ما GraphQL؟',
        'options' => [
            'A query language for APIs' => 'لغة استعلام لواجهات البرمجة',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A CSS framework' => 'إطار عمل CSS',
            'A build tool' => 'أداة بناء',
        ],
    ],
    'What is Java commonly used for?' => [
        'prompt' => 'فيم تُستخدم Java عادةً؟',
        'options' => [
            'Building cross-platform enterprise applications' => 'بناء تطبيقات مؤسسية متعددة المنصات',
            'Styling web pages' => 'تنسيق صفحات الويب',
            'Editing images' => 'تحرير الصور',
            'Routing packets' => 'توجيه الحزم',
        ],
    ],
    'What is Next.js?' => [
        'prompt' => 'ما Next.js؟',
        'options' => [
            'A React framework for production web applications' => 'إطار React لتطبيقات الويب في بيئات الإنتاج',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A CSS preprocessor' => 'معالج مسبق للغة CSS',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'What is Node.js?' => [
        'prompt' => 'ما Node.js؟',
        'options' => [
            'A JavaScript runtime for building server-side applications' => 'بيئة تشغيل JavaScript لبناء تطبيقات الخادم',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A CSS framework' => 'إطار عمل CSS',
            'An image format' => 'صيغة صور',
        ],
    ],
    'What is NumPy used for?' => [
        'prompt' => 'فيم تُستخدم NumPy؟',
        'options' => [
            'Numerical computing with arrays in Python' => 'الحوسبة العددية باستخدام المصفوفات في Python',
            'Designing user interfaces' => 'تصميم واجهات المستخدم',
            'Managing networks' => 'إدارة الشبكات',
            'Writing SQL' => 'كتابة SQL',
        ],
    ],
    'What is Pandas used for?' => [
        'prompt' => 'فيم تُستخدم Pandas؟',
        'options' => [
            'Data analysis and manipulation in Python' => 'تحليل البيانات ومعالجتها بلغة Python',
            'Styling web pages' => 'تنسيق صفحات الويب',
            'Configuring routers' => 'إعداد الموجّهات',
            'Building games' => 'بناء ألعاب',
        ],
    ],
    'What is React?' => [
        'prompt' => 'ما React؟',
        'options' => [
            'A JavaScript library for building user interfaces' => 'مكتبة JavaScript لبناء واجهات المستخدم',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A network protocol' => 'بروتوكول شبكة',
            'A CSS framework' => 'إطار عمل CSS',
        ],
    ],
    'What is Rust known for?' => [
        'prompt' => 'بماذا تشتهر Rust؟',
        'options' => [
            'Memory safety without a garbage collector' => 'سلامة الذاكرة دون جامع للنفايات',
            'Designing databases' => 'تصميم قواعد البيانات',
            'Styling web pages' => 'تنسيق صفحات الويب',
            'Managing DNS' => 'إدارة DNS',
        ],
    ],
    'What is TypeScript?' => [
        'prompt' => 'ما TypeScript؟',
        'options' => [
            'JavaScript with static types' => 'لغة JavaScript مع أنواع ثابتة',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A CSS framework' => 'إطار عمل CSS',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'What is continuous integration?' => [
        'prompt' => 'ما التكامل المستمر؟',
        'options' => [
            'Merging code changes frequently and verifying them automatically' => 'دمج تعديلات الشيفرة بانتظام والتحقق منها آلياً',
            'Writing all the code in a single commit at the end' => 'كتابة كل الشيفرة في إيداع واحد في النهاية',
            'Deploying every change straight to production' => 'نشر كل تغيير مباشرة في الإنتاج',
            'Storing the source code in a database' => 'تخزين الشيفرة المصدرية في قاعدة بيانات',
        ],
    ],
    'What is the difference between continuous delivery and continuous deployment?' => [
        'prompt' => 'ما الفرق بين التسليم المستمر والنشر المستمر؟',
        'options' => [
            'Delivery needs a manual release step, deployment releases automatically' => 'يتطلب التسليم خطوة إصدار يدوية بينما يتم الإصدار آلياً في النشر',
            'They are exactly the same thing' => 'هما الشيء نفسه تماماً',
            'Deployment needs manual approval, delivery is automatic' => 'يحتاج النشر موافقة يدوية بينما يتم التسليم آلياً',
            'Delivery only applies to mobile applications' => 'التسليم خاص بتطبيقات الهاتف',
        ],
    ],
    'What is a build in a CI/CD pipeline?' => [
        'prompt' => 'ما عملية البناء في مسار CI/CD؟',
        'options' => [
            'Compiling and packaging the application from source' => 'ترجمة التطبيق وتجميعه في حزمة من المصدر',
            'Deleting the repository' => 'حذف المستودع',
            'Writing the documentation' => 'كتابة التوثيق',
            'Designing the user interface' => 'تصميم واجهة المستخدم',
        ],
    ],
    'Why is automated testing important in CI/CD?' => [
        'prompt' => 'لماذا تهم الاختبارات الآلية في CI/CD؟',
        'options' => [
            'It catches regressions before changes reach production' => 'تكشف التراجعات قبل وصول التغييرات إلى الإنتاج',
            'It makes the code run faster at runtime' => 'تسرّع الشيفرة أثناء التشغيل',
            'It removes the need for code review' => 'تغني عن مراجعة الشيفرة',
            'It replaces version control' => 'تحل محل إدارة الإصدارات',
        ],
    ],
    'What is a deployment pipeline?' => [
        'prompt' => 'ما مسار النشر؟',
        'options' => [
            'The automated steps that take a build to an environment' => 'خطوات آلية تنقل نسخة مبنية إلى بيئة تشغيل',
            'A physical network cable' => 'كابل شبكة مادي',
            'A database migration file' => 'ملف ترحيل قاعدة بيانات',
            'A design system component' => 'مكوّن نظام تصميم',
        ],
    ],
    'What is a full backup?' => [
        'prompt' => 'ما النسخة الاحتياطية الكاملة؟',
        'options' => [
            'A complete copy of all data' => 'نسخة من جميع البيانات',
            'Only the data changed since the last backup' => 'البيانات التي تغيرت منذ آخر نسخة فقط',
            'A copy of the database schema only' => 'نسخة من مخطط قاعدة البيانات فقط',
            'A copy of the application source code only' => 'نسخة من الشيفرة المصدرية للتطبيق فقط',
        ],
    ],
    'What is an incremental backup?' => [
        'prompt' => 'ما النسخ الاحتياطي التزايدي؟',
        'options' => [
            'A backup of only the changes since the last backup' => 'نسخ التغييرات منذ آخر نسخة فقط',
            'A complete copy of all data every time' => 'نسخ جميع البيانات في كل مرة',
            'A backup of the operating system only' => 'نسخ نظام التشغيل فقط',
            'A backup stored only in memory' => 'نسخ محفوظ في الذاكرة فقط',
        ],
    ],
    'What does restoring a backup mean?' => [
        'prompt' => 'ماذا تعني استعادة نسخة احتياطية؟',
        'options' => [
            'Recovering data from a backup copy' => 'استرجاع البيانات من نسخة احتياطية',
            'Deleting old backups' => 'حذف النسخ القديمة',
            'Encrypting the database' => 'تشفير قاعدة البيانات',
            'Compressing the backup file' => 'ضغط ملف النسخة الاحتياطية',
        ],
    ],
    'What is disaster recovery?' => [
        'prompt' => 'ما التعافي من الكوارث؟',
        'options' => [
            'The plan and process for restoring systems after a major failure' => 'خطة استعادة الأنظمة وإجراءاتها بعد عطل كبير',
            'A type of database index' => 'نوع من فهارس قواعد البيانات',
            'A programming language' => 'لغة برمجة',
            'A network routing protocol' => 'بروتوكول توجيه شبكي',
        ],
    ],
    'What does the recovery point objective (RPO) describe?' => [
        'prompt' => 'ماذا يصف هدف نقطة الاستعادة RPO؟',
        'options' => [
            'The maximum acceptable amount of data loss measured in time' => 'أقصى فقد مقبول للبيانات مقاساً بالزمن',
            'The maximum time to restore the service' => 'أقصى وقت لاستعادة الخدمة',
            'The size of the backup file' => 'حجم ملف النسخة الاحتياطية',
            'The number of backups kept' => 'عدد النسخ المحتفظ بها',
        ],
    ],
    'What is a pointer in C/C++?' => [
        'prompt' => 'ما المؤشر في C/C++؟',
        'options' => [
            'A variable that stores the memory address of another value' => 'متغير يخزن عنوان قيمة أخرى في الذاكرة',
            'A function that returns nothing' => 'دالة لا تعيد شيئاً',
            'A type of loop' => 'نوع من الحلقات',
            'A preprocessor directive' => 'توجيه للمعالج المسبق',
        ],
    ],
    'What is the purpose of a variable in C/C++?' => [
        'prompt' => 'ما الغرض من المتغير في C/C++؟',
        'options' => [
            'To store a value of a specific data type in memory' => 'تخزين قيمة من نوع محدد في الذاكرة',
            'To compile the program' => 'ترجمة البرنامج',
            'To link external libraries' => 'ربط مكتبات خارجية',
            'To format the source code' => 'تنسيق الشيفرة المصدرية',
        ],
    ],
    'What does a compiler do?' => [
        'prompt' => 'ماذا يفعل المترجم البرمجي؟',
        'options' => [
            'Translates source code into machine code before execution' => 'يحوّل الشيفرة المصدرية إلى لغة الآلة قبل التنفيذ',
            'Executes the code line by line' => 'ينفذ الشيفرة سطراً بسطر',
            'Stores the program in a database' => 'يحفظ البرنامج في قاعدة بيانات',
            'Designs the user interface' => 'يصمم واجهة المستخدم',
        ],
    ],
    'In C/C++, what is an array?' => [
        'prompt' => 'ما المصفوفة في C/C++؟',
        'options' => [
            'A fixed-size collection of elements of the same type' => 'مجموعة ثابتة الحجم من عناصر من النوع نفسه',
            'A collection of mixed types that can grow' => 'مجموعة قابلة للنمو من أنواع مختلطة',
            'A function that returns a pointer' => 'دالة تعيد مؤشراً',
            'A type of comment' => 'نوع من التعليقات',
        ],
    ],
    'Why must dynamically allocated memory be freed in C/C++?' => [
        'prompt' => 'لماذا يجب تحرير الذاكرة المخصصة ديناميكياً في C/C++؟',
        'options' => [
            'To avoid memory leaks' => 'لتجنب تسرب الذاكرة',
            'To make the program compile faster' => 'لتسريع ترجمة البرنامج',
            'To increase the screen resolution' => 'لزيادة دقة الشاشة',
            'To enable networking' => 'لتمكين الاتصال بالشبكة',
        ],
    ],
    'How is routing defined in the Next.js App Router?' => [
        'prompt' => 'كيف تُحدد المسارات في App Router ضمن Next.js؟',
        'options' => [
            'By folders and files in the app directory' => 'بالمجلدات والملفات داخل مجلد app',
            'By a single routes configuration array' => 'بمصفوفة إعداد واحدة للمسارات',
            'By database tables' => 'بجداول قاعدة البيانات',
            'By CSS classes' => 'بفئات CSS',
        ],
    ],
    'What is a Server Component in Next.js?' => [
        'prompt' => 'ما مكوّن الخادم في Next.js؟',
        'options' => [
            'A component rendered on the server that does not ship its JavaScript to the browser by default' => 'مكوّن يُعرض على الخادم ولا يرسل شيفرة JavaScript الخاصة به للمتصفح افتراضياً',
            'A component that can only run in the browser' => 'مكوّن يعمل في المتصفح فقط',
            'A component used only for styling' => 'مكوّن للتنسيق فقط',
            'A component that replaces the database' => 'مكوّن يحل محل قاعدة البيانات',
        ],
    ],
    'When is a Client Component needed in Next.js?' => [
        'prompt' => 'متى نحتاج مكوّن عميل في Next.js؟',
        'options' => [
            'When the component needs browser interactivity or hooks' => 'عند حاجة المكوّن للتفاعل في المتصفح أو استخدام Hooks',
            'When the component only reads data' => 'عندما يقرأ المكوّن البيانات فقط',
            'When the page has no styling' => 'عندما تكون الصفحة بلا تنسيق',
            'When the application has no routing' => 'عندما لا توجد مسارات للتطبيق',
        ],
    ],
    'What does server-side rendering mean?' => [
        'prompt' => 'ماذا يعني التصيير على الخادم؟',
        'options' => [
            'The HTML is generated on the server for each request' => 'توليد HTML على الخادم لكل طلب',
            'The HTML is generated only once at build time' => 'توليد HTML مرة واحدة أثناء البناء',
            'The browser generates all the HTML with JavaScript' => 'توليد المتصفح لكل HTML باستخدام JavaScript',
            'No HTML is produced at all' => 'عدم إنتاج HTML إطلاقاً',
        ],
    ],
    'What is a Route Handler in Next.js used for?' => [
        'prompt' => 'فيم يُستخدم معالج المسار في Next.js؟',
        'options' => [
            'Handling HTTP requests, such as building an API endpoint' => 'معالجة طلبات HTTP مثل إنشاء نقطة نهاية برمجية',
            'Styling a page' => 'تنسيق صفحة',
            'Defining a database schema' => 'تعريف مخطط قاعدة بيانات',
            'Managing environment variables only' => 'إدارة متغيرات البيئة فقط',
        ],
    ],
    'What is npm?' => [
        'prompt' => 'ما npm؟',
        'options' => [
            'The package manager for Node.js' => 'مدير حزم Node.js',
            'A JavaScript engine' => 'محرك JavaScript',
            'A relational database' => 'قاعدة بيانات علائقية',
            'A CSS framework' => 'إطار عمل CSS',
        ],
    ],
    'What is a module in Node.js?' => [
        'prompt' => 'ما الوحدة البرمجية في Node.js؟',
        'options' => [
            'A reusable unit of code that can be imported' => 'وحدة شيفرة قابلة للاستيراد وإعادة الاستخدام',
            'A database table' => 'جدول في قاعدة بيانات',
            'A network protocol' => 'بروتوكول شبكة',
            'A design pattern for CSS' => 'نمط تصميم للغة CSS',
        ],
    ],
    'What is the Node.js event loop responsible for?' => [
        'prompt' => 'ما وظيفة حلقة الأحداث في Node.js؟',
        'options' => [
            'Handling asynchronous callbacks without blocking the main thread' => 'معالجة الاستدعاءات الراجعة غير المتزامنة دون حجب المسار الرئيسي',
            'Compiling JavaScript to machine code' => 'ترجمة JavaScript إلى لغة الآلة',
            'Rendering HTML on the server' => 'تصيير HTML على الخادم',
            'Managing database indexes' => 'إدارة فهارس قاعدة البيانات',
        ],
    ],
    'Which statement about asynchronous code in Node.js is correct?' => [
        'prompt' => 'أي العبارات صحيحة عن الشيفرة غير المتزامنة في Node.js؟',
        'options' => [
            'It lets other work continue while an operation completes' => 'تتيح استمرار أعمال أخرى حتى تكتمل العملية',
            'It blocks the server until the operation finishes' => 'تحجب الخادم حتى تنتهي العملية',
            'It only works with synchronous libraries' => 'تعمل مع المكتبات المتزامنة فقط',
            'It disables the event loop' => 'تعطل حلقة الأحداث',
        ],
    ],
    'How do you typically create a basic HTTP server in Node.js?' => [
        'prompt' => 'كيف تنشئ عادةً خادم HTTP بسيطاً في Node.js؟',
        'options' => [
            'Using the built-in http module' => 'باستخدام وحدة http المدمجة',
            'Using a CSS preprocessor' => 'باستخدام معالج CSS مسبق',
            'Using a database migration' => 'باستخدام ترحيل قاعدة بيانات',
            'Using an image editor' => 'باستخدام محرر صور',
        ],
    ],
    'What is a MAC address?' => [
        'prompt' => 'ما عنوان MAC؟',
        'options' => [
            'A unique hardware identifier for a network interface' => 'معرّف مادي فريد لواجهة شبكة',
            'A logical address assigned by DHCP' => 'عنوان منطقي يخصصه DHCP',
            'A type of network cable' => 'نوع من كابلات الشبكة',
            'A web page address' => 'عنوان صفحة ويب',
        ],
    ],
    'What is a LAN?' => [
        'prompt' => 'ما الشبكة المحلية LAN؟',
        'options' => [
            'A network covering a small area such as an office' => 'شبكة تغطي مساحة صغيرة مثل مكتب',
            'A network spanning multiple countries' => 'شبكة تمتد عبر عدة دول',
            'A type of database' => 'نوع من قواعد البيانات',
            'A programming language' => 'لغة برمجة',
        ],
    ],
    'What does a switch use to forward frames within a local network?' => [
        'prompt' => 'ماذا يستخدم المبدّل لتوجيه الإطارات داخل شبكة محلية؟',
        'options' => [
            'MAC addresses' => 'عناوين MAC',
            'Domain names' => 'أسماء النطاقات',
            'Email addresses' => 'عناوين البريد الإلكتروني',
            'File names' => 'أسماء الملفات',
        ],
    ],
    'What is the main purpose of IP routing?' => [
        'prompt' => 'ما الغرض الأساسي من توجيه IP؟',
        'options' => [
            'Forwarding packets between different networks' => 'تمرير الحزم بين شبكات مختلفة',
            'Assigning MAC addresses' => 'تخصيص عناوين MAC',
            'Encrypting web traffic' => 'تشفير حركة الويب',
            'Compressing files' => 'ضغط الملفات',
        ],
    ],
    'What is a VLAN used for?' => [
        'prompt' => 'فيم تُستخدم VLAN؟',
        'options' => [
            'Logically separating devices on the same physical network' => 'فصل الأجهزة منطقياً على الشبكة المادية نفسها',
            'Increasing the physical cable length' => 'زيادة طول الكابل المادي',
            'Replacing the need for IP addresses' => 'الاستغناء عن عناوين IP',
            'Encrypting all network traffic' => 'تشفير حركة الشبكة بأكملها',
        ],
    ],
    'What is a digital sensor?' => [
        'prompt' => 'ما المستشعر الرقمي؟',
        'options' => [
            'A sensor that outputs discrete values such as on or off' => 'مستشعر ينتج قيماً منفصلة مثل التشغيل والإيقاف',
            'A sensor that outputs a continuous voltage' => 'مستشعر ينتج جهداً مستمراً متدرجاً',
            'A device that moves a motor' => 'جهاز يحرك محركاً',
            'A type of database' => 'نوع من قواعد البيانات',
        ],
    ],
    'What is an analog sensor?' => [
        'prompt' => 'ما المستشعر التناظري؟',
        'options' => [
            'A sensor that outputs a continuous range of values' => 'مستشعر ينتج نطاقاً متصلاً من القيم',
            'A sensor that only outputs 0 or 1' => 'مستشعر لا ينتج إلا 0 أو 1',
            'A device that stores data' => 'جهاز يخزن البيانات',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'What does a microcontroller do with sensor data?' => [
        'prompt' => 'كيف يتعامل المتحكم الدقيق مع بيانات المستشعر؟',
        'options' => [
            'Reads the signal and processes it in code' => 'يقرأ الإشارة ويعالجها برمجياً',
            'Stores it permanently without processing' => 'يخزنها دائماً دون معالجة',
            'Sends it to the cloud with no code at all' => 'يرسلها إلى السحابة دون أي شيفرة',
            'Converts it into a network cable' => 'يحولها إلى كابل شبكة',
        ],
    ],
    'What is a relay used for in an IoT circuit?' => [
        'prompt' => 'فيم يُستخدم المرحّل في دارة إنترنت الأشياء؟',
        'options' => [
            'Switching a higher-power load using a low-power signal' => 'تبديل حمل عالي القدرة بإشارة منخفضة القدرة',
            'Measuring temperature' => 'قياس الحرارة',
            'Storing sensor readings' => 'تخزين قراءات المستشعر',
            'Encrypting device traffic' => 'تشفير اتصالات الجهاز',
        ],
    ],
    'What is a motor an example of?' => [
        'prompt' => 'على ماذا يُعد المحرك مثالاً؟',
        'options' => [
            'An actuator' => 'مشغّل',
            'A sensor' => 'مستشعر',
            'A microcontroller' => 'متحكم دقيق',
            'A network protocol' => 'بروتوكول شبكة',
        ],
    ],
    'What is the role of IP in the TCP/IP model?' => [
        'prompt' => 'ما دور IP في نموذج TCP/IP؟',
        'options' => [
            'Addressing and routing packets between hosts' => 'عنونة الحزم وتوجيهها بين المضيفين',
            'Ensuring packets arrive in order' => 'ضمان وصول الحزم بالترتيب',
            'Encrypting the payload' => 'تشفير الحمولة',
            'Assigning MAC addresses' => 'تخصيص عناوين MAC',
        ],
    ],
    'What is a port number used for?' => [
        'prompt' => 'ما استخدام رقم المنفذ؟',
        'options' => [
            'Identifying a specific service on a host' => 'تحديد خدمة معينة على مضيف',
            'Identifying the physical cable' => 'تحديد الكابل المادي',
            'Encrypting the connection' => 'تشفير الاتصال',
            'Assigning a MAC address' => 'تخصيص عنوان MAC',
        ],
    ],
    'What is a packet?' => [
        'prompt' => 'ما الحزمة الشبكية؟',
        'options' => [
            'A unit of data sent across a network' => 'وحدة بيانات تُرسل عبر الشبكة',
            'A physical network cable' => 'كابل شبكة مادي',
            'A type of database row' => 'نوع من صفوف قاعدة البيانات',
            'A programming language' => 'لغة برمجة',
        ],
    ],
    'Which protocol guarantees ordered, reliable delivery?' => [
        'prompt' => 'أي بروتوكول يضمن التسليم الموثوق والمرتب؟',
        'options' => [
            'TCP' => 'TCP',
            'UDP' => 'UDP',
            'ICMP' => 'ICMP',
            'ARP' => 'ARP',
        ],
    ],
    'What does an IP address identify?' => [
        'prompt' => 'ماذا يحدد عنوان IP؟',
        'options' => [
            'A device on a network' => 'جهازاً على شبكة',
            'A web page' => 'صفحة ويب',
            'A database table' => 'جدول في قاعدة بيانات',
            'A file on disk' => 'ملفاً على القرص',
        ],
    ],
    'What is risk in a security context?' => [
        'prompt' => 'ما المخاطر في السياق الأمني؟',
        'options' => [
            'The likelihood and impact of a threat exploiting a vulnerability' => 'احتمال استغلال تهديد لثغرة وأثر ذلك',
            'A guaranteed attack on the network' => 'هجوم مؤكد على الشبكة',
            'A type of firewall' => 'نوع من جدران الحماية',
            'A software update' => 'تحديث برمجي',
        ],
    ],
    'What is malware?' => [
        'prompt' => 'ما البرمجيات الخبيثة؟',
        'options' => [
            'Software designed to harm a system or gain unauthorised access' => 'برامج مصممة للإضرار بنظام أو الوصول إليه دون تصريح',
            'A security patch' => 'تصحيح أمني',
            'A backup utility' => 'أداة نسخ احتياطي',
            'A network cable' => 'كابل شبكة',
        ],
    ],
    'Why should software be patched regularly?' => [
        'prompt' => 'لماذا يجب تثبيت التصحيحات البرمجية بانتظام؟',
        'options' => [
            'To close known vulnerabilities before they can be exploited' => 'لسد الثغرات المعروفة قبل استغلالها',
            'To make the interface prettier' => 'لتحسين جمال الواجهة',
            'To reduce the database size' => 'لتقليص قاعدة البيانات',
            'To increase the screen resolution' => 'لزيادة دقة الشاشة',
        ],
    ],
    'What is a zero-day vulnerability?' => [
        'prompt' => 'ما ثغرة يوم الصفر؟',
        'options' => [
            'A weakness that is exploited before a fix is available' => 'نقطة ضعف تُستغل قبل توفر إصلاح لها',
            'A vulnerability that has already been patched' => 'ثغرة أُصلحت بالفعل',
            'A type of malware scanner' => 'نوع من ماسحات البرمجيات الخبيثة',
            'A security policy document' => 'وثيقة سياسة أمنية',
        ],
    ],
    'What is the principle of least privilege?' => [
        'prompt' => 'ما مبدأ الحد الأدنى من الصلاحيات؟',
        'options' => [
            'Granting users only the access they need to do their job' => 'منح المستخدمين ما يحتاجونه لعملهم فقط',
            'Giving every user administrator rights' => 'منح كل مستخدم حقوق المسؤول',
            'Sharing one account between all users' => 'مشاركة حساب واحد بين الجميع',
            'Disabling all passwords' => 'تعطيل كل كلمات المرور',
        ],
    ],
    'What is role-based access control (RBAC)?' => [
        'prompt' => 'ما التحكم بالوصول المستند إلى الأدوار RBAC؟',
        'options' => [
            'Assigning permissions to roles rather than to individual users' => 'إسناد الصلاحيات إلى الأدوار بدلاً من الأفراد',
            'Encrypting user passwords' => 'تشفير كلمات مرور المستخدمين',
            'Backing up user accounts' => 'نسخ حسابات المستخدمين احتياطياً',
            'Logging users out automatically' => 'تسجيل خروج المستخدمين آلياً',
        ],
    ],
    'What is a permission in an access management system?' => [
        'prompt' => 'ما الصلاحية في نظام إدارة الوصول؟',
        'options' => [
            'An allowed action on a resource' => 'إجراء مسموح به على مورد',
            'A type of network cable' => 'نوع من كابلات الشبكة',
            'A database backup' => 'نسخة احتياطية لقاعدة بيانات',
            'A user password' => 'كلمة مرور مستخدم',
        ],
    ],
    'Why should each user have their own account?' => [
        'prompt' => 'لماذا يجب أن يكون لكل مستخدم حساب مستقل؟',
        'options' => [
            'So actions can be attributed and access controlled individually' => 'لنسب الأفعال إلى أصحابها وضبط وصول كل فرد',
            'To make the system run faster' => 'لتسريع النظام',
            'To reduce the number of servers' => 'لتقليل عدد الخوادم',
            'To avoid using passwords' => 'لتجنب كلمات المرور',
        ],
    ],
    'What should happen when an employee leaves an organisation?' => [
        'prompt' => 'ماذا يجب فعله عند مغادرة موظف للمؤسسة؟',
        'options' => [
            'Their account and access should be revoked promptly' => 'تعطيل حسابه وإلغاء وصوله فوراً',
            'Their account should stay active indefinitely' => 'إبقاء حسابه نشطاً إلى أجل غير محدد',
            'They should keep administrator rights' => 'احتفاظه بصلاحيات المسؤول',
            'Their password should be shared with the team' => 'مشاركة كلمة مروره مع الفريق',
        ],
    ],
    'Orders contains (customer_id, amount): (1,10), (1,20), (2,5). What does SELECT customer_id, SUM(amount) FROM orders GROUP BY customer_id return?' => [
        'prompt' => 'يحتوي جدول orders على (customer_id, amount): (1,10), (1,20), (2,5). ما ناتج SELECT customer_id, SUM(amount) FROM orders GROUP BY customer_id؟',
        'options' => [
            '(1,10), (1,20), (2,5)' => '(1,10), (1,20), (2,5)',
            '(1,30), (2,5)' => '(1,30), (2,5)',
            '(1,35), (2,35)' => '(1,35), (2,35)',
            '(1,2), (2,1)' => '(1,2), (2,1)',
        ],
    ],
    'A table has x values 10, NULL, 20. What are COUNT(*) and COUNT(x)?' => [
        'prompt' => 'في جدول قيم x هي 10 وNULL و20. ما ناتجا COUNT(*) وCOUNT(x) بالترتيب؟',
        'options' => [
            '2 and 2' => '2 و2',
            '3 and 3' => '3 و3',
            '3 and 2' => '3 و2',
            '2 and 3' => '2 و3',
        ],
    ],
    'Customers A and B exist. Only A has two orders. How many rows does a LEFT JOIN from customers to orders return, with no filters?' => [
        'prompt' => 'يوجد عميلان A وB ولدى A وحده طلبان. كم صفاً يعيد LEFT JOIN من العملاء إلى الطلبات دون تصفية؟',
        'options' => [
            '2' => '2',
            '1' => '1',
            '4' => '4',
            '3' => '3',
        ],
    ],
    'Which clause filters groups whose SUM(amount) exceeds 100 after aggregation?' => [
        'prompt' => 'أي عبارة تصفّي المجموعات التي يتجاوز فيها SUM(amount) القيمة 100 بعد التجميع؟',
        'options' => [
            'HAVING SUM(amount) > 100' => 'HAVING SUM(amount) > 100',
            'WHERE SUM(amount) > 100' => 'WHERE SUM(amount) > 100',
            'ORDER BY SUM(amount) > 100' => 'ORDER BY SUM(amount) > 100',
            'GROUP BY SUM(amount) > 100' => 'GROUP BY SUM(amount) > 100',
        ],
    ],
    'Events have a stable event_id. Duplicate imports repeat the same event_id, but different events can have equal timestamps. Which key best identifies duplicate events?' => [
        'prompt' => 'لكل حدث معرّف event_id ثابت يتكرر عند استيراده مجدداً، وقد تتساوى أوقات أحداث مختلفة. ما أفضل مفتاح لكشف التكرار؟',
        'options' => [
            'Timestamp alone' => 'الوقت وحده',
            'event_id' => 'event_id',
            'Amount alone' => 'المبلغ وحده',
            'Row position' => 'موضع الصف',
        ],
    ],
    'For values 2, 3, 3, 4, 100, what are the mean and median?' => [
        'prompt' => 'للقيم 2 و3 و3 و4 و100، ما المتوسط والوسيط بالترتيب؟',
        'options' => [
            '3 and 22.4' => '3 و22.4',
            '20 and 4' => '20 و4',
            '22.4 and 3' => '22.4 و3',
            '22.4 and 4' => '22.4 و4',
        ],
    ],
    'Two datasets have the same mean. One has a larger standard deviation. What does that indicate?' => [
        'prompt' => 'لمجموعتين المتوسط نفسه وإحداهما أكبر انحرافاً معيارياً. ماذا يعني ذلك؟',
        'options' => [
            'Its mean must be wrong' => 'لا بد أن متوسطها خاطئ',
            'It contains more rows' => 'تضم صفوفاً أكثر',
            'It has a higher median' => 'وسيطها أعلى',
            'Its values are more dispersed around the mean' => 'قيمها أكثر تشتتاً حول المتوسط',
        ],
    ],
    'A satisfaction survey is sent only to customers who renewed. What is the main concern when estimating satisfaction of all customers?' => [
        'prompt' => 'أُرسل استطلاع رضا إلى العملاء الذين جددوا اشتراكهم فقط. ما المشكلة الأساسية في تقدير رضا جميع العملاء؟',
        'options' => [
            'Selection bias from excluding non-renewers' => 'تحيز الاختيار باستبعاد من لم يجددوا',
            'Renewal guarantees a representative sample' => 'التجديد يضمن عينة ممثلة',
            'The mean cannot be calculated' => 'لا يمكن حساب المتوسط',
            'All responses must be false' => 'كل الإجابات خاطئة بالضرورة',
        ],
    ],
    'A conversion estimate rises from 20 successes in 100 independent trials to 200 in 1000, with similar sampling conditions. What usually happens to sampling uncertainty?' => [
        'prompt' => 'انتقل تقدير التحويل من 20 نجاحاً في 100 تجربة مستقلة إلى 200 في 1000 بظروف معاينة متشابهة. ماذا يحدث عادةً لعدم اليقين الناتج عن المعاينة؟',
        'options' => [
            'It must increase tenfold' => 'يزداد عشرة أضعاف حتماً',
            'It generally decreases' => 'ينخفض عموماً',
            'It becomes exactly zero' => 'يصبح صفراً تماماً',
            'It is determined only by the numerator' => 'يتحدد بالبسط وحده',
        ],
    ],
    'A diagnostic test has 90% sensitivity. Which statement follows directly?' => [
        'prompt' => 'حساسية اختبار تشخيصي 90%. ما النتيجة المباشرة لذلك؟',
        'options' => [
            '90% of positive results are true cases' => '90% من النتائج الإيجابية حالات حقيقية',
            '90% of all people have the condition' => '90% من الناس لديهم الحالة',
            '90% of people with the condition test positive' => 'نتيجة 90% ممن لديهم الحالة إيجابية',
            'The false-positive rate is 10%' => 'نسبة الإيجابيات الكاذبة 10%',
        ],
    ],
    'An age field contains -5, 25, and 40. Ages must be non-negative. What is the most defensible first action?' => [
        'prompt' => 'يحتوي حقل العمر على ‎-5 و25 و40، ولا يُقبل العمر السالب. ما الإجراء الأول الأكثر تبريراً؟',
        'options' => [
            'Replace -5 with 0 automatically' => 'استبدال ‎-5 بصفر آلياً',
            'Delete the entire table' => 'حذف الجدول كله',
            'Assume -5 is a valid age' => 'افتراض أن ‎-5 عمر صالح',
            'Flag -5 and investigate the source before choosing a correction' => 'تمييز القيمة ‎-5 وفحص مصدرها قبل اختيار التصحيح',
        ],
    ],
    'Order rows repeat because of an import error. A unique order_id is available. What should guide deduplication?' => [
        'prompt' => 'تكررت صفوف الطلبات بسبب خطأ استيراد ويوجد معرّف فريد order_id. ما أساس إزالة التكرار؟',
        'options' => [
            'The documented order_id uniqueness rule' => 'قاعدة تفرّد order_id الموثقة',
            'Delete every row sharing a customer' => 'حذف كل صفوف العميل نفسه',
            'Keep only the largest order' => 'إبقاء أكبر طلب فقط',
            'Round all amounts' => 'تقريب جميع المبالغ',
        ],
    ],
    'Income is missing much more often for high-income respondents. What is unsafe to assume?' => [
        'prompt' => 'يغيب الدخل عن إجابات مرتفعي الدخل بمعدل أكبر بكثير. أي افتراض غير آمن؟',
        'options' => [
            'The missingness pattern should be investigated' => 'ينبغي دراسة نمط الفقد',
            'The missing values are a completely random subset' => 'القيم المفقودة عينة عشوائية تماماً',
            'An imputation method needs justification' => 'طريقة تعويض القيم تحتاج إلى تبرير',
            'Sensitivity analysis may be useful' => 'قد يفيد تحليل الحساسية',
        ],
    ],
    'A pipeline receives dates 03/04/2026 from sources using both DD/MM and MM/DD. What is safest?' => [
        'prompt' => 'تصل تواريخ مثل 03/04/2026 من مصادر تستخدم DD/MM وMM/DD. ما الأسلم؟',
        'options' => [
            'Always use the machine locale' => 'استخدام الإعداد المحلي للجهاز دائماً',
            'Sort the text and infer the format' => 'فرز النص واستنتاج الصيغة',
            'Parse using each source\'s documented format' => 'قراءة التاريخ حسب الصيغة الموثقة لكل مصدر',
            'Replace all dates with today\'s date' => 'استبدال كل التواريخ بتاريخ اليوم',
        ],
    ],
    'A valid transaction is far larger than the rest. What should happen before removing it as an outlier?' => [
        'prompt' => 'معاملة صحيحة أكبر بكثير من البقية. ماذا ينبغي فعله قبل استبعادها كقيمة شاذة؟',
        'options' => [
            'Remove it because it affects the mean' => 'حذفها لأنها تؤثر في المتوسط',
            'Replace it with the median without logging' => 'استبدالها بالوسيط دون توثيق',
            'Delete all large transactions' => 'حذف كل المعاملات الكبيرة',
            'Check provenance and whether it belongs to the analysis population' => 'فحص مصدرها وانتمائها إلى مجتمع التحليل',
        ],
    ],
    'Which chart is usually most suitable for monthly revenue over two years?' => [
        'prompt' => 'ما الرسم الأنسب عادةً لعرض الإيراد الشهري لسنتين؟',
        'options' => [
            'A line chart with ordered months' => 'رسم خطي بأشهر مرتبة',
            'A pie chart with 24 slices' => 'رسم دائري من 24 قطاعاً',
            'A map without geographic data' => 'خريطة دون بيانات جغرافية',
            'An unordered word cloud' => 'سحابة كلمات غير مرتبة',
        ],
    ],
    'A bar chart compares 98 and 100 with a vertical axis beginning at 97. What is the main risk?' => [
        'prompt' => 'يقارن رسم أعمدة بين 98 و100 بمحور رأسي يبدأ من 97. ما الخطر الأساسي؟',
        'options' => [
            'It hides the category names automatically' => 'إخفاء أسماء الفئات تلقائياً',
            'It exaggerates the visual difference in bar lengths' => 'المبالغة بصرياً في فرق أطوال الأعمدة',
            'It changes the underlying values' => 'تغيير القيم الأصلية',
            'It guarantees a causal conclusion' => 'ضمان استنتاج سببي',
        ],
    ],
    'Which plot best shows the distribution and skew of a numeric variable?' => [
        'prompt' => 'ما أفضل رسم لإظهار توزيع متغير عددي والتوائه؟',
        'options' => [
            'A pie chart of row numbers' => 'رسم دائري لأرقام الصفوف',
            'A network diagram' => 'رسم تخطيطي للشبكة',
            'A histogram with justified bin widths' => 'مدرج تكراري بعروض فئات مبررة',
            'A decorative gauge' => 'مؤشر للزينة',
        ],
    ],
    'Two groups have similar point estimates but wide confidence intervals. What should a chart show?' => [
        'prompt' => 'لمجموعتين تقديرات نقطية متقاربة وفترات ثقة واسعة. ماذا ينبغي للرسم إظهاره؟',
        'options' => [
            'Only the larger estimate' => 'التقدير الأكبر فقط',
            'Only a red or green winner label' => 'علامة فائز حمراء أو خضراء فقط',
            'A claim that the groups are equal' => 'ادعاء تساوي المجموعتين',
            'The estimates and their uncertainty intervals' => 'التقديرات وفترات عدم اليقين المحيطة بها',
        ],
    ],
    'A sales chart combines amounts in USD and EUR without conversion. What must be addressed before comparing heights?' => [
        'prompt' => 'يجمع رسم مبيعات مبالغ بالدولار واليورو دون تحويل. ما المطلوب قبل مقارنة الارتفاعات؟',
        'options' => [
            'Convert to a common currency using a stated basis or separate the units clearly' => 'التحويل لعملة موحدة وفق أساس معلن أو فصل الوحدات بوضوح',
            'Use a brighter color' => 'استخدام لون أسطع',
            'Remove the legend' => 'إزالة مفتاح الرسم',
            'Sort alphabetically' => 'الترتيب أبجدياً',
        ],
    ],
    'Ice cream sales and drowning incidents rise together in summer. What conclusion is justified from this observation alone?' => [
        'prompt' => 'ترتفع مبيعات المثلجات وحوادث الغرق معاً صيفاً. ما الاستنتاج المبرر من هذه الملاحظة وحدها؟',
        'options' => [
            'Ice cream causes drowning' => 'المثلجات تسبب الغرق',
            'They are associated; season may be a confounder' => 'يوجد ارتباط وقد يكون الموسم عاملاً مربكاً',
            'Drowning causes all ice cream sales' => 'الغرق يسبب كل مبيعات المثلجات',
            'There is no possible third variable' => 'لا يمكن وجود متغير ثالث',
        ],
    ],
    'Campaign A has 20 purchases from 100 visits and B has 30 from 300. Which has the higher observed conversion rate?' => [
        'prompt' => 'حققت الحملة A عشرين عملية شراء من 100 زيارة وB ثلاثين من 300. أيهما أعلى في معدل التحويل المرصود؟',
        'options' => [
            'B at 30%' => 'الحملة B بنسبة 30%',
            'They are both 20%' => 'كلتاهما 20%',
            'A at 20%, compared with B at 10%' => 'الحملة A بنسبة 20% مقابل 10% للحملة B',
            'B because it has more purchases' => 'الحملة B لأن مشترياتها أكثر',
        ],
    ],
    'An overall conversion rate improves while rates within both device groups decline. What should be investigated?' => [
        'prompt' => 'تحسن معدل التحويل العام بينما انخفض في كلتا مجموعتي الأجهزة. ماذا ينبغي فحصه؟',
        'options' => [
            'Assume the data are impossible' => 'افتراض استحالة البيانات',
            'Delete device categories' => 'حذف فئات الأجهزة',
            'Conclude every group improved' => 'استنتاج تحسن كل مجموعة',
            'Changes in the proportions of traffic across device groups' => 'تغير نسب الزيارات بين مجموعات الأجهزة',
        ],
    ],
    'Before estimating whether a new onboarding flow improves retention, what should be specified first?' => [
        'prompt' => 'قبل تقدير أثر خطوات تعريفية جديدة على الاحتفاظ بالمستخدمين، ماذا نحدد أولاً؟',
        'options' => [
            'The retention definition, population, observation window, and comparison design' => 'تعريف الاحتفاظ والمجتمع وفترة الرصد وتصميم المقارنة',
            'The desired positive result' => 'النتيجة الإيجابية المرغوبة',
            'Only a dashboard color' => 'لون لوحة التحكم فقط',
            'A rule to exclude all users who leave' => 'قاعدة تستبعد كل من يغادر',
        ],
    ],
    'A classifier is evaluated on records used to fit it. What is the main concern?' => [
        'prompt' => 'قُيّم مصنّف على سجلات استُخدمت لتدريبه. ما الخطر الأساسي؟',
        'options' => [
            'Training data always contain no signal' => 'بيانات التدريب تخلو دائماً من المعلومات المفيدة',
            'Performance may be optimistic compared with unseen data' => 'قد يكون تقدير الأداء متفائلاً مقارنة ببيانات جديدة',
            'Accuracy becomes a causal effect' => 'تتحول الدقة إلى أثر سببي',
            'A larger chart fixes the problem' => 'رسم أكبر يحل المشكلة',
        ],
    ],
];
