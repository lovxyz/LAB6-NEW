<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class Product_model extends Model
{
    protected $table = 'products';
    protected $primary_key = 'id';
    protected $fillable = ['product_name', 'description', 'price', 'quantity'];
    protected $timestamps = false;

    public function getAll()
    {
        if (!getenv('DB_HOST') || !getenv('DB_NAME')) {
            return [];
        }

        try {
            return $this->db->table($this->table)
                ->order_by('id', 'DESC')
                ->get_all() ?: [];
        } catch (Throwable $e) {
            return [];
        }
    }

    public function getById($id)
    {
        return $this->db->table($this->table)
            ->where('id', $id)
            ->get();
    }

    public function createProduct($data)
    {
        $this->db->table($this->table)->insert($data);
        return $this->db->last_id();
    }

    public function updateProduct($id, $data)
    {
        return $this->db->table($this->table)
            ->where('id', $id)
            ->update($data);
    }

    public function deleteProduct($id)
    {
        return $this->db->table($this->table)
            ->where('id', $id)
            ->delete();
    }
}
