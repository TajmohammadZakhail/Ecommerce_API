<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => number_format($this->price, 2) . ' AFN',
            'stock' => $this->stock,
            'status' => $this->status,
            'images' => $this->images,
            'created_at' => $this->created_at?->diffForHumans(),
        ];
    }
}