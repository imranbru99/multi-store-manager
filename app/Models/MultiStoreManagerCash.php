<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiStoreManagerCash extends Model
{
    protected $table = 'b0014_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'reference_code', 'late_fee', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
