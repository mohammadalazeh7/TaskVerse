<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subtask extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['task_id', 'title', 'is_completed'];

    // المهمة الرئيسية
    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
