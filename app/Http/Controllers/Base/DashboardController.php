<?php

namespace App\Http\Controllers\Base;

use App\Models\Administrate\Division;
use App\Http\Controllers\Controller;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('dashboard/index');
    }
}
