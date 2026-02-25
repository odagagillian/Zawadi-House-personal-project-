<?php
session_start();
require 'connect.php';

// Restrict access to admins only
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: index.php");
    exit;
}

// Handle status update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE order_id=?");
    $stmt->bind_param("si", $status, $order_id);
    $stmt->execute();
    header("Location: manage_orders.php?updated=success");
    exit;
}

// Handle payment approval
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['approve_payment'])) {
    $order_id = intval($_POST['order_id']);
    $stmt = $conn->prepare("UPDATE orders SET payment_status='Approved' WHERE order_id=?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    header("Location: manage_orders.php?payment=approved");
    exit;
}

// Fetch all orders with customer details + payment status
$result = $conn->query("
    SELECT o.order_id, o.order_date, o.status, o.payment_status,
           u.full_name, u.email, u.phone_number, u.house_number, u.street_name
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    ORDER BY o.order_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Zawadi House - Manage Orders</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fdf2d1; padding: 20px; }
        h1 { color: #3b1f0a; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #8b4513; padding: 10px; text-align: left; }
        th { background: #f7d08a; }
        form { display: inline; }
        select { padding: 5px; }
        button { background: #8b4513; color: #fff; padding: 5px 10px; border: none; cursor: pointer; }
        button:hover { background: #3b1f0a; }

        /* Popup modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
        }
        .modal-content {
            background: #fff8e7;
            margin: 10% auto;
            padding: 20px;
            border-radius: 8px;
            width: 400px;
            text-align: center;
        }
        .close {
            float: right;
            cursor: pointer;
            font-size: 20px;
            color: #8b4513;
        }
    </style>
</head>
<body>
    <h1>Manage Orders</h1>
    <button onclick="window.location.href='admin_dashboard.php'">🏠 Back to Dashboard</button>

    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>House No.</th>
            <th>Street Name</th>
            <th>Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['order_id']; ?></td>
            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
            <td><?php echo htmlspecialchars($row['house_number']); ?></td>
            <td><?php echo htmlspecialchars($row['street_name']); ?></td>
            <td><?php echo $row['order_date']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                    <select name="status">
                        <option value="Pending" <?php if($row['status']=="Pending") echo "selected"; ?>>Pending</option>
                        <option value="Shipped" <?php if($row['status']=="Shipped") echo "selected"; ?>>Shipped</option>
                        <option value="Completed" <?php if($row['status']=="Completed") echo "selected"; ?>>Completed</option>
                        <option value="Cancelled" <?php if($row['status']=="Cancelled") echo "selected"; ?>>Cancelled</option>
                    </select>
                    <button type="submit" name="update_status">Update</button>
                </form>
                <button onclick="showPayment('<?php echo $row['order_id']; ?>','<?php echo $row['payment_status']; ?>')">Confirm Payment</button>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <!-- Modal -->
    <div id="paymentModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('paymentModal').style.display='none'">&times;</span>
            <h2>Payment Status</h2>
            <p id="paymentText"></p>
            <form method="POST" id="approveForm" style="display:none;">
                <input type="hidden" name="order_id" id="approveOrderId">
                <button type="submit" name="approve_payment">Approve Payment</button>
            </form>
        </div>
    </div>

    <script>
    function showPayment(orderId, status) {
        document.getElementById('paymentText').innerText = 
            "Order #" + orderId + " payment is " + status;

        // Show approve button only if pending
        if (status === "Pending") {
            document.getElementById('approveForm').style.display = 'block';
            document.getElementById('approveOrderId').value = orderId;
        } else {
            document.getElementById('approveForm').style.display = 'none';
        }

        document.getElementById('paymentModal').style.display = 'block';
    }
    </script>
</body>
</html>
