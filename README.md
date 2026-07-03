# 🎓 منصة التسجيل الطلابي - Student Registration Platform

منصة تعليمية حديثة لإدارة الكورسات والاشتراكات للطلاب والمسؤولين.

<div align="center">
  <img src="https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 11" />
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2" />
  <img src="https://img.shields.io/badge/Tailwind-CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS" />
  <img src="https://img.shields.io/badge/SQLite-Ready-003B57?style=for-the-badge&logo=sqlite&logoColor=white" alt="SQLite" />
  <img src="https://img.shields.io/badge/العربية-مدعومة-4F46E5?style=for-the-badge" alt="Arabic Supported" />
</div>

---

## ✨ المميزات الرئيسية

- 🔐 **مصادقة آمنة**: نظام تسجيل دخول متقدم باستخدام Laravel Breeze
- 👥 **أدوار متعددة**: نظام إدارة متكامل لكل من الطلاب والمسؤولين
- 📚 **إدارة الكورسات**: إنشاء وعرض وإدارة الكورسات بسهولة
- ✍️ **نظام التسجيل**: تسجيل الطلاب في الكورسات وإدارة الاشتراكات
- 🌍 **دعم اللغة العربية**: واجهة كاملة باللغة العربية مع دعم RTL
- 📱 **تصميم متجاوب**: واجهة سلسة على جميع الأجهزة
- 🎨 **تصميم عصري**: استخدام Tailwind CSS لتصميم احترافي وحديث

---

## 🚀 البدء السريع

### المتطلبات
- PHP 8.2 أو أعلى
- Composer
- Node.js و NPM
- قاعدة بيانات SQLite أو MySQL
- Laravel 11

### خطوات التثبيت

1. **الذهاب إلى مجلد المشروع**
```bash
cd c:\wamp64\www\student-registration
```

2. **تثبيت اعتماديات PHP**
```bash
composer install
```

3. **تثبيت اعتماديات Node**
```bash
npm install
```

4. **إنشاء ملف البيئة**
```bash
copy .env.example .env
```

5. **إنشاء مفتاح التطبيق**
```bash
php artisan key:generate
```

6. **إعداد قاعدة البيانات**
```bash
php artisan migrate
php artisan db:seed
```

7. **بناء الأصول (CSS/JS)**
```bash
npm run dev
```

8. **تشغيل خادم التطوير**
```bash
php artisan serve
```

افتح المتصفح على: `http://127.0.0.1:8000`

---

## 👤 بيانات الدخول الاختبارية

> **🔐 استخدم هذه البيانات لتسجيل الدخول واختبار المنصة فوراً**

### حساب الإدارة
```
البريد الإلكتروني: admin@example.com
كلمة المرور:      12345678
الدور:            مسؤول (Admin)
```

### حساب الطالب (عادي)
```
البريد الإلكتروني: student@example.com
كلمة المرور:      12345678
الدور:            طالب (Student)
```

**ملاحظة**: استخدم أي من الحسابين أعلاه للدخول واختبار النظام. كل حساب لديه واجهة خاصة به.

---

## 👤 بيانات الدخول الاختبارية (جدول)

### حساب الإدارة
| الحقل | القيمة |
|------|--------|
| البريد الإلكتروني | admin@example.com |
| كلمة المرور | 12345678 |
| الدور | مسؤول (Admin) |

### حساب الطالب
| الحقل | القيمة |
|------|--------|
| البريد الإلكتروني | student@example.com |
| كلمة المرور | 12345678 |
| الدور | طالب (Student) |

---

## 📋 الكورسات المتاحة

| الكود | اسم الكورس | الوحدات | السعة |
|------|-----------|--------|------|
| CS101 | البرمجة | 3 | 30 |
| DS201 | علم البيانات | 4 | 25 |
| UX301 | التصميم وواجهة المستخدم | 3 | 20 |
| MB401 | التواصل الفعال | 2 | 40 |
| AI501 | الذكاء الاصطناعي | 4 | 15 |
| PM601 | إدارة المشاريع | 3 | 35 |

---

## 🏗️ هيكل المشروع

