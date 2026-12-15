<?php

namespace App\Http\Resources\Administrate;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DivisionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'city'  => [
                'id'    => $this->city->id,
                'name'  => $this->city->name,
            ],
            'users' => $this->users->map(fn($user) => [
                'first_name'    => $user->first_name,
                'last_name'     => $user->last_name,
                'middle_name'   => $user->middle_name,
                'full_name'     => $user->full_name,
                'email'         => $user->email,
            ]),
        ];
    }
}
