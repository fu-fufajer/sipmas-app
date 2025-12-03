<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Response extends Model
{
    use SoftDeletes;

    protected $fillable = ['complaint_id', 'officer_id', 'response_text', 'response_date'];

    public function user() {
        return $this->belongsTo(User::class, 'officer_id', 'id');
    }

    public function complaint() {
        return $this->belongsTo(Complaint::class);
    }
}
