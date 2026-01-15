
# 2️⃣ إنشاء الملفات باستخدام Artisan

### 2.1 Controllers

```bash
# Auth
php artisan make:controller Auth/RegisterController
php artisan make:controller Auth/LoginController
php artisan make:controller Auth/OTPController

# Dashboard
php artisan make:controller Dashboard/DashboardController

# Groups
php artisan make:controller Groups/Grou
# Profile
php artisan make:controller Profile/ProfileController
```

---

### 2.2 FormRequests / DTOs

```bash
php artisan make:request Auth/RegisterRequest
php artisan make:request Auth/LoginRequest
php artisan make:request Tasks/StoreTaskRequest
php artisan make:request Tasks/UpdateTaskRequest
php artisan make:request Groups/StoreGroupRequest
```

> لاحقًا يمكن إضافة DTOs بنفس المجلد Requests أو مجلد جديد `app/DTOs`.

---

### 2.3 Services

> Services لا يوجد لها أمر Artisan، فقط تنشئ مجلد `app/Services/` ثم تنشئ الملفات يدويًا:

```
app/Services/AuthService.php
app/Services/GroupService.php
app/Services/TaskService.php
app/Services/MessageService.php
app/Services/NotificationService.php
app/Services/ProfileService.php
```

---

### 2.4 Repositories

```
app/Repositories/UserRepository.php
app/Repositories/GroupRepository.php
app/Repositories/TaskRepository.php
app/Repositories/MessageRepository.php
app/Repositories/NotificationRepository.php
app/Repositories/Contracts/UserRepositoryInterface.php
```

> لاحقًا يمكن إضافة Contracts لكل Repository إذا حاب تنفذ الـ Dependency Injection.

---

### 2.5 Events

```bash
php artisan make:event UserRegistered
php artisan make:event TaskAssigned
php artisan make:event MessageSent
php artisan make:event UserJoinedGroup
```

---

### 2.6 Listeners

```bash
php artisan make:listener SendOTPNotification --event=UserRegistered
php artisan make:listener SendTaskAssignedNotification --event=TaskAssigned
php artisan make:listener SendMessageNotification --event=MessageSent
```

---

### 2.7 Jobs

```bash
php artisan make:job SendEmailJob
php artisan make:job SendPushNotificationJob
```

---

### 2.8 Notifications

```bash
php artisan make:notification TaskAssignedNotification
php artisan make:notification MessageReceivedNotification
```

---

### 2.9 Blade Views

```
resources/views/auth/login.blade.php
resources/views/auth/register.blade.php
resources/views/auth/verify.blade.php
resources/views/dashboard/index.blade.php
resources/views/groups/index.blade.php
resources/views/groups/create.blade.php
resources/views/tasks/index.blade.php
resources/views/tasks/create.blade.php
resources/views/messages/chat.blade.php
resources/views/notifications/index.blade.php
resources/views/profile/edit.blade.php
resources/views/layouts/app.blade.php
```

---

# 3️⃣ تسلسل العمل حسب التحليل

1. **Repository** → كل تفاعل مع قاعدة البيانات.
2. **Service** → كل Business Logic / خطوات العمل.
3. **FormRequest/DTO** → Validation للـ HTTP Request.
4. **Controller** → ينسق بين Request و Service و Response.
5. **Event** → يعلن أن حدث مهم حصل.
6. **Listener** → ينفذ رد الفعل المطلوب عند الحدث.
7. **Job** → ينفذ المهام الثقيلة في الخلفية (إرسال إيميل، SMS).
8. **Notification** → الإشعار النهائي للمستخدم.
9. **Blade View** → عرض النتائج على المستخدم.

---

إذا تحب، أقدر أحضّر لك **كود جاهز لكل ملف أول مرحلة (User/Auth: تسجيل، تسجيل دخول، تسجيل خروج + OTP)** مع **تعليقات لكل سطر**، بحيث يكون كل شيء **جاهز للنسخ واللصق والعمل**.

تحب أعمله لك هلق؟













### ######################################################### ###


# 🗺️ خريطة طريق عملية لمشروع TaskVerse – Laravel + Blade

---

## **المرحلة 1: إعداد البيئة الأساسية**

