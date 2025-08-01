<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailOtpModel extends Model
{
    protected $table = 'email_otp';
    protected $fillable = [
        'email',
        'otp',
        'expire_at'
    ];
}
