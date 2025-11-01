<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Model/Payment.php';
require_once __DIR__ . '/../Model/Patient.php';

class FinancesController extends BaseController {
    protected function ensureLogged() {
        if (empty($_SESSION['user_id'])) { header('Location: /consultoriodb/?r=login'); exit; }
    }

    public function index() {
        $this->ensureLogged();
        // Leer filtros de GET y pasar a modelo
        $filters = [
            'q' => $_GET['q'] ?? null,
            'from' => $_GET['from'] ?? null,
            'to' => $_GET['to'] ?? null,
            'method' => $_GET['method'] ?? null,
            'limit' => 1000,
        ];
        $payments = Payment::all($filters);
        $this->render('finances/index', ['payments' => $payments]);
    }

    public function create() {
        $this->ensureLogged();
        $this->ensureRole(['recepcionista','admin','developer']);
        $patients = Patient::all();
        // cargar tratamientos y citas para poder vincular pagos
        require_once __DIR__ . '/../Model/Treatment.php';
        require_once __DIR__ . '/../Model/Appointment.php';
        $treatments = Treatment::all();
        $appointments = Appointment::all(200);
        if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(16)); }
        $this->render('finances/form', ['action' => 'finances_store', 'payment' => null, 'patients' => $patients, 'treatments' => $treatments, 'appointments' => $appointments, 'csrf' => $_SESSION['csrf_token']]);
    }

    public function store() {
        $this->ensureLogged();
        $this->ensureRole(['recepcionista','admin','developer']);
        if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) { die('CSRF mismatch'); }
        $data = [
            'presupuesto_id' => $_POST['presupuesto_id'] ?? null,
            'paciente_id' => $_POST['paciente_id'] ?? null,
            'monto' => str_replace(',', '.', ($_POST['monto'] ?? '0')),
            'metodo' => $_POST['metodo'] ?? null,
            'fecha_pago' => $_POST['fecha_pago'] ?? date('Y-m-d H:i:s'),
            'cita_id' => $_POST['cita_id'] ?? null,
            'tratamiento_id' => $_POST['tratamiento_id'] ?? null,
            'is_insurance' => isset($_POST['is_insurance']) ? 1 : 0,
            'insurance_company' => $_POST['insurance_company'] ?? null,
            // optionally pass patient name for receipt
            'paciente_nombre' => $_POST['paciente_nombre'] ?? null,
        ];
        $id = Payment::create($data);
        header('Location: /consultoriodb/?r=finances'); exit;
    }

    public function edit() {
        $this->ensureLogged();
        $this->ensureRole(['recepcionista','admin','developer']);
        $id = $_GET['id'] ?? null; if (!$id) { header('Location: /consultoriodb/?r=finances'); exit; }
        $payment = Payment::find($id);
        if (!$payment) { header('Location: /consultoriodb/?r=finances'); exit; }
        $patients = Patient::all();
        require_once __DIR__ . '/../Model/Treatment.php';
        require_once __DIR__ . '/../Model/Appointment.php';
        $treatments = Treatment::all();
        $appointments = Appointment::all(200);
        if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(16)); }
        $this->render('finances/form', ['action' => 'finances_update', 'payment' => $payment, 'patients' => $patients, 'treatments' => $treatments, 'appointments' => $appointments, 'csrf' => $_SESSION['csrf_token']]);
    }

    public function update() {
        $this->ensureLogged();
        $this->ensureRole(['recepcionista','admin','developer']);
        if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) { die('CSRF mismatch'); }
        $id = $_POST['id'] ?? null; if (!$id) { header('Location: /consultoriodb/?r=finances'); exit; }
        $data = [
            'presupuesto_id' => $_POST['presupuesto_id'] ?? null,
            'paciente_id' => $_POST['paciente_id'] ?? null,
            'monto' => str_replace(',', '.', ($_POST['monto'] ?? '0')),
            'metodo' => $_POST['metodo'] ?? null,
            'fecha_pago' => $_POST['fecha_pago'] ?? date('Y-m-d H:i:s'),
            'cita_id' => $_POST['cita_id'] ?? null,
            'tratamiento_id' => $_POST['tratamiento_id'] ?? null,
            'is_insurance' => isset($_POST['is_insurance']) ? 1 : 0,
            'insurance_company' => $_POST['insurance_company'] ?? null,
        ];
        Payment::update($id, $data);
        header('Location: /consultoriodb/?r=finances'); exit;
    }

    public function delete() {
        $this->ensureLogged();
        $this->ensureRole(['recepcionista','admin','developer']);
        $id = $_GET['id'] ?? null; if ($id) { Payment::delete($id); }
        header('Location: /consultoriodb/?r=finances'); exit;
    }

    public function show() {
        $this->ensureLogged();
        $id = $_GET['id'] ?? null; if (!$id) { header('Location: /consultoriodb/?r=finances'); exit; }
        $payment = Payment::find($id);
        if (!$payment) { header('Location: /consultoriodb/?r=finances'); exit; }
        $this->render('finances/show', ['payment' => $payment]);
    }

    // Endpoint usado por AJAX para obtener el total asociado a una cita
    public function citaTotal() {
        $this->ensureLogged();
        $id = $_GET['id'] ?? null;
        header('Content-Type: application/json');
        if (!$id) { echo json_encode(['ok' => false, 'error' => 'missing_id']); return; }
        require_once __DIR__ . '/../Model/Appointment.php';
        require_once __DIR__ . '/../Model/Treatment.php';
        $cita = Appointment::find($id);
        if (!$cita) { echo json_encode(['ok' => false, 'error' => 'not_found']); return; }
        $total = 0;
        // Si la cita tiene un tratamiento_id, usamos el precio del tratamiento
        if (!empty($cita['tratamiento_id'])) {
            $t = Treatment::find($cita['tratamiento_id']);
            if ($t) { $total = floatval($t['precio'] ?? 0); }
        }
        echo json_encode(['ok' => true, 'total' => $total, 'cita' => $cita]);
    }
}

?>
