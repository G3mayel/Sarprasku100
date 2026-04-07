<?php
// ============================================================
// File: app/Models/Report.php
// ============================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

// BUG FIX: Hapus 'assigned_admin_id' dari fillable (tidak ada di migration)
#[Fillable([
    'student_id',
    'category_id',
    'title',
    'location',
    'description',
    'status',
    'admin_notes',
    'completed_at',
])]
class Report extends Model
{
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // BUG FIX: nama relasi tetap 'photo' — pastikan eager load di controller pakai 'photo'
    public function photo()
    {
        return $this->hasMany(ReportPhoto::class);
    }

    // BUG FIX: nama relasi 'statusHistory' (camelCase) agar bisa dipakai ->load('statusHistory')
    public function statusHistory()
    {
        return $this->hasMany(ReportStatusHistory::class);
    }
}

