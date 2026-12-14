<?php

namespace App\Http\Controllers\Administrate;

use App\Http\Controllers\Controller;
use App\Models\Administrate\Division;
use App\Models\Administrate\City;
use Inertia\Inertia;

class CityController extends Controller
{
    public function __construct()
    {
        // $this->authorizeResource(Division::class);
    }

    public function index()
    {
        dd(user()->hasRole('admin'));
        // $sort = ['city.name', 'name'];

        // if(request()->ajax() and !request()->inertia())
        //     return Division::getResource(sort: $sort);

        // return Inertia::render('administrate/divisions/index', [
        //     'divisions' => fn() => Division::getResource(sort: $sort),
        // ]);
    }


}
