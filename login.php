<?php
// login.php
require_once 'includes/header.php';

if (isset($_SESSION['user_id'])) {
    if($_SESSION['role'] === 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: dashboard.php");
    }
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    if (!$email || !$password) {
        $error = "Please fill all required fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM User WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Setup Session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: admin/index.php");
            } else {
                header("Location: index.php"); // redirect to home or dashboard
            }
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<section style="padding: 4rem 2rem; max-width: 450px; margin: 0 auto; width: 100%; min-height: 70vh; display: flex; align-items: center;">
    <div style="background: var(--color-white); padding: 3rem; border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow); width: 100%;">
        <h1 class="section-title" style="font-size: 2rem; margin-bottom: 2rem;">Login</h1>

        <?php if ($error): ?>
            <div style="background: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: var(--border-radius); margin-bottom: 1.5rem; text-align: center;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div>
                <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email Address</label>
                <input type="email" id="email" name="email" required style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: var(--border-radius); font-family: inherit;">
            </div>
            <div>
                <label for="password" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Password</label>
                <input type="password" id="password" name="password" required style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: var(--border-radius); font-family: inherit;">
            </div>
            <button type="submit" class="nav-btn" style="border: none; cursor: pointer; padding: 1rem; font-size: 1.1rem; margin-top: 0.5rem;">Login</button>
        </form>

        <div style="text-align: center; margin-top: 1.5rem;">
            <p>Don't have an account? <a href="register.php" style="color: var(--color-rose-gold); font-weight: 600;">Sign Up</a></p>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
