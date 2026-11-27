<?php

namespace App\Models\Auth;

use App\Classes\BaseModel;
use App\Traits\HasCode;

class Role extends BaseModel
{
    use HasCode;

    ### Настройки
    ##################################################
    protected $table = 'auth__roles';

    protected $fillable = [
        'code',
        'name',
    ];

    ### Методы
    ##################################################

    ### Связи
    ##################################################
    //
}
