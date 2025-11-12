<?php

namespace App\Models;

use CodeIgniter\Model;

class Product extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'name',
        'slug',
        'description',
        'price',
        'discount',
        'stock',
        'category_id',
        'is_active',
        'sku',
        'warrantyInformation',
        'brand',
        'shippingInformation',
        'returnPolicy',
        'minimumOrderQuantity',
        'created_at'
    ];
    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Custom pagination helper.
     *
     * @param object $builder Query builder object
     * @param int $perPage Number of items per page
     * @param int $page Current page number
     * @return array [data, pagination]
     */
    public function getPaginatedResults($builder, int $perPage = 20, int $page = 1)
    {
        $total = $builder->countAllResults(false); // false = don’t reset query
        $offset = ($page - 1) * $perPage;

        $data = $builder
            ->limit($perPage, $offset)
            ->get()
            ->getResultArray();

        $pagination = [
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $page,
            'last_page'    => ceil($total / $perPage),
            'from'         => $offset + 1,
            'to'           => $offset + count($data),
        ];

        return [
            'data'        => $data,
            'pagination'  => $pagination,
        ];
    }
}
