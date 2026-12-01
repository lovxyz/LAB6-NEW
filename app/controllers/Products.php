<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class Products extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->call->model('Product_model');
    }

    public function index()
    {
        $this->call->view('products/index', [
            'products' => $this->Product_model->getAll(),
            'flash' => $_SESSION['flash'] ?? null,
            'db_configured' => (bool) (getenv('DB_HOST') && getenv('DB_NAME')), 
        ]);
        unset($_SESSION['flash']);
    }

    public function create()
    {
        $this->call->view('products/form', [
            'action' => '/products/store',
            'product' => null,
            'errors' => $_SESSION['form_errors'] ?? [],
            'old' => $_SESSION['form_old'] ?? [],
        ]);
        unset($_SESSION['form_errors'], $_SESSION['form_old']);
    }

    public function store()
    {
        $data = $this->validatedProduct();
        if (!empty($data['errors'])) {
            $this->redirectWithErrors($data['errors'], $data['values'], '/products/create');
            return;
        }

        $this->Product_model->createProduct($data['values']);
        $_SESSION['flash'] = 'Product added successfully.';
        redirect('/products');
    }

    public function edit($id)
    {
        $product = $this->Product_model->getById((int) $id);
        if (!$product) {
            $_SESSION['flash'] = 'Product not found.';
            redirect('/products');
            return;
        }
        $this->call->view('products/form', [
            'action' => '/products/update/' . $id,
            'product' => $product,
            'errors' => $_SESSION['form_errors'] ?? [],
            'old' => $_SESSION['form_old'] ?? [],
        ]);
        unset($_SESSION['form_errors'], $_SESSION['form_old']);
    }

    public function update($id)
    {
        $data = $this->validatedProduct();
        if (!empty($data['errors'])) {
            $this->redirectWithErrors($data['errors'], $data['values'], '/products/edit/' . $id);
            return;
        }

        $this->Product_model->updateProduct((int) $id, $data['values']);
        $_SESSION['flash'] = 'Product updated successfully.';
        redirect('/products');
    }

    public function delete($id)
    {
        $this->Product_model->deleteProduct((int) $id);
        $_SESSION['flash'] = 'Product deleted successfully.';
        redirect('/products');
    }

    private function validatedProduct()
    {
        $values = [
            'product_name' => trim((string) $this->request->post('product_name')),
            'description' => trim((string) $this->request->post('description')),
            'price' => trim((string) $this->request->post('price')),
            'quantity' => trim((string) $this->request->post('quantity')),
        ];
        $errors = [];

        if ($values['product_name'] === '') $errors['product_name'] = 'Product name is required.';
        if ($values['description'] === '') $errors['description'] = 'Description is required.';
        if (!is_numeric($values['price']) || (float) $values['price'] < 0) $errors['price'] = 'Enter a valid price.';
        if (filter_var($values['quantity'], FILTER_VALIDATE_INT) === false || (int) $values['quantity'] < 0) $errors['quantity'] = 'Enter a valid quantity.';

        return ['values' => $values, 'errors' => $errors];
    }

    private function redirectWithErrors($errors, $old, $path)
    {
        $_SESSION['form_errors'] = $errors;
        $_SESSION['form_old'] = $old;
        redirect($path);
    }
}
