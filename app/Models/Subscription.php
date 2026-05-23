<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    public function plan()
{
    return $this->belongsTo(\App\Models\Plan::class);
}


    protected $fillable = [
        'user_id',
        'plan_id',
        'status',
        'started_at',
        'expires_at'
    ];

    protected $dates = [
        'started_at',
        'expires_at',
    ];
}
