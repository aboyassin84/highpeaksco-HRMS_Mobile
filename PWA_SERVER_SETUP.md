# رفع PWA والإشعارات على السيرفر

نفّذ نفس التغييرات على النسخة المرفوعة. الشرط الأساسي: الموقع يعمل على **HTTPS**.

## 1) ارفع هذه الملفات/المجلدات

ملفات جديدة:

- `public/manifest.json`
- `public/sw.js`
- `public/offline.html`
- `public/js/pwa-gate.js`
- `public/pwa/` (كل الأيقونات)
- `public/.htaccess`
- `resources/views/partials/pwa-head.blade.php`
- `resources/views/partials/pwa-gate.blade.php`
- `app/Http/Controllers/PwaController.php`
- `app/Support/PwaUrl.php`
- `app/Http/Controllers/Employee/PushController.php`
- `app/Services/WebPushService.php`
- `app/Console/Commands/GenerateVapidKeys.php`
- `app/Console/Commands/SendTestPush.php`
- `database/sql/portal_push_notifications.sql`
- `database/migrations/2026_11_06_180000_create_portal_push_notification_tables.php`
- `scripts/generate-pwa-icons.php` (اختياري)

ملفات معدّلة:

- `resources/views/layouts/app.blade.php`
- `resources/views/employee/login.blade.php`
- `resources/views/employee/change-password.blade.php`
- `routes/web.php`
- `app/Http/Middleware/VerifyCsrfToken.php`
- `config/services.php`
- `config/pwa.php`
- `composer.json`
- `composer.lock`

## 2) قاعدة البيانات

على MySQL السيرفر نفّذ:

```sql
-- محتوى الملف
```

الملف: `database/sql/portal_push_notifications.sql`

أو محلياً/على السيرفر إن كان migrate متاحاً:

```bash
php artisan migrate
```

## 3) الحزمة ومفاتيح VAPID

```bash
composer install
php artisan pwa:vapid
```

أضف الناتج إلى `.env` على السيرفر (لا ترفع المفتاح الخاص داخل الكود):

```
VAPID_PUBLIC_KEY=...
VAPID_PRIVATE_KEY=...
VAPID_SUBJECT=mailto:admin@your-domain.com
```

ثم:

```bash
php artisan config:clear
```

إن كانت الاستضافة لا تشغّل `composer`، ارفع مجلد `vendor` بعد `composer install` محلياً.

تحتاج PHP إلى OpenSSL. مكتبة Web Push تعمل أفضل مع امتداد `gmp` إن وُجد.

## 4) تجربة الإرسال

بعد تثبيت التطبيق على جهاز الموظف وتفعيل الإشعارات وتسجيل الدخول:

```bash
php artisan pwa:test-push {employee_id}
```

## 5) بعد هذا الإصلاح على highpeaksco.com

الصفحات تعمل من `/HRMS_Mobile/` والملفات الثابتة من `/HRMS_Mobile/public/`. لذلك لا تعتمد على `public/manifest.json` فقط.

بعد الرفع تأكد أن هذين الرابطين يفتحان:

- `https://highpeaksco.com/HRMS_Mobile/manifest.webmanifest`
- `https://highpeaksco.com/HRMS_Mobile/sw.js`

ثم من Chrome على الكمبيوتر: Application → Service Workers → Unregister للعامل القديم على `/HRMS_Mobile/public` ثم حدّث الصفحة بقوة.

على آيفون استخدم Safari فقط (Chrome على iOS لا يثبّت PWA).

## 6) ما لن يظهر بعد على السيرفر حتى تبنيه في HRMS

- صفحة المدير لاختيار مشروع/قسم/موظفين
- تقرير من وصل/فتح/قرأ (الجداول جاهزة: `portal_notifications` و `portal_notification_recipients`)
