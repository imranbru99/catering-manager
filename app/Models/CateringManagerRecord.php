<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringManagerRecord extends Model
{
    protected $table = 'b0114_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'channel_name', 'approved_flag', 'external_ref'];

    protected $casts = ['approved_flag' => 'boolean'];
}
