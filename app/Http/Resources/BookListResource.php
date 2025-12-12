<?php

namespace App\Http\Resources;

use App\Utils\ExchangeConverter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookListResource extends JsonResource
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
            'author' => $this->author->name,
            'category' => $this->category->name,
            'title' => $this->title,
            'price_huf' => $this->price_huf,
            'released' => $this->release_date
        ];
    }
}
