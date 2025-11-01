<?php
require_once __DIR__ . '/Database.php';

class Patient {
    public static function all() {
        $pdo = Database::getConnection();
        $stmt = $pdo->query('SELECT id, nombre, documento, telefono FROM pacientes ORDER BY id DESC LIMIT 50');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM pacientes WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        $pdo = Database::getConnection();
        $sql = 'INSERT INTO pacientes (nombre, documento, telefono, email, fecha_nacimiento, sexo, direccion, telefono_movil, telefono_fijo, ocupacion, contacto_nombre, contacto_telefono, motivo_consulta, fecha_ultima_visita, antecedentes_dentales, habitos_higiene, habitos_nocivos, estado_salud_general, alergias, enfermedades, medicamentos, embarazo, seguro, odontograma) VALUES (:nombre, :documento, :telefono, :email, :fecha_nacimiento, :sexo, :direccion, :telefono_movil, :telefono_fijo, :ocupacion, :contacto_nombre, :contacto_telefono, :motivo_consulta, :fecha_ultima_visita, :antecedentes_dentales, :habitos_higiene, :habitos_nocivos, :estado_salud_general, :alergias, :enfermedades, :medicamentos, :embarazo, :seguro, :odontograma)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre' => $data['nombre'] ?? '',
            ':documento' => $data['documento'] ?? null,
            ':telefono' => $data['telefono'] ?? null,
            ':email' => $data['email'] ?? null,
            ':fecha_nacimiento' => $data['fecha_nacimiento'] ?? null,
            ':sexo' => $data['sexo'] ?? null,
            ':direccion' => $data['direccion'] ?? null,
            ':telefono_movil' => $data['telefono_movil'] ?? null,
            ':telefono_fijo' => $data['telefono_fijo'] ?? null,
            ':ocupacion' => $data['ocupacion'] ?? null,
            ':contacto_nombre' => $data['contacto_nombre'] ?? null,
            ':contacto_telefono' => $data['contacto_telefono'] ?? null,
            ':motivo_consulta' => $data['motivo_consulta'] ?? null,
            ':fecha_ultima_visita' => $data['fecha_ultima_visita'] ?? null,
            ':antecedentes_dentales' => $data['antecedentes_dentales'] ?? null,
            ':habitos_higiene' => $data['habitos_higiene'] ?? null,
            ':habitos_nocivos' => $data['habitos_nocivos'] ?? null,
            ':estado_salud_general' => $data['estado_salud_general'] ?? null,
            ':alergias' => $data['alergias'] ?? null,
            ':enfermedades' => $data['enfermedades'] ?? null,
            ':medicamentos' => $data['medicamentos'] ?? null,
            ':embarazo' => $data['embarazo'] ?? 'no',
            ':seguro' => $data['seguro'] ?? null,
            ':odontograma' => $data['odontograma'] ?? null,
        ]);
        return $pdo->lastInsertId();
    }

    public static function update($id, $data) {
        $pdo = Database::getConnection();
        $sql = 'UPDATE pacientes SET nombre = :nombre, documento = :documento, telefono = :telefono, email = :email, fecha_nacimiento = :fecha_nacimiento, sexo = :sexo, direccion = :direccion, telefono_movil = :telefono_movil, telefono_fijo = :telefono_fijo, ocupacion = :ocupacion, contacto_nombre = :contacto_nombre, contacto_telefono = :contacto_telefono, motivo_consulta = :motivo_consulta, fecha_ultima_visita = :fecha_ultima_visita, antecedentes_dentales = :antecedentes_dentales, habitos_higiene = :habitos_higiene, habitos_nocivos = :habitos_nocivos, estado_salud_general = :estado_salud_general, alergias = :alergias, enfermedades = :enfermedades, medicamentos = :medicamentos, embarazo = :embarazo, seguro = :seguro, odontograma = :odontograma WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            ':nombre' => $data['nombre'] ?? '',
            ':documento' => $data['documento'] ?? null,
            ':telefono' => $data['telefono'] ?? null,
            ':email' => $data['email'] ?? null,
            ':fecha_nacimiento' => $data['fecha_nacimiento'] ?? null,
            ':sexo' => $data['sexo'] ?? null,
            ':direccion' => $data['direccion'] ?? null,
            ':telefono_movil' => $data['telefono_movil'] ?? null,
            ':telefono_fijo' => $data['telefono_fijo'] ?? null,
            ':ocupacion' => $data['ocupacion'] ?? null,
            ':contacto_nombre' => $data['contacto_nombre'] ?? null,
            ':contacto_telefono' => $data['contacto_telefono'] ?? null,
            ':motivo_consulta' => $data['motivo_consulta'] ?? null,
            ':fecha_ultima_visita' => $data['fecha_ultima_visita'] ?? null,
            ':antecedentes_dentales' => $data['antecedentes_dentales'] ?? null,
            ':habitos_higiene' => $data['habitos_higiene'] ?? null,
            ':habitos_nocivos' => $data['habitos_nocivos'] ?? null,
            ':estado_salud_general' => $data['estado_salud_general'] ?? null,
            ':alergias' => $data['alergias'] ?? null,
            ':enfermedades' => $data['enfermedades'] ?? null,
            ':medicamentos' => $data['medicamentos'] ?? null,
            ':embarazo' => $data['embarazo'] ?? 'no',
            ':seguro' => $data['seguro'] ?? null,
            ':odontograma' => $data['odontograma'] ?? null,
            ':id' => $id,
        ]);
    }

    public static function delete($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM pacientes WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    public static function search($q, $limit = 50) {
        $pdo = Database::getConnection();
        $sql = 'SELECT id, nombre, documento, telefono FROM pacientes WHERE nombre LIKE :q OR documento LIKE :q OR telefono LIKE :q ORDER BY id DESC LIMIT :limit';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':q', '%'.$q.'%');
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
