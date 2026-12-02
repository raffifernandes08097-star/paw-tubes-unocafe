<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'invoice_code'   => $this->invoice_code,
            'customer_name'  => $this->customer_name,
            'cashier'        => $this->whenLoaded('user', fn () => $this->user?->name),
            'branch_id'      => $this->branch_id,
            'payment_method' => $this->payment_method,
            'status'         => $this->status,
            'status_label'   => $this->status_label,
            'total_amount'   => (float) $this->total_amount,
            'paid_amount'    => (float) $this->paid_amount,
            'change_amount'  => (float) $this->change_amount,
            'items'          => TransactionDetailResource::collection($this->whenLoaded('details')),
            'created_at'     => $this->created_at?->toIso8601String(),
            'updated_at'     => $this->updated_at?->toIso8601String(),
        ];
    }
}
