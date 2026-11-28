<?php
// contact.php
require_once 'includes/header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_STRING);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

    if (empty($subject) || empty($message)) {
        $error = 'Please fill in all required fields.';
    } elseif (!$user_id) {
        $error = 'You must be logged in to send a message.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO Message (user_id, subject, message_body) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $subject, $message]);
            $success = 'Your message has been sent successfully! We will get back to you soon.';
        } catch (PDOException $e) {
            $error = 'Failed to send message: ' . $e->getMessage();
        }
    }
}
?>

<section style="padding: 4rem 2rem; max-width: 1000px; margin: 0 auto;">
    <h1 class="section-title">Contact Us</h1>

    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; margin-top: 2rem;">

        <!-- Contact Info -->
        <div
            style="background: var(--color-white); padding: 3rem; border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow);">
            <h2 style="color: var(--color-rose-gold); margin-bottom: 2rem;">Get in Touch</h2>
            <ul style="list-style: none; font-size: 1.1rem; line-height: 2;">
                <li style="margin-bottom: 1rem;"><i class="fa-solid fa-location-dot"
                        style="color: var(--color-rose-gold); width: 30px;"></i> Welimada Boralanda, Sri Lanka</li>
                <li style="margin-bottom: 1rem;"><i class="fa-solid fa-phone"
                        style="color: var(--color-rose-gold); width: 30px;"></i> +94 77 123 4567</li>
                <li style="margin-bottom: 1rem;"><i class="fa-solid fa-envelope"
                        style="color: var(--color-rose-gold); width: 30px;"></i> info@sandyflora.lk</li>
            </ul>

            <h3 style="margin-top: 2rem; margin-bottom: 1rem;">Connect with us</h3>
            <div style="display: flex; gap: 1rem;">
                <a href="#" class="nav-btn" style="background: #25D366; color: white;"><i
                        class="fa-brands fa-whatsapp"></i> WhatsApp</a>
                <a href="#" class="nav-btn" style="background: #1877F2; color: white;"><i
                        class="fa-brands fa-facebook-f"></i> Facebook</a>
            </div>
        </div>

        <!-- Contact Form -->
        <div
            style="background: var(--color-white); padding: 3rem; border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow);">
            <h2 style="color: var(--color-rose-gold); margin-bottom: 2rem;">Send a Message</h2>

            <?php if ($error): ?>
                <div
                    style="background: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: var(--border-radius); margin-bottom: 1rem;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div
                    style="background: #dcfce7; color: #15803d; padding: 1rem; border-radius: var(--border-radius); margin-bottom: 1rem;">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['user_id'])): ?>
                <form action="contact.php" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div>
                        <label for="subject"
                            style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Subject</label>
                        <input type="text" id="subject" name="subject" required
                            style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: var(--border-radius); font-family: inherit;">
                    </div>
                    <div>
                        <label for="message"
                            style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Message</label>
                        <textarea id="message" name="message" rows="5" required
                            style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: var(--border-radius); font-family: inherit; resize: vertical;"></textarea>
                    </div>
                    <button type="submit" class="nav-btn"
                        style="border: none; cursor: pointer; font-family: inherit; font-size: 1.1rem;"><i
                            class="fa-regular fa-paper-plane"></i> Send Message</button>
                </form>
            <?php else: ?>
                <div
                    style="text-align: center; padding: 2rem; background: var(--color-bg-light); border-radius: var(--border-radius);">
                    <i class="fa-solid fa-lock"
                        style="font-size: 2rem; color: var(--color-rose-gold); margin-bottom: 1rem;"></i>
                    <p style="margin-bottom: 1rem;">Please log in to send us a direct message.</p>
                    <a href="login.php" class="nav-btn" style="display: inline-block;">Login</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>