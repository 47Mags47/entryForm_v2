<?php

namespace App\Http\Controllers\Administrate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Administrate\CityDestroyRequest;
use App\Http\Requests\Administrate\CityStoreRequest;
use App\Http\Requests\Administrate\CityUpdateRequest;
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

        if (request()->ajax() and !request()->inertia())
            return City::getResource(sort: $sort);

        return Inertia::render('administrate/cities/index', [
            'cities' => fn() => City::getResource(sort: $sort),
        ]);
    }
    public function create()
    {
        return Inertia::render('administrate/cities/create');
    }

    public function store(CityStoreRequest $request)
    {
        City::create($request->validated());

        return redirect()->route('administrate.cities.index')->with('success', 'Запись успешно создана');
    }

    public function edit(City $city)
    {
        return Inertia::render('administrate/cities/edit', [
            'city' => fn() => $city->toResource(),
        ]);
    }

    public function update(CityUpdateRequest $request, City $city)
    {
        $city->update($request->validated());

        return redirect()->route('administrate.cities.index')->with('success', 'Запись успешно обновлена');
    }

    public function destroy(CityDestroyRequest $request, City $city)
    {
        $data = $request->validated();
        if (!$data['confirmed'])
            return response()->json([
                'records_deleted' => [
                    [
                        'name' => 'Организации',
                        'count' => count($city->divisions),
                    ],
                    // Дубликаты польователей считаются (если 1 пользователь в  нескольких организациях)
                    // Такая логика по идее правильная
                    [
                        'name'  => 'Пользователи',
                        'count' => $city->divisions()
                            ->withCount('users')
                            ->get()
                            ->sum('users_count'),
                    ]
                ]
            ]);

        $city->divisions()->each(function ($division) {
            $division->users()
                ->newPivotStatement()
                ->where('division_id', $division->id)
                ->whereNull('deleted_at')
                ->update([
                    'deleted_at' => now(),
                ]);

            $division->delete();
        });

        $city->delete();

        return redirect()->back()->with('success', 'Запись удалена');
    }
}
