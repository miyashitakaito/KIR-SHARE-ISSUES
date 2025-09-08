<?php
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../../../config/Env.php';

class AuthController {

    // 仮会員登録フォーム表示
    public function registerForm() {
        include __DIR__ . '/../../../resources/views/auth/register.php';
    }

    // 仮会員登録処理
    public function registerSubmit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "正しいメールアドレスを入力してください";
                include __DIR__ . '/../../../resources/views/auth/register.php';
                return;
            }

            $encrypted_email = base64_encode($email);
            $token = bin2hex(random_bytes(16));
            $expiresAt = date('Y-m-d H:i:s', time() + 600);

            $pdo = Env::connect();

            $stmt = $pdo->prepare(
                "INSERT INTO users (email, password, nickname, is_active, verification_token, verification_expires_at)
                VALUES (:email, '', '', 0, :token, :expires)"
            );
            
            $stmt->execute([
                ':email' => $encrypted_email,
                ':token' => $token,
                ':expires' => $expiresAt
            ]);

            $verifyUrl = "http://localhost:8081/?page=verify&token=" . urlencode($token);

            include __DIR__ . '/../../../resources/views/auth/mail_sent.php';
        }
    }

    // 本登録フォーム表示（token 照合）
    public function verify() {
        $token = $_GET['token'] ?? '';
        $pdo = Env::connect();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE verification_token = ? LIMIT 1");
        $stmt->execute([$token]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            echo "無効なトークンです。";
            exit;
        }

        if (strtotime($user['verification_expires_at']) < time()) {
            echo "トークンの有効期限が切れています。再登録してください。";
            exit;
        }

        // 有効なら本登録フォーム表示
        include __DIR__ . '/../../../resources/views/auth/register_complete.php';
    }

    // 本登録処理
    public function registerCompleteSubmit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['token'] ?? '';
            $password = $_POST['password'] ?? '';
            $password_confirm = $_POST['password_confirm'] ?? '';
            $nickname = $_POST['nickname'] ?? '';

            if ($password !== $password_confirm) {
                $error = "パスワードが一致しません";
                include __DIR__ . '/../../../resources/views/auth/register_complete.php';
                return;
            }

            if (strlen($password) < 10 || strlen($password) > 32 || strlen($nickname) < 8 || strlen($nickname) > 32) {
                $error = "パスワードまたはニックネームの文字数が不正です";
                include __DIR__ . '/../../../resources/views/auth/register_complete.php';
                return;
            }

            $pdo = Env::connect();
            $stmt = $pdo->prepare("SELECT * FROM users WHERE verification_token = ? LIMIT 1");
            $stmt->execute([$token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                echo "無効なトークンです。";
                exit;
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ?, nickname = ?, is_active = 1, verification_token = NULL, verification_expires_at = NULL WHERE id = ?");
            $stmt->execute([$passwordHash, $nickname, $user['id']]);

            include __DIR__ . '/../../../resources/views/auth/register_complete_success.php';
        }
    }
}