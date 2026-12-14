<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SelectDivisionStoreRequest;
use Inertia\Inertia;

class SelectDivisionController extends Controller
{
    public function index()
    {
        return Inertia::render('auth/select-division/index', [
            'divisions' => fn() => user()->divisions->toResourceCollection()
        ]);
    }

    public function store(SelectDivisionStoreRequest $request)
    {
        // HACK в политику
        if (user()->divisions()->wherePivot('division_id', $request->validated()['division_id'])->doesntExist()) {
            abort(403);
        }

        $request->session()->put('current_division_id', $request->validated()['division_id']);

        return redirect()->route('dashboard.index');
    }
}
