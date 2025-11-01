<?php
require_once __DIR__ . '/Database.php';

class User {
    public static function findByUsername($username) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, username, nombre, apellido, password, role, created_at FROM users WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function all() {
        $pdo = Database::getConnection();
        $stmt = $pdo->query('SELECT id, username, nombre, apellido, role, created_at FROM users ORDER BY id DESC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, username, nombre, apellido, role, created_at FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function search($q) {
        $pdo = Database::getConnection();
        $like = '%' . $q . '%';
        $stmt = $pdo->prepare('SELECT id, username, nombre, apellido, role, created_at FROM users WHERE username LIKE :q OR nombre LIKE :q OR apellido LIKE :q ORDER BY id DESC');
        $stmt->execute(['q' => $like]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($username, $nombre, $apellido, $password, $role = 'admin') {
        $pdo = Database::getConnection();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (username,nombre,apellido,password,role) VALUES (:username,:nombre,:apellido,:password,:role)');
        $stmt->execute(['username'=>$username,'nombre'=>$nombre,'apellido'=>$apellido,'password'=>$hash,'role'=>$role]);
        return $pdo->lastInsertId();
    }

    public static function update($id, $data) {
        $pdo = Database::getConnection();
        $fields = [];
        $params = ['id' => $id];

        if (isset($data['username'])) { $fields[] = 'username = :username'; $params['username'] = $data['username']; }
        if (isset($data['nombre'])) { $fields[] = 'nombre = :nombre'; $params['nombre'] = $data['nombre']; }
        if (isset($data['apellido'])) { $fields[] = 'apellido = :apellido'; $params['apellido'] = $data['apellido']; }
        if (isset($data['role'])) { $fields[] = 'role = :role'; $params['role'] = $data['role']; }
        if (!empty($data['password'])) {
            $fields[] = 'password = :password';
            $params['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        if (empty($fields)) { return false; }

        $sql = 'UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public static function delete($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public static function setPassword($id, $newPassword) {
        $pdo = Database::getConnection();
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE users SET password = :password WHERE id = :id');
        return $stmt->execute(['password' => $hash, 'id' => $id]);
    }
}

