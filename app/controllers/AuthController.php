<?php 
    require_once __DIR__ . '/../models/User.php';
    class AuthController extends Controller {
        public function login() {
            $error = null; 
            if($_SERVER['REQUEST_METHOD'] === "POST") {
                $email = trim($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                $userModel = new User();
                $user = $userModel->findByEmail($email);

                if ($user && password_verify($password, $user['password'])){
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $this->redirect('?page=flight&action=index');
                }
                else {
                    $error = "Invalid email or password";
                }
            }
            $this->render('auth/login', ['error' => $error ]);
        }

        public function register() {
            $error = null;
            if($_SERVER['REQUEST_METHOD'] === "POST") {
                $name = trim($_POST['name'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';

            if (!empty($name) && !empty($email) && !empty($password)) {
                $userModel = new User();
                if($userModel->findByEmail($email)){
                    $error = "Email is already registered";
                }
                else {
                    $userModel->create($name, $email, $password);
                    $this->redirect('?page=auth&action=login');
                }
            }
            else {
                $error = "All fields are required.";
            }
            
            }
            $this->render('auth/register', ['error' => $error]); 
        }

        public function logout() {
            session_unset();
            session_destroy();
            $this->redirect('?page=auth&action=login');
        }
    }