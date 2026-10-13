<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerEnquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'mobile',
        'email',
        'product_category',
        'product_model',
        'city',
        'message',
        'status',
        'admin_notes',
        'ip_address',
    ];
}
