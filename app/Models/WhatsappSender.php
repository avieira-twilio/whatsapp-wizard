<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappSender extends Model
{
    protected $fillable = ['user_id', 'phone_number', 'twilio_sid', 'waba_id', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