```
student-registration/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── CourseController.php         # إدارة الكورسات
│   │   │   ├── EnrollmentController.php     # إدارة الاشتراكات
│   │   │   └── Admin/
│   │   │       └── AdminDashboardController.php
│   │   └── Requests/
│   │       └── EnrollmentRequest.php
│   ├── Models/
│   │   ├── User.php                        # نموذج المستخدم
│   │   ├── Course.php                      # نموذج الكورس
│   │   └── Enrollment.php                  # نموذج الاشتراك
│   └── Policies/
│       └── EnrollmentPolicy.php
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── app.blade.php               # تخطيط التطبيق
│   │   │   └── guest.blade.php             # تخطيط الضيوف
│   │   ├── courses/
│   │   │   ├── index.blade.php             # قائمة الكورسات
│   │   │   └── show.blade.php              # تفاصيل الكورس
│   │   ├── enrollments/
│   │   │   └── index.blade.php             # قائمة الاشتراكات
│   │   ├── dashboard.blade.php             # لوحة الطالب
│   │   ├── admin/
│   │   │   └── dashboard.blade.php         # لوحة الإدارة
│   │   ├── auth/
│   │   │   ├── login.blade.php
│   │   │   └── register.blade.php
│   │   └── welcome.blade.php               # الصفحة الرئيسية
│   ├── css/
│   │   └── app.css
│   └── js/
│       └── app.js
├── database/
│   ├── migrations/                         # ترحيلات قاعدة البيانات
│   ├── factories/                          # مصانع البيانات
│   └── seeders/                            # مولدات البيانات
├── routes/
│   ├── web.php                             # مسارات الويب
│   └── auth.php                            # مسارات المصادقة
├── config/                                 # ملفات التكوين
└── public/
    └── index.php                           # نقطة الدخول
```

---

## 🔧 الميزات الرئيسية

### 1. نظام التسجيل والدخول
- ✅ تسجيل مستخدمين جدد
- ✅ تسجيل دخول آمن
- ✅ إدارة الجلسات
- ✅ تحديد الأدوار تلقائيًا

### 2. لوحة تحكم الطالب
- ✅ عرض الكورسات المتاحة
- ✅ التسجيل في الكورسات
- ✅ عرض الاشتراكات الحالية
- ✅ إلغاء التسجيل من الكورسات

### 3. لوحة تحكم الإدارة
- ✅ عرض إحصائيات المنصة
- ✅ عرض عدد المستخدمين والكورسات والاشتراكات
- ✅ الوصول السريع للإدارة

### 4. إدارة الكورسات
- ✅ عرض قائمة الكورسات
- ✅ عرض تفاصيل الكورس
- ✅ معلومات عن السعة والمسجلين

---

## 🧪 الاختبارات

تشغيل جميع الاختبارات:
```bash
php artisan test
```

تشغيل اختبار محدد:
```bash
php artisan test tests/Feature/Auth/RoleBasedRedirectTest.php
```

تشغيل مع التفاصيل:
```bash
php artisan test --verbose
```

---

## 🛠️ التكنولوجيا المستخدمة

| التقنية | الإصدار | الوصف |
|--------|--------|-------|
| **Laravel** | 11 | إطار عمل PHP الحديث |
| **PHP** | 8.2+ | لغة البرمجة |
| **Breeze** | Latest | نظام المصادقة |
| **Tailwind CSS** | 3 | إطار عمل CSS |
| **Vite** | Latest | أداة البناء |
| **SQLite** | 3 | قاعدة البيانات (تطوير) |
| **MySQL** | 5.7+ | قاعدة البيانات (إنتاج) |
| **Blade** | Latest | محرك القوالب |

---

## 📝 التطوير

### أوامر مفيدة

```bash
# إنشاء نموذج جديد مع المكونات
php artisan make:model ModelName -mcr

# إنشاء ترحيل جديد
php artisan make:migration create_table_name

# إنشاء seeders
php artisan make:seeder TableNameSeeder

# تنظيف الكاش
php artisan cache:clear
php artisan config:clear

# عرض جميع المسارات
php artisan route:list

# بناء الأصول للإنتاج
npm run build
```

### ملفات التكوين المهمة

- `.env` - متغيرات البيئة
- `config/app.php` - إعدادات التطبيق
- `config/database.php` - إعدادات قاعدة البيانات
- `tailwind.config.js` - إعدادات Tailwind
- `vite.config.js` - إعدادات Vite

