<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentRetailSupply extends Model
{
    protected $table = 'b0056_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'lead_days', 'contact_name', 'contract_until', 'tax_number'];

    protected $casts = ['contract_until' => 'date'];
}
