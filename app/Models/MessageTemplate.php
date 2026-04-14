<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageTemplate extends Model
{
    protected $fillable = ['user_id', 'name', 'category', 'language', 'body', 'meta_status', 'twilio_sid'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
