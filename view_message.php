<?php
require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$message_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch the message
$query = "SELECT * FROM messages WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $message_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$message = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Check if message exists and belongs to user
if (!$message) {
    header("Location: dashboard.php");
    exit();
}

// Check if message is unlocked
$unlock_timestamp = strtotime($message['unlock_date']);
$is_unlocked = $unlock_timestamp <= time();

// Update unlock status if needed
if ($is_unlocked && !$message['is_unlocked']) {
    $update_query = "UPDATE messages SET is_unlocked = TRUE WHERE id = ?";
    $update_stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($update_stmt, "i", $message_id);
    mysqli_stmt_execute($update_stmt);
    mysqli_stmt_close($update_stmt);
    
    // Send email notification if recipient email exists and email not sent yet
    if ($message['recipient_email'] && !$message['email_sent']) {
        sendUnlockNotification($message);
    }
}

// Function to send email notification (basic implementation)
function sendUnlockNotification($message) {
    global $conn;
    
    $to = $message['recipient_email'];
    $subject = "Time Capsule Unlocked: " . $message['title'];
    $message_body = "Hello!\n\n";
    $message_body .= "Your time capsule message has been unlocked!\n\n";
    $message_body .= "Title: " . $message['title'] . "\n\n";
    $message_body .= "Message:\n" . $message['content'] . "\n\n";
    $message_body .= "Created on: " . date('F j, Y', strtotime($message['created_at'])) . "\n";
    $message_body .= "Unlocked on: " . date('F j, Y g:i A', strtotime($message['unlock_date'])) . "\n\n";
    $message_body .= "Best regards,\nTime Capsule Messenger";
    
    $headers = "From: " . FROM_EMAIL . "\r\n";
    $headers .= "Reply-To: " . FROM_EMAIL . "\r\n";
    
    // Send email (requires proper mail configuration on server)
    if (mail($to, $subject, $message_body, $headers)) {
        // Mark email as sent
        $update_query = "UPDATE messages SET email_sent = TRUE WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "i", $message['id']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($message['title']); ?> - Time Capsule</title>
    <link rel="stylesheet" href="styles/style.css">
    <script src="scripts/countdown.js" defer></script>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="dashboard.php" class="nav-brand">⏰ Time Capsule</a>
            <div class="nav-links">
                <a href="dashboard.php" class="btn btn-small">Back to Dashboard</a>
                <a href="logout.php" class="btn btn-small">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="message-detail">
            <?php if ($is_unlocked): ?>
                <!-- Unlocked Message Display -->
                <div class="message-unlocked-view">
                    <div class="unlock-animation">🔓</div>
                    <h1><?php echo htmlspecialchars($message['title']); ?></h1>
                    
                    <div class="message-meta">
                        <p><strong>Created:</strong> <?php echo date('F j, Y g:i A', strtotime($message['created_at'])); ?></p>
                        <p><strong>Unlocked:</strong> <?php echo date('F j, Y g:i A', strtotime($message['unlock_date'])); ?></p>
                        <?php if ($message['recipient_email']): ?>
                            <p><strong>Recipient:</strong> <?php echo htmlspecialchars($message['recipient_email']); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="message-content-box">
                        <p class="message-content"><?php echo nl2br(htmlspecialchars($message['content'])); ?></p>
                    </div>
                    
                    <div class="message-actions">
                        <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
                    </div>
                </div>
                
            <?php else: ?>
                <!-- Locked Message Display -->
                <div class="message-locked-view">
                    <div class="lock-icon">🔒</div>
                    <h1><?php echo htmlspecialchars($message['title']); ?></h1>
                    <p class="lock-message">This message is still locked. Come back when it's time!</p>
                    
                    <div class="unlock-info">
                        <p><strong>Unlock Date:</strong></p>
                        <p class="unlock-date"><?php echo date('F j, Y g:i A', strtotime($message['unlock_date'])); ?></p>
                    </div>
                    
                    <div class="countdown-large" data-unlock="<?php echo $unlock_timestamp; ?>">
                        <div class="countdown-display">Calculating...</div>
                    </div>
                    
                    <div class="message-actions">
                        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>