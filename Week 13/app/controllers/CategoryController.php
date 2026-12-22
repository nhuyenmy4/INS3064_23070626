<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\CategoryModel;

class CategoryController
{
    private CategoryModel $categoryModel;

    public function __construct()
    {
        Auth::requireAuth();
        $this->categoryModel = new CategoryModel();
    }

    // Giữ nguyên các method index(), create(), store(), edit(), update(), delete()
    // từ bản Homework 12 của bạn ở đây.
<?php
namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController
{
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index(): void
    {
        $this->view('categories/index', [
            'title'      => 'Categories',
            'categories' => $this->categoryModel->getAll(),
        ]);
    }

    public function create(): void
    {
        $this->view('categories/create', [
            'title'  => 'Add Category',
            'errors' => [],
            'old'    => ['name' => '', 'description' => ''],
        ]);
    }

    public function store(): void
    {
        $data = [
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];

        $errors = [];
        if ($data['name'] === '') {
            $errors[] = 'Category name is required.';
        }

        if (!empty($errors)) {
            $this->view('categories/create', [
                'title'  => 'Add Category',
                'errors' => $errors,
                'old'    => $data,
            ]);
            return;
        }

        $this->categoryModel->create($data);
        $this->redirect('/categories', 'Category created successfully!');
    }

    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $category = $id ? $this->categoryModel->findById($id) : null;
        if (!$category) {
            $this->redirect('/categories', 'Category not found.', 'danger');
            return;
        }

        $this->view('categories/edit', [
            'title'    => 'Edit Category',
            'errors'   => [],
            'category' => $category,
        ]);
    }

    public function update(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || !$this->categoryModel->findById($id)) {
            $this->redirect('/categories', 'Category not found.', 'danger');
            return;
        }

        $data = [
            'id'          => $id,
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];

        $errors = [];
        if ($data['name'] === '') {
            $errors[] = 'Category name is required.';
        }

        if (!empty($errors)) {
            $this->view('categories/edit', [
                'title'    => 'Edit Category',
                'errors'   => $errors,
                'category' => $data,
            ]);
            return;
        }

        $this->categoryModel->update($id, $data);
        $this->redirect('/categories', 'Category updated successfully!');
    }

    public function delete(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || !$this->categoryModel->findById($id)) {
            $this->redirect('/categories', 'Category not found.', 'danger');
            return;
        }

        $this->categoryModel->delete($id);
        $this->redirect('/categories', 'Category deleted. Related products are now uncategorized (NULL).');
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