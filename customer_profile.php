<?php
session_start();
require 'connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch current profile
$stmt = $conn->prepare("SELECT full_name, email, phone_number, address, house_number, street_name FROM users WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $phone_number = trim($_POST['phone_number']);
    $address = trim($_POST['address']);
    $house_number = trim($_POST['house_number']);
    $street_name = trim($_POST['street_name']);
    $email = trim($_POST['email']);

    $update = $conn->prepare("UPDATE users SET full_name=?, phone_number=?, address=?, house_number=?, street_name=?, email=? WHERE user_id=?");
    $update->bind_param("ssssssi", $full_name, $phone_number, $address, $house_number, $street_name, $email, $user_id);
    $update->execute();

    $success_message = "Profile updated successfully!";
    if (empty($full_name) || empty($phone_number) || empty($address) || empty($house_number) || empty($street_name)) {
        $error_message = "All fields are required.";
    } else {
        $_SESSION['profile_updated'] = true;
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Profile - Zawadi House</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f6f4; padding: 20px; }
        h1 { color: #f7f5f3; }
        form { background: #3b1f0a; padding: 40px; border-radius: 10px; max-width: 600px; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #8b4513; border-radius: 4px; }
        button { background: #8b4513; color: #fff; padding: 10px 15px; border: none; cursor: pointer; }
        button:hover { background: #3b1f0a; }
    </style>
</head>
<body>
    <h1>Complete Your Profile</h1>
    <?php if (isset($success_message)) echo "<p style='color:green;'>$success_message</p>"; ?>
    <form method="POST">
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" placeholder="Full Name" required><br><br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" placeholder="Email" required><br><br>
        <input type="text" name="phone_number" value="<?php echo htmlspecialchars($user['phone_number']); ?>" placeholder="Phone Number" required><br><br>
        <textarea name="address" placeholder="Estate / Area"><?php echo htmlspecialchars($user['address']); ?></textarea><br><br>
        <input type="text" name="house_number" value="<?php echo htmlspecialchars($user['house_number']); ?>" placeholder="House Number"><br><br>
        <input type="text" name="street_name" value="<?php echo htmlspecialchars($user['street_name']); ?>" placeholder="Street Name"><br><br>
        <button type="submit">Save Profile</button>
    </form>
</body>
</html>
