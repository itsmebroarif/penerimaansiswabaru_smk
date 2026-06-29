<?php
/**
 * AuthController - Handles user authentication (login, registration, and logout)
 */
class AuthController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Handles Login and Registration POST submissions, or displays the Login page
     */
    public function login() {
        $error = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = isset($_POST['action']) ? $_POST['action'] : '';

            if ($action === 'login') {
                $username = isset($_POST['username']) ? trim($_POST['username']) : '';
                $password = isset($_POST['password']) ? trim($_POST['password']) : '';

                if (empty($username) || empty($password)) {
                    $error = "Username dan password wajib diisi!";
                } else {
                    // Fetch user
                    $query = "SELECT * FROM users WHERE username = :username";
                    $stmt = $this->db->prepare($query);
                    $stmt->execute([':username' => $username]);
                    $user = $stmt->fetch();

                    if ($user && password_verify($password, $user['password'])) {
                        // Set session data
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['role'] = $user['role'];

                        header("Location: index.php?page=dashboard");
                        exit();
                    } else {
                        $error = "Username atau password salah!";
                    }
                }
            } elseif ($action === 'register') {
                $username = isset($_POST['username']) ? trim($_POST['username']) : '';
                $password = isset($_POST['password']) ? trim($_POST['password']) : '';
                $confirm_password = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';

                if (empty($username) || empty($password) || empty($confirm_password)) {
                    $error = "Semua kolom registrasi wajib diisi!";
                } elseif ($password !== $confirm_password) {
                    $error = "Konfirmasi password tidak sesuai!";
                } elseif (strlen($password) < 6) {
                    $error = "Password minimal terdiri dari 6 karakter!";
                } else {
                    // Check if username already exists
                    $query = "SELECT COUNT(*) as count FROM users WHERE username = :username";
                    $stmt = $this->db->prepare($query);
                    $stmt->execute([':username' => $username]);
                    $row = $stmt->fetch();

                    if ($row['count'] > 0) {
                        $error = "Username sudah terdaftar! Gunakan username lain.";
                    } else {
                        // Insert new student user
                        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                        $queryInsert = "INSERT INTO users (username, password, role) VALUES (:username, :password, 'student')";
                        $stmtInsert = $this->db->prepare($queryInsert);
                        $stmtInsert->execute([
                            ':username' => $username,
                            ':password' => $hashedPassword
                        ]);

                        $newUserId = $this->db->lastInsertId();

                        // Set session and redirect directly to wizard for profile entry
                        $_SESSION['user_id'] = $newUserId;
                        $_SESSION['username'] = $username;
                        $_SESSION['role'] = 'student';

                        header("Location: index.php?page=wizard");
                        exit();
                    }
                }
            }
        }

        // Load the login view
        require_once __DIR__ . '/../views/login.php';
    }

    /**
     * Destroys current session and redirects to login page
     */
    public function logout() {
        // Unset all session variables
        $_SESSION = array();

        // Destroy the session cookie if it exists
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        // Destroy the session
        session_destroy();

        // Redirect
        header("Location: index.php?page=login");
        exit();
    }
}
