<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInquiry extends Model
{
    protected $table = 'contact_inquiries';

    protected $fillable = ['name', 'email', 'phone', 'inquiry_type', 'message', 'mail_sent'];

    protected $casts = ['mail_sent' => 'boolean'];
}
