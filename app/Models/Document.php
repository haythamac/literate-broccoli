<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['title', 'description', 'status', 'category', 'uploaded_by', 'attachment'])]
class Document extends Model
{
    public function users()
    {
        return $this->belongsTo(User::class);
    }

    public function download()
    {
        $extension = pathinfo($this->attachment, PATHINFO_EXTENSION);
        return Storage::disk('local')->download($this->attachment, $this->title . '.' . $extension);
    }
}
