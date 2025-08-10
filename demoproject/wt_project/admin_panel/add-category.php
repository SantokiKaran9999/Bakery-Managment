<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

include("connect.php");

$display_message = "";

// Handle delete action
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    // Check if category is used in products
    $check_products = mysqli_query($conn, "SELECT COUNT(*) FROM products WHERE category_id = $delete_id");
    $product_count = mysqli_fetch_row($check_products)[0];
    
    if ($product_count > 0) {
        $display_message = "Cannot delete category - it is being used by products!";
    } else {
        $delete_query = mysqli_query($conn, "DELETE FROM categories WHERE id = $delete_id");
        if ($delete_query) {
            $display_message = "Category deleted successfully!";
        } else {
            $display_message = "Error deleting category: " . mysqli_error($conn);
        }
    }
}

// Handle update action
if (isset($_POST['update_category'])) {
    $category_id = intval($_POST['category_id']);
    $new_name = trim($_POST['new_name']);
    
    if (empty($new_name)) {
        $display_message = "Category name cannot be empty!";
    } else {
        // Check if new name already exists
        $check_stmt = mysqli_prepare($conn, "SELECT id FROM categories WHERE name = ? AND id != ?");
        mysqli_stmt_bind_param($check_stmt, "si", $new_name, $category_id);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);
        
        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $display_message = "Category name already exists!";
        } else {
            $update_stmt = mysqli_prepare($conn, "UPDATE categories SET name = ? WHERE id = ?");
            mysqli_stmt_bind_param($update_stmt, "si", $new_name, $category_id);
            
            if (mysqli_stmt_execute($update_stmt)) {
                $display_message = "Category updated successfully!";
            } else {
                $display_message = "Error updating category: " . mysqli_stmt_error($update_stmt);
            }
            mysqli_stmt_close($update_stmt);
        }
        mysqli_stmt_close($check_stmt);
    }
}

// Handle add action
if (isset($_POST['add_category'])) {
    $category_name = trim($_POST['category_name']);

    if (empty($category_name)) {
        $display_message = "Category name cannot be empty!";
    } else {
        $check_stmt = mysqli_prepare($conn, "SELECT id FROM categories WHERE name = ?");
        mysqli_stmt_bind_param($check_stmt, "s", $category_name);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $display_message = "Category already exists!";
        } else {
            $insert_stmt = mysqli_prepare($conn, "INSERT INTO categories (name) VALUES (?)");
            mysqli_stmt_bind_param($insert_stmt, "s", $category_name);

            if (mysqli_stmt_execute($insert_stmt)) {
                $display_message = "Category added successfully!";
            } else {
                $display_message = "Error adding category: " . mysqli_stmt_error($insert_stmt);
            }
            mysqli_stmt_close($insert_stmt);
        }
        mysqli_stmt_close($check_stmt);
    }
}

// Fetch all categories
$categories = [];
$categories_query = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name ASC");
if ($categories_query) {
    while ($row = mysqli_fetch_assoc($categories_query)) {
        $categories[] = $row;
    }
} else {
    $display_message = "Error fetching categories: " . mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories | Chocolate Bliss</title>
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
        
        .category-form {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 40px;
            max-width: 800px;
            margin: 0 auto 40px;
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
        
        .form-control {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.25rem rgba(210, 180, 140, 0.25);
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
        
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #bb2d3b;
        }
        
        .btn-warning {
            background-color: #ffc107;
            color: var(--dark);
        }
        
        .btn-warning:hover {
            background-color: #ffca2c;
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
        
        .categories-table {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 30px;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th {
            background-color: var(--accent);
            color: var(--dark);
            padding: 12px 15px;
            text-align: left;
        }
        
        .table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        
        .table tr:last-child td {
            border-bottom: none;
        }
        
        .table tr:hover {
            background-color: rgba(210, 180, 140, 0.1);
        }
        
        .no-categories {
            text-align: center;
            padding: 20px;
            color: var(--secondary);
        }
        
        .update-form {
            display: none;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
            border: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <?php if(!empty($display_message)): ?>
        <div class='display_message <?= strpos($display_message, 'Error') !== false || strpos($display_message, 'empty') !== false || strpos($display_message, 'already exists') !== false || strpos($display_message, 'Cannot delete') !== false ? 'error' : '' ?>'>
            <span><?= $display_message ?></span>
            <i class='fas fa-times' onclick='this.parentElement.style.display="none"'></i>
        </div>
    <?php endif; ?>
    
    <div class="main-content">
        <div class="category-form">
            <h2 class="section-title">Add New Category</h2>
            
            <form method="POST">
                <div class="mb-4">
                    <label for="category_name" class="form-label">Category Name</label>
                    <input type="text" class="form-control" id="category_name" name="category_name" required>
                </div>
                
                <button type="submit" name="add_category" class="btn btn-main">Add Category</button>
            </form>
        </div>
        
        <div class="categories-table">
            <h2 class="section-title">Manage Categories</h2>
            
            <?php if(!empty($categories)): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($categories as $category): ?>
                            <tr>
                                <td><?= htmlspecialchars($category['id']) ?></td>
                                <td>
                                    <?= htmlspecialchars($category['name']) ?>
                                    <?php if(isset($_GET['edit_id']) && $_GET['edit_id'] == $category['id']): ?>
                                        <div class="update-form">
                                            <form method="POST">
                                                <input type="hidden" name="category_id" value="<?= $category['id'] ?>">
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="new_name" value="<?= htmlspecialchars($category['name']) ?>" required>
                                                    <button class="btn btn-warning" type="submit" name="update_category">Update</button>
                                                    <a href="add-category.php" class="btn btn-secondary">Cancel</a>
                                                </div>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    
                                    <a href="add-category.php?delete_id=<?= $category['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this category?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-categories">
                    <p>No categories found. Add your first category above.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>