<?php
// dashboard.php
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$stmt = $pdo->prepare("SELECT * FROM User WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch orders
$order_stmt = $pdo->prepare("SELECT * FROM Orders WHERE user_id = ? ORDER BY order_date DESC");
$order_stmt->execute([$user_id]);
$orders = $order_stmt->fetchAll();

// Fetch messages
$msg_stmt = $pdo->prepare("SELECT m.*, r.reply_body, r.send_date as reply_date FROM Message m LEFT JOIN Reply r ON m.message_id = r.message_id WHERE m.user_id = ? ORDER BY m.send_date DESC");
$msg_stmt->execute([$user_id]);
$messages = $msg_stmt->fetchAll();

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'profile';
?>

<section style="padding: 4rem 2rem; max-width: 1200px; margin: 0 auto;">
    <h1 class="section-title">My Dashboard</h1>

    <div style="display: grid; grid-template-columns: 250px 1fr; gap: 3rem; margin-top: 2rem;">
        
        <!-- Sidebar Navigation -->
        <div style="background: var(--color-white); padding: 2rem; border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow); align-self: start;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="width: 80px; height: 80px; background: var(--color-light-pink); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: white; font-size: 2.5rem; font-weight: bold;">
                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
                <h3 style="color: var(--color-dark);"><?= htmlspecialchars($user['name']) ?></h3>
                <p style="font-size: 0.9rem; color: #666;"><?= htmlspecialchars($user['email']) ?></p>
            </div>
            
            <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem;">
                <li><a href="?tab=profile" style="display: block; padding: 1rem; border-radius: 8px; transition: var(--transition); <?= $tab === 'profile' ? 'background: var(--color-rose-gold); color: white;' : 'color: var(--color-dark);' ?>"><i class="fa-regular fa-user" style="width: 25px;"></i> Profile Info</a></li>
                <li><a href="?tab=orders" style="display: block; padding: 1rem; border-radius: 8px; transition: var(--transition); <?= $tab === 'orders' ? 'background: var(--color-rose-gold); color: white;' : 'color: var(--color-dark);' ?>"><i class="fa-solid fa-box" style="width: 25px;"></i> My Orders</a></li>
                <li><a href="?tab=messages" style="display: block; padding: 1rem; border-radius: 8px; transition: var(--transition); <?= $tab === 'messages' ? 'background: var(--color-rose-gold); color: white;' : 'color: var(--color-dark);' ?>"><i class="fa-regular fa-envelope" style="width: 25px;"></i> Messages</a></li>
                <li><a href="logout.php" style="display: block; padding: 1rem; border-radius: 8px; color: #dc2626; transition: var(--transition);"><i class="fa-solid fa-arrow-right-from-bracket" style="width: 25px;"></i> Logout</a></li>
            </ul>
        </div>

        <!-- Main Content Area -->
        <div style="background: var(--color-white); padding: 3rem; border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow);">
            
            <?php if ($tab === 'profile'): ?>
                <h2 style="color: var(--color-rose-gold); margin-bottom: 2rem;">Profile Information</h2>
                <div style="display: grid; gap: 1.5rem;">
                    <div><strong style="display: block; color: #666;">Full Name</strong> <div style="font-size: 1.1rem; padding: 0.5rem 0; border-bottom: 1px solid #eee;"><?= htmlspecialchars($user['name']) ?></div></div>
                    <div><strong style="display: block; color: #666;">Email Address</strong> <div style="font-size: 1.1rem; padding: 0.5rem 0; border-bottom: 1px solid #eee;"><?= htmlspecialchars($user['email']) ?></div></div>
                    <div><strong style="display: block; color: #666;">Phone Number</strong> <div style="font-size: 1.1rem; padding: 0.5rem 0; border-bottom: 1px solid #eee;"><?= htmlspecialchars($user['phone_number']) ?: 'Not provided' ?></div></div>
                    <div><strong style="display: block; color: #666;">Member Since</strong> <div style="font-size: 1.1rem; padding: 0.5rem 0; border-bottom: 1px solid #eee;"><?= date('F j, Y', strtotime($user['created_at'])) ?></div></div>
                </div>

            <?php elseif ($tab === 'orders'): ?>
                <h2 style="color: var(--color-rose-gold); margin-bottom: 2rem;">Order History</h2>
                <?php if (count($orders) > 0): ?>
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background: var(--color-bg-light); text-align: left;">
                                    <th style="padding: 1rem; border-bottom: 2px solid var(--color-light-pink);">Order ID</th>
                                    <th style="padding: 1rem; border-bottom: 2px solid var(--color-light-pink);">Date</th>
                                    <th style="padding: 1rem; border-bottom: 2px solid var(--color-light-pink);">Total</th>
                                    <th style="padding: 1rem; border-bottom: 2px solid var(--color-light-pink);">Status</th>
                                    <th style="padding: 1rem; border-bottom: 2px solid var(--color-light-pink);">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($orders as $order): ?>
                                    <tr style="border-bottom: 1px solid #eee;">
                                        <td style="padding: 1rem;">#<?= str_pad($order['order_id'], 5, '0', STR_PAD_LEFT) ?></td>
                                        <td style="padding: 1rem;"><?= date('M d, Y', strtotime($order['order_date'])) ?></td>
                                        <td style="padding: 1rem;">Rs. <?= number_format($order['total_amount'], 2) ?></td>
                                        <td style="padding: 1rem;">
                                            <?php 
                                            $status_color = match($order['status']) {
                                                'Pending' => '#f59e0b',
                                                'Confirmed' => '#3b82f6',
                                                'Delivered' => '#10b981',
                                                'Cancelled' => '#ef4444',
                                                default => '#6b7280'
                                            };
                                            ?>
                                            <span style="background: <?= $status_color ?>20; color: <?= $status_color ?>; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600;"><?= $order['status'] ?></span>
                                        </td>
                                        <td style="padding: 1rem;">
                                        <a href="order_details.php?order_id=<?= $order['order_id']?>"    
                                        style="padding: 6px 16px; background: #8B5CF6; color: white; border-radius: 4px; text-decoration: none; display: inline-block; font_weight: 500;"> View
                                        </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 3rem; background: var(--color-bg-light); border-radius: var(--border-radius);">
                        <i class="fa-solid fa-box-open" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
                        <p>You haven't placed any orders yet.</p>
                        <a href="products.php" class="nav-btn" style="display: inline-block; margin-top: 1rem;">Start Shopping</a>
                    </div>
                <?php endif; ?>

            <?php elseif ($tab === 'messages'): ?>
                <h2 style="color: var(--color-rose-gold); margin-bottom: 2rem;">My Messages</h2>
                <?php if (count($messages) > 0): ?>
                    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                        <?php foreach($messages as $msg): ?>
                            <div style="border: 1px solid #eee; border-radius: var(--border-radius); overflow: hidden;">
                                <div style="background: var(--color-bg-light); padding: 1rem 1.5rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee;">
                                    <strong style="font-size: 1.1rem; color: var(--color-dark);"><?= htmlspecialchars($msg['subject']) ?></strong>
                                    <span style="font-size: 0.85rem; color: #666;"><?= date('M d, Y H:i', strtotime($msg['send_date'])) ?></span>
                                </div>
                                <div style="padding: 1.5rem; background: #fff;">
                                    <p style="margin-bottom: 1rem;"><?= nl2br(htmlspecialchars($msg['message_body'])) ?></p>
                                    
                                    <?php if ($msg['reply_body']): ?>
                                        <div style="background: #f0fdf4; padding: 1rem; border-radius: 8px; border-left: 4px solid #15803d; margin-top: 1rem;">
                                            <strong style="display: block; color: #15803d; margin-bottom: 0.5rem;"><i class="fa-solid fa-reply"></i> Reply from Sandy Flora <span style="font-size: 0.8rem; font-weight: normal; color: #666; float: right;"><?= date('M d, Y H:i', strtotime($msg['reply_date'])) ?></span></strong>
                                            <p><?= nl2br(htmlspecialchars($msg['reply_body'])) ?></p>
                                        </div>
                                    <?php else: ?>
                                        <div style="font-size: 0.9rem; color: #f59e0b; margin-top: 1rem;"><i class="fa-regular fa-clock"></i> Awaiting reply</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 3rem; background: var(--color-bg-light); border-radius: var(--border-radius);">
                        <i class="fa-regular fa-comments" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
                        <p>You haven't sent any messages.</p>
                        <a href="contact.php" class="nav-btn" style="display: inline-block; margin-top: 1rem;">Contact Us</a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
