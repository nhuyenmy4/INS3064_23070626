<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\ProductModel;
use App\Models\CategoryModel;

class ProductController
{
    private ProductModel $productModel;
    private CategoryModel $categoryModel;
    private string $uploadDir;

    public function __construct()
    {
        Auth::requireAuth();
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->uploadDir     = dirname(__DIR__, 2) . '/public/uploads/';
    }

    public function index(): void
    {
        $search = trim($_GET['search'] ?? '');
        $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int) $_GET['category_id'] : null;
        $perPage = 10;
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $total = $this->productModel->countFiltered($search, $categoryId);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $products = $this->productModel->getPaginated($search, $categoryId, $perPage, $offset);
        $categories = $this->categoryModel->getAll();

        $this->view('products/index', [
            'title'      => 'Products',
            'products'   => $products,
            'categories' => $categories,
            'search'     => $search,
            'categoryId' => $categoryId,
            'page'       => $page,
            'totalPages' => $totalPages,
            'total'      => $total,
        ]);
    }

    public function create(): void
    {
        $this->view('products/create', [
            'title'      => 'Add Product',
            'categories' => $this->categoryModel->getAll(),
            'errors'     => [],
            'old'        => ['name' => '', 'description' => '', 'price' => '', 'category_id' => ''],
        ]);
    }

    public function store(): void
    {
        $data = [
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'price'       => trim($_POST['price'] ?? ''),
            'category_id' => $_POST['category_id'] !== '' ? (int) $_POST['category_id'] : null,
            'image'       => null,
        ];

        $errors = $this->validateProduct($data);
        [$uploadedName, $uploadError] = $this->handleImageUpload($_FILES['image'] ?? null);
        if ($uploadError !== null) {
            $errors[] = $uploadError;
        }

        if (!empty($errors)) {
            $this->view('products/create', [
                'title'      => 'Add Product',
                'categories' => $this->categoryModel->getAll(),
                'errors'     => $errors,
                'old'        => $data,
            ]);
            return;
        }

        $data['image'] = $uploadedName;
        $this->productModel->create($data);
        $this->redirect('/products', 'Product created successfully!');
    }

    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $product = $id ? $this->productModel->findById($id) : null;
        if (!$product) {
            $this->redirect('/products', 'Product not found.', 'danger');
            return;
        }

        $this->view('products/edit', [
            'title'      => 'Edit Product',
            'categories' => $this->categoryModel->getAll(),
            'errors'     => [],
            'product'    => $product,
        ]);
    }

    public function update(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $existing = $id ? $this->productModel->findById($id) : null;
        if (!$existing) {
            $this->redirect('/products', 'Product not found.', 'danger');
            return;
        }

        $data = [
            'id'          => $id,
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'price'       => trim($_POST['price'] ?? ''),
            'category_id' => $_POST['category_id'] !== '' ? (int) $_POST['category_id'] : null,
            'image'       => $existing['image'],
        ];

        $errors = $this->validateProduct($data);
        [$uploadedName, $uploadError] = $this->handleImageUpload($_FILES['image'] ?? null);
        if ($uploadError !== null) {
            $errors[] = $uploadError;
        }

        if (!empty($errors)) {
            $this->view('products/edit', [
                'title'      => 'Edit Product',
                'categories' => $this->categoryModel->getAll(),
                'errors'     => $errors,
                'product'    => $data,
            ]);
            return;
        }

        if ($uploadedName !== null) {
            $this->deleteImageFile($existing['image']);
            $data['image'] = $uploadedName;
        }

        $this->productModel->update($id, $data);
        $this->redirect('/products', 'Product updated successfully!');
    }

    public function delete(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $product = $id ? $this->productModel->findById($id) : null;
        if (!$product) {
            $this->redirect('/products', 'Product not found.', 'danger');
            return;
        }

        $this->deleteImageFile($product['image']);
        $this->productModel->delete($id);
        $this->redirect('/products', 'Product deleted successfully!');
    }

    private function validateProduct(array $data): array
    {
        $errors = [];
        if ($data['name'] === '') {
            $errors[] = 'Product name is required.';
        }
        if ($data['price'] === '' || !is_numeric($data['price']) || (float) $data['price'] < 0) {
            $errors[] = 'Price must be a valid non-negative number.';
        }
        return $errors;
    }

    private function handleImageUpload(?array $file): array
    {
        if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [null, 'File upload failed.'];
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            return [null, 'Image size must not exceed 2 MB.'];
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif'];

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        if (!in_array($ext, $allowedExtensions, true) || !in_array($mime, $allowedMimes, true)) {
            return [null, 'Only JPEG, PNG, and GIF images are allowed.'];
        }

        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }

        $newName = uniqid('prod_', true) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $this->uploadDir . $newName)) {
            return [null, 'Could not save uploaded image.'];
        }

        return [$newName, null];
    }

    private function deleteImageFile(?string $fileName): void
    {
        if ($fileName && is_file($this->uploadDir . $fileName)) {
            unlink($this->uploadDir . $fileName);
        }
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