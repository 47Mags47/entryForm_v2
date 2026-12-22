<?php

namespace App\Models\Administrate;

use App\Classes\BaseModel;
use App\Models\Base\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Administrate\City;

class Division extends BaseModel
{
    use HasFactory, SoftDeletes;

    ### Настройки
    ##################################################
    protected $table = 'administrate__divisions';

    protected $fillable = [
        'name',
        'city_id',
    ];

    public static array $searchColumns = ['id', 'name'];

    public static array $sortableColumns = ['id', 'name', 'city.name'];
    public static array $filterableColumns = ['city.id'];
    public static array $filterOperators = ['city.id' => 'in'];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'base__user_pivot_division', 'division_id', 'user_id');
    }
}
