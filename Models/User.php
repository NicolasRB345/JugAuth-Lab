<?php

class User {
    public $id;
    public $username;
    public $password;
    public $connection;

    public function __construct() { // inicia conexão com banco de dados
        $this->connection = new mysqli(
            $_ENV['DB_HOST'],
            $_ENV['DB_USER'],
            $_ENV['DB_PASS'],
            $_ENV['DB_NAME']
        );

        if ($this->connection->connect_error) {
            error_log('Connection error: ' . $this->connection->connect_error);
            die('Error when connecting to the database.');
        }
    }

    public function getAll() {
        $query = "SELECT * FROM users";
        $result = $this->connection->query($query);
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        } 
        return $users;
    }

    public function getUserByUsername($username) {
        $statement = $this->connection->prepare('SELECT id, username, password FROM users WHERE username = ?');
        $statement->bind_param('s', $username);
        $statement->execute();
        $user = $statement->get_result()->fetch_assoc();
        $statement->close();
        return $user ?: null;
    }

    public function getUserById($id) {
        $statement = $this->connection->prepare('SELECT id, username, password FROM users WHERE id = ?');
        $statement->bind_param('i', $id);
        $statement->execute();
        $user = $statement->get_result()->fetch_assoc();
        $statement->close();
        return $user ?: null;
    }

    public function createUser($username, $password) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $statement = $this->connection->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
        $statement->bind_param('ss', $username, $passwordHash);
        $result = $statement->execute();
        $statement->close();
        return $result;
    }

    public function updatePassword($username, $password) {
        $stmt = $this->connection->prepare("UPDATE users SET password = ? WHERE username = ?");
        $stmt->bind_param('ss', $password, $username);
        return $stmt->execute();
    }

    public function __destruct() { // destrói conexão com bando de dados
        $this->connection->close();
    }
}

?>