<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'name',
        'mobile',
        'email',
        'product_category',
        'model_number',
        'purchase_date',
        'address',
        'city',
        'pincode',
        'issue_description',
        'status',
        'admin_notes',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
        ];
    }
}
