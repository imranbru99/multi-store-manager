<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiStoreManagerCrew extends Model
{
    protected $table = 'b0014_crew';

    protected $fillable = ['crew_name', 'role_title', 'phone_no', 'active_crew', 'emergency_name', 'language_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
