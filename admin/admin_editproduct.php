<?php
require_once '../connect.php';
require_once 'admin_check.php';

$admin_name = $_SESSION['admin_name'] ?? $_SESSION['admin_username'] ?? 'Admin';

// Kiểm tra id sản phẩm
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: admin_inventory.php");
    exit;
}

$product_id = intval($_GET['id']);

// Lấy thông tin sản phẩm
$stmt = mysqli_prepare($link, "SELECT * FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$product) {
    header("Location: admin_inventory.php");
    exit;
}

// Xử lý form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = intval($_POST['price']);
    $description = trim($_POST['description']);
    $category_id = intval($_POST['category_id']);
    $current_image = $product['image']; // Lưu ảnh hiện tại
    $new_image = $current_image; // Mặc định giữ ảnh cũ
    
    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Tên sản phẩm không được để trống";
    }
    
    if ($price <= 0) {
        $errors[] = "Giá sản phẩm phải lớn hơn 0";
    }
    
    // Xử lý upload ảnh mới (nếu có)
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
        $file_type = $_FILES['image']['type'];
        $file_size = $_FILES['image']['size'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($file_type, $allowed_types)) {
            $errors[] = "Chỉ chấp nhận file ảnh định dạng JPG, PNG, GIF";
        } else if ($file_size > $max_size) {
            $errors[] = "Kích thước file không được vượt quá 5MB";
        } else {
            // Tạo tên file unique
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $new_filename = 'product_' . $product_id . '_' . time() . '.' . $file_extension;
            $upload_path = '../images/' . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // Xóa ảnh cũ (nếu khác ảnh mặc định)
                if ($current_image && $current_image != 'default.jpg' && file_exists('../images/' . $current_image)) {
                    unlink('../images/' . $current_image);
                }
                $new_image = $new_filename;
            } else {
                $errors[] = "Không thể tải ảnh. Vui lòng thử lại";
            }
        }
    }
    
    if (empty($errors)) {
        // Cập nhật sản phẩm
        $stmt = mysqli_prepare($link, "UPDATE products SET name = ?, price = ?, description = ?, image = ?, category_id = ?, updated_at = NOW() 
WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sissii", 
            $name, 
            $price, 
            $description, 
            $new_image, 
            $category_id, 
            $product_id
        );
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success_message'] = "Cập nhật sản phẩm thành công!";
            header("Location: admin_inventory.php");
            exit;
        } else {
            $errors[] = "Có lỗi xảy ra khi cập nhật sản phẩm";
        }
        mysqli_stmt_close($stmt);
    }
}

