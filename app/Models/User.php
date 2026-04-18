<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasApiTokens;

    protected $table = 'usuarios';
    
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'persona_id',
        'password',
        'role_id',
        'primera_sesion',
        'cambiar_contrasena',
        'perfil_completo',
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
            'perfil_completo' => 'boolean'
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

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function rol()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function preguntasSeguridad()
    {
        return $this->hasMany(PreguntasSeguridad::class);
    }
}
