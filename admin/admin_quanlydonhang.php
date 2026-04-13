<?php
require_once '../connect.php';
require_once 'admin_check.php';

// Xử lý các thao tác
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_status':
                $order_id = $_POST['order_id'];
                $new_status = $_POST['status'];
                $sql = "UPDATE orders SET status = ? WHERE id = ?";
                $stmt = mysqli_prepare($link, $sql);
                mysqli_stmt_bind_param($stmt, "si", $new_status, $order_id);
                if (mysqli_stmt_execute($stmt)) {
                    echo "<script>alert('Cập nhật trạng thái thành công!'); window.location.href='admin_quanlydonhang.php';</script>";
                }
                break;
                
            case 'delete_order':
                $order_id = $_POST['order_id'];
                // Xóa chi tiết đơn hàng trước
                mysqli_query($link, "DELETE FROM order_details WHERE order_id = $order_id");
                // Xóa đơn hàng
                mysqli_query($link, "DELETE FROM orders WHERE id = $order_id");
                echo "<script>alert('Xóa đơn hàng thành công!'); window.location.href='admin_quanlydonhang.php';</script>";
                break;
                
            case 'add_product_to_order':
                $order_id = $_POST['order_id'];
                $product_id = $_POST['product_id'];
                $quantity = $_POST['quantity'];
                
                // Lấy giá sản phẩm
                $product_result = mysqli_query($link, "SELECT price FROM products WHERE id = $product_id");
                $product = mysqli_fetch_assoc($product_result);
                $price = $product['price'];
                $subtotal = $price * $quantity;
                
                // Thêm sản phẩm vào đơn hàng
                $sql = "INSERT INTO order_details (order_id, product_id, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($link, $sql);
                mysqli_stmt_bind_param($stmt, "iiiii", $order_id, $product_id, $quantity, $price, $subtotal);
                mysqli_stmt_execute($stmt);
                
                // Cập nhật tổng tiền đơn hàng
                $total_result = mysqli_query($link, "SELECT SUM(subtotal) as total FROM order_details WHERE order_id = $order_id");
                $total_row = mysqli_fetch_assoc($total_result);
                $new_total = $total_row['total'];
                
                mysqli_query($link, "UPDATE orders SET total = $new_total WHERE id = $order_id");
                
                echo "<script>alert('Thêm sản phẩm thành công!'); window.location.href='admin_quanlydonhang.php';</script>";
                break;
                
            case 'update_product_quantity':
                $detail_id = $_POST['detail_id'];
                $new_quantity = $_POST['new_quantity'];
                
                // Lấy thông tin chi tiết đơn hàng
                $detail_result = mysqli_query($link, "SELECT * FROM order_details WHERE id = $detail_id");
                $detail = mysqli_fetch_assoc($detail_result);
                $new_subtotal = $detail['price'] * $new_quantity;
                
                // Cập nhật số lượng
                mysqli_query($link, "UPDATE order_details SET quantity = $new_quantity, subtotal = $new_subtotal WHERE id = $detail_id");
                
                // Cập nhật tổng tiền đơn hàng
                $order_id = $detail['order_id'];
                $total_result = mysqli_query($link, "SELECT SUM(subtotal) as total FROM order_details WHERE order_id = $order_id");
                $total_row = mysqli_fetch_assoc($total_result);
                $new_total = $total_row['total'];
                
                mysqli_query($link, "UPDATE orders SET total = $new_total WHERE id = $order_id");
                
                echo "<script>alert('Cập nhật số lượng thành công!'); window.location.href='admin_quanlydonhang.php';</script>";
                break;
                
            case 'remove_product_from_order':
                $detail_id = $_POST['detail_id'];
                
                // Lấy order_id trước khi xóa
                $detail_result = mysqli_query($link, "SELECT order_id FROM order_details WHERE id = $detail_id");
                $detail = mysqli_fetch_assoc($detail_result);
                $order_id = $detail['order_id'];
                
                // Xóa sản phẩm khỏi đơn hàng
                mysqli_query($link, "DELETE FROM order_details WHERE id = $detail_id");
                
                // Cập nhật tổng tiền đơn hàng
                $total_result = mysqli_query($link, "SELECT SUM(subtotal) as total FROM order_details WHERE order_id = $order_id");
                $total_row = mysqli_fetch_assoc($total_result);
                $new_total = $total_row['total'] ?? 0;
                
                mysqli_query($link, "UPDATE orders SET total = $new_total WHERE id = $order_id");
                
                echo "<script>alert('Xóa sản phẩm thành công!'); window.location.href='admin_quanlydonhang.php';</script>";
                break;
        }
    }
}

// Lấy danh sách đơn hàng
$sql = "SELECT * FROM orders ORDER BY created_at DESC";
$result = mysqli_query($link, $sql);

