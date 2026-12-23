<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Product;

class DownloadErgonomicImages extends Command {
    protected $signature = 'app:download-images {url} {product_id}';
    protected $description = 'Download an image from a URL and attach it to a Product ID';

    public function handle() {
        $url = $this->argument('url');
        $productId = $this->argument('product_id');

        $product = Product::find($productId);
        if (!$product) {
            $this->error("Product ID {$productId} not found!");
            return Command::FAILURE;
        }

        $this->info("Downloading image from {$url}...");
        
        try {
            $contents = file_get_contents($url);
            if (!$contents) {
                throw new \Exception("Empty response or failed to download.");
            }

            $extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
            if (!$extension) {
                $extension = 'jpg';
            }

            $filename = Str::slug($product->ten) . '-' . time() . '.' . $extension;
            $path = public_path('images/products/' . $filename);

            if (!File::exists(public_path('images/products'))) {
                File::makeDirectory(public_path('images/products'), 0755, true);
            }

            File::put($path, $contents);

            $product->hinh_anh = 'images/products/' . $filename;
            $product->save();

            $this->info("Success! Saved as: " . $product->hinh_anh);
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Failed: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
