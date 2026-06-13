<?php

namespace App\Domains\Categories\Actions;

use App\Domains\Categories\Models\Category;

class DeleteCategoryAction
{
    public function execute(Category $category)
    {
        return $category->delete();
    }
}
