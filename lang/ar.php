<?php
/**
 * Arabic strings (D-Q24). Same keys as en.php; each area has its own block.
 */

return [
    // common
    'common.app_name'             => 'منصة إدارة الوظائف والتدريب',
    'common.back_home'            => 'العودة إلى الرئيسية',
    'common.error_403.title'      => 'الوصول مرفوض',
    'common.error_403.message'    => 'ليست لديك صلاحية لفتح هذه الصفحة.',
    'common.error_404.title'      => 'الصفحة غير موجودة',
    'common.error_404.message'    => 'الصفحة التي طلبتها غير موجودة أو تمت إزالتها.',
    'common.error_413.title'      => 'البيانات كبيرة جدًا',
    'common.error_413.message'    => 'حجم البيانات التي أرسلتها أكبر من المسموح.',
    'common.error_500.title'      => 'حدث خطأ ما',
    'common.error_500.message'    => 'حدث خطأ من جهتنا. حاول مرة أخرى لاحقًا.',
    'common.form_expired.title'   => 'انتهت صلاحية النموذج',
    'common.form_expired.message' => 'انتهت صلاحية هذا النموذج. افتح الصفحة من جديد وأعد المحاولة.',
    'common.skip_to_content'      => 'الانتقال إلى المحتوى',
    'common.language_name'        => 'العربية',
    'common.close'                => 'إغلاق',
    'common.cancel'               => 'إلغاء',
    'common.confirm'              => 'تأكيد',
    'common.fix_errors'           => 'صحّح الحقول المحددة.',
    'common.request_failed'       => 'تعذّر إكمال الطلب. تحقق من الاتصال وحاول مرة أخرى.',
    'common.optional'             => '(اختياري)',
    'common.choose'               => 'اختر…',
    'common.pages'                => 'الصفحات',
    'common.previous_page'        => 'الصفحة السابقة',
    'common.next_page'            => 'الصفحة التالية',

    // nav
    'nav.menu'                 => 'القائمة',
    'nav.home'                 => 'الرئيسية',
    'nav.browse'               => 'تصفّح الوظائف / التدريب',
    'nav.login'                => 'تسجيل الدخول',
    'nav.register'             => 'إنشاء حساب',
    'nav.logout'               => 'تسجيل الخروج',
    'nav.student_dashboard'    => 'لوحة الطالب',
    'nav.saved_jobs'           => 'الوظائف المحفوظة',
    'nav.student_profile'      => 'الملف الشخصي وإدارة السير الذاتية',
    'nav.student_applications' => 'طلباتي وحالتها',
    'nav.company_dashboard'    => 'لوحة الشركة',
    'nav.company_profile'      => 'ملف الشركة',
    'nav.manage_posts'         => 'إدارة إعلانات الوظائف',
    'nav.applicants'           => 'عرض المتقدّمين وتحديث الحالة',
    'nav.admin_dashboard'      => 'لوحة مدير النظام',
    'nav.manage_users'         => 'إدارة المستخدمين',
    'nav.manage_companies'     => 'إدارة الشركات',
    'nav.manage_applications'  => 'إدارة طلبات التقديم',

    // public
    'public.browse.filters'        => 'البحث في الإعلانات وتصفيتها',
    'public.browse.search'         => 'البحث بالعنوان',
    'public.browse.type'           => 'النوع',
    'public.browse.all_types'      => 'كل الأنواع',
    'public.browse.category'       => 'الفئة',
    'public.browse.all_categories' => 'كل الفئات',
    'public.browse.location'       => 'الموقع',
    'public.browse.all_locations'  => 'كل المواقع',
    'public.browse.submit'         => 'بحث',
    'public.browse.count'          => 'عدد الإعلانات: {count}',
    'public.browse.none'           => 'لا توجد إعلانات تطابق بحثك.',
    'public.browse.deadline'       => 'آخر موعد للتقديم: {date}',

    // auth
    'auth.login_required' => 'سجّل الدخول للمتابعة.',
    'auth.suspended'      => 'حسابك موقوف، لذلك لا يمكنك تسجيل الدخول.',

    // validation
    'validation.required'        => 'هذا الحقل مطلوب.',
    'validation.invalid'         => 'هذه القيمة غير صالحة.',
    'validation.min'             => 'الحد الأدنى لعدد الأحرف هو {min}.',
    'validation.max'             => 'الحد الأقصى لعدد الأحرف هو {max}.',
    'validation.email'           => 'أدخل بريدًا إلكترونيًا صالحًا.',
    'validation.phone'           => 'أدخل من 7 إلى 20 رقمًا، ويمكن أن تبدأ بعلامة +.',
    'validation.url'             => 'أدخل رابطًا كاملًا يبدأ بـ http:// أو https://.',
    'validation.date'            => 'أدخل تاريخًا صالحًا.',
    'validation.date_from_today' => 'يجب أن يكون التاريخ اليوم أو بعده.',
    'validation.option'          => 'اختر أحد الخيارات المتاحة.',
    'validation.same'            => 'كلمتا المرور غير متطابقتين.',
    'validation.password'        => 'استخدم 8 أحرف على الأقل، منها حرف كبير (مثل A) وحرف صغير (مثل a) ورقم (0-9) ورمز خاص.',
    'validation.password_max'    => 'كلمة المرور طويلة جدًا. استخدم كلمة أقصر.',
    'validation.file_required'   => 'اختر ملفًا.',
    'validation.file_size'       => 'يجب ألا يتجاوز حجم الملف {max} ميغابايت.',
    'validation.file_failed'     => 'تعذّر رفع الملف. حاول مرة أخرى.',
    'validation.file_name'       => 'اسم الملف غير صالح أو طويل جدًا.',
    'validation.cv_type'         => 'يجب أن تكون السيرة الذاتية ملف PDF أو DOCX.',
    'validation.logo_type'       => 'يجب أن يكون الشعار صورة JPG أو PNG أو WEBP.',

    // status (applications)
    'status.submitted'    => 'تم التقديم',
    'status.under_review' => 'قيد المراجعة',
    'status.interview'    => 'مقابلة',
    'status.accepted'     => 'مقبول',
    'status.rejected'     => 'مرفوض',

    // type (posts)
    'type.job'        => 'وظيفة',
    'type.internship' => 'تدريب',

    // post_status
    'post_status.open'   => 'مفتوح',
    'post_status.closed' => 'مغلق',

    // city
    'city.tripoli'  => 'طرابلس',
    'city.benghazi' => 'بنغازي',
    'city.misrata'  => 'مصراتة',
    'city.zawiya'   => 'الزاوية',
    'city.zliten'   => 'زليتن',
    'city.khoms'    => 'الخمس',
    'city.sirte'    => 'سرت',
    'city.sabha'    => 'سبها',
    'city.bayda'    => 'البيضاء',
    'city.tobruk'   => 'طبرق',
    'city.derna'    => 'درنة',
    'city.gharyan'  => 'غريان',
    'city.remote'   => 'عن بُعد',
];
