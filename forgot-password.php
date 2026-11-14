<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/csrf.php';

$pageTitle = 'Reset Password';
$error = '';
$message = '';
$step = $_POST['step'] ?? 'request';
$requestEmail = trim($_POST['request_email'] ?? '');
$resetEmail = trim($_POST['reset_email'] ?? '');
$resetToken = trim($_POST['token'] ?? '');

function send_password_reset_email(string $email, string $token): bool
{
    $from = trim((string) (app_config()['MAIL_FROM'] ?? ''));
    if (!filter_var($from, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $subject = 'Learnly password reset';
    $message = "A password reset was requested for your Learnly account.\n\n"
        . "Use this one-time reset code within one hour:\n{$token}\n\n"
        . "If you did not request this, you can ignore this email.";
    $headers = [
        'From: ' . $from,
        'Content-Type: text/plain; charset=UTF-8',
    ];

    return mail($email, $subject, $message, implode("\r\n", $headers));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if ($step === 'request') {
        $email = strtolower($requestEmail);
        $message = 'If an account exists for that email address, password-reset instructions have been sent.';
        $user = filter_var($email, FILTER_VALIDATE_EMAIL)
            ? fetch_one('SELECT id FROM users WHERE email = ?', [$email])
            : null;

        if ($user) {
            $token = bin2hex(random_bytes(32));
            if (send_password_reset_email($email, $token)) {
                $delete = db()->prepare('DELETE FROM password_resets WHERE user_id = ? AND used_at IS NULL');
                $delete->execute([(int) $user['id']]);
                $stmt = db()->prepare(
                    'INSERT INTO password_resets (user_id, reset_token, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))'
                );
                $stmt->execute([(int) $user['id'], hash('sha256', $token)]);
            } else {
                error_log('Password reset email delivery is not configured.');
            }
        }
    } elseif ($step === 'reset') {
        $email = strtolower($resetEmail);
        $password = $_POST['password'] ?? '';
        $tokenHash = hash('sha256', $resetToken);
        $user = filter_var($email, FILTER_VALIDATE_EMAIL)
            ? fetch_one('SELECT id FROM users WHERE email = ?', [$email])
            : null;

        if (!$user || strlen($password) < 12 || !preg_match('/^[a-f0-9]{64}$/i', $resetToken)) {
            $error = 'Enter a valid email address, reset code, and a password of at least 12 characters.';
        } else {
            $reset = fetch_one(
                'SELECT id FROM password_resets WHERE user_id = ? AND reset_token = ? AND used_at IS NULL AND expires_at >= NOW() ORDER BY created_at DESC LIMIT 1',
                [(int) $user['id'], $tokenHash]
            );

            if (!$reset) {
                $error = 'That reset code is invalid or has expired.';
            } else {
                $stmt = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
                $stmt->execute([password_hash($password, PASSWORD_DEFAULT), (int) $user['id']]);
                $mark = db()->prepare('UPDATE password_resets SET used_at = NOW() WHERE id = ?');
                $mark->execute([(int) $reset['id']]);
                session_regenerate_id(true);
                $message = 'Password updated. You can now log in with the new password.';
                $resetEmail = '';
                $resetToken = '';
            }
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container narrow">
        <div class="panel">
            <h1>Reset Password</h1>
            <p class="muted">A one-time reset code is delivered by email and expires after one hour.</p>
            <?php if ($error): ?><p class="alert error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
            <?php if ($message): ?><p class="alert success"><?= htmlspecialchars($message) ?></p><?php endif; ?>

            <div class="grid">
                <div class="panel">
                    <h2>1. Request Reset Code</h2>
                    <form method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="step" value="request">
                        <label>Email <input name="request_email" type="email" value="<?= htmlspecialchars($requestEmail) ?>" required></label>
                        <button type="submit">Email Reset Code</button>
                    </form>
                </div>

                <div class="panel">
                    <h2>2. Set New Password</h2>
                    <form method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="step" value="reset">
                        <label>Email <input name="reset_email" type="email" value="<?= htmlspecialchars($resetEmail) ?>" required></label>
                        <label>Reset Code <input name="token" value="<?= htmlspecialchars($resetToken) ?>" minlength="64" maxlength="64" required></label>
                        <label>New Password
                            <div class="password-field">
                                <input name="password" type="password" minlength="12" required data-password-input>
                                <button type="button" class="password-toggle" data-password-toggle>Show</button>
                            </div>
                        </label>
                        <button type="submit">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