1. إنشاء مشروع Laravel جديد:

```bash
composer create-project laravel/laravel taskverse
```

2. إعداد قاعدة البيانات في `.env`:

```env
DB_DATABASE=taskverse
DB_USERNAME=root
DB_PASSWORD=
```

3. تشغيل السيرفر:

```bash
php artisan serve
```

4. إنشاء جدول للـ queue (Jobs):

```bash
php artisan queue:table
php artisan migrate
php artisan queue:work
```

5. تثبيت Breeze أو Jetstream للمصادقة (اختياري):

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
```

---

## **المرحلة 2: الموديلات والعلاقات**

1. إنشاء الموديلات مع ميجريشن (لو لم تفعل مسبقًا):

```bash
php artisan make:model Task -m
php artisan make:model Group -m
# وهكذا لكل موديل
```

2. إضافة **العلاقات داخل الموديلات**:

   * One-to-Many
   * Many-to-Many
   * Polymorphic
   * Self-Referencing

3. تشغيل الميجريشن:

```bash
php artisan migrate
```

---

## **المرحلة 3: FormRequests للتحقق من البيانات**

1. إنشاء FormRequest لكل عملية إنشاء/تحديث:

```bash
php artisan make:request StoreTaskRequest
php artisan make:request UpdateTaskRequest
php artisan make:request StoreGroupRequest
```

2. تحديد **rules** لكل حقل داخل Request.

---

## **المرحلة 4: Services + Repositories**

1. إنشاء Service لكل مجال عمل:

```bash
php artisan make:service TaskService
php artisan make:service GroupService
```

2. إنشاء Repository لكل موديل:

```bash
php artisan make:repository TaskRepository
php artisan make:repository GroupRepository
```

3. **Service** يحتوي على منطق العمل (مثلاً: assign task)
4. **Repository** يحتوي على استعلامات قاعدة البيانات فقط.

---

## **المرحلة 5: Controllers**

1. إنشاء Controller لكل وحدة عمل:

```bash
php artisan make:controller TaskController
php artisan make:controller GroupController
```

2. داخل Controller:

   * استدعاء FormRequest للتحقق من البيانات
   * استدعاء Service لتنفيذ منطق العمل
   * إعادة النتائج للـ Blade View

---

## **المرحلة 6: Events + Listeners + Jobs**

1. مثال: عند تعيين مهمة لمستخدم

```bash
php artisan make:event TaskAssigned
php artisan make:listener SendTaskAssignedNotification --event=TaskAssigned
php artisan make:job SendEmailJob
```

2. **Event** → يُطلق عند وقوع الحدث
3. **Listener** → يتعامل مع الحدث
4. **Job** → ينفذ العمليات الثقيلة بالخلفية (إرسال إيميل، إشعار)

---

## **المرحلة 7: Notifications**

1. إنشاء Notifications لكل حدث:

```bash
php artisan make:notification TaskAssignedNotification
```

2. أنواع الإشعارات:

   * Database Notification
   * Email Notification
   * Push Notification

---

## **المرحلة 8: Blade Views**

1. إنشاء Layout أساسي:

```
resources/views/layouts/app.blade.php
```

2. إنشاء صفحات:

   * Dashboard
   * Tasks (Index, Create, Edit, Show)
   * Groups (Index, Create, Edit, Show)
   * Messages
   * Notifications
3. استخدام Components لإعادة الاستخدام (Card, Modal, Navbar).

---

## **المرحلة 9: اختبارات الكود (Testing)**

1. Unit Tests لكل Service:

```bash
php artisan make:test TaskServiceTest --unit
```

2. Feature Tests لكل Controller:

```bash
php artisan make:test TaskControllerTest
```

3. التأكد أن كل وظيفة تعمل بدون أخطاء.

---

## **المرحلة 10: مراقبة الأداء وتحسينه**

1. استخدام **Indexes** لتحسين استعلامات DB.
2. استخدام **Cache** للبيانات التي تتكرر.
3. مراقبة أداء الـ Queue و Jobs.
4. تحسين استعلامات Eloquent عند الحاجة.

---

### ✅ ملخص المراحل:

| المرحلة | النتيجة                                   |
| ------- | ----------------------------------------- |
| 1       | بيئة مشروع جاهزة + DB + Queue             |
| 2       | الموديلات + العلاقات + ميجريشن            |
| 3       | FormRequests للتحقق من البيانات           |
| 4       | Services + Repositories لفصل المنطق عن DB |
| 5       | Controllers للتعامل مع Requests و Views   |
| 6       | Events/Listeners/Jobs لمعالجة الخلفية     |
| 7       | Notifications لكل حدث مهم                 |
| 8       | Blade Views لواجهة المستخدم               |
| 9       | Tests لضمان جودة الكود                    |
| 10      | Performance Monitoring & Optimization     |

---

Controller
→ FormRequest / DTO
→ Service
→ Repository (Contracts + Eloquent)
→ Event
→ Listener
→ Job
→ Notification
→ Blade View

الترتيب الصحيح لكتابة الملفات (مهندس محترف)

نكتب عكس التدفق حتى ما نكسر أي طبقة:

1️⃣ Repository
2️⃣ Service
3️⃣ FormRequest
4️⃣ Controller
5️⃣ Event
6️⃣ Listener
7️⃣ Job
8️⃣ Notification
9️⃣ Blade


🏗️ ترتيب العمل العملي
Repository → Service → FormRequest/DTO → Controller → Event → Listener → Job → Notification → Blade


السبب:

Repository: يتعامل مباشرة مع DB → الأساس لكل شيء.

Service: يحتوي منطق العمل → Business logic.

FormRequest: يتحقق من صحة البيانات.

Controller: نقطة الدخول HTTP → ينسّق بين Request و Service و Response.

Event → Listener → Job → Notification: للـ side effects (إشعارات، رسائل، مهام خلفية).

Blade: العرض النهائي للمستخدم.



رائع 👌
هلق دخلنا **لبّ الهندسة**، وهذا السؤال إذا فهمته صح → كل مشروع بعده رح يكون سهل.

رح أشرح لك **كل طبقة**:

* شو دورها
* شو تكتب فيها
* كيف تعرف إنك كتبت الشي الصح
* شو *ممنوع* تكتبه فيها

بدون كود، فهم 100% أولًا.

---

# 🧱 المعمارية المطلوبة (من التحليل)

```
Controller
→ FormRequest / DTO
→ Service
→ Repository (Contract + Eloquent)
→ Event
→ Listener
→ Job
→ Notification
→ Blade View
```

فكّر فيها كـ **خط إنتاج (Factory)**
كل مرحلة إلها وظيفة وحدة فقط.

---

# 1️⃣ Controller

## 🎯 شو وظيفته؟

**نقطة الدخول من HTTP**

يعني:

* يستقبل Request
* يستدعي الطبقات اللي تحته
* يرجّع Response أو View

### ✍️ شو تكتب فيه؟

* استدعاء FormRequest
* استدعاء Service
* redirect / view / json

### ❌ شو ممنوع؟

* Validation
* استعلامات DB
* منطق عمل
* if/else كبيرة

### 🧠 سؤال تتحقق فيه:

> هل لو غيرت الواجهة (API بدل Blade) بتتأثر؟
> إذا نعم → كتبت شي غلط.

---

# 2️⃣ FormRequest / DTO

## 🎯 شو وظيفته؟

**حارس البوابة**

يتأكد إن البيانات:

* صحيحة
* آمنة
* مسموحة لهذا المستخدم

### ✍️ شو تكتب فيه؟

* rules
* authorize
* messages (اختياري)
* تهيئة البيانات (casting)

### ❌ شو ممنوع؟

* منطق عمل
* حفظ DB
* إرسال إيميل

### 🧠 سؤال:

> هل هذا الملف ممكن أستعمله بنفس الطريقة لو جاني الطلب من API؟
> إذا نعم → صح.

---

# 3️⃣ Service

## 🎯 شو وظيفته؟

**العقل (Business Logic)**

هنا القرار:

* شو يصير
* بأي ترتيب
* شو يتفعل

### ✍️ شو تكتب فيه؟

* register user
* assign task
* accept invitation
* verify otp

### ❌ شو ممنوع؟

* Request
* Response
* Blade
* Auth::attempt مباشرة (يفضل عبر Repository)

### 🧠 سؤال:

> لو حدا طلب نفس العملية من CLI أو Job، بقدر أستعملها؟
> إذا نعم → ممتاز.

---

# 4️⃣ Repository (Contract + Eloquent)

## 🎯 شو وظيفته؟

**التعامل مع قاعدة البيانات فقط**

### ✍️ شو تكتب فيه؟

* create
* update
* find
* delete
* queries

### ❌ شو ممنوع؟

* if business
* validation
* events
* notifications

### 🧠 Contract ليش؟

لحتى:

* تغيّر Eloquent بـ API
* تعمل Mock بالاختبارات

---

# 5️⃣ Event

## 🎯 شو وظيفته؟

**إعلان إن شي صار**

مثال:

* UserRegistered
* TaskAssigned
* MessageSent

### ✍️ شو تكتب فيه؟

* البيانات اللي صارت
* لا منطق

### ❌ شو ممنوع؟

* إرسال إيميل
* DB
* if/else

### 🧠 سؤال:

> هل هذا حدث ممكن أكتر من شي يهتم فيه؟
> إذا نعم → Event صح.

---

# 6️⃣ Listener

## 🎯 شو وظيفته؟

**رد الفعل على الحدث**

### ✍️ شو تكتب فيه؟

* تشغيل Job
* إرسال Notification
* تسجيل ActivityLog

### ❌ شو ممنوع؟

* منطق معقّد
* عمليات ثقيلة

### 🧠 سؤال:

> لو عطّلته، الحدث الأساسي لسه شغال؟
> إذا نعم → Listener صح.

---

# 7️⃣ Job

## 🎯 شو وظيفته؟

**الشغل الثقيل بالخلفية**

### ✍️ شو تكتب فيه؟

* إرسال بريد
* إرسال SMS
* Push Notification
* عمليات طويلة

### ❌ شو ممنوع؟

* Request
* Session
* Blade

### 🧠 سؤال:

> لو استغرق 10 ثواني، هل رح يعلّق المستخدم؟
> إذا لا → Job صح.

---

# 8️⃣ Notification

## 🎯 شو وظيفته؟

**طريقة إيصال الرسالة**

### ✍️ شو تكتب فيه؟

* محتوى الإشعار
* mail / database / push

### ❌ شو ممنوع؟

* Business logic
* DB writes غير الإشعار

---

# 9️⃣ Blade View

## 🎯 شو وظيفته؟

**العرض فقط**

### ✍️ شو تكتب فيه؟

* HTML
* Components
* loops بسيطة

### ❌ شو ممنوع؟

* Queries
* Logic
* Auth checks معقدة

---

# 🧠 كيف تعرف شو تكتب بأي ملف؟

اسأل حالك هذا السؤال الواحد:

> **"هل هذا القرار يخص HTTP؟ DB؟ Business؟ Reaction؟ Background؟ عرض؟"**

| السؤال             | المكان       |
| ------------------ | ------------ |
| هل البيانات صحيحة؟ | FormRequest  |
| ماذا يحدث؟         | Service      |
| كيف أحفظ؟          | Repository   |
| شو صار؟            | Event        |
| شو نعمل بعده؟      | Listener     |
| هل ثقيل؟           | Job          |
| كيف أخبر المستخدم؟ | Notification |
| كيف أعرض؟          | Blade        |
| كيف أستقبل الطلب؟  | Controller   |

---

# 🧭 الآن شو الخطوة العملية؟

بما أنك بدك تمشي **حسب التحليل حرفيًا**:

📌 **نبدأ بـ Use Case واحد فقط**:

## 👉 User Registration

وسننفذه بهذه الملفات:

1. UserRepository
2. OTPCodeRepository
3. AuthService::register()
4. RegisterRequest
5. RegisterController
6. UserRegistered Event
7. SendOtp Listener
8. SendOtp Job
9. OtpNotification
10. register.blade.php

---




php artisan make:controller  DashboardController
php artisan make:controller  GroupsController
php artisan make:controller  ProfileController
php artisan make:controller  TasksController
php artisan make:controller  ChatController
php artisan make:controller  NotificationController