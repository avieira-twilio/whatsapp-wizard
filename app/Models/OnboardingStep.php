<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnboardingStep extends Model
{
    protected $fillable = ['user_id', 'step', 'status', 'metadata', 'completed_at'];

    protected function casts(): array
    {
        return [
            'metadata'     => 'array',
            'completed_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isComplete(): bool
    {
        return $this->status === 'complete';
    }
}
