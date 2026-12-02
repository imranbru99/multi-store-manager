<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiStoreManagerRecord extends Model
{
    protected $table = 'b0014_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'on_hand', 'handler_name', 'window_start'];

    protected $casts = ['window_start' => 'datetime'];
}
