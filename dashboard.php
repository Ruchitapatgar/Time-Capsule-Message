    <?php
    require_once 'config.php';
    requireLogin();

    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];

    // Fetch all messages for the current user
    $query = "SELECT * FROM messages WHERE user_id = ? ORDER BY unlock_date ASC";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $messages = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    // Separate locked and unlocked messages
    $locked_messages = [];
    $unlocked_messages = [];
    $current_time = time();

    foreach ($messages as $message) {
        $unlock_timestamp = strtotime($message['unlock_date']);
        
        // Check if message should be unlocked
        if ($unlock_timestamp <= $current_time && !$message['is_unlocked']) {
            // Update message status to unlocked
            $update_query = "UPDATE messages SET is_unlocked = TRUE WHERE id = ?";
            $update_stmt = mysqli_prepare($conn, $update_query);
            mysqli_stmt_bind_param($update_stmt, "i", $message['id']);
            mysqli_stmt_execute($update_stmt);
            mysqli_stmt_close($update_stmt);
            $message['is_unlocked'] = true;
        }
        
        if ($message['is_unlocked'] || $unlock_timestamp <= $current_time) {
            $unlocked_messages[] = $message;
        } else {
            $locked_messages[] = $message;
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard - Time Capsule Messenger</title>
        <link rel="stylesheet" href="styles/style.css">
        <script src="scripts/countdown.js" defer></script>
    </head>
    <body>
        <nav class="navbar">
            <div class="nav-container">
                <a href="dashboard.php" class="nav-brand">⏰ Time Capsule</a>
                <div class="nav-links">
                    <span class="nav-user">Hello, <?php echo htmlspecialchars($username); ?>!</span>
                    <a href="logout.php" class="btn btn-small">Logout</a>
                </div>
            </div>
        </nav>

        <div class="container">
            <div class="dashboard-header">
                <h1>My Time Capsules</h1>
                <a href="create_message.php" class="btn btn-primary">+ Create New Message</a>
            </div>

            <?php if (empty($messages)): ?>
                <div class="empty-state">
                    <h3>No messages yet</h3>
                    <p>Create your first time capsule message to get started!</p>
                    <a href="create_message.php" class="btn btn-primary">Create Message</a>
                </div>
            <?php else: ?>
                
                <?php if (!empty($locked_messages)): ?>
                    <section class="message-section">
                        <h2>🔒 Locked Messages</h2>
                        <div class="message-grid">
                            <?php foreach ($locked_messages as $msg): ?>
                                <div class="message-card locked">
                                    <div class="message-header">
                                        <h3><?php echo htmlspecialchars($msg['title']); ?></h3>
                                        <span class="message-status status-locked">Locked</span>
                                    </div>
                                    <p class="message-date">Unlocks: <?php echo date('F j, Y g:i A', strtotime($msg['unlock_date'])); ?></p>
                                    <div class="countdown" data-unlock="<?php echo strtotime($msg['unlock_date']); ?>">
                                        <div class="countdown-display">Calculating...</div>
                                    </div>
                                    <p class="message-created">Created: <?php echo date('M j, Y', strtotime($msg['created_at'])); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if (!empty($unlocked_messages)): ?>
                    <section class="message-section">
                        <h2>🔓 Unlocked Messages</h2>
                        <div class="message-grid">
                            <?php foreach ($unlocked_messages as $msg): ?>
                                <div class="message-card unlocked">
                                    <div class="message-header">
                                        <h3><?php echo htmlspecialchars($msg['title']); ?></h3>
                                        <span class="message-status status-unlocked">Unlocked</span>
                                    </div>
                                    <p class="message-date">Unlocked: <?php echo date('F j, Y g:i A', strtotime($msg['unlock_date'])); ?></p>
                                    <p class="message-preview"><?php echo htmlspecialchars(substr($msg['content'], 0, 80)) . '...'; ?></p>
                                    <a href="view_message.php?id=<?php echo $msg['id']; ?>" class="btn btn-secondary btn-small">Read Message</a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>

            <?php endif; ?>
        </div>
    </body>
    </html>