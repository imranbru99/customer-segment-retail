<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentRetailParty extends Model
{
    protected $table = 'b0056_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'contact_name', 'external_ref'];

    protected $casts = ['last_visit_on' => 'date'];
}
