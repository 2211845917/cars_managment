<!-- <!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة معرض السيارات</title>
    <style>
        /* المتغيرات والخطوط */
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --bg-body: #fcfcfc;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --white: #ffffff;
            --border: #f1f5f9;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            background-color: var(--bg-body);
            margin: 0;
            color: var(--text-main);
            line-height: 1.5;
        }

        /* Navbar */
        .navbar {
            background: var(--white);
            padding: 12px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .nav-logo { display: flex; align-items: center; gap: 12px; }
        .logo-sq { background: var(--primary); color: white; padding: 6px; border-radius: 8px; display: flex; }
        .nav-actions { display: flex; gap: 20px; }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 10px 18px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-ghost { background: transparent; color: var(--text-muted); }

        /* Header */
        .page-header {
            max-width: 1200px;
            margin: 40px auto 20px;
            padding: 0 40px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .title-area h1 { margin: 0; font-size: 32px; font-weight: 800; display: flex; align-items: center; gap: 12px; }
        .title-area p { margin: 8px 0 0; color: var(--text-muted); font-size: 17px; }

        /* Grid */
        .inventory-grid {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 40px 60px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 30px;
        }

        /* Card Design */
        .car-card {
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: 0.3s;
        }
        .car-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }

        .img-box { position: relative; padding: 12px; }
        .car-img { width: 100%; height: 210px; object-fit: cover; border-radius: 16px; background: #eee; }

        .badge {
            position: absolute;
            top: 24px;
            right: 24px;
            padding: 5px 14px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 800;
            color: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .status-showroom { background: var(--primary); }
        .status-display { background: #f97316; }

        .card-body { padding: 0 24px 24px; flex-grow: 1; }
        .car-name { font-size: 20px; font-weight: 700; margin: 12px 0 4px; }
        .car-meta { color: var(--text-muted); font-size: 14px; margin-bottom: 16px; }
        .car-price { font-size: 28px; font-weight: 900; color: var(--primary); }

        .card-footer {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            border-top: 1px solid var(--border);
            background: #fafafa;
        }
        .footer-action {
            padding: 16px 0;
            font-weight: 700;
            font-size: 14px;
            background: none;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }
        .action-edit { color: var(--text-muted); border-left: 1px solid var(--border); }
        .action-sold { color: #10b981; border-left: 1px solid var(--border); }
        .action-delete { color: #ef4444; }
        .footer-action:hover { background: #f1f5f9; }

        /* Modal */
        .modal {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(5px);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 100;
        }
        .modal-box {
            background: var(--white);
            width: 90%;
            max-width: 500px;
            border-radius: 24px;
            padding: 32px;
            animation: slideUp 0.3s ease-out;
        }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .form-label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-muted); font-size: 14px; }
        .input {
            width: 100%; padding: 14px; border: 1px solid var(--border);
            border-radius: 12px; margin-bottom: 20px; box-sizing: border-box; outline: none;
        }
        .input:focus { border-color: var(--primary); }

        .sold-overlay { opacity: 0.4; filter: grayscale(1); pointer-events: none; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-logo">
            <div class="logo-sq">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M4 4h4v4H4zm6 0h4v4h-4zm6 0h4v4h-4zM4 10h4v4H4zm6 0h4v4h-4zm6 0h4v4h-4zM4 16h4v4H4zm6 0h4v4h-4zm6 0h4v4h-4z"/></svg>
            </div>
            <span style="font-weight: 800; font-size: 22px;">Dashboard</span>
        </div>
        <div class="nav-actions">
            <button class="btn btn-primary">Dashboard</button>
            <button class="btn btn-ghost">Overview</button>
        </div>
    </nav>

    <header class="page-header">
        <div class="title-area">
            <h1>
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"/></svg>
                Car Inventory
            </h1>
            <p>Manage your car dealership inventory</p>
        </div>
        <button class="btn btn-primary" style="padding: 12px 24px;" onclick="openModal()">+ Add New Car</button>
    </header>

    <main class="inventory-grid" id="grid">
        <div class="car-card" id="c1">
            <div class="img-box">
                <div class="badge status-showroom">في المعرض</div>
                <img src="https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=500" class="car-img">
            </div>
            <div class="card-body">
                <div class="car-name">Ferrari SF90 Spider</div>
                <div class="car-meta">V8 Hybrid | Rosso Corsa</div>
                <div class="car-price">$550,000</div>
            </div>
            <div class="card-footer">
                <button class="footer-action action-edit">تعديل</button>
                <button class="footer-action action-sold" onclick="markSold('c1')">تم البيع</button>
                <button class="footer-action action-delete" onclick="removeItem('c1')">حذف</button>
            </div>
        </div>

        <div class="car-card" id="c2">
            <div class="img-box">
                <div class="badge status-display">عرض خارجي</div>
                <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=500" class="car-img">
            </div>
            <div class="card-body">
                <div class="car-name">Porsche 911 GT3</div>
                <div class="car-meta">Flat-6 | Jet Black</div>
                <div class="car-price">$190,000</div>
            </div>
            <div class="card-footer">
                <button class="footer-action action-edit">تعديل</button>
                <button class="footer-action action-sold" onclick="markSold('c2')">تم البيع</button>
                <button class="footer-action action-delete" onclick="removeItem('c2')">حذف</button>
            </div>
        </div>
    </main>

    <div class="modal" id="addModal">
        <div class="modal-box">
            <h2 style="margin: 0 0 24px; font-size: 24px;">إضافة سيارة جديدة</h2>
            
            <label class="form-label">اسم السيارة</label>
            <input type="text" class="input" placeholder="مثلاً: لاندكروزر 2026">

            <label class="form-label">التفاصيل</label>
            <input type="text" class="input" placeholder="V6 | ابيض">

            <label class="form-label">السعر</label>
            <input type="number" class="input" placeholder="0.00">

            <label class="form-label">الحالة</label>
            <div style="display: flex; gap: 20px; margin-bottom: 30px;">
                <label style="font-size: 14px;"><input type="radio" name="st" checked> في المعرض</label>
                <label style="font-size: 14px;"><input type="radio" name="st"> عرض خارجي</label>
            </div>

            <div style="display: flex; gap: 12px;">
                <button class="btn btn-primary" style="flex: 2; justify-content: center;" onclick="closeModal()">حفظ السيارة</button>
                <button class="btn btn-ghost" style="flex: 1; border: 1px solid var(--border);" onclick="closeModal()">إلغاء</button>
            </div>
        </div>
    </div>

    <script>
        function openModal() { document.getElementById('addModal').style.display = 'flex'; }
        function closeModal() { document.getElementById('addModal').style.display = 'none'; }
        
        function markSold(id) {
            document.getElementById(id).classList.add('sold-overlay');
        }

        function removeItem(id) {
            if(confirm('هل تريد حذف هذه السيارة من المخزون؟')) {
                const el = document.getElementById(id);
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 300);
            }
        }

        // إغلاق المودال عند الضغط خارج المربع
        window.onclick = function(event) {
            const modal = document.getElementById('addModal');
            if (event.target == modal) closeModal();
        }
    </script>

</body>
</html> -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة سيارة جديدة</title>
    <style>
        :root {
            --primary: #2563eb;
            --bg: #f8fafc;
            --text: #1e293b;
            --border: #e2e8f0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            background-color: var(--bg);
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }

        .form-container {
            background: white;
            width: 100%;
            max-width: 650px;
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid var(--border);
        }

        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { font-size: 26px; color: var(--text); margin: 0; }
        .header p { color: #64748b; margin-top: 5px; }

        .form-group { margin-bottom: 25px; }
        label { display: block; margin-bottom: 10px; font-weight: 700; color: #475569; font-size: 15px; }

        .input {
            width: 100%; padding: 14px; border: 1.5px solid var(--border);
            border-radius: 12px; box-sizing: border-box; outline: none; font-size: 15px;
        }

        .input:focus { border-color: var(--primary); }

        /* منطقة رفع الصور */
        .upload-zone {
            border: 2px dashed var(--primary);
            background: #f0f7ff;
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
        }

        .upload-zone:hover { background: #e0efff; }

        .upload-zone p { margin: 10px 0 0; color: var(--primary); font-weight: 600; }

        /* عرض الصور المرفوعة */
        .preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .img-card {
            position: relative;
            aspect-ratio: 1/1;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .img-card img { width: 100%; height: 100%; object-fit: cover; }

        .btn-remove {
            position: absolute; top: 5px; right: 5px;
            background: rgba(239, 68, 68, 0.9); color: white;
            border: none; border-radius: 50%; width: 22px; height: 22px;
            cursor: pointer; font-weight: bold; font-size: 12px;
        }

        /* خيارات الحالة */
        .status-box {
            display: flex; gap: 20px; background: #f1f5f9; padding: 15px; border-radius: 12px;
        }

        .btn-submit {
            width: 100%; background: var(--primary); color: white;
            padding: 18px; border: none; border-radius: 15px;
            font-size: 17px; font-weight: 800; cursor: pointer;
            margin-top: 20px;
        }

        #file-input { display: none; }
    </style>
</head>
<body>

<div class="form-container">
    <div class="header">
        <h1>إضافة سيارة جديدة</h1>
        <p>قم بتعبئة البيانات ورفع الصور ليتم عرضها في المعرض</p>
    </div>

    
    <form action="{{route('store')}}" method="post">

    @csrf
        <div class="form-group">
            <label>اسم السيارة</label>
            <input type="text" id="name" name="name"  class="input" placeholder="">
        </div> 

         <div class="form-group">
            <label>Brand</label>
            <input type="text" class="input" placeholder="">
        </div>

         <div class="form-group">
            <label>Model</label>
            <input type="text" class="input" placeholder="">
        </div>

         <div class="form-group">
            <label>year</label>
            <input type="text" class="input" placeholder="">
        </div>

        <div class="form-group">
            <label> price ($)</label>
            <input type="number" class="input" placeholder="0.00">
        </div>


         <div class="form-group">
            <label>Kmage</label>
            <input type="text" class="input" placeholder="">
        </div>

         <div class="form-group">
            <label>color</label>
            <input type="text" class="input" placeholder="">
        </div>

         <div class="form-group">
            <label>vin_num</label>
            <input type="text" class="input" placeholder="">
        </div>
<!-- 
         <div class="form-group">
            <label>type</label>
            <input type="text" class="input" placeholder="معرض او عرض خاص">
        </div> -->

         <div class="form-group">
            <label>تفاصيل</label>
            <input type="text" class="input" placeholder="">
        </div>


        <div class="form-group">
    <label>التاريخ</label>
    <input type="date" class="input">
</div>

<!-- <div class="form-group">
    <label>الوقت</label>
    <input type="time" class="input">
</div> -->


        <div class="form-group">
            <label>صور السيارة (يمكنك اختيار أكثر من صورة)</label>
            <div class="upload-zone" onclick="document.getElementById('file-input').click()">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" style="margin: 0 auto; display: block;">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/>
                </svg>
                <p>اضغط هنا لرفع الصور</p>
            </div>
            <input type="file" id="file-input" accept="image/*" multiple onchange="previewImages(this)">
            
            <div class="preview-grid" id="imagePreview"></div>
        </div>

        <div class="form-group">
            <label>حالة التواجد</label>
            <div class="status-box">
                <label><input type="radio" name="status" value="showroom" checked> في المعرض</label>
                <label><input type="radio" name="status" value="display"> عرض خاص</label>
            </div>
        </div>

        <button type="button" class="btn-submit" onclick="saveData()">حفظ السيارة في المعرض</button>
    </form>
</div>

<script>
    let allImages = [];

    function previewImages(input) {
        const previewGrid = document.getElementById('imagePreview');
        const files = Array.from(input.files);

        files.forEach((file) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const imgId = Date.now() + Math.random();
                allImages.push({ id: imgId, file: file });

                const div = document.createElement('div');
                div.className = 'img-card';
                div.id = `img-${imgId}`;
                div.innerHTML = `
                    <img src="${e.target.result}">
                    <button class="btn-remove" onclick="removeImg(${imgId})">×</button>
                `;
                previewGrid.appendChild(div);
            }
            reader.readAsDataURL(file);
        });
    }

    function removeImg(id) {
        allImages = allImages.filter(item => item.id !== id);
        document.getElementById(`img-${id}`).remove();
    }

    function saveData() {
        if(allImages.length === 0) {
            alert("يرجى إضافة صورة واحدة على الأقل!");
            return;
        }
        alert("تم حفظ السيارة وعدد الصور: " + allImages.length);
        // هنا يتم توجيه المستخدم لصفحة العرض أو إرسال البيانات
    }
</script>

</body>
</html>












