<?php
namespace App\Core;

use App\Models\CategoryModel;

/** Product rules shared by the HTML forms and the JSON API. */
class ProductValidator
{
    /** Builds the product data from submitted form fields. */
    public static function fromRequest(array $source): array
    {
        return [
            'name'        => trim(Security::input($source, 'name')),
            'description' => trim(Security::input($source, 'description')),
            'price'       => trim(Security::input($source, 'price')),
            'category_id' => (int) Security::input($source, 'category_id') ?: null,
            'image'       => null,
        ];
    }

    /** @return array<string, string> field name => error message */
    public static function validate(array $data): array
    {
        $errors = [];
        if ($data['name'] === '') {
            $errors['name'] = 'Product name is required.';
        } elseif (mb_strlen($data['name']) > 200) {
            $errors['name'] = 'Product name must be at most 200 characters.';
        }
        if ($data['price'] === '' || !is_numeric($data['price']) || (float) $data['price'] < 0 || (float) $data['price'] > 99999999.99) {
            $errors['price'] = 'Price must be a valid non-negative number.';
        }
        if ($data['category_id'] !== null && !(new CategoryModel())->findById($data['category_id'])) {
            $errors['category_id'] = 'Selected category does not exist.';
        }
        return $errors;
    }
}
