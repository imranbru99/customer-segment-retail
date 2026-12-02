<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentRetailRecord extends Model
{
    protected $table = 'b0056_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'taxable_item', 'window_end', 'balance_due'];

    protected $casts = ['taxable_item' => 'boolean', 'window_end' => 'datetime', 'balance_due' => 'decimal:2'];
}
