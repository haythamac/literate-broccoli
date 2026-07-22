<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'status', 'category', 'uploaded_by', 'attachment'])]
class Document extends Model
{
    public function users()
    {
        return $this->belongsTo(User::class);
    }
}
