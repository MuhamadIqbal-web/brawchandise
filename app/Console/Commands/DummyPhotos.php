<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DummyPhotos extends Command
{
    protected $signature = 'shop:dummy-photos
        {--insecure : Lewati verifikasi SSL (hanya untuk dev lokal, mengatasi cURL error 60 di XAMPP)}';

    protected $description = 'Unduh foto dummy dari internet untuk produk dan kategori (hanya untuk tampilan)';

    private const KEYWORDS = [
        'kaos' => 'tshirt',
        'hoodie' => 'hoodie',
        'tote' => 'tote,bag',
        'tumbler' => 'tumbler,bottle',
        'topi' => 'cap,hat',
        'kemeja' => 'shirt',
        'mug' => 'mug',
        'pakaian' => 'clothing',
        'aksesoris' => 'accessories',
        'tas' => 'bag',
    ];

    public function handle(): int
    {
        $ok = 0;
        $fail = 0;

        foreach (Product::all() as $product) {
            $this->fetch($product, 'products', $product->slug, $product->name) ? $ok++ : $fail++;
        }

        foreach (Category::all() as $category) {
            $this->fetch($category, 'categories', $category->slug ?? Str::slug($category->name), $category->name) ? $ok++ : $fail++;
        }

        $this->info("Selesai: {$ok} berhasil, {$fail} gagal (yang gagal tetap memakai gambar lama).");

        return $fail > 0 && $ok === 0 ? self::FAILURE : self::SUCCESS;
    }

    private function fetch($model, string $folder, string $slug, string $name): bool
    {
        $keyword = 'merchandise';
        foreach (self::KEYWORDS as $needle => $tag) {
            if (Str::contains(Str::lower($name), $needle)) {
                $keyword = $tag;
                break;
            }
        }

        $seed = crc32($slug) % 9000 + 1;

        $urls = [
            "https://loremflickr.com/800/800/{$keyword}?lock={$seed}",
            "https://picsum.photos/seed/{$slug}/800/800",
        ];

        foreach ($urls as $url) {
            try {
                $http = Http::timeout(30)->retry(2, 500)->withHeaders(['User-Agent' => 'Mozilla/5.0']);
                if ($this->option('insecure')) {
                    $http = $http->withoutVerifying();
                }

                $response = $http->get($url);
            } catch (\Throwable $e) {
                $this->warn("{$name}: ".Str::limit($e->getMessage(), 90));
                continue;
            }

            $isImage = Str::startsWith((string) $response->header('Content-Type'), 'image/');

            if ($response->successful() && $isImage && strlen($response->body()) > 5000) {
                $path = "{$folder}/dummy-{$slug}.jpg";

                if ($model->image && $model->image !== $path) {
                    Storage::disk('public')->delete($model->image);
                }

                Storage::disk('public')->put($path, $response->body());
                $model->update(['image' => $path]);
                $this->line("OK  {$name}");

                return true;
            }
        }

        $this->error("GAGAL {$name}");

        return false;
    }
}