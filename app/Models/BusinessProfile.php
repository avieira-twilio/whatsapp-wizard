<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProfile extends Model
{
    protected $fillable = ['user_id', 'display_name', 'description', 'logo_path', 'address'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
