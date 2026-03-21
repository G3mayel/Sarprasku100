<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable (['report_id', 'photo_path', 'uploaded_at'])]
class ReportPhoto extends Model
{
    public $timestamps = false;

    public function report()
    {
        return $this->belongsTo(Report::class, 'report_id');
    }
}
