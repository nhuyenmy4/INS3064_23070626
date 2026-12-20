<?php
// app/controllers/ContactController.php
namespace App\Controllers;

use App\Models\ContactModel;

class ContactController
{
    private ContactModel $contactModel;
    private array $groups = ['Family', 'Friends', 'Work', 'Other', 'General'];

    public function __construct()
    {
        $this->contactModel = new ContactModel();
    }

    public function index(): void
    {
        $search = trim($_GET['search'] ?? '');
        $contacts = $this->contactModel->getAll($search);

        $this->view('contacts/index', [
            'title'    => 'Contact Manager (MVC)',
            'contacts' => $contacts,
            'search'   => $search,
        ]);
    }

    public function create(): void
    {
        $this->view('contacts/create', [
            'title'  => 'Add New Contact',
            'groups' => $this->groups,
            'errors' => [],
            'old'    => ['name' => '', 'email' => '', 'phone' => '', 'group_name' => 'General', 'notes' => ''],
        ]);
    }

    public function store(): void
    {
        $data = [
            'name'       => trim($_POST['name'] ?? ''),
            'email'      => trim($_POST['email'] ?? ''),
            'phone'      => trim($_POST['phone'] ?? ''),
            'group_name' => $_POST['group_name'] ?? 'General',
            'notes'      => trim($_POST['notes'] ?? ''),
        ];

        $errors = $this->validate($data);

        if (!empty($errors)) {
            $this->view('contacts/create', [
                'title'  => 'Add New Contact',
                'groups' => $this->groups,
                'errors' => $errors,
                'old'    => $data,
            ]);
            return;
        }

        $this->contactModel->create($data);
        $this->redirect('/', 'Contact added successfully!');
    }

    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $contact = $id ? $this->contactModel->findById($id) : null;

        if (!$contact) {
            $this->redirect('/', 'Contact not found.', 'error');
            return;
        }

        $this->view('contacts/edit', [
            'title'   => 'Edit Contact',
            'groups'  => $this->groups,
            'errors'  => [],
            'contact' => $contact,
        ]);
    }

    public function update(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $existing = $id ? $this->contactModel->findById($id) : null;

        if (!$existing) {
            $this->redirect('/', 'Contact not found.', 'error');
            return;
        }

        $data = [
            'id'         => $id,
            'name'       => trim($_POST['name'] ?? ''),
            'email'      => trim($_POST['email'] ?? ''),
            'phone'      => trim($_POST['phone'] ?? ''),
            'group_name' => $_POST['group_name'] ?? 'General',
            'notes'      => trim($_POST['notes'] ?? ''),
        ];

        $errors = $this->validate($data, $id);

        if (!empty($errors)) {
            $this->view('contacts/edit', [
                'title'   => 'Edit Contact',
                'groups'  => $this->groups,
                'errors'  => $errors,
                'contact' => $data,
            ]);
            return;
        }

        $this->contactModel->update($id, $data);
        $this->redirect('/', 'Contact updated successfully!');
    }

    public function delete(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT)
           ?? filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || !$this->contactModel->findById($id)) {
            $this->redirect('/', 'Contact not found.', 'error');
            return;
        }

        $this->contactModel->delete($id);
        $this->redirect('/', 'Contact deleted successfully!');
    }

    private function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];
        if ($data['name'] === '') {
            $errors[] = 'Name is required.';
        }
        if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email address is required.';
        } elseif ($this->contactModel->emailExists($data['email'], $excludeId)) {
            $errors[] = 'Email already exists.';
        }
        return $errors;
    }

    private function view(string $viewPath, array $data = []): void
    {
        extract($data);
        $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $contentView = dirname(__DIR__) . "/views/{$viewPath}.php";
        require dirname(__DIR__) . '/views/layout.php';
    }

    private function redirect(string $route, string $message, string $type = 'success'): void
    {
        $_SESSION['flash'] = $message;
        $_SESSION['flash_type'] = $type;
        $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        header("Location: {$baseUrl}/index.php?route={$route}");
        exit;
    }
}