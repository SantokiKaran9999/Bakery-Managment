<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

include("connect.php");

// Handle message deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete_sql = "DELETE FROM contact_messages WHERE id = ?";
    $stmt = mysqli_prepare($conn, $delete_sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $success_message = "Message deleted successfully!";
    } else {
        $error_message = "Failed to delete message.";
    }
    mysqli_stmt_close($stmt);
}

// Fetch messages
$sql = "SELECT id, name, email, address, phone_number, message, submission_time FROM contact_messages ORDER BY submission_time DESC";
$result = mysqli_query($conn, $sql);
$messages = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding-top: 60px;
        }

        main {
            padding: 30px;
            margin-left: 220px;
            transition: margin-left 0.3s ease;
        }

        h2 {
            color: #5C3A21;
            margin-bottom: 25px;
            font-size: 2em;
            border-bottom: 2px solid #D2B48C;
            padding-bottom: 10px;
            display: inline-block;
        }

        .message-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
            padding: 20px;
            border-left: 4px solid #D2B48C;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .message-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .message-name {
            font-weight: 600;
            color: #5C3A21;
            font-size: 1.2em;
        }

        .message-date {
            color: #777;
            font-size: 0.9em;
        }

        .message-email {
            color: #007bff;
            margin-bottom: 5px;
            display: block;
        }

        .message-phone {
            color: #28a745;
            margin-bottom: 10px;
            display: block;
        }

        .message-address {
            color: #6c757d;
            margin-bottom: 10px;
            font-style: italic;
        }

        .message-content {
            color: #333;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }

        .no-messages {
            text-align: center;
            padding: 40px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .alert {
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            main {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
<?php include("header.php"); ?>
<main>
    <h2>Contact Messages</h2>
    
    <?php if (isset($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php elseif (isset($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <?php if (empty($messages)): ?>
        <div class="no-messages">
            <i class="fas fa-envelope-open-text fa-3x mb-3" style="color: #D2B48C;"></i>
            <p>No messages to display at the moment.</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($messages as $msg): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="message-card">
                        <div class="message-header">
                            <span class="message-name"><?php echo htmlspecialchars($msg['name']); ?></span>
                            <span class="message-date"><?php echo date("M j, Y", strtotime($msg['submission_time'])); ?></span>
                        </div>
                        <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" class="message-email">
                            <i class="fas fa-envelope me-2"></i><?php echo htmlspecialchars($msg['email']); ?>
                        </a>
                        <?php if (!empty($msg['phone_number'])): ?>
                            <a href="tel:<?php echo htmlspecialchars($msg['phone_number']); ?>" class="message-phone">
                                <i class="fas fa-phone me-2"></i><?php echo htmlspecialchars($msg['phone_number']); ?>
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($msg['address'])): ?>
                            <div class="message-address">
                                <i class="fas fa-map-marker-alt me-2"></i><?php echo htmlspecialchars($msg['address']); ?>
                            </div>
                        <?php endif; ?>
                        <div class="message-content">
                            <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                        </div>
                        <div class="text-end">
                            <a href="contact_message.php?delete=<?php echo $msg['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this message?');">
                                <i class="fas fa-check-circle me-1"></i> Mark as Read
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>