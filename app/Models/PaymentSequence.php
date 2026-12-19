<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSequence extends Model
{
    protected $fillable = ['branch_id', 'period', 'last_number'];

    protected function casts(): array
    {
        return ['last_number' => 'integer'];
    }
}
