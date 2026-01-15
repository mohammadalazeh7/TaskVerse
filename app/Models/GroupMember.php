<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GroupMember extends Model
{
    use HasFactory, SoftDeletes; // لحفظ سجل العضوية بعد الحذف

    protected $fillable = ['group_id', 'user_id', 'role', 'joined_at', 'role_changed_at'];

    // العضو
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // المجموعة
    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
