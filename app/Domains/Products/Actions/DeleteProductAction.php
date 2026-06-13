<?php

namespace App\Domains\Products\Actions;

use App\Domains\Products\Models\Product;

class DeleteProductAction
{
    public function execute(Product $product)
    {
        return $product->delete();
    }
}
