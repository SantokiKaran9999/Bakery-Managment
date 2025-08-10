<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<?php
include("connect.php"); // Assuming connect.php establishes your database connection

$display_message = ""; // Initialize message variable

// Fetch categories from the database
$categories = [];
$categories_query = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name ASC");
if ($categories_query) {
    while ($row = mysqli_fetch_assoc($categories_query)) {
        $categories[] = $row;
    }
} else {
    $display_message = "Error fetching categories: " . mysqli_error($conn);
}

if(isset($_POST['add_product']))
{
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_quantity = $_POST['product_quantity'];
    $product_description = $_POST['product_description'];
    $category_id = $_POST['category_id']; // New: Get selected category ID

    $product_image = $_FILES['product_image']['name'];
    $product_image_temp_name = $_FILES['product_image']['tmp_name'];
    $product_image_folder = 'images/'.$product_image;

    // IMPORTANT: Use prepared statements for security!
    // This is much safer against SQL injection than direct string concatenation.

    $stmt = mysqli_prepare($conn, "INSERT INTO `products` (product_name, product_price, product_quantity, product_description, image, category_id) VALUES (?, ?, ?, ?, ?, ?)");

    if ($stmt) {
        // Bind parameters: s=string, i=integer, d=double, b=blob
        // Here: product_name(s), product_price(s - though it's decimal, varchar in DB, so 's' works),
        // product_quantity(i), product_description(s), image(s), category_id(i)
        mysqli_stmt_bind_param($stmt, "ssisss", $product_name, $product_price, $product_quantity, $product_description, $product_image, $category_id);

        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            move_uploaded_file($product_image_temp_name, $product_image_folder);
            $display_message = "Product inserted successfully";
        } else {
            $display_message = "Error inserting product: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        $display_message = "Error preparing statement: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | Chocolate Bliss</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #5C3A21;
            --secondary: #8B4513;
            --light: #F8F1E9;
            --dark: #2A1A0F;
            --accent: #D2B48C;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #FFF9F0;
            color: var(--dark);
        }
        
        .main-content {
            margin-left: 220px;
            padding: 30px;
            width: calc(100% - 220px);
            min-height: 100vh;
        }
        
        .product-form {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .section-title {
            color: var(--primary);
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
            font-weight: 600;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--accent);
        }
        
        .form-label {
            font-weight: 500;
            color: var(--secondary);
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.25rem rgba(210, 180, 140, 0.25);
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .custom-file-upload {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: white;
            border: 1px dashed var(--accent);
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 20px;
        }
        
        .custom-file-upload:hover {
            background-color: rgba(210, 180, 140, 0.1);
        }
        
        .custom-file-upload .file-name {
            display: block;
            margin-top: 8px;
            color: var(--secondary);
            font-weight: 500;
        }
        
        .btn-main {
            background-color: var(--primary);
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            transition: all 0.3s;
        }
        
        .btn-main:hover {
            background-color: var(--dark);
            transform: translateY(-2px);
        }
        
        .btn-outline {
            background-color: transparent;
            color: var(--primary);
            border: 1px solid var(--primary);
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-outline:hover {
            background-color: rgba(92, 58, 33, 0.1);
        }
        
        .image-preview {
            width: 150px;
            height: 150px;
            border-radius: 8px;
            background-color: #f8f9fa;
            border: 1px dashed #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin: 0 auto 20px;
        }
        
        .image-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        .display_message {
            width: calc(100% - 235px);
            margin-left: 250px;
            padding: 15px 20px;
            background-color: #28a745;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .display_message.error {
            background-color: #dc3545;
        }
        
        .display_message i {
            cursor: pointer;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <?php if(!empty($display_message)): ?>
        <div class='display_message <?= (strpos($display_message, 'Failed') !== false || strpos($display_message, 'Error') !== false) ? 'error' : '' ?>'>
            <span><?= $display_message ?></span>
            <i class='fas fa-times' onclick='this.parentElement.style.display="none"'></i>
        </div>
    <?php endif; ?>
    
    <div class="main-content">
        <div class="product-form">
            <h2 class="section-title">Add New Product</h2>
            
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="image-preview">
                    <i class="fas fa-camera fa-3x text-muted"></i>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="product_name" class="form-label">Product Name</label>
                        <input type="text" class="form-control" id="product_name" name="product_name" required>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <label for="product_price" class="form-label">Price (₹)</label>
                        <input type="text" class="form-control" id="product_price" name="product_price" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="product_quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="product_quantity" name="product_quantity" min="1" required>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <label for="category_id" class="form-label">Category</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">-- Select Category --</option>
                            <?php foreach($categories as $category): ?>
                                <option value="<?= $category['id'] ?>">
                                    <?= htmlspecialchars($category['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="product_description" class="form-label">Description</label>
                    <textarea class="form-control" id="product_description" name="product_description" rows="4" required></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Product Image</label>
                    <label for="file-upload" class="custom-file-upload">
                        <i class="fas fa-cloud-upload-alt fa-2x"></i>
                        <span class="file-name" id="file-name-display">Click to upload image</span>
                    </label>
                    <input type="file" id="file-upload" name="product_image" accept="image/*" required>
                </div>
                
                <div class="d-flex gap-3">
                    <button type="submit" name="add_product" class="btn btn-main flex-grow-1">Add Product</button>
                    <a href="view-product.php" class="btn btn-outline flex-grow-1">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // File upload preview
        document.getElementById('file-upload').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Click to upload image';
            document.getElementById('file-name-display').textContent = fileName;
            
            if (e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const preview = document.querySelector('.image-preview');
                    preview.innerHTML = `<img src="${event.target.result}" alt="Preview">`;
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    </script>
</body>
</html>