<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'isbn'           => $this->isbn,
            'description'    => $this->description,
            'published_year' => $this->published_year,
            'total_copies'   => $this->total_copies,
            'available_copies' => $this->available_copies,
            'is_available'   => $this->available_copies > 0,
            'price'          => $this->price ? (float) $this->price : null,

            // العلاقات — تظهر فقط لو تم تحميلها بـ with()
            'author'   => new AuthorResource($this->whenLoaded('author')),
            'category' => new CategoryResource($this->whenLoaded('category')),

            'created_at' => $this->created_at->format('Y-m-d'),
        ];
    }
}
