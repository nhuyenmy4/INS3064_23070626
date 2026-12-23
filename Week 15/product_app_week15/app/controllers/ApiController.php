<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\ImageUploader;
use App\Core\ProductValidator;
use App\Core\Security;
use App\Models\CategoryModel;
use App\Models\ProductModel;

/**
 * JSON API. CSRF tokens for POST/DELETE are already verified by the Router.
 * Response format: {success, data, message} or {success, errors, message}.
 */
class ApiController
{
    private const PER_PAGE = 10;

    private ProductModel $productModel;
    private CategoryModel $categoryModel;

    public function __construct()
    {
        if (!Auth::check()) {
            $this->error('Please log in to continue.', 401);
        }
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    /** GET /api/products?search=&category_id=&page= */
    public function products(): void
    {
        $search     = trim(Security::input($_GET, 'search'));
        $categoryId = (int) Security::input($_GET, 'category_id') ?: null;

        $total      = $this->productModel->countFiltered($search, $categoryId);
        $totalPages = max(1, (int) ceil($total / self::PER_PAGE));
        $page       = min(max(1, (int) Security::input($_GET, 'page')), $totalPages);

        $rows = $this->productModel->getPaginated($search, $categoryId, self::PER_PAGE, ($page - 1) * self::PER_PAGE);

        Security::json([
            'success' => true,
            'data'    => array_map([$this, 'present'], $rows),
            'message' => 'OK',
            'meta'    => ['total' => $total, 'page' => $page, 'totalPages' => $totalPages, 'perPage' => self::PER_PAGE],
        ]);
    }

    /** POST /api/products (multipart/form-data) */
    public function storeProduct(): void
    {
        $data     = ProductValidator::fromRequest($_POST);
        $errors   = ProductValidator::validate($data);
        $uploader = new ImageUploader();

        // Store the file only when the other fields are valid
        if (empty($errors)) {
            [$data['image'], $uploadError] = $uploader->upload($_FILES['image'] ?? null);
            if ($uploadError !== null) {
                $errors['image'] = $uploadError;
            }
        }

        if (!empty($errors)) {
            $this->error('Validation failed', 400, $errors);
        }

        try {
            $id = $this->productModel->create($data);
        } catch (\Throwable $e) {
            $uploader->delete($data['image']);   // do not leave an orphan file
            throw $e;
        }

        $product = $this->present($this->productModel->findById($id));
        Security::json([
            'success' => true,
            'data'    => $product,
            'product' => $product,
            'message' => 'Product created successfully',
        ], 201);
    }

    /** DELETE /api/products/{id} */
    public function deleteProduct(int $id): void
    {
        $product = $this->productModel->findById($id);
        if (!$product) {
            $this->error('Product not found.', 404);
        }

        $this->productModel->delete($id);
        (new ImageUploader())->delete($product['image']);

        Security::json(['success' => true, 'data' => ['id' => $id], 'message' => 'Product deleted successfully']);
    }

    /** GET /api/categories */
    public function categories(): void
    {
        $categories = array_map(fn (array $c) => [
            'id'            => (int) $c['id'],
            'name'          => $c['name'],
            'description'   => $c['description'],
            'product_count' => (int) $c['product_count'],
        ], $this->categoryModel->getAll());

        Security::json(['success' => true, 'data' => $categories, 'message' => 'OK']);
    }

    /** Picks the fields the front end needs. */
    private function present(array $p): array
    {
        $categoryName = $p['category_name'] ?? null;
        if ($categoryName === null && !empty($p['category_id'])) {
            $categoryName = $this->categoryModel->findById((int) $p['category_id'])['name'] ?? null;
        }

        return [
            'id'            => (int) $p['id'],
            'name'          => $p['name'],
            'description'   => $p['description'],
            'price'         => (float) $p['price'],
            'category_id'   => $p['category_id'] === null ? null : (int) $p['category_id'],
            'category_name' => $categoryName,
            'image'         => $p['image'],
        ];
    }

    private function error(string $message, int $status, array $errors = []): never
    {
        Security::json(['success' => false, 'errors' => (object) $errors, 'message' => $message], $status);
    }
}
