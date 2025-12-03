<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Report extends Model
{
    use SoftDeletes;

    protected $fillable = ['admin_id', 'report_title', 'report_content'];

    public function admin()
    {
        // untuk tabel yang menggunakan FK gunakan ini
        return $this->belongsTo(User::class);
    }
}
