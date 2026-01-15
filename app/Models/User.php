<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail; // المستخدم يمكنه تسجيل الدخول
use Illuminate\Database\Eloquent\Factories\HasFactory; // يدعم الإشعارات
use Illuminate\Database\Eloquent\SoftDeletes; // لتوليد البيانات التجريبية
use Illuminate\Foundation\Auth\User as Authenticatable; // دعم الحذف المنطقي
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable; // استخدام الـ traits
    // use SoftDeletes; // ممكن تفعله إذا أردت الحذف المنطقي

    // الحقول القابلة للتعديل جماعيًا
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'avatar',
        'bio',
        'google_id',
        'github_id',
        'status',
        'last_login_at',
        'is_verified',
        'email_verified_at',
    ];

    // الحقول اللي تُخفي عند التحويل إلى JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // التحويلات التلقائية للحقول
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
    ];

    // علاقة One-to-Many مع المهام التي أنشأها المستخدم
    public function tasks()
    {
        return $this->hasMany(Task::class, 'creator_id'); // المستخدم هو منشئ المهمة
    }

    // علاقة Many-to-Many مع المجموعات عبر جدول group_members
    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_members')
            ->withPivot('role', 'joined_at') // يضيف بيانات الدور وتاريخ الانضمام
            ->withTimestamps();
    }

    // علاقة One-to-Many مع المهام المكلف بها المستخدم
    public function assignedTasks()
    {
        return $this->hasMany(TaskAssignment::class, 'user_id'); // المهام التي تم تعيينها للمستخدم
    }
}
