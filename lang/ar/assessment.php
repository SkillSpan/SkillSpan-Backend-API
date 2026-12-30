<?php

// Match the frozen prompt and each original option independently of display order.
return [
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
];
