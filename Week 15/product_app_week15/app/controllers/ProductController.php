<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\ImageUploader;
use App\Core\ProductValidator;
use App\Core\Security;
use App\Models\ProductModel;
use App\Models\CategoryModel;

class ProductController
{
    private ProductModel $productModel;
    private CategoryModel $categoryModel;
    private ImageUploader $uploader;

    public function __construct()
    {
        Auth::requireAuth();
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->uploader      = new ImageUploader();
    }

    public function index(): void
    {
        $search = trim(Security::input($_GET, 'search'));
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
        $data = ProductValidator::fromRequest($_POST);

        $errors = array_values(ProductValidator::validate($data));
        // Store the file only when the other fields are valid (no orphan files)
        [$uploadedName, $uploadError] = empty($errors)
            ? $this->uploader->upload($_FILES['image'] ?? null)
            : [null, null];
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
            'name'        => trim(Security::input($_POST, 'name')),
            'description' => trim(Security::input($_POST, 'description')),
            'price'       => trim(Security::input($_POST, 'price')),
            'category_id' => (int) Security::input($_POST, 'category_id') ?: null,
            'image'       => $existing['image'],
        ];

        $errors = array_values(ProductValidator::validate($data));
        // Store the file only when the other fields are valid (no orphan files)
        [$uploadedName, $uploadError] = empty($errors)
            ? $this->uploader->upload($_FILES['image'] ?? null)
            : [null, null];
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
            $this->uploader->delete($existing['image']);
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

        $this->uploader->delete($product['image']);
        $this->productModel->delete($id);
        $this->redirect('/products', 'Product deleted successfully!');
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
