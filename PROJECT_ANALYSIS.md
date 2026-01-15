## 📋 وثيقة تحليل نظام TaskVerse 

### جاهزة للتنفيذ – Laravel + Blade

---

## 1️⃣ الملخص التنفيذي (Executive Summary)

**TaskVerse** هو نظام متكامل لإدارة المهام التعاونية، يهدف إلى مساعدة الأفراد والفرق على تنظيم العمل، توزيع المهام، تتبع الإنجاز، والتواصل الفوري داخل بيئة واحدة.

**يتيح النظام:**

* تنظيم العمل الفردي والجماعي.
* تتبع حالة الإنجاز للمهام.
* التواصل الفوري بين أعضاء المجموعات.
* إدارة المهام والمجموعات ضمن بيئة واحدة.
* بناء على **Laravel** (Backend) و **Blade Templates** (Frontend).
* يعتمد على بنية **Clean Architecture** لفصل المسؤوليات، مما يسهل التوسع والصيانة.

---

## 2️⃣ نطاق المشروع والأهداف (Business Scope & Objectives)

### أهداف النظام

* رفع إنتاجية الأفراد والفرق.
* توحيد إدارة المهام والتواصل في منصة واحدة.
* تحقيق شفافية عالية في توزيع المسؤوليات.
* تسهيل المتابعة وإعداد التقارير.

### أنواع المستخدمين (Actors)

* **Guest**: زائر غير مسجل.
* **User**: مستخدم مسجل.
* **Group Member**: عضو في مجموعة.
* **Group Admin**: إداري مجموعة.
* **Group Owner**: مالك المجموعة.

---

## 3️⃣ المتطلبات الوظيفية (Functional Requirements)

### نظام المصادقة (Authentication)

* تسجيل مستخدم عبر البريد وكلمة المرور.
* تسجيل الدخول والخروج.
* OTP للتحقق من الهوية.
* تسجيل الدخول عبر OAuth (Google/GitHub).

### الملف الشخصي (Profile Management)

* تعديل البيانات الشخصية.
* تغيير الصورة الشخصية.
* حذف الحساب.

### إدارة المجموعات (Groups)

* إنشاء وتعديل المجموعات.
* إدارة الأعضاء والأدوار (Owner, Admin, Member).
* إرسال واستقبال دعوات الانضمام.

### إدارة المهام (Tasks)

* إنشاء مهمة فردية أو جماعية.
* تحديد أولوية وتاريخ الاستحقاق.
* تعيين المهام لمستخدمين متعددين.
* تتبع حالة كل مكلف.
* إنشاء مهام فرعية.

### الدردشة (Chat)

* إرسال رسائل فورية.
* دعم الرسائل النصية والمرفقات.

### الإشعارات (Notifications)

* إشعار عند تعيين مهمة، وصول رسالة، أو الانضمام لمجموعة.

---

## 4️⃣ المعمارية التقنية (System Architecture)

### النمط المعماري المعتمد

```
Controller → FormRequest/DTO → Service → Repository(Contracts \ Eloquent) → Event → Listener → Job → Notification → Blade View
```

**مزايا النمط:**

* فصل المسؤوليات بشكل واضح.
* دعم عمليات الخلفية (Jobs) والأحداث (Events).
* عرض النتائج النهائية في Blade.
* جميع الحقول والفواصل الزمنية (timestamps) لتتبع النشاط.
* دعم **Soft Delete** و **Indexes** على المفاتيح الأجنبية لتحسين الأداء.
* تصميم قابل للتوسع لدعم ميزات مستقبلية.

### تدفق الطلب

1. Controller يستقبل الطلب.
2. FormRequest/DTO يتحقق من البيانات ويجهزها.
3. Service Layer يحتوي منطق العمل ويستدعي Repository.
4. Repository يتعامل مع قاعدة البيانات.
5. Event يُطلق عند الحاجة.
6. Listener يستجيب للأحداث.
7. Job يقوم بالعمليات الثقيلة في الخلفية.
8. Notification لإشعار المستخدم.
9. Blade View لعرض النتائج.

---

## 5️⃣ تصميم قاعدة البيانات (Database Design – Complete & Optimized)

### جدول `users`

