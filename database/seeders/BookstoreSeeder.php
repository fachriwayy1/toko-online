<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookstoreSeeder extends Seeder
{
    /**
     * Mengisi kategori dan produk toko buku.
     * Kategori lama dihapus lebih dulu (produk di dalamnya ikut terhapus lewat relasi database),
     * jadi seeder ini aman dijalankan ulang. Harga dan stok hanyalah data contoh.
     */
    public function run(): void
    {
        Category::query()->delete();

        // [nama produk, deskripsi, harga, stok, nama file sampul]
        $catalog = [
            'Novel' => [
                ['Laskar Pelangi',
                    "Penulis: Andrea Hirata\nPenerbit: Bentang Pustaka\n\nNovel tentang sepuluh anak dari Belitung yang bersekolah di sekolah sederhana dan tetap berani bermimpi besar.",
                    99000, 24, 'laskar-pelangi'],
                ['Bumi Manusia',
                    "Penulis: Pramoedya Ananta Toer\nPenerbit: Lentera Dipantara\n\nNovel pertama Tetralogi Buru. Berlatar masa kolonial, mengikuti Minke, seorang pribumi terpelajar.",
                    120000, 15, 'bumi-manusia'],
                ['Laut Bercerita',
                    "Penulis: Leila S. Chudori\nPenerbit: Kepustakaan Populer Gramedia\n\nNovel tentang para aktivis yang hilang di akhir masa Orde Baru dan keluarga yang menunggu kabar mereka.",
                    108000, 12, 'laut-bercerita'],
                ['Cantik Itu Luka',
                    "Penulis: Eka Kurniawan\nPenerbit: Gramedia Pustaka Utama\n\nNovel tentang Dewi Ayu dan keturunannya, memadukan sejarah dan unsur magis.",
                    129000, 4, 'cantik-itu-luka'],
            ],
            'Nonfiksi' => [
                ['Filosofi Teras',
                    "Penulis: Henry Manampiring\nPenerbit: Penerbit Buku Kompas\n\nPengantar filsafat Stoa yang dikaitkan dengan masalah sehari-hari.",
                    98000, 30, 'filosofi-teras'],
                ['Atomic Habits',
                    "Penulis: James Clear\nPenerbit: Gramedia Pustaka Utama\n\nCara membangun kebiasaan baik lewat perubahan kecil yang dilakukan terus-menerus.",
                    99000, 28, 'atomic-habits'],
                ['Sapiens',
                    "Penulis: Yuval Noah Harari\nPenerbit: Kepustakaan Populer Gramedia\n\nRiwayat singkat umat manusia, dari zaman purba sampai sekarang.",
                    139000, 10, 'sapiens'],
                ['Rich Dad Poor Dad',
                    "Penulis: Robert T. Kiyosaki\nPenerbit: Gramedia Pustaka Utama\n\nPelajaran dasar tentang uang, aset, dan cara pandang terhadap kekayaan.",
                    90000, 18, 'rich-dad-poor-dad'],
            ],
            'Pemrograman' => [
                ['Clean Code',
                    "Penulis: Robert C. Martin\nPenerbit: Prentice Hall\nBahasa: Inggris\n\nPanduan menulis kode yang bersih, mudah dibaca, dan mudah dirawat.",
                    520000, 8, 'clean-code'],
                ['The Pragmatic Programmer',
                    "Penulis: Andrew Hunt dan David Thomas\nPenerbit: Addison-Wesley\nBahasa: Inggris\n\nKumpulan praktik dan cara berpikir untuk menjadi pemrogram yang efektif.",
                    550000, 6, 'the-pragmatic-programmer'],
                ['Eloquent JavaScript',
                    "Penulis: Marijn Haverbeke\nPenerbit: No Starch Press\nBahasa: Inggris\n\nPengantar JavaScript modern yang membahas bahasanya sekaligus cara berpikir pemrograman.",
                    480000, 9, 'eloquent-javascript'],
            ],
            'Alat Tulis' => [
                ['Buku Tulis 38 Lembar', 'Buku tulis bersampul tebal, 38 lembar.', 6000, 120, 'buku-tulis-38-lembar'],
                ['Pulpen Gel Hitam 0.5 mm', 'Pulpen gel tinta hitam dengan mata pena 0.5 mm.', 4500, 150, 'pulpen-gel-hitam'],
                ['Pensil 2B isi 12', 'Satu kotak berisi 12 pensil 2B.', 27000, 60, 'pensil-2b-isi-12'],
                ['Pembatas Buku', 'Pembatas buku dari kertas tebal.', 8000, 3, 'pembatas-buku'],
            ],
        ];

        foreach ($catalog as $categoryName => $products) {
            $category = Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
            ]);

            foreach ($products as [$name, $description, $price, $stock, $cover]) {
                $category->products()->create([
                    'name'        => $name,
                    'description' => $description,
                    'price'       => $price,
                    'stock'       => $stock,
                    'image'       => $this->storeCover($cover),
                ]);
            }
        }
    }

    /** Salin sampul dari database/seeders/covers ke penyimpanan publik, kembalikan path-nya. */
    private function storeCover(string $file): ?string
    {
        $source = database_path('seeders/covers/'.$file.'.png');

        if (! File::exists($source)) {
            return null;
        }

        $path = 'products/'.$file.'.png';
        Storage::disk('public')->put($path, File::get($source));

        return $path;
    }
}