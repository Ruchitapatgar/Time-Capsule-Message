<?php
require_once 'config.php';
requireLogin();

$error = '';
$success = '';

// Handle message creation
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitizeInput($_POST['title']);
    $content = sanitizeInput($_POST['content']);
    $unlock_date = $_POST['unlock_date'];
    $recipient_email = !empty($_POST['recipient_email']) ? sanitizeInput($_POST['recipient_email']) : null;
    
    // Validation
    if (empty($title) || empty($content) || empty($unlock_date)) {
        $error = "Title, content, and unlock date are required.";
    } elseif (strtotime($unlock_date) <= time()) {
        $error = "Unlock date must be in the future.";
    } elseif ($recipient_email && !filter_var($recipient_email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid recipient email format.";
    } else {
        // Insert message into database
        $user_id = $_SESSION['user_id'];
        $query = "INSERT INTO messages (user_id, recipient_email, title, content, unlock_date) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "issss", $user_id, $recipient_email, $title, $content, $unlock_date);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "Time capsule created successfully!";
            // Clear form
            $title = $content = $unlock_date = $recipient_email = '';
        } else {
            $error = "Failed to create message. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}

// Get minimum date (tomorrow)
$min_date = date('Y-m-d\TH:i', strtotime('+1 day'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Message - Time Capsule Messenger</title>
    <link rel="stylesheet" href="styles/style.css">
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
        <div class="form-container">
            <h1>Create Time Capsule Message</h1>
            <p class="subtitle">Write a message for your future self or someone special</p>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                    <a href="dashboard.php">View Dashboard</a>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="message-form">
                <div class="form-group">
                    <label for="title">Message Title</label>
                    <input type="text" id="title" name="title" 
                           placeholder="e.g., Birthday 2025, Goals for Next Year" 
                           value="<?php echo isset($title) ? htmlspecialchars($title) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="content">Your Message</label>
                    <textarea id="content" name="content" rows="8" 
                              placeholder="Write your message here... What do you want to remember? What do you hope for?"
                              required><?php echo isset($content) ? htmlspecialchars($content) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="unlock_date">Unlock Date & Time</label>
                    <input type="datetime-local" id="unlock_date" name="unlock_date" 
                           min="<?php echo $min_date; ?>"
                           value="<?php echo isset($unlock_date) ? $unlock_date : ''; ?>" required>
                    <small>Choose when this message can be opened</small>
                </div>
                
                <div class="form-group">
                    <label for="recipient_email">Recipient Email (Optional)</label>
                    <input type="email" id="recipient_email" name="recipient_email" 
                           placeholder="Send notification to this email when unlocked"
                           value="<?php echo isset($recipient_email) ? htmlspecialchars($recipient_email) : ''; ?>">
                    <small>Leave empty if this message is just for you</small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Create Time Capsule</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>