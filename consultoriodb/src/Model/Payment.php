<?php
require_once __DIR__ . '/Database.php';

class Payment {
    private static function hasColumn($pdo, $table, $column) {
        $stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :col");
        $stmt->bindValue(':table', $table, PDO::PARAM_STR);
        $stmt->bindValue(':col', $column, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return !empty($row['cnt']);
    }

    // $filters puede incluir: q, from, to, method, limit
    public static function all($filters = []) {
        $pdo = Database::getConnection();

    // incluir nombre/documento del paciente para la vista
    $select = "p.*, pa.nombre AS paciente_nombre, pa.documento AS paciente_documento";
    $joins = " LEFT JOIN pacientes pa ON pa.id = p.paciente_id";

        // Condicionalmente unir citas y tratamientos si las columnas existen
        $hasCita = self::hasColumn($pdo, 'pagos', 'cita_id');
        $hasTrat = self::hasColumn($pdo, 'pagos', 'tratamiento_id');

        if ($hasCita) {
            $select .= ", c.paciente_id as cita_paciente_id, c.fecha as cita_fecha";
            $joins .= " LEFT JOIN citas c ON c.id = p.cita_id";
        }

        if ($hasTrat) {
            $select .= ", t.nombre as tratamiento_nombre";
            $joins .= " LEFT JOIN tratamientos t ON t.id = p.tratamiento_id";
        }

        $where = [];
        $params = [];

        // filtro q: buscar por paciente nombre, documento, método o comprobante
        $q = is_array($filters) && !empty($filters['q']) ? $filters['q'] : null;
        if ($q) {
            $where[] = "(pa.nombre LIKE :q OR pa.documento LIKE :q OR p.metodo LIKE :q OR p.comprobante_num LIKE :q)";
            $params[':q'] = '%' . $q . '%';
        }

        if (!empty($filters['method'])) {
            $where[] = "p.metodo = :method";
            $params[':method'] = $filters['method'];
        }
        if (!empty($filters['from'])) {
            $where[] = "DATE(p.fecha_pago) >= :from";
            $params[':from'] = $filters['from'];
        }
        if (!empty($filters['to'])) {
            $where[] = "DATE(p.fecha_pago) <= :to";
            $params[':to'] = $filters['to'];
        }

        $sql = "SELECT " . $select . " FROM pagos p" . $joins;
        if (!empty($where)) { $sql .= ' WHERE ' . implode(' AND ', $where); }
        $sql .= " ORDER BY p.fecha_pago DESC";

        $limit = !empty($filters['limit']) ? (int)$filters['limit'] : null;
        if ($limit) { $sql .= ' LIMIT ' . $limit; }

        try {
            $stmt = $pdo->prepare($sql);
            foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    public static function find($id) {
        $pdo = Database::getConnection();

        // incluir datos básicos del paciente para vistas detalladas
        $select = "p.*, pa.nombre AS paciente_nombre, pa.documento AS paciente_documento, pa.telefono AS paciente_telefono, pa.telefono_movil AS paciente_movil, pa.email AS paciente_email";
        $joins = " LEFT JOIN pacientes pa ON pa.id = p.paciente_id";

        $hasCita = self::hasColumn($pdo, 'pagos', 'cita_id');
        $hasTrat = self::hasColumn($pdo, 'pagos', 'tratamiento_id');

        if ($hasCita) {
            $select .= ", c.fecha as cita_fecha";
            $joins .= " LEFT JOIN citas c ON c.id = p.cita_id";
        }
        if ($hasTrat) {
            $select .= ", t.nombre as tratamiento_nombre";
            $joins .= " LEFT JOIN tratamientos t ON t.id = p.tratamiento_id";
        }

        $sql = "SELECT " . $select . " FROM pagos p" . $joins . " WHERE p.id = :id LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        // If comprobante_text exists but doesn't include patient name, try to inject paciente_nombre
        if ($row && !empty($row['comprobante_text'])) {
            $ct = $row['comprobante_text'];
            $hasPacienteLine = preg_match('/^Paciente:\s*(.*)$/m', $ct, $m);
            if ($hasPacienteLine && empty(trim($m[1]))) {
                $pname = $row['paciente_nombre'] ?? '';
                if (!empty($pname)) {
                    // replace the line 'Paciente:' with 'Paciente: NAME'
                    $ct = preg_replace('/^Paciente:\s*$/m', 'Paciente: ' . $pname, $ct);
                    $row['comprobante_text'] = $ct;
                }
            }
        }
        return $row;
    }

    public static function create($data) {
        $pdo = Database::getConnection();

        // Construir INSERT dinámico según columnas disponibles
        $cols = ['paciente_id', 'monto', 'metodo', 'fecha_pago'];
        $placeholders = [':paciente_id', ':monto', ':metodo', ':fecha_pago'];

        // presupuesto_id puede no existir en esquemas antiguos
        $hasPresupuesto = self::hasColumn($pdo, 'pagos', 'presupuesto_id');
        if ($hasPresupuesto) {
            array_unshift($cols, 'presupuesto_id');
            array_unshift($placeholders, ':presupuesto_id');
        }

        // Añadir columnas relacionadas con seguro si existen
        $hasIsInsurance = self::hasColumn($pdo, 'pagos', 'is_insurance');
        $hasInsuranceCompany = self::hasColumn($pdo, 'pagos', 'insurance_company');
        if ($hasIsInsurance) {
            $cols[] = 'is_insurance';
            $placeholders[] = ':is_insurance';
        }
        if ($hasInsuranceCompany) {
            $cols[] = 'insurance_company';
            $placeholders[] = ':insurance_company';
        }

        if (self::hasColumn($pdo, 'pagos', 'cita_id')) {
            $cols[] = 'cita_id';
            $placeholders[] = ':cita_id';
        }
        if (self::hasColumn($pdo, 'pagos', 'tratamiento_id')) {
            $cols[] = 'tratamiento_id';
            $placeholders[] = ':tratamiento_id';
        }

        $sql = "INSERT INTO pagos (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $placeholders) . ")";
        $stmt = $pdo->prepare($sql);
        if ($hasPresupuesto) {
            $stmt->bindValue(':presupuesto_id', $data['presupuesto_id'] ?? null, PDO::PARAM_INT);
        }
        $stmt->bindValue(':paciente_id', $data['paciente_id'] ?? null, PDO::PARAM_INT);
        $stmt->bindValue(':monto', $data['monto'] ?? 0);
        $stmt->bindValue(':metodo', $data['metodo'] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(':fecha_pago', $data['fecha_pago'] ?? date('Y-m-d H:i:s'));
        if ($hasIsInsurance) {
            $stmt->bindValue(':is_insurance', !empty($data['is_insurance']) ? 1 : 0, PDO::PARAM_INT);
        }
        if ($hasInsuranceCompany) {
            $stmt->bindValue(':insurance_company', $data['insurance_company'] ?? null, PDO::PARAM_STR);
        }

        if (in_array(':cita_id', $placeholders)) {
            $citaId = $data['cita_id'] ?? null;
            // Validar que la cita exista antes de enlazar para evitar violaciones de FK
            if (!empty($citaId) && Database::recordExists('citas', $citaId)) {
                $stmt->bindValue(':cita_id', (int)$citaId, PDO::PARAM_INT);
            } else {
                $stmt->bindValue(':cita_id', null, PDO::PARAM_NULL);
            }
        }
        if (in_array(':tratamiento_id', $placeholders)) {
            $tratId = $data['tratamiento_id'] ?? null;
            // Validar que el tratamiento exista antes de enlazar para evitar violaciones de FK
            if (!empty($tratId) && Database::recordExists('tratamientos', $tratId)) {
                $stmt->bindValue(':tratamiento_id', (int)$tratId, PDO::PARAM_INT);
            } else {
                $stmt->bindValue(':tratamiento_id', null, PDO::PARAM_NULL);
            }
        }

        $stmt->execute();
        $id = $pdo->lastInsertId();


        // Si el pago lo cubre un seguro, generamos un comprobante tipo 'recibo' (no factura)
        if (!empty($data['is_insurance'])) {
            $num = 'RC-' . date('Ymd') . '-' . str_pad($id, 6, '0', STR_PAD_LEFT);
            // intentar obtener nombre del paciente si no viene en $data
            $patientName = $data['paciente_nombre'] ?? null;
            if (empty($patientName) && !empty($data['paciente_id'])) {
                try {
                    $pstmt = $pdo->prepare('SELECT nombre FROM pacientes WHERE id = :id LIMIT 1');
                    $pstmt->bindValue(':id', (int)$data['paciente_id'], PDO::PARAM_INT);
                    $pstmt->execute();
                    $prow = $pstmt->fetch(PDO::FETCH_ASSOC);
                    if (!empty($prow['nombre'])) $patientName = $prow['nombre'];
                } catch (Exception $e) {
                    // ignore
                }
            }
            $text = "Recibo de pago\nRecibo Nº: $num\nFecha: " . date('Y-m-d H:i:s') . "\nPaciente: " . ($patientName ?? '') . "\nMonto: " . number_format((float)($data['monto'] ?? 0), 2, ',', '.') . "\nCompañía de seguro: " . ($data['insurance_company'] ?? '') . "\nRelacionado a: " . (!empty($data['tratamiento_id']) ? 'Tratamiento ID ' . $data['tratamiento_id'] : (!empty($data['cita_id']) ? 'Cita ID ' . $data['cita_id'] : 'N/A'));

            // Sólo intentar actualizar comprobante si las columnas existen
            if (self::hasColumn($pdo, 'pagos', 'comprobante_tipo') && self::hasColumn($pdo, 'pagos', 'comprobante_num') && self::hasColumn($pdo, 'pagos', 'comprobante_text')) {
                $upd = $pdo->prepare("UPDATE pagos SET comprobante_tipo = :tipo, comprobante_num = :num, comprobante_text = :text WHERE id = :id");
                $upd->bindValue(':tipo', 'recibo', PDO::PARAM_STR);
                $upd->bindValue(':num', $num, PDO::PARAM_STR);
                $upd->bindValue(':text', $text, PDO::PARAM_STR);
                $upd->bindValue(':id', $id, PDO::PARAM_INT);
                $upd->execute();
            }
        }

        return $id;
    }

    public static function update($id, $data) {
        $pdo = Database::getConnection();

        // Construir UPDATE dinámico
        $fields = [
            'presupuesto_id = :presupuesto_id',
            'paciente_id = :paciente_id',
            'monto = :monto',
            'metodo = :metodo',
            'fecha_pago = :fecha_pago'
        ];

        // Añadir campos de seguro sólo si existen
        if (self::hasColumn($pdo, 'pagos', 'is_insurance')) {
            $fields[] = 'is_insurance = :is_insurance';
        }
        if (self::hasColumn($pdo, 'pagos', 'insurance_company')) {
            $fields[] = 'insurance_company = :insurance_company';
        }

        if (self::hasColumn($pdo, 'pagos', 'cita_id')) {
            $fields[] = 'cita_id = :cita_id';
        }
        if (self::hasColumn($pdo, 'pagos', 'tratamiento_id')) {
            $fields[] = 'tratamiento_id = :tratamiento_id';
        }

        $sql = "UPDATE pagos SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        // Update: bind presupuesto_id sólo si existe
        if (self::hasColumn($pdo, 'pagos', 'presupuesto_id')) {
            $stmt->bindValue(':presupuesto_id', $data['presupuesto_id'] ?? null, PDO::PARAM_INT);
        }
        $stmt->bindValue(':paciente_id', $data['paciente_id'] ?? null, PDO::PARAM_INT);
        $stmt->bindValue(':monto', $data['monto'] ?? 0);
        $stmt->bindValue(':metodo', $data['metodo'] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(':fecha_pago', $data['fecha_pago'] ?? date('Y-m-d H:i:s'));
        if (self::hasColumn($pdo, 'pagos', 'is_insurance')) {
            $stmt->bindValue(':is_insurance', !empty($data['is_insurance']) ? 1 : 0, PDO::PARAM_INT);
        }
        if (self::hasColumn($pdo, 'pagos', 'insurance_company')) {
            $stmt->bindValue(':insurance_company', $data['insurance_company'] ?? null, PDO::PARAM_STR);
        }

        if (self::hasColumn($pdo, 'pagos', 'cita_id')) {
            $citaId = $data['cita_id'] ?? null;
            if (!empty($citaId) && Database::recordExists('citas', $citaId)) {
                $stmt->bindValue(':cita_id', (int)$citaId, PDO::PARAM_INT);
            } else {
                $stmt->bindValue(':cita_id', null, PDO::PARAM_NULL);
            }
        }
        if (self::hasColumn($pdo, 'pagos', 'tratamiento_id')) {
            $tratId = $data['tratamiento_id'] ?? null;
            if (!empty($tratId) && Database::recordExists('tratamientos', $tratId)) {
                $stmt->bindValue(':tratamiento_id', (int)$tratId, PDO::PARAM_INT);
            } else {
                $stmt->bindValue(':tratamiento_id', null, PDO::PARAM_NULL);
            }
        }
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $res = $stmt->execute();

        // Si ahora está marcado como seguro y no tenía comprobante, generamos uno
        if ($res && !empty($data['is_insurance'])) {
            // Solo si existen las columnas de comprobante
            if (self::hasColumn($pdo, 'pagos', 'comprobante_num')) {
                $stmt2 = $pdo->prepare("SELECT comprobante_num FROM pagos WHERE id = :id");
                $stmt2->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt2->execute();
                $row = $stmt2->fetch(PDO::FETCH_ASSOC);
                if (empty($row['comprobante_num'])) {
                    $num = 'RC-' . date('Ymd') . '-' . str_pad($id, 6, '0', STR_PAD_LEFT);
                    // intentar obtener nombre del paciente para incluir en el comprobante
                    $patientName = $data['paciente_nombre'] ?? null;
                    if (empty($patientName) && !empty($data['paciente_id'])) {
                        try {
                            $pstmt = $pdo->prepare('SELECT nombre FROM pacientes WHERE id = :id LIMIT 1');
                            $pstmt->bindValue(':id', (int)$data['paciente_id'], PDO::PARAM_INT);
                            $pstmt->execute();
                            $prow = $pstmt->fetch(PDO::FETCH_ASSOC);
                            if (!empty($prow['nombre'])) $patientName = $prow['nombre'];
                        } catch (Exception $e) {
                            // ignore
                        }
                    }
                    $text = "Recibo de pago\nRecibo Nº: $num\nFecha: " . date('Y-m-d H:i:s') . "\nPaciente: " . ($patientName ?? ($data['paciente_id'] ?? '')) . "\nMonto: " . number_format((float)($data['monto'] ?? 0), 2, ',', '.') . "\nCompañía de seguro: " . ($data['insurance_company'] ?? '') . "\nRelacionado a: " . (!empty($data['tratamiento_id']) ? 'Tratamiento ID ' . $data['tratamiento_id'] : (!empty($data['cita_id']) ? 'Cita ID ' . $data['cita_id'] : 'N/A'));

                    if (self::hasColumn($pdo, 'pagos', 'comprobante_tipo') && self::hasColumn($pdo, 'pagos', 'comprobante_text')) {
                        $upd = $pdo->prepare("UPDATE pagos SET comprobante_tipo = :tipo, comprobante_num = :num, comprobante_text = :text WHERE id = :id");
                        $upd->bindValue(':tipo', 'recibo', PDO::PARAM_STR);
                        $upd->bindValue(':num', $num, PDO::PARAM_STR);
                        $upd->bindValue(':text', $text, PDO::PARAM_STR);
                        $upd->bindValue(':id', $id, PDO::PARAM_INT);
                        $upd->execute();
                    }
                }
            }
        }
        return $res;
    }

    public static function delete($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM pagos WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public static function findByPatient($patient_id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM pagos WHERE paciente_id = :pid ORDER BY fecha_pago DESC");
        $stmt->bindValue(':pid', $patient_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>
