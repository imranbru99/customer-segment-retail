<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentRetailCash extends Model
{
    protected $table = 'b0056_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'reference_code', 'currency_code', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date'];
}
