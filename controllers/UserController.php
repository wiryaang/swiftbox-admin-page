
<?php

require_once 'models/User.php';

class UserController
{
    private $user;

    public function __construct($db)
    {
        $this->user = new User($db);
    }

    public function index()
    {
        $users = $this->user->getAllUsers();

        require 'views/users/index.php';
    }

    public function create()
    {
        require 'views/users/create.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=users');
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';

        if (
            $name === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($password) < 8 ||
            !in_array($role, ['admin', 'staff'], true)
        ) {
            header('Location: index.php?page=user_create&error=invalid');
            exit;
        }

        $data = [
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => $role
        ];

        if ($this->user->createUser($data)) {
            header('Location: index.php?page=users&success=created');
        } else {
            header('Location: index.php?page=user_create&error=failed');
        }

        exit;
    }

    public function edit()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $user = $this->user->getUserById($id);

        if (!$user) {
            header('Location: index.php?page=users&error=not_found');
            exit;
        }

        require 'views/users/edit.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=users');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';

        if (
            $id <= 0 ||
            $name === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            ($password !== '' && strlen($password) < 8) ||
            !in_array($role, ['admin', 'staff'], true)
        ) {
            header('Location: index.php?page=user_edit&id=' . $id . '&error=invalid');
            exit;
        }

        $data = [
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => $role
        ];

        if ($this->user->updateUser($id, $data)) {
            header('Location: index.php?page=users&success=updated');
        } else {
            header('Location: index.php?page=user_edit&id=' . $id . '&error=failed');
        }

        exit;
    }

    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=users');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);

        // Prevent deleting the currently logged-in account.
        if ($id === (int) ($_SESSION['user_id'] ?? 0)) {
            header('Location: index.php?page=users&error=self_delete');
            exit;
        }

        if ($id > 0 && $this->user->deleteUser($id)) {
            header('Location: index.php?page=users&success=deleted');
        } else {
            header('Location: index.php?page=users&error=failed');
        }

        exit;
    }
}
