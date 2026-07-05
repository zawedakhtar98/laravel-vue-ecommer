<?php
namespace App\Repositories;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;

class CategoryRepository implements CategoryRepositoryInterface
{

    public function create(array $data): Category
    {
        throw new \Exception('Not implemented');
    }
    
    public function update(int $id,array $data): Category
    {
        throw new \Exception('Not implemented');
    }

    public function delete(int $id): bool
    {
        throw new \Exception('Not implemented');
    }

    public function getAllCategory(): Collection
    {
        return Category::all('*');
    }
    
    public function getSingleCategory(int $id): Category
    {
        throw new \Exception('Not implemented');
    }
}
