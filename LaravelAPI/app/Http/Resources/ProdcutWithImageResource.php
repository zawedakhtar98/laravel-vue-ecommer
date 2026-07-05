<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
    
class ProdcutWithImageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'id'=>$this->id,
            'name'=>$this->name,
            'price'=>$this->price,
            'stock'=>$this->stock,
            'thum_img'=>$this->thum_img ? asset('storage/products/thumnail/'.$this->thum_img) :'-',
            'category_id'=>$this->category?->id,
            'category_name'=>$this->category?->name,
            'product_images'=>$this->productImages,
        ];
    }
}
