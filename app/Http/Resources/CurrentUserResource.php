<?php

namespace App\Http\Resources;

use App\Http\Resources\Administrate\DivisionResource;
use App\Models\Administrate\Division;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;


class CurrentUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'first_name'        => $this->first_name,
            'last_name'         => $this->last_name,
            'middle_name'       => $this->middle_name,
            'full_name'         => $this->full_name,
            'email'             => $this->email,
            'is_email_verified' => $this->email_verified_at !== null,
            'divisions'         => $this->divisions->toResourceCollection(),
            'current_division'  => DivisionResource::make(
                Division::find($request->session()->get('current_division_id'))
            ),
        ];
    }
}
