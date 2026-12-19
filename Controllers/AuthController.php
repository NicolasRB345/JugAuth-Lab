<?php

class AuthController {
    public $is_auth = false;
    public $username;
    public $password;
    public $user_id;

    public function login($username, $password) {
        $userModel = new User();
        $user = $userModel->getUserByUsername($username);
        if ($user) {
            if ($user['password'] == $password) {
                $_SESSION['is_auth'] = true;
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_id'] = $user['id'];  

                $this->is_auth = true;
                $this->username = $user['username'];
                $this->user_id = $user['id'];
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function register($username, $password) {
        $userModel = new User();
        return $userModel->createUser($username, $password);
    }

    public function checkAuth() {
        return $_SESSION['is_auth'];
    }

    public function changePassword($username, $password) {
        // só permite trocar a senha da própria conta
        if ($username !== $_SESSION['username'] || $password === '') {
            return false;
        }
        $user = new User();
        return $user->updatePassword($username, $password);
    }
}