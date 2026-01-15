<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    use HasFactory;

    protected $fillable = ['file_path', 'attachable_id', 'attachable_type'];

    // polymorphic relation لأي كائن يمكن إرفاق ملف به
    public function attachable()
    {
        return $this->morphTo();
    }
}
