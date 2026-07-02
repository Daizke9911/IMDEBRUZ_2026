<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Auth\Passwords\CanResetPassword;

class User extends Authenticatable implements \OwenIt\Auditing\Contracts\Auditable
{   
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, CanResetPassword, SoftDeletes, HasApiTokens, HasRoles;
    
    use \OwenIt\Auditing\Auditable;

    protected $table = 'usuarios';
    
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'persona_id',
        'password',
        'primera_sesion',
        'cambiar_contrasena',
        'tema_color',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'primera_sesion' => 'boolean',
            'cambiar_contrasena' => 'boolean',
            'perfil_completo' => 'boolean',
            'tema_color' => 'string',
        ];
    }

    public function getEmailForVerification()
    {
        return $this->persona->correo; 
    }

    public function getEmailForPasswordReset()
    {
        return $this->persona->correo;
    }

    public function routeNotificationForMail($notification)
    {
        return $this->persona->correo;
    }

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function preguntasSeguridad()
    {
        return $this->hasMany(PreguntasSeguridad::class);
    }
}
