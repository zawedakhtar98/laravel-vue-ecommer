<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Collection;
use App\Models\Category;

interface CategoryRepositoryInterface {
    public function create(array $data): Category;

    public function update(int $id, array $data): Category; 
    
    public function delete(int $id): bool|null;
    
    public function getAllCategory(): Collection;
    
    public function getSingleCategory(int $id): Category;
}