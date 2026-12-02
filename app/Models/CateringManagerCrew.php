<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringManagerCrew extends Model
{
    protected $table = 'b0114_crew';

    protected $fillable = ['crew_name', 'phone_no', 'hired_on', 'review_on', 'overtime_ok', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