| الحقل             | النوع                                       | الغرض                               |
| ----------------- | ------------------------------------------- | ----------------------------------- |
| id                | bigint PK                                   | المفتاح الأساسي لكل مستخدم          |
| name              | string                                      | اسم المستخدم للعرض                  |
| email             | string unique                               | البريد الإلكتروني للتسجيل والمصادقة |
| phone_number      | string nullable unique                      | رقم الهاتف لاستخدام                 |
| password          | string                                      | كلمة المرور مشفرة                   |
| avatar            | string nullable                             | صورة المستخدم                       |
| bio               | string nullable                             | نبذة شخصية                          |
| google_id         | string nullable                             | OAuth تسجيل دخول Google             |
| github_id         | string nullable                             | OAuth تسجيل دخول GitHub             |
| is_verified       | boolean default false                       | حالة التحقق من الحساب               |
| email_verified_at | timestamp nullable                          | وقت تحقق البريد                     |
| remember_token    | string nullable                             | جلسة تذكرني                         |
| last_login_at     | timestamp nullable                          | آخر تسجيل دخول                      |
| status            | enum(active/inactive/banned) default active | حالة الحساب                         |
| created_at        | timestamp                                   | وقت الإنشاء                         |
| updated_at        | timestamp                                   | وقت التحديث                         |

* **Soft Delete:** لا (يتم استخدام `status`).
* **Indexes:** على `email` و `phone_number`.

---

### جدول `groups`

| الحقل       | النوع                | الغرض                    |
| ----------- | -------------------- | ------------------------ |
| id          | bigint PK            | المفتاح الأساسي          |
| owner_id    | bigint FK → users    | مالك المجموعة            |
| name        | string               | اسم المجموعة             |
| slug        | string unique        | رابط URL فريد            |
| description | text nullable        | وصف المجموعة             |
| avatar      | string nullable      | صورة رمزية               |
| privacy     | enum(public/private) | خصوصية المجموعة          |
| is_active   | boolean default true | تفعيل/تعطيل المجموعة     |
| archived_at | timestamp nullable   | أرشفة المجموعة بدل حذفها |
| created_at  | timestamp            | وقت الإنشاء              |
| updated_at  | timestamp            | وقت التحديث              |

* **Soft Delete:** استخدم `archived_at`.
* **Indexes:** على `owner_id`, `slug`.

---

### جدول `group_members`

| الحقل           | النوع                    | الغرض               |
| --------------- | ------------------------ | ------------------- |
| id              | bigint PK                | المفتاح الأساسي     |
| group_id        | bigint FK → groups       | المجموعة            |
| user_id         | bigint FK → users        | العضو               |
| role            | enum(owner/admin/member) | دور العضو           |
| joined_at       | timestamp                | وقت الانضمام        |
| role_changed_at | timestamp nullable       | وقت آخر تغيير للدور |
| created_at      | timestamp                | وقت الإنشاء         |
| updated_at      | timestamp                | وقت التحديث         |

* **Soft Delete:** للحفاظ على سجل العضوية.
* **Indexes:** على `group_id`, `user_id`.

---

### جدول `group_invitations`

| الحقل         | النوع                           | الغرض                           |
| ------------- | ------------------------------- | ------------------------------- |
| id            | bigint PK                       | المعرف الأساسي للدعوة           |
| group_id      | bigint FK → groups              | المجموعة المعنية بالدعوة        |
| inviter_id    | bigint FK → users               | المستخدم الذي أرسل الدعوة       |
| invitee_id    | bigint FK → users nullable      | المستخدم المدعو (إن كان مسجلًا) |
| invitee_email | string nullable                 | بريد المدعو (إن لم يكن مسجلًا)  |
| status        | enum(pending/accepted/rejected) | حالة الدعوة                     |
| expires_at    | timestamp nullable              | تاريخ انتهاء صلاحية الدعوة      |
| created_at    | timestamp                       | وقت الإنشاء                     |
| updated_at    | timestamp                       | وقت التحديث                     |

* يمنع تكرار الدعوات لنفس البريد داخل نفس المجموعة.

---

### جدول `tasks`

| الحقل        | النوع                               | الغرض                   |
| ------------ | ----------------------------------- | ----------------------- |
| id           | bigint PK                           | المفتاح الأساسي         |
| group_id     | bigint FK → groups nullable         | المجموعة المرتبطة       |
| creator_id   | bigint FK → users                   | منشئ المهمة             |
| title        | string                              | عنوان المهمة            |
| description  | text nullable                       | وصف المهمة              |
| status       | enum(pending/in_progress/completed) | حالة المهمة             |
| priority     | enum(low/medium/high)               | أولوية المهمة           |
| due_date     | timestamp nullable                  | موعد الاستحقاق          |
| completed_by | bigint FK → users nullable          | من أنهى المهمة          |
| recurring    | boolean default false               | مهام متكررة             |
| created_at   | timestamp                           | وقت الإنشاء             |
| updated_at   | timestamp                           | وقت التحديث             |
| deleted_at   | timestamp nullable                  | حذف منطقي (Soft Delete) |

