<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Category;
use App\Models\Product;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class Shop extends BaseController
{

    public function index()
    {
        $request = Services::request();
        $cache   = Services::cache();
        $cache->clean();

        $search = $request->getGet('q');
        $sort   = $request->getGet('sort') ?? 'latest';
        $categories = $request->getGet('categories');
        $brands = $request->getGet('brands');
        $filters = [];
        if (!empty($categories)) {
            $filters["categories"] = $categories;
        }
        if (!empty($brands)) {
            $filters["brands"] = $brands;
        }
        $page   = $request->getGet('page') ?? 1;
        $limit = 12;
        $offset = ($page - 1) * $limit;
        // $parsedFilters = $this->getParams($filters);
        $parsedFilters = $filters;

        // Cache key
        $cacheKey = preg_replace('/[^A-Za-z0-9_\-]/', '_', 'products_' . md5(json_encode([
            'search' => $search,
            'filters' => $parsedFilters,
            'sort' => $sort,
            'page' => $page
        ])));


        // Cache for 20 minutes
        $cache->delete('filters_' . md5($cacheKey));
        $products = $cache->get($cacheKey);
        if (!$products) {
            $productModel = new Product();
            $query = $this->searchProducts($productModel, $search);

            // Apply filters
            if (!empty($parsedFilters)) {
                foreach ($parsedFilters as $key => $value) {
                    // $this->p($value);
                    switch ($key) {
                        case 'brands':
                            $query->whereIn('brand', $value);
                            break;

                        case 'categories':
                            $query->join('categories c', 'c.id = products.category_id', 'left');
                            $query->whereIn('LOWER(c.name)', $value);
                            break;
                    }
                }
            }

            // Sorting
            switch ($sort) {
                case 'price_asc':
                    $query->orderBy('price', 'ASC');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'DESC');
                    break;
                default:
                    $query->orderBy('created_at', 'DESC');
                    break;
            }

            // Pagination (40 per page)
            // $total = $query->countAllResults(false); // keep query
            $products = $query->limit($limit, $offset)->get()->getResultArray();
            $cache->save($cacheKey, $products, 60 * 1); // cache for 20 mins
        }

        // Filters cache
        $filterCacheKey = "filters_" . md5($search);

        $filtersData = $cache->get($filterCacheKey);
        if (!$filtersData) {
            $productModel = new Product();
            $query = $this->searchProducts($productModel, $search);

            // ✅ Get unique brands
            $brands = (clone $query)
                ->select('products.brand')
                ->where('products.brand IS NOT NULL')
                ->get()
                ->getResultArray();
            // $brands = array_column($brands, 'brand');

            // ✅ Get unique categories
            $categories = (clone $query)
                ->select('categories.name')
                ->orderBy('categories.name', 'ASC')
                ->get()
                ->getResultArray();            
            
            // ✅ Extract simple arrays
            $brands = array_values(array_unique(array_column($brands, 'brand')));
            $categories = array_values(array_unique(array_column($categories, 'category_name')));

            // ✅ Combine into filter data
            $filtersData = [
                'brands' => $brands,
                'categories' => $categories,
            ];

            // Save in cache
            $cache->save($filterCacheKey, $filtersData, 60 * 20);
        }

        // Return as JSON (or to a view)
        return view("pages/shop", [
            'productsData' => $products,
            'filters' => $filtersData,
            'filtered' => [
                'sort' => $sort,
                'search' => $search,
                'filter' => $parsedFilters
            ]
        ]);
    }

    protected function searchProducts($productModel, $search)
    {
        $builder = $productModel->builder();
        $builder->select('products.*, categories.name as category_name, product_images.image_path as image')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('product_images', 'product_images.product_id = products.id', 'left')
            ->join('tags', 'tags.product_id = products.id', 'left')
            ->groupBy('products.id');

        if (!empty($search)) {
            $builder->groupStart()
                ->like('products.name', $search)
                ->orLike('products.description', $search)
                ->orLike('categories.name', $search)
                ->orLike('tags.tag', $search)
                ->groupEnd();
        }

        return $builder;
    }

    protected function getParams($filters)
    {
        $parsed = [];

        if ($filters) {
            $groups = explode('::', 'categories:Bags,Dresses,Shoes::brands:Fashionista');
            foreach ($groups as $group) {
                [$key, $values] = explode(':', $group, 2);
                $parsed[strtolower($key)] = explode(',', strtolower($values));
            }
        }

        return $parsed;
    }
    protected function p($arr)
    {
        echo "<pre>";
        print_r($arr);
        die;
    }
}
