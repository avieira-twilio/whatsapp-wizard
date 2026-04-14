<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isIsv(): bool
    {
        return $this->role === 'isv';
    }

    public function twilioAccount()
    {
        return $this->hasOne(TwilioAccount::class);
    }

    public function onboardingSteps()
    {
        return $this->hasMany(OnboardingStep::class);
    }

    public function whatsappSenders()
    {
        return $this->hasMany(WhatsappSender::class);
    }

    public function businessProfile()
    {
        return $this->hasOne(BusinessProfile::class);
    }

    public function messageTemplates()
    {
        return $this->hasMany(MessageTemplate::class);
    }
}
