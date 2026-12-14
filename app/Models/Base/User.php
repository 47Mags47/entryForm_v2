<?php

namespace App\Models\Base;

use App\Classes\BaseModel;
use App\Models\Administrate\Division;
use App\Models\Auth\Role;
use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends BaseModel implements AuthenticatableContract, AuthorizableContract, CanResetPasswordContract, MustVerifyEmailContract
{
    use Authenticatable;
    use Authorizable;
    use CanResetPassword;
    use MustVerifyEmail;

    use HasFactory;

    use Notifiable;

    use SoftDeletes;
    ### Настройки
    ##################################################
    protected $table = 'base__users';

    protected $fillable = [
        'first_name',
        'last_name',
        'middle_name',
        'full_name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'password_expired',
        'remember_token',
        'email_verified_at',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'password_expired' => 'boolean',
            'email_verified_at' => 'datetime',
        ];
    }

    public array $searchCollumns = [
        'first_name',
        'last_name',
        'middle_name',
        'full_name',
        'email',
    ];

    ### Методы
    ##################################################
    public function hasRole(Role|string $role, ?Division $division = null)
    {
        $roleId = $role instanceof Role
            ? $role->id
            : Role::where('code', $role)->value('id');

        // Если такой роли не существует
        if ($roleId === null)
            return false;

        return $this->divisions()
            ->wherePivot('role_id', $roleId)
            ->when($division, fn($query) => $query->whereKey($division->id))
            ->exists();
    }

    ### Связи
    ##################################################
    public function divisions(): BelongsToMany
    {
        return $this->belongsToMany(Division::class, 'base__user_pivot_division', 'user_id', 'division_id')
            ->withPivot(['role_id', 'deleted_at']);
    }
}
