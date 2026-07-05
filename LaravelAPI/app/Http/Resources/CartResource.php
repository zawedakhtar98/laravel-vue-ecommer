<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;

class CartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'user_id'=>$this->user->id,
            'items' => CartItemResource::collection($this->items),
            'total' => $this->items->sum(function ($item) {
                return $item->quantity * $item->product->price;
            }),
            'status' => $this->status,
        ];
        return $data;
    }
}
