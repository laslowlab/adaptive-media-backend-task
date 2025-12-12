<?php

namespace App\Http\Resources;

use App\Utils\ExchangeConverter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookItemResource extends JsonResource
{
    use ExchangeConverter;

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
            'price_eur' => $this->price_huf * $this->getRate(),
            'released' => $this->release_date
        ];
    }
}
