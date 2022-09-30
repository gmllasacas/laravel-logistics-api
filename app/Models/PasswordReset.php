<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PasswordReset extends Model
{
    protected $primaryKey = 'email';
    public $incrementing = false;

    const UPDATED_AT = null;

    protected $table = 'password_resets';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'email',
        'token',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, "email", "email");
    }

    public function generateToken()
    {
        $token = Str::random(60);
        $this->token = $token;
    }
}
