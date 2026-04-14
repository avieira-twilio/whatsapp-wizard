<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TwilioAccount extends Model
{
    protected $fillable = ['user_id', 'account_sid', 'auth_token', 'friendly_name', 'connected_at'];

    protected $hidden = ['auth_token'];

    protected function casts(): array
    {
        return [
            'auth_token'   => 'encrypted',
            'connected_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
