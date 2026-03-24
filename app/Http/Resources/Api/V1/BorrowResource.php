<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BorrowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'status'       => $this->status,
            'borrowed_at'  => $this->borrowed_at->format('Y-m-d'),
            'due_date'     => $this->due_date->format('Y-m-d'),
            'returned_at'  => $this->returned_at?->format('Y-m-d'),
            'is_overdue'   => $this->status === 'active'
                            && $this->due_date->isPast(),
            'days_left'    => $this->status === 'active'
                            ? now()->diffInDays($this->due_date, false)
                            : null,
            'notes'        => $this->notes,
            'book'         => new BookResource($this->whenLoaded('book')),
            'user'         => $this->when(
                                  auth()->user()?->isAdmin(),
                                  fn() => ['id' => $this->user->id, 'name' => $this->user->name]
        ),
        ];

    }
}
