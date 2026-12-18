<?php

namespace App\Http\Middleware;

use App\Http\Resources\CurrentUserResource;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Illuminate\Support\Facades\Auth;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $shared = parent::share($request);

        // Flash
        $shared['flash'] = [];
        if ($request->session()->has('success'))
            $shared['flash']['success'] = [$request->session()->get('success')];

        if ($request->session()->has('error'))
            $shared['flash']['error'] = [$request->session()->get('error')];

        if ($request->session()->has('info'))
            $shared['flash']['info'] = [$request->session()->get('info')];

        if ($request->session()->has('warning'))
            $shared['flash']['warning'] = [$request->session()->get('warning')];

        if ($request->session()->has('loading'))
            $shared['flash']['loading'] = [$request->session()->get('loading')];

        // User
        if (Auth::user() !== null)
            $shared['current_user'] = CurrentUserResource::make(Auth::user());

        return $shared;
    }
}
