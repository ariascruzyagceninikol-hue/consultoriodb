<?php
require_once __DIR__ . '/../Model/Dentist.php';

use Src\Model\Dentist;

class DentistsController
{
	public function index()
	{
		$dentists = Dentist::all();
		require_once __DIR__ . '/../View/dentists/index.php';
	}

	public function create()
	{
		$errors = [];
		$dentist = ['id' => '', 'name' => '', 'specialty' => '', 'email' => '', 'phone' => ''];
		require_once __DIR__ . '/../View/dentists/create.php';
	}

	public function store()
	{
		$errors = [];
		$name = trim($_POST['name'] ?? '');
		$specialty = trim($_POST['specialty'] ?? '');
		$email = trim($_POST['email'] ?? '');
		$phone = trim($_POST['phone'] ?? '');

		if ($name === '') $errors[] = 'El nombre es obligatorio.';
		if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email inválido.';

		if (empty($errors)) {
			$id = Dentist::create(['name' => $name, 'specialty' => $specialty, 'email' => $email, 'phone' => $phone]);
			header('Location: /consultoriodb/?r=dentists');
			exit;
		}

		$dentist = ['id' => '', 'name' => $name, 'specialty' => $specialty, 'email' => $email, 'phone' => $phone];
		require_once __DIR__ . '/../View/dentists/create.php';
	}

	public function edit()
	{
		$id = intval($_GET['id'] ?? 0);
		$dentist = Dentist::find($id);
		if (!$dentist) {
			header('Location: /consultoriodb/?r=dentists');
			exit;
		}
		$errors = [];
		require_once __DIR__ . '/../View/dentists/edit.php';
	}

	public function update()
	{
		$id = intval($_GET['id'] ?? ($_POST['id'] ?? 0));
		$errors = [];
		$name = trim($_POST['name'] ?? '');
		$specialty = trim($_POST['specialty'] ?? '');
		$email = trim($_POST['email'] ?? '');
		$phone = trim($_POST['phone'] ?? '');

		if ($name === '') $errors[] = 'El nombre es obligatorio.';
		if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email inválido.';

		if (empty($errors)) {
			Dentist::update($id, ['name' => $name, 'specialty' => $specialty, 'email' => $email, 'phone' => $phone]);
			header('Location: /consultoriodb/?r=dentists');
			exit;
		}

		$dentist = ['id' => $id, 'name' => $name, 'specialty' => $specialty, 'email' => $email, 'phone' => $phone];
		require_once __DIR__ . '/../View/dentists/edit.php';
	}

	public function delete()
	{
		$id = intval($_GET['id'] ?? 0);
		if ($id > 0) {
			Dentist::delete($id);
		}
		header('Location: /consultoriodb/?r=dentists');
		exit;
	}

	public function show()
	{
		$id = intval($_GET['id'] ?? 0);
		$dentist = Dentist::find($id);
		if (!$dentist) {
			header('Location: /consultoriodb/?r=dentists');
			exit;
		}
		require_once __DIR__ . '/../View/dentists/show.php';
	}
}
