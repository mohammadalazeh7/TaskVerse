<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'action', 'model_type', 'model_id', 'meta'];

    // المستخدم الذي قام بالنشاط
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // polymorphic relation للنموذج المرتبط بالنشاط
    public function subject()
    {
        return $this->morphTo('model');
    }
}
