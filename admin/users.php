<?php
// admin/users.php
require_once 'includes/header.php';

// Fetch users
$stmt = $pdo->query("SELECT * FROM User ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>

<div class="card">
    <h3 style="margin-bottom: 1.5rem; color: var(--color-dark);">Registered Users</h3>

    <?php if (count($users) > 0): ?>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Registered Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $user): ?>
                        <tr>
                            <td><?= $user['user_id'] ?></td>
                            <td style="font-weight: 500;"><?= htmlspecialchars($user['name']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= htmlspecialchars($user['phone_number']) ?></td>
                            <td>
                                <span style="font-size: 0.8rem; font-weight: 600; padding: 0.2rem 0.6rem; border-radius: 4px; 
                                    <?= $user['role'] == 'admin' ? 'background: #1e293b; color: white;' : 'background: #e2e8f0; color: #475569;' ?>">
                                    <?= strtoupper($user['role']) ?>
                                </span>
                            </td>
                            <td style="color: #64748b; font-size: 0.9rem;"><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p style="color: #64748b;">No users found.</p>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
