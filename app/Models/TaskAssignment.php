<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskAssignment extends Model
{
    use HasFactory;

    protected $fillable = ['task_id', 'user_id', 'assigned_by', 'status', 'assigned_at', 'completed_at'];

    // المهمة
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    // المستخدم المكلف
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // من قام بالتعيين
    public function assigner()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
