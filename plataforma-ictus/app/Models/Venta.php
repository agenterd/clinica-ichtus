<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';

    protected $fillable = [
        'commerce_order',
        'flow_plan_id',
        'plan_label',
        'amount_clp',
        'currency',
        'full_name',
        'email',
        'phone',
        'region',
        'commune',
        'street',
        'street_number',
        'note',
        'payment_status',
        'flow_token',
        'flow_status',
        'flow_payload',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_clp' => 'integer',
            'flow_payload' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    public function paymentStatusLabel(): string
    {
        return match ($this->payment_status) {
            'paid' => 'Pagado',
            'pending' => 'Pendiente',
            'rejected' => 'Rechazado',
            'cancelled' => 'Anulado',
            default => ucfirst($this->payment_status),
        };
    }
}
