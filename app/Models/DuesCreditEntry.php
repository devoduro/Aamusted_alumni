<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DuesCreditEntry extends Model
{
    protected $fillable = ['member_id', 'type', 'amount', 'balance_after', 'dues_credit_topup_id', 'dues_invoice_id', 'note'];

    protected $casts = ['amount' => 'decimal:2', 'balance_after' => 'decimal:2'];
}
