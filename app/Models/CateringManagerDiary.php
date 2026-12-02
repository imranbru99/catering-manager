<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringManagerDiary extends Model
{
    protected $table = 'b0114_diary';

    protected $fillable = ['entry_title', 'follow_up_on', 'closed_flag', 'severity', 'attachment_ref', 'cost_impact'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
