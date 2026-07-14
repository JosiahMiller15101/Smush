<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkLog extends Model
{
    protected $fillable = [
        'user_id',
        'client_name',
        'date',
        'daily_rate',
        'amount_earned'
    ];

    public function user() {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function client() {
        return $this->belongsTo(\App\Models\Client::class);
    }
}
