<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'nim'        => $this->nim,
            'email'      => $this->email,
            'major'      => $this->major,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}