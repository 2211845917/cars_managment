<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class car extends Model
{
    

protected $table = 'cars';
protected $fillable = [
        'name',
        'brand',
        'model',
        'year',
        'purchase_price',
        'selling_price',
        'mileage',
        'color',
        'vin_number',
        'status',
        'type',
        'description',
        'image' // حقل الصورة الجديد
    ];

}
