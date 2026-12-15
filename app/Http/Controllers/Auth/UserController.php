<?php

namespace App\Http\Controllers\Auth;

use App\Models\Administrate\Division;
use App\Models\Auth\Role;
use App\Models\Base\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UserLoginRequest;
use App\Http\Requests\Auth\UserStoreRequest;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function create()
    {
        return Inertia::render('auth/create', [
            'divisions' => fn() => Division::all()->toResourceCollection(),
        ]);
    }

    public function store(UserStoreRequest $request)
    {
        $data = $request->validated();

        $user = User::create(collect($data)->except('division_id')->toArray());
        $user->divisions()->attach($data['division_id'], [
            'role_id' => Role::byCode('division_worker')->id,
        ]);

        Auth::login($user);

        $request->session()->put('current_division_id', user()->divisions()->first()->id);

        return redirect()->route('dashboard.index');
    }
    public function login(UserLoginRequest $request): RedirectResponse
    {
        if (Auth::attempt($request->only(['email', 'password']), $request->has('remember'))) {
            $request->session()->regenerate();

            if (user()->divisions->count() === 1) {
                $request->session()->put('current_division_id', user()->divisions()->first()->id);

                return redirect()->route('dashboard.index');
            }

            else if (user()->divisions->count() > 1)
                return redirect()->route('auth.select-division.index');
        }

        return back()->withErrors([
            'email' => 'Неверный логин или пароль.',
        ]);
    }
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.user.login');
    }
}
