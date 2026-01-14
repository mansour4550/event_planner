<?php
// database/seeders/CategorySeeder.php
namespace Database\Seeders;



use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Music', 'Sports', 'Technology', 'Art', 'Business', 'Food'];
        
        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
    }
}
