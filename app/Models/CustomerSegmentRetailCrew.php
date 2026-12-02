<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentRetailCrew extends Model
{
    protected $table = 'b0056_crew';

    protected $fillable = ['crew_name', 'shift_name', 'phone_no', 'active_crew', 'crew_note', 'language_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