---

## 🌐 المسارات المتاحة

| المسار | الوصف |
|--------|-------|
| `/` | الصفحة الرئيسية |
| `/courses` | قائمة الكورسات |
| `/courses/{id}` | تفاصيل الكورس |
| `/enrollments` | قائمة اشتراكاتي |
| `/admin` | لوحة الإدارة (للمسؤولين فقط) |
| `/login` | صفحة تسجيل الدخول |
| `/register` | صفحة التسجيل |
| `/dashboard` | لوحة الطالب |

---

## 📦 نسخة الإنتاج

لتجهيز المشروع للإنتاج:

```bash
# تثبيت الاعتماديات (بدون أدوات التطوير)
composer install --no-dev

# بناء الأصول
npm run build

# مسح الكاش
php artisan config:cache
php artisan route:cache
php artisan view:cache

# تحسين الأداء
php artisan optimize
```

---

## 🐛 حل المشاكل الشائعة

### ✅ تم إصلاح: الصفحة الفارغة عند فتح الكورسات
- **المشكلة**: عدم إمكانية الضيوف رؤية الكورسات
- **الحل**: السماح للضيوف بعرض الكورسات بدون تسجيل دخول

### ✅ تم إصلاح: خطأ عند إلغاء الاشتراك
- **المشكلة**: فشل حذف الاشتراك
- **الحل**: التحقق من صلاحيات المستخدم بشكل صحيح

### ✅ تم تحسين: وضوح الخط
- **المشكلة**: الخط غير واضح على الخلفيات
- **الحل**: استخدام خطوط أثقل وألوان أكثر تباينًا

### إذا كنت تواجه مشاكل أخرى:
```bash
# إعادة تعيين قاعدة البيانات
php artisan migrate:fresh --seed

# تنظيف الكاش
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# التحقق من السجلات
tail -f storage/logs/laravel.log
```

---

## 📞 الدعم والمساعدة

في حالة واجهتك مشاكل:
1. ✅ تأكد من تثبيت جميع الاعتماديات
2. ✅ تحقق من ملف `.env` والإعدادات
3. ✅ شغّل `php artisan migrate:fresh --seed` لإعادة تعيين قاعدة البيانات
4. ✅ تحقق من سجلات الأخطاء في `storage/logs/`

---

## 📄 الترخيص

هذا المشروع مرخص تحت رخصة MIT.

---

## 👨‍💻 المساهمة

نرحب بمساهماتك! يرجى:
1. إنشاء فرع جديد
2. إجراء التغييرات
3. إرسال طلب دمج

---

**تم الإنشاء بـ ❤️ باستخدام Laravel 11 و Tailwind CSS**

آخر تحديث: 2026-07-03 ✨

ثم في ملف .env:
```env
DB_CONNECTION=sqlite
DB_DATABASE=/path/to/database/database.sqlite
```

### 4) تشغيل الهجرات والبيانات التجريبية
```bash
php artisan migrate:fresh --seed
```

### 5) تشغيل التطبيق
```bash
php artisan serve
```

افتح المتصفح على:
```text
http://127.0.0.1:8000
```

## 🐳 التشغيل باستخدام Docker

```bash
docker-compose up --build
```

## ✅ الاختبارات

```bash
php artisan test
```

## 🔌 API

### قائمة الكورسات
```bash
curl http://127.0.0.1:8000/api/courses
```

### تفاصيل كورس معين
```bash
curl http://127.0.0.1:8000/api/courses/1
```

## 📁 هيكل المشروع

```text
app/Http/Controllers    # Controllers الرئيسية
app/Models              # Models مثل Course, Enrollment, User
resources/views         # واجهات Blade
routes/web.php          # Routes الويب
routes/api.php          # Routes الـ API
database/migrations    # ملفات الهجرات
tests                   # اختبارات التطبيق
```

## � جاهز للنشر

للنشر على Render أو Railway، تأكد من:
- تعيين متغيرات البيئة المناسبة
- استخدام قاعدة بيانات مناسبة مثل PostgreSQL أو MySQL
- تشغيل migrations
- تشغيل composer install

## �📄 الترخيص

هذا المشروع مفتوح المصدر ومتاح تحت رخصة MIT.
