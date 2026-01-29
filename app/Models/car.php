<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class car extends Model
{
    

protected $table = 'cars';
protected $fillable =['id','name','brand','model','year','purchase_price','selling_price','mileage','color','vin_number','status','type','description','created_at','updated_at'];

}
