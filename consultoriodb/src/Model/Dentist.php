<?php
namespace Src\Model;

require_once __DIR__ . '/Database.php';

class Dentist
{
    // Obtener instancia PDO intentando varias vías compatibles con la app
    protected static function pdo()
    {
        // Si existe clase Database y alguno de los métodos, úsalos
        if (class_exists('\Database')) {
            if (method_exists('\Database', 'getConnection')) {
                return \Database::getConnection();
            }
            if (method_exists('\Database', 'get')) {
                return \Database::get();
            }
            if (method_exists('\Database', 'connect')) {
                return \Database::connect();
            }
        }
        // Si existe clase Src\Model\Database
        if (class_exists('\Src\Model\Database')) {
            if (method_exists('\Src\Model\Database', 'getConnection')) {
                return \Src\Model\Database::getConnection();
            }
            if (method_exists('\Src\Model\Database', 'get')) {
                return \Src\Model\Database::get();
            }
        }
        // Intentar variable global $pdo (desde config/database.php)
        if (isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof \PDO) {
            return $GLOBALS['pdo'];
        }
        // Intentar constantes DB_HOST / DB_NAME / DB_USER / DB_PASS
        if (defined('DB_HOST') && defined('DB_NAME') && defined('DB_USER')) {
            $pass = defined('DB_PASS') ? DB_PASS : '';
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            return new \PDO($dsn, DB_USER, $pass, [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
        }
        throw new \Exception('No se pudo obtener conexión a la base de datos (Dentist::pdo).');
    }

    public static function all()
    {
        $pdo = self::pdo();
        $stmt = $pdo->prepare("SELECT id, name, specialty, email, phone, created_at FROM dentists ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function find(int $id)
    {
        $pdo = self::pdo();
        $stmt = $pdo->prepare("SELECT id, name, specialty, email, phone, created_at FROM dentists WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }

    public static function create(array $data)
    {
        $pdo = self::pdo();
        $stmt = $pdo->prepare("INSERT INTO dentists (name, specialty, email, phone, created_at) VALUES (:name, :specialty, :email, :phone, NOW())");
        $stmt->execute([
            'name' => $data['name'] ?? '',
            'specialty' => $data['specialty'] ?? '',
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data)
    {
        $pdo = self::pdo();
        $stmt = $pdo->prepare("UPDATE dentists SET name = :name, specialty = :specialty, email = :email, phone = :phone WHERE id = :id");
        return $stmt->execute([
            'name' => $data['name'] ?? '',
            'specialty' => $data['specialty'] ?? '',
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'id' => $id
        ]);
    }

    public static function delete(int $id)
    {
        $pdo = self::pdo();
        $stmt = $pdo->prepare("DELETE FROM dentists WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
