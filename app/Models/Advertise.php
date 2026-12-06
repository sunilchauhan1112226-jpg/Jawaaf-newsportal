<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Advertise extends Model
{
    protected $fillable = [
        'company_name',
        'contact',
        'banner',
        'expire_date',
        'redirect_link',
    ];
}
