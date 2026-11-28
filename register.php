<?php
// register.php
require_once 'includes/header.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (!$name || !$email || !$password || !$confirm_password) {
        $error = "Please fill all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    }elseif (strlen($phone) !=10 || !preg_match("/^07[0-9]{8}$/" , $phone)){
        $error = "Phone number is invalid. plese give valid phone number.";
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT user_id FROM User WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email is already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            try {
                $stmt = $pdo->prepare("INSERT INTO User (name, email, password, phone_number) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $email, $hashed_password, $phone]);
                $success = "Registration successful! You can now login.";
            } catch (PDOException $e) {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<section style="padding: 4rem 2rem; max-width: 500px; margin: 0 auto; width: 100%;">
    <div style="background: var(--color-white); padding: 3rem; border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow);">
        <h1 class="section-title" style="font-size: 2rem; margin-bottom: 2rem;">Sign Up</h1>

        <?php if ($error): ?>
            <div style="background: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: var(--border-radius); margin-bottom: 1.5rem; text-align: center;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div style="background: #dcfce7; color: #15803d; padding: 1rem; border-radius: var(--border-radius); margin-bottom: 1.5rem; text-align: center;">
                <?= htmlspecialchars($success) ?><br>
                <a href="login.php" style="color: #15803d; font-weight: bold; text-decoration: underline;">Login Here</a>
            </div>
        <?php endif; ?>

        <?php if (!$success): ?>
            <form action="register.php" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div>
                    <label for="name" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Full Name *</label>
                    <input type="text" id="name" name="name" required style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: var(--border-radius); font-family: inherit;">
                </div>
                <div>
                    <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email Address *</label>
                    <input type="email" id="email" name="email" required style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: var(--border-radius); font-family: inherit;">
                </div>
                <div>
                    <label for="phone" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Phone Number</label>
                    <input type="tel" id="phone" name="phone" maxlength="10" pattern="07[0-9]{8}" required
                     style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: var(--border-radius); font-family: inherit;">
                     <span id="phone Error" style="color:red; font-size:0.8rem;"></span>
                </div>
                <div>
                    <label for="password" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Password *</label>
                    <input type="password" id="password" name="password" required style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: var(--border-radius); font-family: inherit;">
                </div>
                <div>
                    <label for="confirm_password" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Confirm Password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" required style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: var(--border-radius); font-family: inherit;">
                </div>
                <button type="submit" class="nav-btn" style="border: none; cursor: pointer; padding: 1rem; font-size: 1.1rem; margin-top: 0.5rem;">Register</button>
            </form>
        <?php endif; ?>

        <div style="text-align: center; margin-top: 1.5rem;">
            <p>Already have an account? <a href="login.php" style="color: var(--color-rose-gold); font-weight: 600;">Login</a></p>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
