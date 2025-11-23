<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FingerprintRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'fp_request_id',
        'visitor_id',
        'ip_address',
        'city',
        'country',
        'raw_data',
        'request_timestamp',
    ];

    protected $casts = [
        'raw_data' => 'array',
        'request_timestamp' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
