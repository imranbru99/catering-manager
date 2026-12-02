<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringManagerCash extends Model
{
    protected $table = 'b0114_cash';

    protected $fillable = ['money_title', 'due_on', 'reference_code', 'chase_on', 'late_fee', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'chase_on' => 'date', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
