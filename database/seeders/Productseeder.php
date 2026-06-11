<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->truncate();

        $prices = [1200, 1250, 1299, 1300, 1350, 1399, 1400, 1450, 1499, 1500];

        $names = [
            // Men (27 names)
            ['cat' => 'Men', 'name' => 'Classic White Kurta'],
            ['cat' => 'Men', 'name' => 'Slim Fit Dress Shirt'],
            ['cat' => 'Men', 'name' => 'Chino Trousers'],
            ['cat' => 'Men', 'name' => 'Premium Linen Shirt'],
            ['cat' => 'Men', 'name' => 'Polo T-Shirt'],
            ['cat' => 'Men', 'name' => 'Formal Blazer'],
            ['cat' => 'Men', 'name' => 'Slim Cut Denim Jeans'],
            ['cat' => 'Men', 'name' => 'Graphic Print Tee'],
            ['cat' => 'Men', 'name' => 'Embroidered Shalwar Kameez'],
            ['cat' => 'Men', 'name' => 'Jogger Pants'],
            ['cat' => 'Men', 'name' => 'Premium Waistcoat'],
            ['cat' => 'Men', 'name' => 'Shawl Collar Coat'],
            ['cat' => 'Men', 'name' => 'Cotton Kurta Set'],
            ['cat' => 'Men', 'name' => 'Casual Shorts'],
            ['cat' => 'Men', 'name' => 'Zip-Up Hoodie'],
            ['cat' => 'Men', 'name' => 'Oxford Button Shirt'],
            ['cat' => 'Men', 'name' => 'Cargo Pants'],
            ['cat' => 'Men', 'name' => 'Embroidered Kurta'],
            ['cat' => 'Men', 'name' => 'Striped T-Shirt'],
            ['cat' => 'Men', 'name' => 'Formal Trousers'],
            ['cat' => 'Men', 'name' => 'Printed Shalwar Suit'],
            ['cat' => 'Men', 'name' => 'Nehru Collar Jacket'],
            ['cat' => 'Men', 'name' => 'Panjabi Festive Suit'],
            ['cat' => 'Men', 'name' => 'Summer Lawn Kurta'],
            ['cat' => 'Men', 'name' => 'Corduroy Shirt'],
            ['cat' => 'Men', 'name' => 'Fleece Jacket'],
            ['cat' => 'Men', 'name' => 'Henley Collar Shirt'],
            // Women (27 names)
            ['cat' => 'Women', 'name' => 'Embroidered Lawn Suit'],
            ['cat' => 'Women', 'name' => 'Printed Chiffon Dupatta'],
            ['cat' => 'Women', 'name' => 'Fancy Party Dress'],
            ['cat' => 'Women', 'name' => 'Casual Kurti'],
            ['cat' => 'Women', 'name' => 'Digital Print Maxi'],
            ['cat' => 'Women', 'name' => 'Bridal Lehenga Set'],
            ['cat' => 'Women', 'name' => 'Cotton Palazzo Pants'],
            ['cat' => 'Women', 'name' => 'Silk Organza Shirt'],
            ['cat' => 'Women', 'name' => 'Floral Printed Frock'],
            ['cat' => 'Women', 'name' => 'Ethnic Wrap Skirt'],
            ['cat' => 'Women', 'name' => 'Velvet Embroidered Shawl'],
            ['cat' => 'Women', 'name' => 'Wide Leg Linen Trousers'],
            ['cat' => 'Women', 'name' => 'Formal Office Blazer'],
            ['cat' => 'Women', 'name' => 'Printed Satin Top'],
            ['cat' => 'Women', 'name' => 'Eid 3-Piece Suit'],
            ['cat' => 'Women', 'name' => 'Cotton Embroidered Kurti'],
            ['cat' => 'Women', 'name' => 'Georgette Shirt'],
            ['cat' => 'Women', 'name' => 'Printed Kameez'],
            ['cat' => 'Women', 'name' => 'Silk Dupatta'],
            ['cat' => 'Women', 'name' => 'Anarkali Frock'],
            ['cat' => 'Women', 'name' => 'Peplum Top'],
            ['cat' => 'Women', 'name' => 'Cigarette Pants'],
            ['cat' => 'Women', 'name' => 'Net Dupatta'],
            ['cat' => 'Women', 'name' => 'Linen Kurti'],
            ['cat' => 'Women', 'name' => 'Ethnic Jacket'],
            ['cat' => 'Women', 'name' => 'Printed Co-ord Set'],
            ['cat' => 'Women', 'name' => 'Sequin Party Top'],
            // Kids (27 names)
            ['cat' => 'Kids', 'name' => 'Boys Kurta Shalwar'],
            ['cat' => 'Kids', 'name' => 'Girls Embroidered Frock'],
            ['cat' => 'Kids', 'name' => 'Kids Denim Set'],
            ['cat' => 'Kids', 'name' => 'Baby Bodysuit Pack'],
            ['cat' => 'Kids', 'name' => 'Boys T-Shirt Shorts Set'],
            ['cat' => 'Kids', 'name' => 'Girls Party Dress'],
            ['cat' => 'Kids', 'name' => 'Kids Hoodie Set'],
            ['cat' => 'Kids', 'name' => 'Toddler Dungarees'],
            ['cat' => 'Kids', 'name' => 'School Uniform Shirt'],
            ['cat' => 'Kids', 'name' => 'Kids Winter Jacket'],
            ['cat' => 'Kids', 'name' => 'Girls Lehenga Choli'],
            ['cat' => 'Kids', 'name' => 'Boys Formal Suit'],
            ['cat' => 'Kids', 'name' => 'Kids Pajama Set'],
            ['cat' => 'Kids', 'name' => 'Girls Cotton Kurti'],
            ['cat' => 'Kids', 'name' => 'Knit Sweater'],
            ['cat' => 'Kids', 'name' => 'Boys Waistcoat'],
            ['cat' => 'Kids', 'name' => 'Girls Pleated Skirt'],
            ['cat' => 'Kids', 'name' => 'Cartoon Print T-Shirt'],
            ['cat' => 'Kids', 'name' => 'Kids Slim Jeans'],
            ['cat' => 'Kids', 'name' => 'Kids Tracksuit'],
            ['cat' => 'Kids', 'name' => 'Boys Shalwar Suit'],
            ['cat' => 'Kids', 'name' => 'Girls Frock Set'],
            ['cat' => 'Kids', 'name' => 'Baby Romper'],
            ['cat' => 'Kids', 'name' => 'Kids Zip Hoodie'],
            ['cat' => 'Kids', 'name' => 'School Trouser'],
            ['cat' => 'Kids', 'name' => 'Kids Summer Shorts'],
            ['cat' => 'Kids', 'name' => 'Girls Summer Dress'],
            // Accessories (24 names)
            ['cat' => 'Accessories', 'name' => 'Embroidered Clutch Bag'],
            ['cat' => 'Accessories', 'name' => 'Hand-Knit Wool Scarf'],
            ['cat' => 'Accessories', 'name' => 'Leather Belt'],
            ['cat' => 'Accessories', 'name' => 'Traditional Topi Cap'],
            ['cat' => 'Accessories', 'name' => 'Silk Scrunchie Set'],
            ['cat' => 'Accessories', 'name' => 'Classic Wristwatch'],
            ['cat' => 'Accessories', 'name' => 'Khussa Traditional Shoes'],
            ['cat' => 'Accessories', 'name' => 'Designer Sunglasses'],
            ['cat' => 'Accessories', 'name' => 'Pashmina Shawl'],
            ['cat' => 'Accessories', 'name' => 'Ladies Tote Handbag'],
            ['cat' => 'Accessories', 'name' => 'Leather Wallet'],
            ['cat' => 'Accessories', 'name' => 'Beaded Necklace Set'],
            ['cat' => 'Accessories', 'name' => 'White Sports Sneakers'],
            ['cat' => 'Accessories', 'name' => 'Duffle Gym Bag'],
            ['cat' => 'Accessories', 'name' => 'Woolen Gloves Pair'],
            ['cat' => 'Accessories', 'name' => 'Earring Set'],
            ['cat' => 'Accessories', 'name' => 'Hairband Pack'],
            ['cat' => 'Accessories', 'name' => 'Canvas Tote Bag'],
            ['cat' => 'Accessories', 'name' => 'Casual Flip Flops'],
            ['cat' => 'Accessories', 'name' => 'Sports Cap'],
            ['cat' => 'Accessories', 'name' => 'Silk Stole'],
            ['cat' => 'Accessories', 'name' => 'Beaded Bracelet'],
            ['cat' => 'Accessories', 'name' => 'Ladies Wristwatch'],
            ['cat' => 'Accessories', 'name' => 'Premium Shoe Insoles'],
        ];

        $descriptions = [
            'Premium quality fabric with comfortable fit. Perfect for everyday wear and special occasions.',
            'Crafted with care using the finest materials. Stylish design meets everyday comfort.',
            'A wardrobe essential. Versatile, comfortable, and beautifully made.',
            'Elegant design with superior stitching. Available in multiple sizes.',
            'Trending fashion for the modern lifestyle. Durable and stylish.',
        ];

        for ($i = 0; $i < 105; $i++) {
            $item     = $names[$i % count($names)];
            $price    = $prices[$i % count($prices)];
            // Some products on sale
            $saleP    = ($i % 5 === 0) ? ($price - 100) : null;

            DB::table('products')->insert([
                'name'        => $item['name'],
                'description' => $descriptions[$i % count($descriptions)],
                'price'       => $price,
                'sale_price'  => $saleP,
                'category'    => $item['cat'],
                'image'       => 'product_' . ($i + 1) . '.jpg',
                'stock'       => rand(20, 150),
                'is_featured' => ($i % 7 === 0) ? 1 : 0,
                'sizes'       => json_encode(['S', 'M', 'L', 'XL', 'XXL']),
                'colors'      => json_encode(['Black', 'White', 'Navy', 'Beige']),
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}