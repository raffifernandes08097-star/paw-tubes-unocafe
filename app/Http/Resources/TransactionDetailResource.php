<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'menu_id'    => $this->menu_id,
            'menu_name'  => $this->menu?->name,
            'quantity'   => (int) $this->quantity,
            'unit_price' => (float) $this->unit_price,
            'subtotal'   => (float) $this->subtotal,
        ];
    }
}
