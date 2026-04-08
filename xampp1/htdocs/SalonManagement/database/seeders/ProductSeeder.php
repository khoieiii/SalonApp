<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Hair products
            ['name' => 'Dầu gội Dove Nutritive Solutions', 'description' => 'Dầu gội dưỡng ẩm cho tóc khô và hư tổn, chứa công nghệ Deep Care với các dưỡng chất nuôi dưỡng tóc sâu bên trong.', 'category' => 'hair', 'brand' => 'Dove', 'price' => 185000, 'stock_quantity' => 48, 'min_stock' => 10, 'unit' => 'chai 750ml', 'img' => 'cat-toc.jpg'],
            ['name' => 'Dầu xả keratin khô siêu mỏng', 'description' => 'Dầu xả không cần xả lại, phục hồi tóc hư tổn nhiệt, giúp tóc mềm mượt và bóng khỏe chỉ sau 1 phút.', 'category' => 'hair', 'brand' => 'Moroccanoil', 'price' => 320000, 'stock_quantity' => 25, 'min_stock' => 8, 'unit' => 'chai 100ml', 'img' => 'goi-dau.jpg'],
            ['name' => 'Kem ủ ẩm tóc bơ phục hồi', 'description' => 'Kem ủ tóc chiết xuất từ bơ, giúp phục hồi độ ẩm tự nhiên, giảm gãy rụng và bảo vệ tóc khỏi tác động môi trường.', 'category' => 'hair', 'brand' => 'Botanica', 'price' => 245000, 'stock_quantity' => 30, 'min_stock' => 10, 'unit' => 'tuýp 200ml', 'img' => 'nhuom-toc.jpg'],
            ['name' => 'Tinh chất dưỡng tóc Argan Oil', 'description' => 'Tinh chất dầu Argan nguyên chất, cấp ẩm sâu cho mọi loại tóc, đặc biệt hiệu quả với tóc nhuộm và uốn.', 'category' => 'hair', 'brand' => 'Argan', 'price' => 290000, 'stock_quantity' => 18, 'min_stock' => 5, 'unit' => 'lọ 30ml', 'img' => 'goi-dau.jpg'],
            ['name' => 'Sáp vuốt tóc nam giữ nếp mạnh', 'description' => 'Sáp vuốt tóc giữ nếp cả ngày, không bết dính, dễ gội sạch, phù hợp kiểu tóc undercut và pompadour.', 'category' => 'hair', 'brand' => 'Gatsby', 'price' => 125000, 'stock_quantity' => 60, 'min_stock' => 15, 'unit' => 'hộp 150g', 'img' => 'cat-toc.jpg'],

            // Nail products
            ['name' => 'Sơn gel OPI Infinite Shine', 'description' => 'Sơn gel bóng cao cấp, lên màu chuẩn chỉ sau 2 lớp, bền màu đến 11 ngày không bong tróc.', 'category' => 'nail', 'brand' => 'OPI', 'price' => 350000, 'stock_quantity' => 40, 'min_stock' => 10, 'unit' => 'chai 15ml', 'img' => 'nails.jpg'],
            ['name' => 'Bộ dưỡng móng CND SolarOil', 'description' => 'Dầu dưỡng mềm móng và cuticle, chiết xuất từ jojoba, vitamin E và hoa anh đào. Thích hợp cho quy trình nail care chuyên nghiệp.', 'category' => 'nail', 'brand' => 'CND', 'price' => 420000, 'stock_quantity' => 22, 'min_stock' => 8, 'unit' => 'lọ 12ml', 'img' => 'nails.jpg'],
            ['name' => 'Bột acrylic trắng Dream Powder', 'description' => 'Bột acrylic chuyên nghiệp cho kỹ thuật đắp móng, độ mịn cao, không mùi hóa chất, an toàn cho móng tự nhiên.', 'category' => 'nail', 'brand' => 'Miyako', 'price' => 180000, 'stock_quantity' => 35, 'min_stock' => 10, 'unit' => 'hộp 45g', 'img' => 'nails.jpg'],
            ['name' => 'Keo gel xây móng Elite99', 'description' => 'Keo gel UV/LED chuyên xây móng, bám dính cực tốt, không vàng theo thời gian, độ cứng vừa phải dễ tỉa.', 'category' => 'nail', 'brand' => 'Elite99', 'price' => 265000, 'stock_quantity' => 28, 'min_stock' => 8, 'unit' => 'lọ 15ml', 'img' => 'nails.jpg'],
            ['name' => 'Đá đính Swarovski nhiều màu', 'description' => 'Bộ đá đính kim cương nhân tạo nhiều kích cỡ và màu sắc, dùng trang trí móng nail, đính tóc và phụ kiện.', 'category' => 'nail', 'brand' => 'Swarovski', 'price' => 150000, 'stock_quantity' => 120, 'min_stock' => 30, 'unit' => 'bộ 500pcs', 'img' => 'nails.jpg'],

            // Skincare products
            ['name' => 'Kem dưỡng ẩm Cetaphil Moisturizing Cream', 'description' => 'Kem dưỡng ẩm cho da nhạy cảm, không chứa hương liệu, phù hợp cho mặt và body. Cấp ẩm 48 giờ liên tục.', 'category' => 'skincare', 'brand' => 'Cetaphil', 'price' => 275000, 'stock_quantity' => 32, 'min_stock' => 10, 'unit' => 'lọ 80g', 'img' => 'cham-soc-da-dau.jpg'],
            ['name' => 'Mặt nạ ngủ collagen Eucerin', 'description' => 'Mặt nạ ngủ cấp ẩm sâu qua đêm, chứa collagen thủy phân và axit hyaluronic, giúp da căng mịn và giảm nếp nhăn nhỏ.', 'category' => 'skincare', 'brand' => 'Eucerin', 'price' => 380000, 'stock_quantity' => 20, 'min_stock' => 6, 'unit' => 'lọ 50ml', 'img' => 'cham-soc-da-mat.jpg'],
            ['name' => 'Nước hoa hồng cân bằng Paula\'s Choice', 'description' => 'Nước hoa hồng 2% BHA giảm lỗ chân lông to, kiểm soát dầu thừa, hỗ trợ trị mụn ẩn và làm đều màu da.', 'category' => 'skincare', 'brand' => 'Paula\'s Choice', 'price' => 450000, 'stock_quantity' => 15, 'min_stock' => 5, 'unit' => 'lọ 100ml', 'img' => 'cham-soc-da-dau.jpg'],
            ['name' => 'Kem chống nắng SPF50+ La Roche-Posay', 'description' => 'Kem chống nắng dạng gel mỏng nhẹ, không bết dính, chống nước, bảo vệ da toàn diện khỏi UVA/UVB. Phù hợp mọi loại da.', 'category' => 'skincare', 'brand' => 'La Roche-Posay', 'price' => 395000, 'stock_quantity' => 25, 'min_stock' => 8, 'unit' => 'lọ 50ml', 'img' => 'cham-soc-da-mat.jpg'],

            // Accessories
            ['name' => 'Kẹp tóc mây tre cao cấp', 'description' => 'Bộ kẹp tóc làm từ mây tre tự nhiên, nhiều kiểu dáng: kẹp bướm, kẹp U, kẹp hoa. Thân thiện môi trường, nhẹ và bền.', 'category' => 'accessory', 'brand' => 'Handmade', 'price' => 85000, 'stock_quantity' => 75, 'min_stock' => 20, 'unit' => 'bộ 10pcs', 'img' => 'goi-dau.jpg'],
            ['name' => 'Lụa tóc satin cao cấp', 'description' => 'Khăn choàng tóc lụa satin mềm mại, giảm ma sát chống rối tóc khi ngủ, bảo vệ tóc và da đầu. Nhiều màu sang trọng.', 'category' => 'accessory', 'brand' => 'Silk Road', 'price' => 195000, 'stock_quantity' => 40, 'min_stock' => 10, 'unit' => 'cái', 'img' => 'cat-toc.jpg'],
        ];

        foreach ($products as $p) {
            $imgFile = $p['img'] ?? null;
            unset($p['img']);

            $product = Product::firstOrCreate(
                ['name' => $p['name']],
                $p
            );

            // Copy salon image to product images storage
            if ($imgFile) {
                $source = public_path("images/images/{$imgFile}");
                if (file_exists($source)) {
                    $destDir = storage_path("app/public/products/{$product->id}");
                    if (!is_dir($destDir)) {
                        mkdir($destDir, 0755, true);
                    }
                    $ext = pathinfo($imgFile, PATHINFO_EXTENSION);
                    $destFile = "{$destDir}/primary.{$ext}";
                    if (!file_exists($destFile)) {
                        copy($source, $destFile);
                    }
                    $relPath = "products/{$product->id}/primary.{$ext}";

                    if (!$product->images()->where('image_path', $relPath)->exists()) {
                        $product->images()->create([
                            'image_path'  => $relPath,
                            'alt_text'    => $product->name,
                            'is_primary'  => true,
                            'sort_order'   => 1,
                        ]);
                    }
                }
            }

            $tag = $product->wasRecentlyCreated ? ' [NEW]' : ' [exists]';
            $this->command->info("  - {$product->name}{$tag}");
        }

        $this->command->info('ProductSeeder done: ' . Product::count() . ' products total.');
    }
}
