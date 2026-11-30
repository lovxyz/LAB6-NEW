<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

/**
 * Controller: ProductController
 * 
 * Automatically generated via CLI.
 */
class ProductController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->call->library('api');
        $this->call->database();
    }

    private function authenticated()
    {
        $this->api->require_jwt();
    }

    public function index()
    {
        $this->api->require_method('GET');
        $this->authenticated();

        $stmt = $this->db->raw(
            'SELECT id, product_name, description, price, quantity, created_at FROM products ORDER BY id DESC'
        );

        $this->api->respond([
            'products' => $stmt->fetchAll(PDO::FETCH_ASSOC),
        ]);
    }

    public function store()
    {
        $this->api->require_method('POST');
        $this->authenticated();

        $input = $this->api->body();
        $validation = $this->validateProduct($input);
        if ($validation !== null) {
            $this->api->respond_error($validation, 422);
        }

        $this->db->raw(
            'INSERT INTO products (product_name, description, price, quantity) VALUES (?, ?, ?, ?)',
            [
                trim($input['product_name']),
                trim((string) ($input['description'] ?? '')),
                (float) $input['price'],
                (int) $input['quantity'],
            ]
        );

        $stmt = $this->db->raw(
            'SELECT id, product_name, description, price, quantity, created_at FROM products ORDER BY id DESC LIMIT 1'
        );

        $this->api->respond([
            'message' => 'Product created successfully',
            'product' => $stmt->fetch(PDO::FETCH_ASSOC),
        ], 201);
    }

    public function update($id)
    {
        $this->api->require_method('PUT');
        $this->authenticated();

        $input = $this->api->body();
        $validation = $this->validateProduct($input);
        if ($validation !== null) {
            $this->api->respond_error($validation, 422);
        }

        $this->db->raw(
            'UPDATE products SET product_name = ?, description = ?, price = ?, quantity = ? WHERE id = ?',
            [
                trim($input['product_name']),
                trim((string) ($input['description'] ?? '')),
                (float) $input['price'],
                (int) $input['quantity'],
                (int) $id,
            ]
        );

        $stmt = $this->db->raw(
            'SELECT id, product_name, description, price, quantity, created_at FROM products WHERE id = ? LIMIT 1',
            [(int) $id]
        );
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            $this->api->respond_error('Product not found', 404);
        }

        $this->api->respond([
            'message' => 'Product updated successfully',
            'product' => $product,
        ]);
    }

    public function destroy($id)
    {
        $this->api->require_method('DELETE');
        $this->authenticated();

        $stmt = $this->db->raw('SELECT id FROM products WHERE id = ? LIMIT 1', [(int) $id]);
        if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
            $this->api->respond_error('Product not found', 404);
        }

        $this->db->raw('DELETE FROM products WHERE id = ?', [(int) $id]);
        $this->api->respond(['message' => 'Product deleted successfully']);
    }

    private function validateProduct(array $input)
    {
        $name = trim((string) ($input['product_name'] ?? ''));
        $price = $input['price'] ?? null;
        $quantity = $input['quantity'] ?? null;

        if ($name === '' || strlen($name) > 100) {
            return 'Product name is required and must not exceed 100 characters';
        }
        if (!is_numeric($price) || (float) $price < 0) {
            return 'Price must be zero or greater';
        }
        if (!is_numeric($quantity) || (int) $quantity < 0 || (string) (int) $quantity !== (string) $quantity) {
            return 'Quantity must be a whole number zero or greater';
        }

        return null;
    }
}