// Lấy danh sách sản phẩm để thêm vào đơn hàng
$products_sql = "SELECT * FROM products WHERE status = 'active' ORDER BY name";
$products_result = mysqli_query($link, $products_sql);

// Lấy tên admin từ session
$admin_name = $_SESSION['admin_name'] ?? $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý đơn hàng</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; }
    .dashboard-container { display: flex; min-height: 100vh; }

    /* Sidebar */
    .sidebar {
      width: 250px; background: #f5e6f0; color: #333; padding: 20px;
      position: fixed; height: 100vh; border-right: 1px solid #e8d5e0;
    }
    .brand { text-align: center; font-weight: bold; font-size: 24px; margin-bottom: 30px; color: #333; }
    .sidebar-nav { list-style: none; }
    .sidebar-nav li a {
      display: block; padding: 12px 20px; color: #333; text-decoration: none;
      border-radius: 8px; margin-bottom: 5px; transition: all 0.3s ease;
    }
    .sidebar-nav li a:hover, .sidebar-nav li a.active {
      background: rgba(232, 213, 224, 0.6); color: #222; transform: translateX(5px);
    }

    /* Main Content */
    .main-content { flex: 1; margin-left: 250px; padding: 30px; }
    .main-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .main-content h2 { font-size: 24px; color: #333; margin: 0; }
    .user-greeting { display: flex; align-items: center; gap: 15px; font-size: 14px; color: #333; }
    .logout-link { display: inline-flex; align-items: center; text-decoration: none; margin-left: 10px; }
    .logout-link img { width: 24px; height: 24px; }

    /* Table */
    .table-container { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: center; font-size: 14px; }
    th { background: #f5e6f0; color: #333; font-weight: 600; }
    tr:hover { background: #f9f9f9; }

    .status-badge {
      padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 500;
    }
    .status-pending { background: #fff3cd; color: #856404; }
    .status-shipping { background: #cce5ff; color: #0066cc; }
    .status-delivered { background: #e8f5e8; color: #2e7d32; }
    .status-cancelled { background: #ffebee; color: #c62828; }

    /* Buttons */
    .btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; margin: 2px; }
    .btn-primary { background: #007bff; color: white; }
    .btn-success { background: #28a745; color: white; }
    .btn-danger { background: #dc3545; color: white; }
    .btn-warning { background: #ffc107; color: black; }
    .btn-info { background: #17a2b8; color: white; }

    /* Modal */
    .modal {
      display: none; position: fixed; z-index: 1000; left: 0; top: 0;
      width: 100%; height: 100%; background: rgba(0,0,0,0.5);
    }
    .modal-content {
      background: white; margin: 5% auto; padding: 20px; border-radius: 8px;
      width: 80%; max-width: 800px; max-height: 80vh; overflow-y: auto;
    }
    .close { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
    .close:hover { color: black; }

    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: 600; }
    .form-group select, .form-group input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }

    .order-details { margin-top: 15px; }
    .order-details table { margin-top: 10px; }
    .order-details th, .order-details td { padding: 8px; font-size: 13px; }

    @media (max-width: 768px) {
      .sidebar { width: 100%; height: auto; position: relative; }
      .main-content { margin-left: 0; }
      .main-header { flex-direction: column; gap: 15px; }
      table { font-size: 12px; }
      th, td { padding: 8px 6px; }
    }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
      <div class="brand">Daisy Flower</div>
      <ul class="sidebar-nav">
        <li><a href="admin_dashboard.php?page=dashboard"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="admin_quanlydonhang.php" class="active"><i class="fas fa-box"></i> Quản lý đơn hàng</a></li>
        <li><a href="admin_revenue.php"><i class="fas fa-chart-line"></i> Thống kê doanh thu</a></li>
        <li><a href="admin_dashboard.php?page=sales"><i class="fas fa-cubes"></i> Quản lý kho</a></li>
      </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
      <div class="main-header">
        <h2>📦 Quản lý đơn hàng</h2>
        <div class="user-greeting">
          <span>Xin chào, <strong><?= htmlspecialchars($admin_name) ?></strong></span>
          <a href="admin_logout.php" class="logout-link">
            <img src="../images/logout.png" alt="Đăng xuất" />
          </a>
        </div>
      </div>
      
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Khách hàng</th>
              <th>SĐT</th>
              <th>Địa chỉ</th>
              <th>Ngày đặt</th>
              <th>Tổng tiền</th>
              <th>Trạng thái</th>
              <th>Thao tác</th>
            </tr>
          </thead>
          <tbody>
            <?php
              if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                  $status_class = '';
                  switch($row['status']) {
                    case 'Chờ duyệt': $status_class = 'status-pending'; break;
                    case 'Đang giao': $status_class = 'status-shipping'; break;
                    case 'Đã giao': $status_class = 'status-delivered'; break;
                    case 'Đã hủy': $status_class = 'status-cancelled'; break;
                  }
                  
                  echo "<tr>";
                  echo "<td>#{$row['id']}</td>";
                  echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                  echo "<td>" . date('d/m/Y H:i', strtotime($row['created_at'])) . "</td>";
                  echo "<td>" . number_format($row['total']) . "đ</td>";
                  echo "<td><span class='status-badge $status_class'>{$row['status']}</span></td>";
                  echo "<td>";
                  echo "<button class='btn btn-info' onclick='viewOrderDetails({$row['id']})'>Chi tiết</button>";
                  echo "<button class='btn btn-warning' onclick='updateStatus({$row['id']})'>Cập nhật</button>";
                  echo "<button class='btn btn-danger' onclick='deleteOrder({$row['id']})'>Xóa</button>";
                  echo "</td>";
                  echo "</tr>";
                }
              } else {
                echo "<tr><td colspan='8' style='text-align: center; color: #666; font-style: italic;'>Chưa có đơn hàng nào</td></tr>";
              }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Modal Chi tiết đơn hàng -->
  <div id="orderDetailsModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal('orderDetailsModal')">&times;</span>
      <h3>Chi tiết đơn hàng</h3>
      <div id="orderDetailsContent"></div>
    </div>
  </div>

  <!-- Modal Cập nhật trạng thái -->
  <div id="statusModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal('statusModal')">&times;</span>
      <h3>Cập nhật trạng thái đơn hàng</h3>
      <form method="POST">
        <input type="hidden" name="action" value="update_status">
        <input type="hidden" name="order_id" id="statusOrderId">
        <div class="form-group">
          <label>Trạng thái:</label>
          <select name="status" id="statusSelect">
            <option value="Chờ duyệt">Chờ duyệt</option>
            <option value="Đang giao">Đang giao</option>
            <option value="Đã giao">Đã giao</option>
            <option value="Đã hủy">Đã hủy</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
      </form>
    </div>
  </div>

  <!-- Modal Thêm sản phẩm -->
  <div id="addProductModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal('addProductModal')">&times;</span>
      <h3>Thêm sản phẩm vào đơn hàng</h3>
      <form method="POST">
        <input type="hidden" name="action" value="add_product_to_order">
        <input type="hidden" name="order_id" id="addProductOrderId">
        <div class="form-group">
          <label>Sản phẩm:</label>
          <select name="product_id" required>
            <option value="">-- Chọn sản phẩm --</option>
            <?php
              mysqli_data_seek($products_result, 0);
              while($product = mysqli_fetch_assoc($products_result)) {
                echo "<option value='{$product['id']}'>{$product['name']} - " . number_format($product['price']) . "đ</option>";
              }
            ?>
          </select>
        </div>
        <div class="form-group">
          <label>Số lượng:</label>
          <input type="number" name="quantity" min="1" required>
        </div>
        <button type="submit" class="btn btn-success">Thêm sản phẩm</button>
      </form>
    </div>
  </div>

  <script>
    function viewOrderDetails(orderId) {
      fetch(`get_order_details.php?order_id=${orderId}`)
        .then(response => response.text())
        .then(data => {
          document.getElementById('orderDetailsContent').innerHTML = data;
          document.getElementById('orderDetailsModal').style.display = 'block';
        });
    }

    function updateStatus(orderId) {
      document.getElementById('statusOrderId').value = orderId;
      document.getElementById('statusModal').style.display = 'block';
    }

    function deleteOrder(orderId) {
      if (confirm('Bạn có chắc muốn xóa đơn hàng này?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
          <input type="hidden" name="action" value="delete_order">
          <input type="hidden" name="order_id" value="${orderId}">
        `;
        document.body.appendChild(form);
        form.submit();
      }
    }

    function addProductToOrder(orderId) {
      document.getElementById('addProductOrderId').value = orderId;
      document.getElementById('addProductModal').style.display = 'block';
    }

    function updateProductQuantity(detailId, currentQuantity) {
      const newQuantity = prompt('Nhập số lượng mới:', currentQuantity);
      if (newQuantity && newQuantity > 0) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
          <input type="hidden" name="action" value="update_product_quantity">
          <input type="hidden" name="detail_id" value="${detailId}">
          <input type="hidden" name="new_quantity" value="${newQuantity}">
        `;
        document.body.appendChild(form);
        form.submit();
      }
    }

    function removeProductFromOrder(detailId) {
      if (confirm('Bạn có chắc muốn xóa sản phẩm này khỏi đơn hàng?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
          <input type="hidden" name="action" value="remove_product_from_order">
          <input type="hidden" name="detail_id" value="${detailId}">
        `;
        document.body.appendChild(form);
        form.submit();
      }
    }

    function closeModal(modalId) {
      document.getElementById(modalId).style.display = 'none';
    }

    // Đóng modal khi click bên ngoài
    window.onclick = function(event) {
      if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
      }
    }
  </script>
</body>
</html>