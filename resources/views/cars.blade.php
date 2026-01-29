<!-- <!DOCTYPE html>
<html>
<head>
<style>
table {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #ddd;
  padding: 8px;
}

tr:nth-child(even){background-color: #f2f2f2;}

tr:hover {background-color: #ddd;}

th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #04AA6D;
  color: white;
}
</style>
</head>
<body>

<h1 style="text-align:center;">جدول السيارات  </h1>

<table>
  <tr>
    <th>id</th>
    <th>الاسم</th>
    <th>النوع</th>
    <th>الموديل</th>
    <th>السنة</th>
    <th>سعر الشراء</th>
    <th>سعر البيع</th>
    <th>المسافة المقطوعة</th>
    <th>اللون</th>
    <th>رقم الهيكل</th>
    <th>حالة السيارة</th>
    <th>ملاحظات</th>
    <th>التاريخ</th>
    <th>الوقت</th>
  </tr>
  @if(@isset($data) and !@empty($data))
@foreach($data as $info)

 <tr>
    <th>{{$info->id}}</th>
    <th>{{$info->name}}</th>
    <th>{{$info->brand}}</th>
    <th>{{$info->model}}</th>
    <th>{{$info->year}}</th>
    <th> {{$info->purchase_price}}</th>
    <th>{{$info->selling_price}}</th>
    <th>{{$info->mileage}}</th>
    <th>{{$info->color}}</th>
    <th>{{$info->vin_number}}</th>
    <th>{{$info->status}}</th>
    <th>{{$info->description}}</th>
    <th>{{$info->created_at}}</th>
    <th>{{$info->updated_at}}</th>
    

  </tr>

@endforeach
  @endif
</table>

</body>
</html>

 -->








<!-- 
 <!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Tajawal', sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="bg-white border-b border-gray-200 px-8 py-3 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <div class="bg-blue-600 p-2 rounded-lg text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
            </div>
            <span class="font-bold text-xl tracking-tight">Dashboard</span>
        </div>
        <div class="flex gap-4">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M4 6h16M4 12h16m-7 6h7" /></svg>
                Dashboard
            </button>
            <button class="text-gray-500 px-4 py-2 text-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                Overview
            </button>
        </div>
    </nav>

    <header class="max-w-7xl mx-auto px-8 pt-10 pb-6 flex justify-between items-end">
        <div>
            <div class="flex items-center gap-2 text-blue-600 mb-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor font-bold"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" /></svg>
                <h1 class="text-2xl font-bold text-gray-900">Car Inventory</h1>
            </div>
            <p class="text-gray-500">Manage your car dealership inventory</p>
        </div>
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-medium flex items-center gap-2 transition-all shadow-sm">
            <span>+</span> Add New Car
        </button>
    </header>

    <main class="max-w-7xl mx-auto px-8 pb-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
            
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                <div class="relative h-48 bg-gray-200">
                    <img src="https://images.unsplash.com/photo-1583121274602-3e2820c69888?auto=format&fit=crop&q=80&w=600" class="w-full h-full object-cover">
                    <span class="absolute top-3 left-3 bg-white/90 backdrop-blur text-blue-700 text-[10px] font-bold px-2 py-1 rounded">2024 MODEL</span>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold">Ferrari 296 GTB</h3>
                    <p class="text-sm text-gray-500 mt-1">V6 Hybrid | Red Rosso Corsa</p>
                    <div class="mt-4 text-2xl font-black text-blue-600 leading-none">$320,000</div>
                </div>
                <div class="flex border-t border-gray-50">
                    <button class="flex-1 py-4 text-sm font-semibold text-gray-600 hover:bg-gray-50 border-l border-gray-50">تعديل</button>
                    <button class="flex-1 py-4 text-sm font-semibold text-green-600 hover:bg-green-50 border-l border-gray-50">تم البيع</button>
                    <button class="flex-1 py-4 text-sm font-semibold text-red-500 hover:bg-red-50">حذف</button>
                </div>
            </div>

            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                <div class="relative h-48 bg-gray-200">
                    <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=600" class="w-full h-full object-cover">
                    <span class="absolute top-3 left-3 bg-white/90 backdrop-blur text-blue-700 text-[10px] font-bold px-2 py-1 rounded">2023 MODEL</span>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold">Porsche 911 Carrera</h3>
                    <p class="text-sm text-gray-500 mt-1">Automatic | Black Metallic</p>
                    <div class="mt-4 text-2xl font-black text-blue-600 leading-none">$114,000</div>
                </div>
                <div class="flex border-t border-gray-50">
                    <button class="flex-1 py-4 text-sm font-semibold text-gray-600 hover:bg-gray-50 border-l border-gray-50">تعديل</button>
                    <button class="flex-1 py-4 text-sm font-semibold text-green-600 hover:bg-green-50 border-l border-gray-50">تم البيع</button>
                    <button class="flex-1 py-4 text-sm font-semibold text-red-500 hover:bg-red-50">حذف</button>
                </div>
            </div>

        </div>
    </main>

</body>
</html> -->









<!-- 
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Tajawal', sans-serif; background-color: #fcfcfc; } </style>
</head>
<body>

    <nav class="bg-white px-10 py-3 flex justify-between items-center border-b border-gray-100">
        <div class="flex items-center gap-3">
            <div class="bg-[#2563eb] p-1.5 rounded-lg text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4h4v4H4V4zm6 0h4v4h-4V4zm6 0h4v4h-4V4zM4 10h4v4H4v-4zm6 0h4v4h-4v-4zm6 0h4v4h-4v-4zM4 16h4v4H4v-4zm6 0h4v4h-4v-4zm6 0h4v4h-4v-4z"/></svg>
            </div>
            <span class="font-bold text-xl text-[#0f172a]">Dashboard</span>
        </div>
        <div class="flex items-center gap-6">
            <button class="bg-[#2563eb] text-white px-5 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" /></svg>
                Dashboard
            </button>
            <button class="text-gray-400 text-sm font-medium flex items-center gap-2 hover:text-gray-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                Overview
            </button>
        </div>
    </nav>

    <header class="max-w-7xl mx-auto px-10 pt-12 pb-8 flex justify-between items-start">
        <div>
            <div class="flex items-center gap-3 text-[#2563eb] mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1" /></svg>
                <h1 class="text-3xl font-bold text-[#0f172a]">Car Inventory</h1>
            </div>
            <p class="text-gray-400 text-lg">Manage your car dealership inventory</p>
        </div>
        <button class="bg-[#2563eb] hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-bold flex items-center gap-2 transition-all shadow-md">
            <span class="text-xl">+</span> Add New Car
        </button>
    </header>

    <main class="max-w-7xl mx-auto px-10 pb-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <div class="bg-white rounded-[20px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden flex flex-col">
                <div class="relative p-3">
                    <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&q=80&w=600" class="w-full h-52 object-cover rounded-[15px]">
                    
                    <div class="absolute top-6 right-6 flex flex-col gap-2">
                        <span class="bg-blue-600 text-white text-[11px] font-bold px-3 py-1 rounded shadow-lg">في المعرض</span>
                        </div>
                </div>

                <div class="px-6 pb-4">
                    <h3 class="text-xl font-bold text-[#0f172a] mb-1">تويوتا لاندكروزر GXR</h3>
                    <p class="text-sm text-gray-400 font-medium mb-4">V6 Twin Turbo | ابيض لؤلؤي</p>
                    <div class="text-[26px] font-black text-[#2563eb]">$90,000</div>
                </div>

                <div class="grid grid-cols-3 border-t border-gray-50 mt-auto">
                    <button class="py-4 text-sm font-bold text-gray-500 hover:text-blue-600 transition-colors border-l border-gray-50">تعديل</button>
                    <button class="py-4 text-sm font-bold text-green-600 hover:bg-green-50 transition-colors border-l border-gray-50">تم البيع</button>
                    <button class="py-4 text-sm font-bold text-red-500 hover:bg-red-50 transition-colors">حذف</button>
                </div>
            </div>

            <div class="bg-white rounded-[20px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden flex flex-col">
                <div class="relative p-3">
                    <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=600" class="w-full h-52 object-cover rounded-[15px]">
                    <div class="absolute top-6 right-6">
                        <span class="bg-orange-500 text-white text-[11px] font-bold px-3 py-1 rounded shadow-lg">عرض</span>
                    </div>
                </div>
                <div class="px-6 pb-4">
                    <h3 class="text-xl font-bold text-[#0f172a] mb-1">بورش 911 كاريرا</h3>
                    <p class="text-sm text-gray-400 font-medium mb-4">Flat-6 | اسود ميتاليك</p>
                    <div class="text-[26px] font-black text-[#2563eb]">$120,000</div>
                </div>
                <div class="grid grid-cols-3 border-t border-gray-50 mt-auto">
                    <button class="py-4 text-sm font-bold text-gray-500 border-l border-gray-50">تعديل</button>
                    <button class="py-4 text-sm font-bold text-green-600 border-l border-gray-50 font-bold">تم البيع</button>
                    <button class="py-4 text-sm font-bold text-red-500">حذف</button>
                </div>
            </div>

        </div>
    </main>

</body>
</html> -->



<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم السيارات</title>
    <style>
        /* نظام الخطوط المدمج بالجهاز لعدم الحاجة لروابط خارجية */
        :root {
            --primary: #2563eb;
            --bg-body: #f8fafc;
            --text-dark: #0f172a;
            --text-gray: #64748b;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-body);
            margin: 0;
            color: var(--text-dark);
        }

        /* تنسيقات Navbar */
        .navbar {
            background: white;
            padding: 12px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #f1f5f9;
        }

        .nav-right { display: flex; align-items: center; gap: 12px; }
        .logo-box { background: var(--primary); color: white; padding: 6px; border-radius: 8px; display: flex; }
        .nav-buttons { display: flex; gap: 15px; }

        .btn-blue {
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-ghost {
            background: none;
            border: none;
            color: var(--text-gray);
            font-weight: 500;
            cursor: pointer;
        }

        /* الهيدر */
        .header-section {
            max-width: 1200px;
            margin: 40px auto 20px;
            padding: 0 40px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .title-group h1 { margin: 0; font-size: 28px; display: flex; align-items: center; gap: 10px; color: var(--text-dark); }
        .title-group p { margin: 5px 0 0; color: var(--text-gray); font-size: 16px; }

        /* الجريد (الشبكة) */
        .grid-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 40px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }

        /* بطاقة السيارة */
        .card {
            background: white;
            border-radius: 20px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            overflow: hidden;
            transition: transform 0.2s;
        }
        .card:hover { transform: translateY(-5px); }

        .image-container { position: relative; padding: 12px; }
        .car-img { width: 100%; height: 200px; object-fit: cover; border-radius: 15px; background: #eee; }

        .status-badge {
            position: absolute;
            top: 25px;
            right: 25px;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            color: white;
        }
        .bg-showroom { background: var(--primary); }
        .bg-display { background: #f97316; }

        .card-content { padding: 0 20px 20px; }
        .card-content h3 { margin: 10px 0 5px; font-size: 18px; }
        .card-content .desc { color: var(--text-gray); font-size: 13px; margin-bottom: 15px; }
        .price { font-size: 24px; font-weight: 900; color: var(--primary); }

        /* الأزرار السفلية */
        .card-footer {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            border-top: 1px solid #f8fafc;
        }
        .footer-btn {
            background: none;
            border: none;
            padding: 15px 0;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-edit { color: var(--text-gray); border-left: 1px solid #f8fafc; }
        .btn-sold { color: #10b981; border-left: 1px solid #f8fafc; }
        .btn-delete { color: #ef4444; }

        .footer-btn:hover { background: #f8fafc; }
        
        /* تأثير السيارة المباعة */
        .sold-out { opacity: 0.5; filter: grayscale(1); pointer-events: none; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-right">
            <div class="logo-box">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M4 4h4v4H4zm6 0h4v4h-4zm6 0h4v4h-4zM4 10h4v4H4zm6 0h4v4h-4zm6 0h4v4h-4zM4 16h4v4H4zm6 0h4v4h-4zm6 0h4v4h-4z"/></svg>
            </div>
            <span style="font-weight: bold; font-size: 20px;">Dashboard</span>
        </div>
        <div class="nav-buttons">
            <button class="btn-blue">Dashboard</button>
            <button class="btn-ghost">Overview</button>
        </div>
    </nav>

    <header class="header-section">
        <div class="title-group">
            <h1>
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"/></svg>
                Car Inventory
            </h1>
            <p>Manage your car dealership inventory</p>
        </div>
        <a href="{{route('addCars')}}">
        <button class="btn-blue" >+ Add New Car</button>
</a>
    </header>





    <main class="grid-container" id="carGrid">
@if(isset($data) && !empty($data))
@foreach($data as $info)
         <div class="card" id="car-1">
            <div class="image-container">
                <div class="status-badge bg-showroom">{{$info->type}} </div>
                <img src="https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=400" class="car-img" alt="Ferrari">
            </div>
            <div class="card-content">
                <h3> {{$info->brand}} </h3>
                <p class="desc"> {{$info->model}} | {{$info->color}} </p>
                <div class="price">${{$info->selling_price}}</div>
            </div>
            <div class="card-footer">
                <button class="footer-btn btn-edit">تعديل</button>
                <button class="footer-btn btn-sold" onclick="markAsSold('car-1')">تم البيع</button>
                <button class="footer-btn btn-delete" onclick="deleteCar('car-1')">حذف</button>
            </div>
        </div>
@endforeach
  @endif
   

        <!-- <div class="card" id="car-2">
            <div class="image-container">
                <div class="status-badge bg-display">عرض خارجي</div>
                <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=400" class="car-img" alt="Porsche">
            </div>
            <div class="card-content">
                <h3>بورش 911 كاريرا</h3>
                <p class="desc">Automatic | أسود ملكي</p>
                <div class="price">$114,000</div>
            </div>
            <div class="card-footer">
                <button class="footer-btn btn-edit">تعديل</button>
                <button class="footer-btn btn-sold" onclick="markAsSold('car-2')">تم البيع</button>
                <button class="footer-btn btn-delete" onclick="deleteCar('car-2')">حذف</button>
            </div>
        </div> -->
       
    </main>
      

    <script>
        // وظيفة حذف السيارة
        function deleteCar(id) {
            if(confirm('هل أنت متأكد من حذف هذه السيارة؟')) {
                const car = document.getElementById(id);
                car.style.transform = "scale(0)";
                setTimeout(() => car.remove(), 300);
            }
        }

        // وظيفة تم البيع
        function markAsSold(id) {
            const car = document.getElementById(id);
            car.classList.add('sold-out');
            alert('تم تحديث حالة السيارة إلى: مباعة');
        }
    </script>
</body>
</html>








