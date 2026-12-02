<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringManagerParty extends Model
{
    protected $table = 'b0114_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'guest_note', 'due_on', 'tax_amount'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
