<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentRetailDiary extends Model
{
    protected $table = 'b0056_diary';

    protected $fillable = ['entry_title', 'happened_at', 'entry_body', 'severity', 'witness_name', 'attachment_ref'];

    protected $casts = ['happened_at' => 'datetime'];
}
