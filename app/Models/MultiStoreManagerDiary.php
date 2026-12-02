<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiStoreManagerDiary extends Model
{
    protected $table = 'b0014_diary';

    protected $fillable = ['entry_title', 'happened_on', 'entry_body', 'severity', 'witness_name', 'minutes_spent'];

    protected $casts = ['happened_on' => 'date'];
}
