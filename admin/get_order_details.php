<?php
require_once '../connect.php';
require_once 'admin_check.php';

if (!isset($_GET['order_id'])) {
    echo "Không tìm thấy đơn hàng";
    exit;
}

$order_id = $_GET['order_id'];

// Lấy thông tin đơn hàng
$order_sql = "SELECT * FROM orders WHERE id = ?";
$order_stmt = mysqli_prepare($link, $order_sql);
mysqli_stmt_bind_param($order_stmt, "i", $order_id);
mysqli_stmt_execute($order_stmt);
$order_result = mysqli_stmt_get_result($order_stmt);
$order = mysqli_fetch_assoc($order_result);

if (!$order) {
    echo "Không tìm thấy đơn hàng";
    exit;
}

// Lấy chi tiết đơn hàng
$details_sql = "SELECT od.*, p.name as product_name, p.image 
                FROM order_details od 
                JOIN products p ON od.product_id = p.id 
                WHERE od.order_id = ?";
$details_stmt = mysqli_prepare($link, $details_sql);
mysqli_stmt_bind_param($details_stmt, "i", $order_id);
mysqli_stmt_execute($details_stmt);
$details_result = mysqli_stmt_get_result($details_stmt);
?>

<div class="order-info">
    <h4>Thông tin đơn hàng #<?= $order['id'] ?></h4>
    <p><strong>Khách hàng:</strong> <?= htmlspecialchars($order['fullname']) ?></p>
    <p><strong>Điện thoại:</strong> <?= htmlspecialchars($order['phone']) ?></p>
    <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['address']) ?></p>
    <p><strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
    <p><strong>Trạng thái:</strong> <?= $order['status'] ?></p>
    <p><strong>Tổng tiền:</strong> <?= number_format($order['total']) ?>đ</p>
</div>

<div class="order-details">
    <h4>Chi tiết sản phẩm</h4>
    <button class="btn btn-success" onclick="addProductToOrder(<?= $order_id ?>)">
        <i class="fas fa-plus"></i> Thêm sản phẩm
    </button>
    <table style="margin-top: 15px;">
        <thead>
            <tr>
                <th>Hình ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>Thành tiền</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            if (mysqli_num_rows($details_result) > 0) {
                while ($detail = mysqli_fetch_assoc($details_result)) {
                    $subtotal = $detail['price'] * $detail['quantity'];
                    $total += $subtotal;
                    echo "<tr>";
                    echo "<td><img src='../images/{$detail['image']}' alt='{$detail['product_name']}' style='width: 50px; height: 50px; object-fit: cover; border-radius: 4px;'></td>";
                    echo "<td>" . htmlspecialchars($detail['product_name']) . "</td>";
                    echo "<td>{$detail['quantity']}</td>";
                    echo "<td>" . number_format($detail['price']) . "đ</td>";
                    echo "<td>" . number_format($subtotal) . "đ</td>";
                    echo "<td>";
                    echo "<button class='btn btn-warning' onclick='updateProductQuantity({$detail['id']}, {$detail['quantity']})' title='Sửa số lượng'>";
                    echo "<i class='fas fa-edit'></i>";
                    echo "</button>";
                    echo "<button class='btn btn-danger' onclick='removeProductFromOrder({$detail['id']})' title='Xóa sản phẩm'>";
                    echo "<i class='fas fa-trash'></i>";
                    echo "</button>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align: center; color: #666; font-style: italic;'>Chưa có sản phẩm nào trong đơn hàng</td></tr>";
            }
            ?>
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background: #f8f9fa;">
                <td colspan="4" style="text-align: right;">Tổng cộng:</td>
                <td><?= number_format($total) ?>đ</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</div>

<style>
.order-info {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.order-info h4 {
    color: #333;
    margin-bottom: 10px;
    border-bottom: 2px solid #d16b86;
    padding-bottom: 5px;
}

.order-info p {
    margin: 5px 0;
    color: #555;
}

.order-details h4 {
    color: #333;
    margin-bottom: 15px;
    border-bottom: 2px solid #d16b86;
    padding-bottom: 5px;
}

.order-details table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.order-details th,
.order-details td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #eee;
}

.order-details th {
    background: #f5e6f0;
    font-weight: 600;
    color: #333;
}

.order-details tbody tr:hover {
    background: #f9f9f9;
}

.btn {
    padding: 6px 10px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 12px;
    margin: 0 2px;
    transition: all 0.3s ease;
}

.btn i {
    font-size: 10px;
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-success:hover {
    background: #218838;
}

.btn-warning {
    background: #ffc107;
    color: #212529;
}

.btn-warning:hover {
    background: #e0a800;
}

.btn-danger {
    background: #dc3545;
    color: white;
}

.btn-danger:hover {
    background: #c82333;
}
</style>