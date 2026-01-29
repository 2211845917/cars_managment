<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\car;

class CarsController extends Controller
{
    public function index ()
    {

$data=car::all();

return view('cars',['data'=>$data]);

    }






    public function create(){



return view ('addCars');



    }

     public function store(Request $request){


$dataToInsert=[
'name'=>$request->name,
'brand'=>$request->brand,
'model'=>$request->model,
'year'=>$request->year,
'purchase_price'=>$request->purchase_price,


];
car::create($dataToInsert);

     }



}
