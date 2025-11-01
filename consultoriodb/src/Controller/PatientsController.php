<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Model/Patient.php';

class PatientsController extends BaseController {
    protected function ensureLogged() {
        if (empty($_SESSION['user_id'])) {
            header('Location: /consultoriodb/?r=login');
            exit;
        }
    }

    public function index() {
        $this->ensureLogged();
        $q = $_GET['q'] ?? null;
        if ($q) {
            $patients = Patient::search($q);
        } else {
            $patients = Patient::all();
        }
        $this->render('patients/index', ['patients' => $patients, 'query' => $q]);
    }

    public function create() {
        $this->ensureLogged();
        $this->ensureRole(['recepcionista','odontologo','admin','developer']);
        // CSRF token
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
        }
        $this->render('patients/form', ['action' => 'store', 'csrf' => $_SESSION['csrf_token'], 'patient' => null]);
    }

    public function store() {
        $this->ensureLogged();
        $this->ensureRole(['recepcionista','odontologo','admin','developer']);
        if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
            die('CSRF token mismatch');
        }
        $data = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'documento' => trim($_POST['documento'] ?? ''),
            'telefono' => trim($_POST['telefono_movil'] ?? $_POST['telefono'] ?? ''),
            'telefono_movil' => trim($_POST['telefono_movil'] ?? ''),
            'telefono_fijo' => trim($_POST['telefono_fijo'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? null,
            'sexo' => $_POST['sexo'] ?? null,
            'direccion' => trim($_POST['direccion'] ?? ''),
            'ocupacion' => trim($_POST['ocupacion'] ?? ''),
            'contacto_nombre' => trim($_POST['contacto_nombre'] ?? ''),
            'contacto_telefono' => trim($_POST['contacto_telefono'] ?? ''),
            'motivo_consulta' => trim($_POST['motivo_consulta'] ?? ''),
            'fecha_ultima_visita' => $_POST['fecha_ultima_visita'] ?? null,
            'antecedentes_dentales' => trim($_POST['antecedentes_dentales'] ?? ''),
            'habitos_higiene' => trim($_POST['habitos_higiene'] ?? ''),
            'habitos_nocivos' => trim($_POST['habitos_nocivos'] ?? ''),
            'estado_salud_general' => trim($_POST['estado_salud_general'] ?? ''),
            'alergias' => trim($_POST['alergias'] ?? ''),
            'enfermedades' => trim($_POST['enfermedades'] ?? ''),
            'medicamentos' => trim($_POST['medicamentos'] ?? ''),
            'embarazo' => $_POST['embarazo'] ?? 'no',
            'seguro' => trim($_POST['seguro'] ?? ''),
            'odontograma' => $_POST['odontograma'] ?? null,
        ];
        $id = Patient::create($data);
        header('Location: /consultoriodb/?r=patients');
        exit;
    }

    public function edit() {
        $this->ensureLogged();
        // editar paciente: sólo odontólogo y administradores
        $this->ensureRole(['odontologo','admin','developer']);
        $id = $_GET['id'] ?? null;
        if (!$id) { header('Location: /consultoriodb/?r=patients'); exit; }
        $patient = Patient::find($id);
        if (!$patient) { header('Location: /consultoriodb/?r=patients'); exit; }
        if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(16)); }
        $this->render('patients/form', ['action' => 'update', 'csrf' => $_SESSION['csrf_token'], 'patient' => $patient]);
    }

    public function show() {
        $this->ensureLogged();
        $id = $_GET['id'] ?? null;
        if (!$id) { header('Location: /consultoriodb/?r=patients'); exit; }
        $patient = Patient::find($id);
        if (!$patient) { header('Location: /consultoriodb/?r=patients'); exit; }
        $this->render('patients/show', ['patient' => $patient]);
    }

    public function update() {
        $this->ensureLogged();
        // actualizar paciente: sólo odontólogo y administradores
        $this->ensureRole(['odontologo','admin','developer']);
        if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
            die('CSRF token mismatch');
        }
        $id = $_POST['id'] ?? null;
        if (!$id) { header('Location: /consultoriodb/?r=patients'); exit; }
        $data = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'documento' => trim($_POST['documento'] ?? ''),
            'telefono' => trim($_POST['telefono_movil'] ?? $_POST['telefono'] ?? ''),
            'telefono_movil' => trim($_POST['telefono_movil'] ?? ''),
            'telefono_fijo' => trim($_POST['telefono_fijo'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? null,
            'sexo' => $_POST['sexo'] ?? null,
            'direccion' => trim($_POST['direccion'] ?? ''),
            'ocupacion' => trim($_POST['ocupacion'] ?? ''),
            'contacto_nombre' => trim($_POST['contacto_nombre'] ?? ''),
            'contacto_telefono' => trim($_POST['contacto_telefono'] ?? ''),
            'motivo_consulta' => trim($_POST['motivo_consulta'] ?? ''),
            'fecha_ultima_visita' => $_POST['fecha_ultima_visita'] ?? null,
            'antecedentes_dentales' => trim($_POST['antecedentes_dentales'] ?? ''),
            'habitos_higiene' => trim($_POST['habitos_higiene'] ?? ''),
            'habitos_nocivos' => trim($_POST['habitos_nocivos'] ?? ''),
            'estado_salud_general' => trim($_POST['estado_salud_general'] ?? ''),
            'alergias' => trim($_POST['alergias'] ?? ''),
            'enfermedades' => trim($_POST['enfermedades'] ?? ''),
            'medicamentos' => trim($_POST['medicamentos'] ?? ''),
            'embarazo' => $_POST['embarazo'] ?? 'no',
            'seguro' => trim($_POST['seguro'] ?? ''),
            'odontograma' => $_POST['odontograma'] ?? null,
        ];
        Patient::update($id, $data);
        header('Location: /consultoriodb/?r=patients');
        exit;
    }

    public function delete() {
        $this->ensureLogged();
        // eliminar paciente: sólo odontólogo y administradores
        $this->ensureRole(['odontologo','admin','developer']);
        $id = $_GET['id'] ?? null;
        if ($id) {
            Patient::delete($id);
        }
        header('Location: /consultoriodb/?r=patients');
        exit;
    }
}
