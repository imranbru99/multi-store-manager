<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiStoreManagerSupply extends Model
{
    protected $table = 'b0014_supply';

    protected $fillable = ['supplier_name', 'item_name', 'lead_days', 'contact_name', 'contract_until', 'currency_code'];

    protected $casts = ['contract_until' => 'date'];
}
