
<?php

class AuthController
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function login()
    {
        if (!empty($_SESSION['user_id'])) {
            header("Location: index.php?page=dashboard");
            exit;
        }

        $error = '';

        // Basic login attempt protection for the current session.
        $attempts = $_SESSION['login_attempts'] ?? 0;
        $lockUntil = $_SESSION['login_lock_until'] ?? 0;

        if ($lockUntil > time()) {
            $remaining = ceil(($lockUntil - time()) / 60);
            $error = "Too many login attempts. Please try again in {$remaining} minute(s).";

        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Validate CSRF token.
            if (
                empty($_POST['csrf_token']) ||
                empty($_SESSION['csrf_token']) ||
                !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
            ) {
                $error = "Invalid form submission. Please refresh the page and try again.";

                require __DIR__ . '/../views/auth/login.php';
                return;
            }

            // Reset an expired lock.
            if ($lockUntil > 0 && $lockUntil <= time()) {
                $_SESSION['login_attempts'] = 0;
                $_SESSION['login_lock_until'] = 0;
                $attempts = 0;
            }

            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                $error = "Please enter your email and password.";

            } else {
                $stmt = $this->conn->prepare(
                    "SELECT id, name, email, password, role
                     FROM users
                     WHERE email = ?
                     LIMIT 1"
                );

                if (!$stmt) {
                    error_log('Login query preparation failed: ' . $this->conn->error);
                    $error = "Unable to process your login. Please try again.";

                } else {
                    $stmt->bind_param("s", $email);

                    if (!$stmt->execute()) {
                        error_log('Login query execution failed: ' . $stmt->error);
                        $error = "Unable to process your login. Please try again.";

                    } else {
                        $result = $stmt->get_result();
                        $user = $result->fetch_assoc();

                        if ($user && password_verify($password, $user['password'])) {

                            // Upgrade password hash when necessary.
                            if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
                                $newHash = password_hash($password, PASSWORD_DEFAULT);

                                $updateStmt = $this->conn->prepare(
                                    "UPDATE users SET password = ? WHERE id = ?"
                                );

                                if ($updateStmt) {
                                    $updateStmt->bind_param("si", $newHash, $user['id']);
                                    $updateStmt->execute();
                                    $updateStmt->close();
                                }
                            }

                            // Regenerate session ID after successful login.
                            session_regenerate_id(true);

                            $_SESSION['user_id'] = $user['id'];
                            $_SESSION['user_name'] = $user['name'];
                            $_SESSION['user_email'] = $user['email'];
                            $_SESSION['user_role'] = $user['role'];

                            unset(
                                $_SESSION['login_attempts'],
                                $_SESSION['login_lock_until']
                            );

                            // Generate a fresh CSRF token.
                            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                            $stmt->close();

                            header("Location: index.php?page=dashboard");
                            exit;

                        } else {
                            $_SESSION['login_attempts'] = $attempts + 1;

                            if ($_SESSION['login_attempts'] >= 5) {
                                $_SESSION['login_lock_until'] = time() + 900;
                                $_SESSION['login_attempts'] = 0;

                                $error = "Too many login attempts. Please try again in 15 minutes.";
                            } else {
                                $error = "Incorrect email or password.";
                            }
                        }
                    }

                    $stmt->close();
                }
            }
        }

        require __DIR__ . '/../views/auth/login.php';
    }

    public function logout()
    {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'],
                    'domain' => $params['domain'],
                    'secure' => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] ?? 'Lax'
                ]
            );
        }

        session_destroy();

        header("Location: index.php?page=login");
        exit;
    }
}
