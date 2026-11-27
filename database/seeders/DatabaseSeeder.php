<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Database di-reset, jadi file lama ikut dibersihkan
        Storage::disk('public')->deleteDirectory('products');
        Storage::disk('public')->deleteDirectory('categories');
        Storage::disk('local')->deleteDirectory('payment-proofs');

        User::create([
            'name' => 'Admin Brawchandise',
            'email' => 'admin@brawchandise.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Akun contoh untuk menguji login pembeli (hapus sebelum dipakai sungguhan)
        User::create([
            'name' => 'Pembeli Contoh',
            'email' => 'pembeli@brawchandise.test',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '081234567890',
        ]);

        $this->call(ShippingRateSeeder::class);

        $categories = collect([
            'Kaos & Kemeja', 'Jaket & Hoodie', 'Topi', 'Tote & Tas', 'Mug & Tumbler',
        ])->mapWithKeys(function ($name, $i) {
            $cat = Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'sort_order' => $i + 1,
            ]);

            return [$name => $cat->id];
        });

        $sizes = ['S', 'M', 'L', 'XL'];

        // Urutan = urutan di desain katalog (paling atas = paling baru)
        // [nama, kategori, harga, stok, ukuran, terlaris, deskripsi]
        $products = [
            ['Kaos Heritage UB', 'Kaos & Kemeja', 120000, 50, $sizes, false,
                "Kaos katun combed 30s yang adem dan nyaman dipakai seharian, dengan sablon logo Universitas Brawijaya.\n\nUkuran: S, M, L, XL (regular fit). Lihat panduan ukuran sebelum memesan.\nPerawatan: cuci dengan air dingin, balik sisi kaos, jangan diperas dan jangan pakai pemutih."],
            ['Hoodie Kampus Oversize', 'Jaket & Hoodie', 285000, 25, $sizes, true,
                "Hoodie oversize berbahan fleece tebal yang hangat, bordir UB di bagian dada dan kantong kanguru yang luas.\n\nUkuran: S, M, L, XL (potongan longgar, pilih satu ukuran lebih kecil jika ingin pas badan).\nPerawatan: cuci terpisah dengan air dingin, jemur di tempat teduh."],
            ['Totebag Kanvas', 'Tote & Tas', 65000, 80, null, false,
                "Totebag kanvas tebal dengan tali panjang, muat laptop 14 inci dan buku kuliah. Sablon tahan cuci.\n\nUkuran: 38 x 40 cm.\nPerawatan: cuci tangan, jangan disikat keras pada bagian sablon."],
            ['Tumbler Steel 500 ml', 'Mug & Tumbler', 110000, 40, null, true,
                "Tumbler stainless steel 500 ml berinsulasi ganda, menjaga minuman tetap dingin 12 jam atau panas 6 jam. Tutup anti tumpah.\n\nPerawatan: cuci tangan, jangan dimasukkan ke microwave atau mesin pencuci piring."],
            ['Topi Baseball UB', 'Topi', 75000, 60, null, true,
                "Topi baseball dengan bordir logo UB, bahan twill yang kuat dan tali belakang yang bisa disesuaikan (all size).\n\nPerawatan: cuci tangan dengan lembut, keringkan di tempat teduh."],
            ['Kemeja Kampus', 'Kaos & Kemeja', 185000, 30, $sizes, false,
                "Kemeja lengan panjang berbahan katun oxford yang rapi untuk kuliah, presentasi, dan acara alumni. Bordir kecil UB di dada.\n\nUkuran: S, M, L, XL (regular fit).\nPerawatan: cuci mesin air dingin, setrika suhu sedang."],
            ['Hoodie Zip Basic', 'Jaket & Hoodie', 265000, 0, $sizes, false,
                "Hoodie ritsleting polos berbahan fleece lembut, cocok dipakai sebagai jaket sehari-hari. Bordir UB kecil di lengan.\n\nUkuran: S, M, L, XL.\nPerawatan: cuci terpisah dengan air dingin."],
            ['Mug Enamel UB', 'Mug & Tumbler', 55000, 45, null, false,
                "Mug enamel klasik yang ringan dan tahan benturan, dengan logo UB dan bibir mug berwarna biru navy. Kapasitas 350 ml.\n\nPerawatan: aman dicuci, hindari benturan keras pada bagian pinggir."],
        ];

        foreach ($products as $i => [$name, $category, $price, $stock, $productSizes, $bestseller, $description]) {
            $slug = Str::slug($name);

            $product = new Product([
                'category_id' => $categories[$category],
                'name' => $name,
                'slug' => $slug,
                'description' => $description,
                'price' => $price,
                'stock' => $stock,
                'sizes' => $productSizes,
                'image' => $this->placeholderImage($slug, $name, $category),
                'is_active' => true,
                'is_bestseller' => $bestseller,
            ]);

            // Selisih satu menit supaya urutan "terbaru" sesuai desain
            $product->created_at = now()->subMinutes($i);
            $product->updated_at = now()->subMinutes($i);
            $product->save();
        }
    }

    /** Foto contoh berbentuk SVG, disimpan di storage/app/public/products */
    private function placeholderImage(string $slug, string $name, string $category): string
    {
        $lines = explode("\n", wordwrap($name, 14, "\n", true));
        $startY = 410 - (count($lines) - 1) * 34;

        $text = '';
        foreach ($lines as $i => $line) {
            $y = $startY + $i * 68;
            $text .= '<text x="400" y="'.$y.'" text-anchor="middle" font-size="56" font-weight="800" fill="#ffffff">'.e($line).'</text>';
        }

        $label = e(strtoupper($category));

        $svg = <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" width="800" height="800" viewBox="0 0 800 800" font-family="Arial, Helvetica, sans-serif">
            <defs>
                <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#0F2573"/>
                    <stop offset="1" stop-color="#6C92F0"/>
                </linearGradient>
            </defs>
            <rect width="800" height="800" fill="url(#g)"/>
            <circle cx="680" cy="120" r="180" fill="#ffffff" fill-opacity="0.12"/>
            <text x="400" y="150" text-anchor="middle" font-size="26" letter-spacing="4" fill="#ffffff" fill-opacity="0.8">{$label}</text>
            {$text}
            <text x="400" y="720" text-anchor="middle" font-size="24" letter-spacing="3" fill="#ffffff" fill-opacity="0.7">#KitaSatuBrawijaya</text>
        </svg>
        SVG;

        $path = "products/{$slug}.svg";
        Storage::disk('public')->put($path, $svg);

        return $path;
    }
}