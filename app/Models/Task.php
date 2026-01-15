<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes; // SoftDelete للحفاظ على سجل المهام بعد حذفها

    protected $fillable = [
        'group_id',
        'creator_id',
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'completed_by',
        'recurring',
    ];

    // منشئ المهمة
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    // المجموعة المرتبطة بالمهمة
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    // المهام الفرعية
    public function subtasks()
    {
        return $this->hasMany(Subtask::class);
    }

    // المستخدمين المكلفين بالمهمة
    public function assignments()
    {
        return $this->hasMany(TaskAssignment::class);
    }
}
