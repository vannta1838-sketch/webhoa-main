<?php
session_start();
include("connect.php");

// --- TỰ ĐỘNG SETUP CSDL CHO DANH MỤC VÀ MÔ TẢ ---
mysqli_query($link, "CREATE TABLE IF NOT EXISTS categories (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255) NOT NULL)");
$checkCatCol = mysqli_query($link, "SHOW COLUMNS FROM products LIKE 'category_id'");
if (mysqli_num_rows($checkCatCol) == 0) {
    mysqli_query($link, "ALTER TABLE products ADD COLUMN category_id INT DEFAULT 0");
}
$checkDescCol = mysqli_query($link, "SHOW COLUMNS FROM products LIKE 'description'");
if (mysqli_num_rows($checkDescCol) == 0) {
    mysqli_query($link, "ALTER TABLE products ADD COLUMN description TEXT");
}
// -------------------------------------------------

$msg = '';

// 1. XỬ LÝ THÊM DANH MỤC MỚI
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $cat_name = mysqli_real_escape_string($link, trim($_POST['cat_name']));
    if (!empty($cat_name)) {
        mysqli_query($link, "INSERT INTO categories (name) VALUES ('$cat_name')");
        $msg = "<div class='success-msg'>✅ Đã thêm danh mục: <strong>$cat_name</strong></div>";
    }
}

// 2. XỬ LÝ THÊM SẢN PHẨM MỚI
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($link, $_POST['name']);
    $price = (int)$_POST['price'];
    $description = mysqli_real_escape_string($link, $_POST['description']);
    $category_id = (int)$_POST['category_id']; // Lấy ID danh mục

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = time() . "_" . preg_replace("/[^a-zA-Z0-9.-]/", "_", basename($_FILES["image"]["name"]));
        if (move_uploaded_file($_FILES["image"]["tmp_name"], "images/" . $image_name)) {
            $sql = "INSERT INTO products (name, price, image, flash_sale_discount, description, category_id) 
                    VALUES ('$name', $price, '$image_name', 0, '$description', $category_id)";
            if (mysqli_query($link, $sql)) {
                $msg = "<div class='success-msg'>✅ Đã thêm sản phẩm thành công!</div>";
            } else {
                $msg = "<div class='error-msg'>❌ Lỗi: " . mysqli_error($link) . "</div>";
            }
        }
    } else {
        $msg = "<div class='error-msg'>❌ Vui lòng chọn một hình ảnh hợp lệ!</div>";
    }
}

// 3. XỬ LÝ XÓA SẢN PHẨM
if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $res_img = mysqli_query($link, "SELECT image FROM products WHERE id = $del_id");
    if($row_img = mysqli_fetch_assoc($res_img)) {
        @unlink("images/" . $row_img['image']); 
    }
    mysqli_query($link, "DELETE FROM products WHERE id = $del_id");
    header("Location: admin_products.php?deleted=1");
    exit();
}
if(isset($_GET['deleted'])) $msg = "<div class='success-msg'>🗑️ Đã xóa sản phẩm thành công!</div>";

// Lấy danh sách danh mục để đổ vào Dropdown
$categories_res = mysqli_query($link, "SELECT * FROM categories");
$cats_arr = [];
while($c = mysqli_fetch_assoc($categories_res)) { $cats_arr[] = $c; }

// Lấy danh sách sản phẩm (Kết nối với bảng categories để lấy tên danh mục)
$products = mysqli_query($link, "SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Sản Phẩm | Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; padding: 20px;}
        .admin-container { max-width: 1000px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .success-msg { color: #155724; background-color: #d4edda; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: bold;}
        .add-form { background: #fdf2f5; padding: 20px; border-radius: 8px; border: 1px dashed #d16b86; margin-bottom: 30px; }
        .form-group { margin-bottom: 15px; display: flex; flex-direction: column;}
        .form-group label { font-weight: bold; margin-bottom: 5px;}
        .form-group input, .form-group textarea, .form-group select { padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 15px;}
        .btn-add { background: #d16b86; color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;}
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border: 1px solid #eee; text-align: left; vertical-align: middle;}
        th { background: #333; color: white; }
        .cat-badge { background: #eef7ff; color: #005baa; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>

<div class="admin-container">
    <h2>🛍️ Quản Lý Cửa Hàng</h2>
    <div style="margin-bottom: 20px;">
        <a href="index.php" style="color: #005baa; text-decoration: none;">&larr; Về trang chủ</a> | 
        <a href="admin_flashsale.php" style="color: #005baa; text-decoration: none;">⚡ Quản lý Flash Sale</a>
    </div>

    <?php echo $msg; ?>

    <div class="add-form" style="background: #eef7ff; border-color: #005baa;">
        <h3 style="margin-top:0; color:#005baa;">📂 1. Thêm Danh Mục Sản Phẩm</h3>
        <form method="POST" style="display: flex; gap: 10px;">
            <input type="text" name="cat_name" placeholder="Nhập tên loại hoa (VD: Bó Hoa, Giỏ Hoa...)" required style="flex:1; padding: 10px; border-radius: 5px; border: 1px solid #ccc;">
            <button type="submit" name="add_category" class="btn-add" style="background: #005baa;">+ Thêm Danh Mục</button>
        </form>
    </div>

    <div class="add-form">
        <h3 style="margin-top:0; color:#b10053;">➕ 2. Thêm Sản Phẩm Mới</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Thuộc danh mục:</label>
                <select name="category_id" required>
                    <option value="">-- Chọn danh mục --</option>
                    <?php foreach($cats_arr as $c): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label>Tên sản phẩm:</label><input type="text" name="name" required></div>
            <div class="form-group"><label>Giá tiền (VNĐ):</label><input type="number" name="price" required></div>
            <div class="form-group"><label>Mô tả chi tiết:</label><textarea name="description" rows="3" required></textarea></div>
            <div class="form-group"><label>Hình ảnh sản phẩm:</label><input type="file" name="image" accept="image/*" required></div>
            <button type="submit" name="add_product" class="btn-add">💾 Lưu Sản Phẩm</button>
        </form>
    </div>

    <h3>Danh sách sản phẩm</h3>
    <table>
        <tr><th>ID</th><th>Hình ảnh</th><th>Tên sản phẩm</th><th>Danh mục</th><th>Giá tiền</th><th>Xóa</th></tr>
        <?php while($p = mysqli_fetch_assoc($products)): ?>
        <tr>
            <td>#<?php echo $p['id']; ?></td>
            <td><img src="images/<?php echo $p['image']; ?>" width="50" style="border-radius:5px;"></td>
            <td><strong><?php echo htmlspecialchars($p['name']); ?></strong></td>
            <td><span class="cat-badge"><?php echo $p['cat_name'] ? $p['cat_name'] : 'Chưa phân loại'; ?></span></td>
            <td><?php echo number_format($p['price'], 0); ?>₫</td>
            <td><a href="admin_products.php?delete=<?php echo $p['id']; ?>" style="color:red; font-weight:bold; text-decoration:none;" onclick="return confirm('Xóa?');">Xóa</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>