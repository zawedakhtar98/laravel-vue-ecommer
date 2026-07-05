<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

Interface ProductRepositoryInterface{


    public function getAllProduct():LengthAwarePaginator;
    public function getAllProductWithCategory():LengthAwarePaginator;

    public function findById(int $id):Product;

    public function create(array $data):Product;

    public function update(array $data,int $id):Product;

    public function delete(int $id):bool;

    public function InsertProductImages(array $data);

    public function search(array $filters):LengthAwarePaginator;
}

?>