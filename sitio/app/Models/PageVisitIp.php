<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageVisitIp extends Model
{
    public $timestamps = false;

    protected $fillable = ['ip_hash', 'first_seen', 'last_seen'];
}
