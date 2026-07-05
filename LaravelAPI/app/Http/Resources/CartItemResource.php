<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'name' => $this->product->name,
            'quantity' => $this->quantity,
            'price' => $this->product->price,
            'subtotal' => $this->quantity * $this->product->price,
            'image' => $this->product->thum_img ? asset('storage/products/thumnail/'.$this->product->thum_img) : null,
        ];
    }
}
