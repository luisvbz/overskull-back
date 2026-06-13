<?php

namespace App\Domains\Categories\Actions;

use App\Domains\Categories\Models\Category;

class CreateCategoryAction
{
    public function execute(array $data)
    {
        return Category::create($data);
    }
}