* **Soft Delete:** مهم للحفاظ على سجل المهام.
* **Indexes:** على `group_id`, `creator_id`, `status`, `priority`.

---

### جدول `subtasks`

| الحقل        | النوع              | الغرض                |
| ------------ | ------------------ | -------------------- |
| id           | bigint PK          | المعرف الأساسي       |
| task_id      | bigint FK → tasks  | المهمة الرئيسية      |
| title        | string             | عنوان المهمة الفرعية |
| is_completed | boolean            | حالة الإنجاز         |
| created_at   | timestamp          | وقت الإنشاء          |
| updated_at   | timestamp          | وقت التحديث          |
| deleted_at   | timestamp nullable | حذف منطقي            |

---

### جدول `task_assignments`

| الحقل        | النوع                                        | الغرض           |
| ------------ | -------------------------------------------- | --------------- |
| id           | bigint PK                                    | المفتاح الأساسي |
| task_id      | bigint FK → tasks                            | المهمة          |
| user_id      | bigint FK → users                            | المستخدم المكلف |
| assigned_by  | bigint FK → users                            | من عين المهمة   |
| status       | enum(pending/in_progress/completed/rejected) | حالة المكلف     |
| assigned_at  | timestamp                                    | وقت التعيين     |
| completed_at | timestamp nullable                           | وقت الإنجاز     |
| created_at   | timestamp                                    | وقت الإنشاء     |
| updated_at   | timestamp                                    | وقت التحديث     |

* **Indexes:** على `task_id`, `user_id`, `status`.

---

### جدول `messages`

| الحقل      | النوع                       | الغرض              |
| ---------- | --------------------------- | ------------------ |
| id         | bigint PK                   | المفتاح الأساسي    |
| sender_id  | bigint FK → users           | مرسل الرسالة       |
| group_id   | bigint FK → groups nullable | المجموعة (إن وجدت) |
| content    | text                        | نص الرسالة         |
| created_at | timestamp                   | وقت الإنشاء        |
| updated_at | timestamp                   | وقت التحديث        |
| deleted_at | timestamp nullable          | حذف منطقي          |

---

### جدول `comments`

| الحقل            | النوع              | الغرض                   |
| ---------------- | ------------------ | ----------------------- |
| id               | bigint PK          | المفتاح الأساسي         |
| user_id          | bigint FK → users  | صاحب التعليق            |
| commentable_id   | bigint             | polymorphic target id   |
| commentable_type | string             | polymorphic target type |
| content          | text               | نص التعليق              |
| created_at       | timestamp          | وقت الإنشاء             |
| updated_at       | timestamp          | وقت التحديث             |
| deleted_at       | timestamp nullable | حذف منطقي               |

---

### جدول `attachments`

| الحقل           | النوع              | الغرض                   |
| --------------- | ------------------ | ----------------------- |
| id              | bigint PK          | المفتاح الأساسي         |
| attachable_id   | bigint             | polymorphic target id   |
| attachable_type | string             | polymorphic target type |
| file_path       | string             | مسار الملف              |
| file_type       | string             | نوع الملف               |
| created_at      | timestamp          | وقت الإنشاء             |
| updated_at      | timestamp          | وقت التحديث             |
| deleted_at      | timestamp nullable | حذف منطقي               |

---

### جدول `notifications`

| الحقل      | النوع              | الغرض             |
| ---------- | ------------------ | ----------------- |
| id         | bigint PK          | المفتاح الأساسي   |
| user_id    | bigint FK → users  | المستخدم المستقبل |
| type       | string             | نوع الإشعار       |
| data       | json               | بيانات الإشعار    |
| read_at    | timestamp nullable | وقت القراءة       |
| created_at | timestamp          | وقت الإنشاء       |
| updated_at | timestamp          | وقت التحديث       |

---

### جدول `friend_requests`

| الحقل       | النوع                           | الغرض           |
| ----------- | ------------------------------- | --------------- |
| id          | bigint PK                       | المفتاح الأساسي |
| sender_id   | bigint FK → users               | صاحب الطلب      |
| receiver_id | bigint FK → users               | المستقبل        |
| status      | enum(pending/accepted/rejected) | حالة الطلب      |
| created_at  | timestamp                       | وقت الإنشاء     |
| updated_at  | timestamp                       | وقت التحديث     |
| deleted_at  | timestamp nullable              | حذف منطقي       |

---

### جدول `friendships`

