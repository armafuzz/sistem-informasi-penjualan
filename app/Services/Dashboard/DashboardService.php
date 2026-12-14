<?php

namespace App\Services\Dashboard;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;

class DashboardService
{
   public function getSummary()
    {
        return [
            'total_categories' => Category::count(),
            'total_products' => Product::count(),
            'total_sales' => Sale::count(),
            'total_revenue' => Sale::sum('total_price'),
        ];
    }
}