// Lấy danh sách danh mục
$categories = mysqli_query($link, "SELECT * FROM categories ORDER BY name");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa sản phẩm - Daisy Flower</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #d16b86;
            --primary-light: #f5e6f0;
            --text: #333;
            --bg: #f4f6f9;
            --white: #fff;
            --shadow: 0 4px 15px rgba(0,0,0,0.05);
            --radius: 10px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); }
        
        .dashboard { display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar {
            width: 250px; background: var(--primary-light); padding: 20px;
            position: fixed; height: 100vh; border-right: 1px solid #e8d5e0;
        }
        .brand { text-align: center; font-weight: bold; font-size: 24px; margin-bottom: 30px; color: var(--text); }
        .nav { list-style: none; }
        .nav a {
            display: block; padding: 12px 20px; color: var(--text); text-decoration: none;
            border-radius: 8px; margin-bottom: 5px; transition: all 0.3s ease;
        }
        .nav a:hover, .nav a.active { background: rgba(232, 213, 224, 0.6); transform: translateX(5px); }
        
        /* Main */
        .main { flex: 1; margin-left: 250px; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header h2 { font-size: 24px; color: var(--text); }
        .user-info { display: flex; align-items: center; gap: 15px; font-size: 14px; color: var(--text); }
        .logout { display: flex; align-items: center; text-decoration: none; margin-left: 10px; }
        .logout img { width: 24px; height: 24px; }
        
        /* Form */
        .form-container { background: var(--white); padding: 30px; border-radius: var(--radius); box-shadow: var(--shadow); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: var(--text); font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;
            font-size: 14px; transition: border-color 0.3s ease;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none; border-color: var(--primary);
        }
        
        .form-group textarea { resize: vertical; height: 100px; }
        
        /* Image upload */
        .image-upload-container { 
            display: flex; gap: 20px; align-items: flex-start; 
            padding: 15px; border: 2px dashed #ddd; border-radius: 8px; 
            background: #fafafa; margin-bottom: 20px;
        }
        .current-image { 
            width: 150px; flex-shrink: 0; text-align: center; 
        }
        .current-image img { 
            width: 100%; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
        }
        .current-image p { 
            margin-top: 10px; font-size: 14px; color: #666; 
        }
        
        .upload-area { 
            flex: 1; 
        }
        .upload-area input[type="file"] { 
            margin-bottom: 10px; 
        }
        .upload-info { 
            font-size: 13px; color: #666; line-height: 1.5; 
        }
        .upload-info .size-limit { 
            color: #dc3545; font-weight: 500; 
        }
        
        /* Image preview */
        .image-preview { 
            margin-top: 15px; display: none; 
        }
        .image-preview img { 
            width: 150px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
        }
        .image-preview p { 
            margin-top: 8px; font-size: 14px; color: var(--primary); font-weight: 500; 
        }
        
        .btn-submit {
            background: var(--primary); color: var(--white); border: none; padding: 12px 25px;
            border-radius: 6px; font-size: 16px; cursor: pointer; transition: 0.3s;
            margin-right: 10px;
        }
        .btn-submit:hover { background: #c2185b; }
        
        .btn-cancel {
            background: #6c757d; color: var(--white); border: none; padding: 12px 25px;
            border-radius: 6px; font-size: 16px; cursor: pointer; transition: 0.3s;
            text-decoration: none; display: inline-block;
        }
        .btn-cancel:hover { background: #5a6268; }
        
        .form-actions { display: flex; gap: 10px; margin-top: 30px; }
        
        /* Alert */
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 6px; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        
        /* Product preview */
        .product-preview { display: flex; gap: 20px; margin-bottom: 30px; }
        .product-image { width: 150px; flex-shrink: 0; }
        .product-image img { width: 100%; border-radius: 8px; }
        .product-info { flex: 1; }
        .product-info h3 { margin-bottom: 10px; color: var(--text); }
        .product-info .price { font-size: 18px; font-weight: bold; color: var(--primary); }
        .product-info .stock { font-size: 14px; color: #666; margin-top: 5px; }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; }
            .header { flex-direction: column; gap: 15px; }
            .form-actions { flex-direction: column; }
            .product-preview { flex-direction: column; }
            .product-image { width: 100%; max-width: 200px; margin: 0 auto; }
            .image-upload-container { flex-direction: column; text-align: center; }
            .current-image { width: 100%; max-width: 200px; margin: 0 auto; }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="brand">Daisy Flower</div>
            <ul class="nav">
                <li><a href="admin_dashboard.php?page=dashboard"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="admin_dashboard.php?page=orders"><i class="fas fa-box"></i> Quản lý đơn hàng</a></li>
                <li><a href="admin_dashboard.php?page=doanhthu"><i class="fas fa-chart-line"></i> Thống kê doanh thu</a></li>
                <li><a href="admin_dashboard.php?page=sales" class="active"><i class="fas fa-cubes"></i> Quản lý kho</a></li>
            </ul>
        </div>

        <!-- Main -->
        <div class="main">
            <div class="header">
                <h2>Sửa thông tin sản phẩm</h2>
                <div class="user-info">
                    <span>Xin chào, <strong><?= htmlspecialchars($admin_name) ?></strong></span>
                    <a href="admin_logout.php" class="logout">
                        <img src="../images/logout.png" alt="Đăng xuất" />
                    </a>
                </div>
            </div>
            
            <div class="form-container">
                <!-- Product Preview -->
                <div class="product-preview">
                    <div class="product-image">
                        <img src="../images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                    </div>
                    <div class="product-info">
                        <h3>Thông tin hiện tại:</h3>
                        <div class="price"><?= number_format($product['price']) ?>đ</div>
                        <div class="stock">Tồn kho: <?= $product['stock_quantity'] ?> sản phẩm</div>
                    </div>
                </div>
                
                <!-- Show errors -->
                <?php if (isset($errors) && !empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <div><?= htmlspecialchars($error) ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <!-- Form -->
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Tên sản phẩm *</label>
                        <input type="text" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Danh mục</label>
                        <select name="category_id" required>
                            <?php
                            $cate = mysqli_query($link, "SELECT * FROM categories");
                            while($c = mysqli_fetch_assoc($cate)){
                                $selected = ($c['id'] == $product['category_id']) ? 'selected' : '';
                                echo "<option value='{$c['id']}' $selected>{$c['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="price">Giá sản phẩm (VNĐ) *</label>
                        <input type="number" id="price" name="price" value="<?= $product['price'] ?>" min="1" required>
                    </div>
                    
                    <!-- Image Upload Section -->
                    <div class="form-group">
                        <label>Hình ảnh sản phẩm</label>
                        <div class="image-upload-container">
                            <div class="current-image">
                                <img src="../images/<?= htmlspecialchars($product['image']) ?>" alt="Ảnh hiện tại">
                                <p>Ảnh hiện tại</p>
                            </div>
                            <div class="upload-area">
                                <input type="file" id="image" name="image" accept="image/*">
                                <div class="upload-info">
                                    <p><strong>Hướng dẫn:</strong></p>
                                    <p>• Chọn file ảnh mới để thay thế ảnh hiện tại</p>
                                    <p>• Chấp nhận: JPG, PNG, GIF</p>
                                    <p class="size-limit">• Kích thước tối đa: 5MB</p>
                                    <p>• Để trống nếu không muốn đổi ảnh</p>
                                </div>
                                <div class="image-preview" id="imagePreview">
                                    <img src="" alt="Ảnh xem trước">
                                    <p>Ảnh mới sẽ được cập nhật</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Mô tả sản phẩm</label>
                        <textarea id="description" name="description" placeholder="Nhập mô tả chi tiết về sản phẩm..."><?= htmlspecialchars($product['description']) ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Lưu thay đổi
                        </button>
                        <a href="admin_inventory.php" class="btn-cancel">
                            <i class="fas fa-times"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Format giá sản phẩm
        document.getElementById('price').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value) {
                e.target.value = value;
            }
        });
        
        // Preview ảnh khi chọn file
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('imagePreview');
            
            if (file) {
                // Kiểm tra kích thước file
                if (file.size > 5 * 1024 * 1024) {
                    alert('Kích thước file không được vượt quá 5MB');
                    e.target.value = '';
                    preview.style.display = 'none';
                    return;
                }
                
                // Kiểm tra định dạng file
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Chỉ chấp nhận file ảnh định dạng JPG, PNG, GIF');
                    e.target.value = '';
                    preview.style.display = 'none';
                    return;
                }
                
                // Hiển thị preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.querySelector('img').src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        });
        
        
    </script>
</body>
</html>