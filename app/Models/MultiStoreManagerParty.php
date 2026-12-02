<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiStoreManagerParty extends Model
{
    protected $table = 'b0014_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'opened_on', 'tax_amount'];

    protected $casts = ['lifetime_spend' => 'decimal:2', 'opened_on' => 'date', 'tax_amount' => 'decimal:2'];
}
