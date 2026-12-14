<?php

namespace App\Http\Controllers\Administrate;

use App\Http\Controllers\Controller;
use App\Models\Administrate\City;
use Inertia\Inertia;

class CityController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(City::class);
    }

    public function index()
    {
        $sort = ['name'];

        if(request()->ajax() and !request()->inertia())
            return City::getResource(sort: $sort);

        return Inertia::render('administrate/cities/index', [
            'cities' => fn() => City::getResource(sort: $sort),
        ]);
    }
}
