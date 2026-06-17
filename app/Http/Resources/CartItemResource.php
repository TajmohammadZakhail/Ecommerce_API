<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'product' => new ProductResource($this->whenLoaded('product')),
            'quantity' => $this->quantity,
            'price' => number_format($this->price, 2) . ' AFN',
            'subtotal' => number_format($this->subtotal, 2) . ' AFN',
        ];
    }
}