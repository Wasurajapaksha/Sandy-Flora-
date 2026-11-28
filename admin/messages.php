<?php
// admin/messages.php
require_once 'includes/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg_id = (int)$_POST['message_id'];
    $reply = filter_input(INPUT_POST, 'reply_body', FILTER_SANITIZE_STRING);
    $admin_id = $_SESSION['user_id'];

    if ($reply) {
        try {
            $pdo->beginTransaction();
            
            $pdo->prepare("INSERT INTO Reply (message_id, admin_id, reply_body) VALUES (?, ?, ?)")->execute([$msg_id, $admin_id, $reply]);
            $pdo->prepare("UPDATE Message SET status = 'Replied' WHERE message_id = ?")->execute([$msg_id]);
            
            $pdo->commit();
            $message = "Reply sent successfully.";
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = "Failed to send reply.";
        }
    }
}

// Fetch messages
$stmt = $pdo->query("
    SELECT m.*, u.name as customer_name, u.email, r.reply_body 
    FROM Message m 
    JOIN User u ON m.user_id = u.user_id 
    LEFT JOIN Reply r ON m.message_id = r.message_id 
    ORDER BY m.send_date DESC
");
$messages = $stmt->fetchAll();
?>

<div class="card">
    <h3 style="margin-bottom: 1.5rem; color: var(--color-dark);">Customer Messages</h3>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if (count($messages) > 0): ?>
        <div style="display: flex; flex-direction: column; gap: 2rem;">
            <?php foreach($messages as $msg): ?>
                <div style="border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
                    <div style="background: #f8fafc; padding: 1rem 1.5rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong style="color: var(--color-dark); display: block; font-size: 1.1rem;"><?= htmlspecialchars($msg['subject']) ?></strong>
                            <span style="font-size: 0.85rem; color: #64748b;">From: <?= htmlspecialchars($msg['customer_name']) ?> (<?= htmlspecialchars($msg['email']) ?>) - <?= date('M d, Y H:i', strtotime($msg['send_date'])) ?></span>
                        </div>
                        <span style="font-size: 0.8rem; font-weight: 600; padding: 0.3rem 0.8rem; border-radius: 20px; 
                            <?= $msg['status'] == 'Replied' ? 'background: #dcfce7; color: #16a34a;' : 'background: #fef3c7; color: #d97706;' ?>">
                            <?= $msg['status'] ?>
                        </span>
                    </div>
                    
                    <div style="padding: 1.5rem;">
                        <p style="margin-bottom: 1.5rem; color: var(--color-text); line-height: 1.6;"><?= nl2br(htmlspecialchars($msg['message_body'])) ?></p>
                        
                        <?php if ($msg['status'] === 'Replied' && $msg['reply_body']): ?>
                            <div style="background: #f0fdf4; padding: 1rem 1.5rem; border-radius: 6px; border-left: 4px solid #16a34a;">
                                <strong style="color: #16a34a; display: block; margin-bottom: 0.5rem;"><i class="fa-solid fa-reply"></i> Your Reply:</strong>
                                <p><?= nl2br(htmlspecialchars($msg['reply_body'])) ?></p>
                            </div>
                        <?php else: ?>
                            <form action="messages.php" method="POST" style="margin-top: 1rem;">
                                <input type="hidden" name="message_id" value="<?= $msg['message_id'] ?>">
                                <textarea name="reply_body" rows="3" required placeholder="Type your reply here..." style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px; resize: vertical; margin-bottom: 0.8rem; font-family: inherit;"></textarea>
                                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Send Reply</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p style="color: #64748b;">No messages found.</p>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