| الحقل      | النوع              | الغرض           |
| ---------- | ------------------ | --------------- |
| id         | bigint PK          | المفتاح الأساسي |
| user_id    | bigint FK → users  | المستخدم الأول  |
| friend_id  | bigint FK → users  | المستخدم الثاني |
| created_at | timestamp          | وقت الإنشاء     |
| updated_at | timestamp          | وقت التحديث     |
| deleted_at | timestamp nullable | حذف منطقي       |

---

### جدول `activity_logs`

| الحقل         | النوع             | الغرض                   |
| ------------- | ----------------- | ----------------------- |
| id            | bigint PK         | المفتاح الأساسي         |
| user_id       | bigint FK → users | صاحب النشاط             |
| action        | string            | وصف النشاط              |
| loggable_id   | bigint            | polymorphic target id   |
| loggable_type | string            | polymorphic target type |
| created_at    | timestamp         | وقت الإنشاء             |
| updated_at    | timestamp         | وقت التحديث             |

---

### جدول `otp_codes`

| الحقل      | النوع              | الغرض                   |
| ---------- | ------------------ | ----------------------- |
| id         | bigint PK          | المعرف الأساسي          |
| user_id    | bigint FK → users  | المستخدم المرتبط بالكود |
| code       | string             | رمز OTP                 |
| expires_at | timestamp          | انتهاء صلاحية الرمز     |
| used_at    | timestamp nullable | وقت استخدام الرمز       |
| created_at | timestamp          | وقت الإنشاء             |
| updated_at | timestamp          | وقت التحديث             |

* يمنع إعادة استخدام الرمز عبر `used_at`.
* يدعم SMS / Email OTP.

---

## 6️⃣ العلاقات بين الجداول (Relationships)

* **One-to-Many:**

  * User → Tasks (creator)
  * User → TaskAssignments
  * Group → Tasks
  * Task → Subtasks
  * Task → Comments

* **Many-to-Many:**

  * Users ↔ Groups (group_members)
  * Users ↔ Tasks (task_assignments)
  * Users ↔ Users (friendships)

* **Polymorphic:**

  * Comments → Tasks, Messages, Groups
  * Attachments → Tasks, Messages, Groups
  * ActivityLogs → أي نموذج

* **Self-referencing:**

  * Users ↔ Users (friendships)

---

## 7️⃣ خطة التنفيذ العملية

1. إنشاء الـModels مع العلاقات (User, Group, Task, Subtask, TaskAssignment).
2. بناء الـRepositories للتعامل مع البيانات.
3. تطوير الـServices مع منطق العمل.
4. Controllers + FormRequest/DTO لاستقبال والتحقق من البيانات.
5. Event → Listener → Job → Notification للأحداث المهمة مثل تعيين المهام أو إرسال الرسائل.
6. Views (Blade Templates) لعرض البيانات والتفاعل مع المستخدم.
7. اختبارات لكل خطوة قبل الانتقال للخطوة التالية.

---
resources/
└─ views/
   ├─ layouts/
   │  └─ app.blade.php         ← Layout الرئيسي
   ├─ components/
   │  ├─ navbar.blade.php      ← شريط الأعلى
   │  ├─ sidebar.blade.php     ← القائمة الجانبية
   │  ├─ alert.blade.php       ← رسائل النجاح/الخطأ
   │  ├─ footer.blade.php      ← الفوتر
   │  ├─ task-card.blade.php   ← كروت المهام
   │  └─ group-card.blade.php  ← كروت المجموعات
   ├─ auth/
   │  ├─ login.blade.php
   │  ├─ register.blade.php
   │  ├─ forgot-password.blade.php
   │  ├─ reset-password.blade.php
   │  ├─ verify-otp.blade.php
   │  └─ verify.blade.php
   ├─ dashboard/
   │  ├─ index.blade.php       ← الصفحة الرئيسية للمستخدم
   │  ├─ my-tasks.blade.php
   │  └─ my-groups.blade.php
   │  └─ stats.blade.php
   ├─ groups/
   │  ├─ index.blade.php       ← قائمة المجموعات
   │  └─ show.blade.php        ← تفاصيل مجموعة
   │  └─ create.blade.php       
   │  └─ edit.blade.php      
   ├─ tasks/
   │  ├─ show.blade.php        ← تفاصيل مهمة
   │  ├─ create.blade.php      ← إنشاء مهمة جديدة
   │  └─ edit.blade.php        ← تعديل مهمة
   │  └─ index.blade.php      ← All tasks
   ├─ chat/
   │  ├─ index.blade.php       ← قائمة الدردشات
   │  └─ group.blade.php       ← دردشة مجموعة
   ├─ notifications/
   │  └─ index.blade.php       ← عرض الإشعارات
   └─ profile/
      ├─ show.blade.php
      └─ edit.blade.php
      └─ change-password.blade.php

