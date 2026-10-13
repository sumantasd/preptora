<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DealerApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'business_name',
        'mobile',
        'email',
        'city',
        'state',
        'business_type',
        'current_brands',
        'message',
        'status',
        'admin_notes',
        'ip_address',
    ];
}
