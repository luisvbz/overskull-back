<?php

namespace App\Domains\Categories\Actions;

use App\Domains\Categories\Models\Category;

class UpdateCategoryAction
{
    public function execute(Category $category, array $data): Category
    {
        $category->update($data);
        return $category;
    }
}
