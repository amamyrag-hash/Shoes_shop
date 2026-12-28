<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'customer_id'=>$this->customer_id,
            'total_amount'=>$this->total_amount,
            'status'=>$this->status,
            'invoice_time'=>$this->invoice_time,
            'items'=>OrderItemResource::collection($this->whenLoaded('items'))
        ];
    }
}
