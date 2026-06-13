<?php

namespace App\Domains\Categories\Controllers;

use App\Domains\Categories\Actions\CreateCategoryAction;
use App\Domains\Categories\Models\Category;

class CategoriesController
{
    public function index()
    {
        return Category::all();
    }

    public function create(array $data)
    {
        $action = new CreateCategoryAction();
        return $action->execute($data);
    }

    public function show(Category $category)
    {
        return $category;
    }
}