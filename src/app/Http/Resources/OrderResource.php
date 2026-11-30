<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'invoice_number'   => $this->invoice_number,
            'status'           => $this->status,
            'delivery_address' => $this->delivery_address,
            'notes'            => $this->notes,
            'created_at'       => $this->created_at?->format('Y-m-d H:i'),
            'deleted_at'       => $this->whenNotNull($this->deleted_at?->format('Y-m-d H:i')),
            'customer'         => $this->whenLoaded('customer', function () {
                return [
                    'customer_number' => $this->customer->customer_number,
                    'business_name'   => $this->customer->business_name,
                    'tax_data'        => $this->customer->tax_data,
                ];
            }),
            'assigned_staff'   => $this->whenLoaded('user', function () {
                return [
                    'name' => $this->user->name,
                ];
            }),
        ];
    }
}