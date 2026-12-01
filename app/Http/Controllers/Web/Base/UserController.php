<?php

namespace App\Http\Controllers\Web\Base;

use App\Http\Controllers\Controller;
use App\Http\Requests\Base\UserUpdateRequest;
use App\Models\Base\User;
use Inertia\Inertia;

class UserController extends Controller
{
    public function edit(User $user)
    {

    }

    public function update(UserUpdateRequest $request, User $user)
    {

    }

    public function show(User $user)
    {
    }
}
