<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ImportProductImages extends Command
{
    protected $signature = 'products:import-images';
    protected $description = 'Import product images from public/images/images/san pham folder, matching product ID to file number';

    public function handle(): int
    {
        $sourceDir = public_path('images/images/san pham');
        $extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $destRoot = storage_path('app/public');

        $products = Product::orderBy('id')->get();

        if ($products->isEmpty()) {
            $this->error('Khong co san pham nao trong database.');
            return self::FAILURE;
        }

        $this->info("Tim thay {$products->count()} san pham. Bat dau import anh...\n");

        $imported = 0;
        $skipped = 0;

        foreach ($products as $product) {
            $productId = (int) $product->id;
            $found = false;

            foreach ($extensions as $ext) {
                $sourceFile = "{$sourceDir}/{$productId}.{$ext}";
                if (!file_exists($sourceFile)) {
                    continue;
                }

                foreach (ProductImage::where('product_id', $productId)->get() as $oldImg) {
                    Storage::disk('public')->delete($oldImg->image_path);
                    $oldImg->delete();
                }

                $destDir = "{$destRoot}/products/{$productId}";
                if (!is_dir($destDir)) {
                    mkdir($destDir, 0755, true);
                }

                $destFile = "{$destDir}/primary.{$ext}";
                if (!copy($sourceFile, $destFile)) {
                    $this->error("  [{$productId}] COPY FAILED");
                    continue;
                }

                $relPath = "products/{$productId}/primary.{$ext}";

                ProductImage::create([
                    'product_id' => $productId,
                    'image_path' => $relPath,
                    'alt_text'   => $product->name,
                    'is_primary' => true,
                    'sort_order' => 1,
                ]);

                $found = true;
                $imported++;
                $this->info("  [{$productId}] {$product->name} <- {$productId}.{$ext} OK");
                break;
            }

            if (!$found) {
                $this->warn("  [{$productId}] {$product->name} <- KHONG tim thay anh so {$productId}");
                $skipped++;
            }
        }

        $this->newLine();
        $this->info("=== Ket qua ===");
        $this->info("  Da import: {$imported} anh");
        $this->info("  Khong tim thay: {$skipped} san pham");

        return self::SUCCESS;
    }
}
