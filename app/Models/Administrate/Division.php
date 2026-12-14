<?php

namespace App\Models\Administrate;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Administrate\City;

class Division extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'administrate__divisions';

    protected $fillable = [
        'name',
        'city_id',
    ];

    public array $searchColumns = ['id', 'name'];

    public array $sortableColumns = ['id', 'name', 'city.name'];
    public array $filterableColumns = ['city.id'];
    public array $filterOperators = ['city.id' => 'in'];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }
}
