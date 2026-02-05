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
'selling_price'=>$request->selling_price,
'mileage'=>$request->mileage,
'color'=>$request->color,
'vin_number'=>$request->vin_number,
'status'=>$request->status,
'type'=>$request->type,
'description'=>$request->description

];   


if ($request->hasFile('image')) {
        // تخزين الصورة في مجلد 'public/cars'
        // هذا سينشئ مساراً مثل: cars/filename.jpg
        $path = $request->file('image')->store('cars', 'public');
        
        // إضافة مسار الصورة إلى المصفوفة ليتم حفظه في قاعدة البيانات
        $dataToInsert['image'] = $path;
    }

    

car::create($dataToInsert);
return redirect()->route('cars');

     }
public function edit($id){
    $data=car::find($id);
    return view('edit_cars',['data'=>$data]);
  



}

public function update(Request $request,$id){
    $car=car::find($id);
    $car->name=$request->name;
    $car->brand=$request->brand;
    $car->model=$request->model;
    $car->year=$request->year;
    $car->purchase_price=$request->purchase_price;
    $car->selling_price=$request->selling_price;
    $car->mileage=$request->mileage;
    $car->color=$request->color;
    $car->vin_number=$request->vin_number;
    $car->status=$request->status;
    $car->type=$request->type;
    $car->description=$request->description;

    if ($request->hasFile('image')) {
        // تخزين الصورة في مجلد 'public/cars'
        // هذا سينشئ مساراً مثل: cars/filename.jpg
        $path = $request->file('image')->store('cars', 'public');
        
        // تحديث مسار الصورة في قاعدة البيانات
        $car->image = $path;
    }

    $car->save();
    return redirect()->route('cars');











}



public function delete($id){
    $car=car::find($id);
    $car->delete();
    return redirect()->route('cars');
    }}
    
