<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
{
    return [
        'title' => $this->title,
        'description' => $this->description,
        'isbn' => $this->isbn,
        'copies_total' => $this->copies_total,
        'copies_available' => $this->copies_available,
        'status' => $this->status,
    ];
}

}
