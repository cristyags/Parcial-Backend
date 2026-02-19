<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
<<<<<<< HEAD
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'title'            => $this->title,
            'description'      => $this->description,
            'isbn'             => $this->isbn,
            'copies_total'     => $this->copies_total,
            'copies_available' => $this->copies_available,
            'status'           => (bool) $this->status,
        ];
    }
=======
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

>>>>>>> a53added1940a65d0c1b897bc25baf4565c0e15d
}
