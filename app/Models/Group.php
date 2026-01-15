<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Group extends Model
{
    use HasFactory, SoftDeletes; // SoftDeletes لإمكانية أرشفة المجموعة بدل حذفها

    protected $fillable = [
        'owner_id',
        'name',
        'slug',
        'description',
        'avatar',
        'privacy',
        'is_active',
        'archived_at',
    ];

    // علاقة One-to-Many مع أعضاء المجموعة
    public function members()
    {
        return $this->hasMany(GroupMember::class);
    }

    // علاقة Many-to-Many مع المستخدمين
    public function users()
    {
        return $this->belongsToMany(User::class, 'group_members')
            ->withPivot('role', 'joined_at')
            ->withTimestamps();
    }

    // علاقة One-to-Many مع المهام المرتبطة بالمجموعة
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    // مالك المجموعة
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
