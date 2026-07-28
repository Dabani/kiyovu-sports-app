<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'phone' => $this->phone,
            'email' => $this->email,
            'national_id' => $this->national_id,
            'date_of_birth' => $this->date_of_birth?->toDateString(),
            'gender' => $this->whenLoaded('gender', fn () => $this->gender?->name_en),
            'base_role' => $this->whenLoaded('baseRole', fn () => [
                'id' => $this->baseRole?->id,
                'code' => $this->baseRole?->code,
                'name' => $this->baseRole?->name_en,
            ]),
            'account_status' => $this->whenLoaded('accountStatus', fn () => [
                'id' => $this->accountStatus?->id,
                'code' => $this->accountStatus?->code,
                'name' => $this->accountStatus?->name_en,
            ]),
            'district' => $this->whenLoaded('district', fn () => $this->district?->name),
            'active_positions' => $this->whenLoaded('activePositions', fn () => $this->activePositions->map(fn ($up) => [
                'id' => $up->id,
                'position_id' => $up->organizational_position_id,
                'title' => $up->position?->title_en,
                'unit' => $up->position?->unit?->name_en,
                'start_date' => $up->start_date?->toDateString(),
                'end_date' => $up->end_date?->toDateString(),
            ])),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
