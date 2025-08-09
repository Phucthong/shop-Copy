<?php

class UserController extends Controller
{
    public function profile()
    {
        $user = $this->model('User')->getById($_SESSION['user']['id']);
        $this->view('user/profile', ['user' => $user]);
    }

    public function updateProfile()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $this->model('User')->update($_SESSION['user']['id'], $data);
            header('Location: /user/profile');
        }
    }

    public function changePassword()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $currentPassword = $_POST['current_password'];
            $newPassword = $_POST['new_password'];
            $this->model('User')->changePassword($_SESSION['user']['id'], $currentPassword, $newPassword);
            header('Location: /user/profile');
        }
    }
}