<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Car</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        textarea {
            resize: vertical;
        }
        button {
            background: #007bff;
            color: #fff;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Add Car</h2>

    <form action="{{ route('store') }}" method="POST" enctype="multipart/form-data" >
        @csrf
        
        <div class="form-group">
            <label>Car Name</label>
            <input type="text" name="name" required id="name">
        </div>

        <div class="form-group">
            <label>Brand</label>
            <input type="text" name="brand" required id="brand">
        </div>

        <div class="form-group">
            <label>Model</label>
            <input type="text" name="model" required id="model">
        </div>

        <div class="form-group">
            <label>Year</label>
            <input type="number" name="year" min="1900" max="2099" required id="year">
        </div>

        <div class="form-group">
            <label>Purchase Price</label>
            <input type="number" name="purchase_price" step="0.01" required id="purchase_price">
        </div>

        <div class="form-group">
            <label>Selling Price</label>
            <input type="number" name="selling_price" step="0.01" id="selling_price">
        </div>

        <div class="form-group">
            <label>Mileage</label>
            <input type="number" name="mileage" id="mileage">
        </div>

        <div class="form-group">
            <label>Color</label>
            <input type="text" name="color" id="color">
        </div>

        <div class="form-group">
            <label>VIN Number</label>
            <input type="text" name="vin_number" id="vin_number">
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" id="status">
                <option value="available">Available</option>
                <option value="sold">Sold</option>
                <option value="maintenance">Maintenance</option>
            </select>
        </div>

        <div class="form-group">
            <label>Type</label>
            <select name="type" id="type">
                <option value="showroom">showroom</option>
                <option value="private">private</option>
             
            </select>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4" id="description"></textarea>
        </div>


        <div class="form-group">
        <label>Car Image</label>
        <input type="file" name="image" id="image" accept="image/*">
    </div>

        <button type="submit">Save Car</button>

    </form>
</div>

</body>
</html>
