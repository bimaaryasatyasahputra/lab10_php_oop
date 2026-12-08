
<?php
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'nama' => $user['nama'],
                'email' => $user['email'],
                'role' => $user['role']
            ];

            header('Location: /lab10_php_oop/dashboard/index');
            exit;
        }

        $pesan = 'Email atau password salah.';
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = 'Terjadi kesalahan saat login.';
    }
}
?>

<section class="form-box">
    <h2>Login</h2>

    <?php if ($pesan): ?>
        <p class="alert"><?= e($pesan) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>
            Email
            <input type="email" name="email" required>
        </label>

        <label>
            Password
            <input type="password" name="password" required>
        </label>

        <button type="submit">Login</button>
    </form>
</section>
