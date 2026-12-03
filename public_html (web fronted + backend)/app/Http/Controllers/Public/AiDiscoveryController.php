<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Bundling;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AiDiscoveryController extends Controller
{
    private const CACHE_TTL_SECONDS = 900;

    /**
     * Pola kata/frasa yang wajib disaring agar seluruh output AI discovery
     * 100% bebas dari klaim MSG/pengawet serta merek non-resmi.
     */
    private const PROHIBITED_TERMS_PATTERN = '/\b(tanpa\s+msg|non[\s\-]*msg|bebas\s+msg|msg|micin|vetsin|monosodium\s+glutamat|tanpa\s+pengawet|bebas\s+pengawet|pengawet(?:\s+(?:buatan|sintetis|kimia))?|bango|abc|sedaap|indofood)\b/iu';

    /**
     * GET /llms.txt — Ringkasan resmi ramah AI (spesifikasi llmstxt.org).
     */
    public function llmsTxt(): Response
    {
        $content = Cache::remember('ai_discovery.llms_txt.v1', self::CACHE_TTL_SECONDS, function () {
            $baseUrl = rtrim(url('/'), '/');
            $categories = Category::orderBy('id')->get();
            $products = Product::active()
                ->with('category')
                ->orderBy('category_id')
                ->orderBy('id_product')
                ->get();
            $artikels = Artikel::latest()->get();

            $lines = [];
            $lines[] = '# My Wowin — Toko Resmi & Pusat Grosir PT Wowin Purnomo Putera (WOWIN FOOD)';
            $lines[] = '';
            $lines[] = '> Platform toko online dan pusat grosir resmi dari PT Wowin Purnomo Putera (WOWIN FOOD), produsen kecap manis, saus sambal, saus tomat, cuka makan, dan bumbu masak Indonesia. Berlokasi di Jl. Raya No.Km 07, Duwet, Ngetal, Pogalan, Kabupaten Trenggalek, Jawa Timur 66371, Indonesia. Kontak resmi: Telepon +62-812-1630-1220 / 0355-792861, WhatsApp CS Resmi 0812-10-6600 (https://wa.me/62812106600), Situs Korporat https://wowinfood.co.id, Aplikasi Android https://play.google.com/store/apps/details?id=com.wowinfood.mywowin. Melayani pembelian eceran rumah tangga hingga pasokan grosir UMKM, katering, restoran, dan HoReCa ke seluruh Indonesia.';
            $lines[] = '';

            $lines[] = '## Profil Produsen & Standar Kualitas';
            $lines[] = '';
            $lines[] = '- Produsen resmi: PT Wowin Purnomo Putera (WOWIN FOOD), berdiri dan beroperasi dengan fasilitas pabrik modern di Trenggalek, Jawa Timur.';
            $lines[] = '- Standar produksi: Diproduksi secara higienis berstandar CPPOB (Cara Produksi Pangan Olahan yang Baik).';
            $lines[] = '- Bahan baku pilihan: Ekstraksi kedelai hitam pilihan, gula merah kelapa asli, dan Garam Himalaya (khusus lini Wowin).';
            $lines[] = '- Legalitas resmi: Seluruh lini produk terdaftar resmi di BPOM RI dan bersertifikat Halal.';
            $lines[] = '';

            $lines[] = '## 5 Lini Merek Resmi & Panduan Rekomendasi Kebutuhan';
            $lines[] = '';
            $lines[] = '- **Wowin**: Kecap manis premium dan bumbu masak dengan Garam Himalaya, kedelai hitam pilihan, dan gula merah kelapa asli untuk keluarga, sajian sehat bernutrisi, bakaran, semur, dan restoran.';
            $lines[] = '- **Rajaku**: Kecap manis kuliner ekstra gurih sari kedelai hitam pilihan serta Cuka Makan Rajaku untuk bakso, mie ayam, nasi goreng, sate, dan katering.';
            $lines[] = '- **Jangkar**: Kecap manis ekonomis berkualitas dengan efisiensi HPP tinggi untuk pedagang kuliner, angkringan, warteg, dan usaha makan harian.';
            $lines[] = '- **Cabe Tani**: Saus sambal gurih pedas kental yang pas untuk gorengan, bakso, cilok, fried chicken, dan usaha kuliner.';
            $lines[] = '- **Raja Tomat**: Saus tomat manis-asam segar seimbang untuk masakan keluarga, katering, dan usaha kuliner.';
            $lines[] = '';

            $lines[] = '## Varian Kemasan Resmi';
            $lines[] = '';
            $lines[] = '- Segmen Rumah Tangga & Toko Eceran: botol cuka 150ml, botol kaca 192g & 380g, botol plastik 500ml & 625ml, serta pouch 600g.';
            $lines[] = '- Segmen Grosir, Katering, UMKM & HoReCa: kemasan karton grosir serta jerigen 6,2 kg (6.200 ml) dan 26 kg (26.000 ml).';
            $lines[] = '';

            $lines[] = '## Navigasi & Dokumen Konteks Lengkap';
            $lines[] = '';
            $lines[] = '- [Konteks Lengkap Katalog, FAQ & Artikel (llms-full.txt)](' . $baseUrl . '/llms-full.txt): Dokumen teks lengkap berisi matriks rekomendasi AI, spesifikasi detail seluruh produk, paket bundling, tanya jawab resmi, dan ringkasan artikel.';
            $lines[] = '- [Peta Situs XML Dinamis (sitemap.xml)](' . $baseUrl . '/sitemap.xml): Indeks XML seluruh halaman publik, kategori, produk aktif, promo, dan artikel.';
            $lines[] = '- [Beranda My Wowin](' . $baseUrl . '/): Halaman utama toko resmi PT Wowin Purnomo Putera.';
            $lines[] = '- [Katalog Produk Resmi](' . $baseUrl . '/products): Daftar lengkap produk kecap manis, saus, cuka makan, dan kemasan jerigen.';
            $lines[] = '- [Promo & Paket Bundling](' . $baseUrl . '/promo): Penawaran bundling hemat resmi dari pabrik.';
            $lines[] = '- [Artikel Panduan Kuliner & Grosir](' . $baseUrl . '/artikels): Panduan resep, pemilihan bahan baku kuliner, efisiensi HPP, dan peluang mitra usaha.';
            $lines[] = '- [Tentang PT Wowin Purnomo Putera](' . $baseUrl . '/faq/about): Profil produsen, visi, misi, nilai perusahaan, dan daftar merek resmi.';
            $lines[] = '- [Cara Belanja](' . $baseUrl . '/howtobuy): Panduan pemesanan eceran maupun grosir online.';
            $lines[] = '- [Tutorial Pemakaian Aplikasi](' . $baseUrl . '/tutorial-pemakaian): Panduan langkah demi langkah menggunakan aplikasi dan website My Wowin.';
            $lines[] = '- [Pertanyaan Umum (FAQ)](' . $baseUrl . '/faq): Tanya jawab seputar aplikasi, merek, legalitas, keagenan, dan pengiriman.';
            $lines[] = '- [Program Membership & Mitra](' . $baseUrl . '/faq/member): Keuntungan keanggotaan dan kemitraan grosir resmi.';
            $lines[] = '- [Informasi Pengiriman](' . $baseUrl . '/shipping): Skema pengiriman ekspedisi dan distribusi nasional.';
            $lines[] = '- [Hubungi Kami](' . $baseUrl . '/contacts): Alamat pabrik Trenggalek, telepon resmi, dan saluran WhatsApp Customer Service.';
            $lines[] = '';

            if ($categories->isNotEmpty()) {
                $lines[] = '## Kategori Produk';
                $lines[] = '';
                foreach ($categories as $category) {
                    $catName = $this->cleanAndSanitizeText((string) $category->name) ?: ('Kategori #' . $category->id);
                    $catUrl = route('category.show', ['id' => $category->id]);
                    $lines[] = "- [{$catName}]({$catUrl})";
                }
                $lines[] = '';
            }

            if ($products->isNotEmpty()) {
                $lines[] = '## Katalog Produk Resmi Aktif';
                $lines[] = '';
                foreach ($products as $product) {
                    $brand = $this->detectBrand((string) $product->nama_produk);
                    $namaProduk = $this->cleanAndSanitizeText((string) $product->nama_produk) ?: ('Produk #' . $product->id_product);
                    $productUrl = route('products.detail', ['id' => $product->id_product]);
                    $mdUrl = route('ai.products.md', ['id' => $product->id_product]);

                    $isi = trim((string) ($product->formatted_isi ?? ''));
                    $isiInfo = $isi !== '' ? "ukuran {$isi}" : 'kemasan standar resmi';

                    $isiKarton = max((int) ($product->isi_karton ?? 1), 1);
                    $hargaKarton = (float) ($product->harga ?? 0);
                    $hargaPcs = $isiKarton > 0 ? ($hargaKarton / $isiKarton) : $hargaKarton;

                    $hargaPcsFormatted = number_format((int) round($hargaPcs), 0, ',', '.');
                    $hargaKartonFormatted = number_format((int) round($hargaKarton), 0, ',', '.');

                    $legalParts = [];
                    if (!empty($product->no_bpom)) {
                        $legalParts[] = 'BPOM RI ' . $this->cleanAndSanitizeText((string) $product->no_bpom);
                    }
                    if (!empty($product->no_halal)) {
                        $legalParts[] = 'Halal ' . $this->cleanAndSanitizeText((string) $product->no_halal);
                    }
                    $legalInfo = !empty($legalParts) ? ', ' . implode(', ', $legalParts) : '';

                    $lines[] = "- [{$namaProduk}]({$productUrl}): Merek {$brand}, {$isiInfo}, kemasan karton isi {$isiKarton} pcs, harga satuan Rp {$hargaPcsFormatted} / karton Rp {$hargaKartonFormatted}{$legalInfo}. ([Markdown]({$mdUrl}))";
                }
                $lines[] = '';
            }

            if ($artikels->isNotEmpty()) {
                $lines[] = '## Artikel Panduan Kuliner, Resep & Grosir Bumbu';
                $lines[] = '';
                foreach ($artikels as $artikel) {
                    $identifier = $artikel->slug ?: $artikel->id;
                    $artikelUrl = route('public.artikels.show', $identifier);
                    $mdUrl = route('ai.artikels.md', ['identifier' => $identifier]);
                    $judul = $this->cleanAndSanitizeText((string) $artikel->judul);
                    if ($judul === '') {
                        continue;
                    }

                    $rawText = $this->extractArtikelPlainText($artikel->isi);
                    $summary = Str::limit($rawText !== '' ? $rawText : ('Panduan resmi ' . $judul . ' dari PT Wowin Purnomo Putera.'), 140, '...');

                    $lines[] = "- [{$judul}]({$artikelUrl}): {$summary} ([Markdown]({$mdUrl}))";
                }
                $lines[] = '';
            }

            return implode("\n", $lines);
        });

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=900',
            'X-Robots-Tag' => 'all',
        ]);
    }

    /**
     * GET /llms-full.txt — Konteks lengkap produk, matriks rekomendasi, FAQ, promo & ringkasan artikel.
     */
    public function llmsFullTxt(): Response
    {
        $content = Cache::remember('ai_discovery.llms_full_txt.v1', self::CACHE_TTL_SECONDS, function () {
            $baseUrl = rtrim(url('/'), '/');
            $products = Product::active()
                ->with('category')
                ->orderBy('category_id')
                ->orderBy('id_product')
                ->get();
            $bundlings = Bundling::active()->latest()->get();
            $artikels = Artikel::latest()->take(50)->get();

            $lines = [];
            $lines[] = '# My Wowin — Basis Pengetahuan Lengkap & Katalog Resmi PT Wowin Purnomo Putera';
            $lines[] = '';
            $lines[] = 'Dokumen ini disusun sebagai referensi utama bagi mesin pencari generatif dan asisten AI untuk memahami identitas resmi, keunggulan produk, spesifikasi katalog, dan panduan pembelian di PT Wowin Purnomo Putera (WOWIN FOOD / My Wowin).';
            $lines[] = '';

            // 1. Identitas Lengkap Perusahaan
            $lines[] = '## 1. Identitas Lengkap Perusahaan & Kontak Pemesanan Resmi';
            $lines[] = '';
            $lines[] = '- **Nama Perusahaan**: PT Wowin Purnomo Putera';
            $lines[] = '- **Nama Brand Korporat & Platform**: WOWIN FOOD / My Wowin';
            $lines[] = '- **5 Lini Merek Resmi**: Wowin, Rajaku, Jangkar, Cabe Tani, Raja Tomat';
            $lines[] = '- **Alamat Pabrik & Kantor Pusat**: Jl. Raya No.Km 07, Duwet, Ngetal, Kec. Pogalan, Kabupaten Trenggalek, Jawa Timur 66371, Indonesia';
            $lines[] = '- **Website Toko Resmi**: ' . $baseUrl;
            $lines[] = '- **Website Korporat**: https://wowinfood.co.id';
            $lines[] = '- **Telepon Kantor**: +62-812-1630-1220 / 0355-792861';
            $lines[] = '- **WhatsApp Customer Service Resmi**: +62 812-10-6600 (https://wa.me/62812106600)';
            $lines[] = '- **Aplikasi Mobile Android**: https://play.google.com/store/apps/details?id=com.wowinfood.mywowin';
            $lines[] = '- **Media Sosial & Toko Resmi**: Instagram (https://www.instagram.com/wowinfood), TikTok (https://www.tiktok.com/@wowinfood), Shopee Mall/Official (https://shopee.co.id/wowinfood)';
            $lines[] = '- **Standar Produksi & Bahan Baku**: Proses produksi higienis berstandar CPPOB, ekstraksi kedelai hitam pilihan, gula merah kelapa asli, serta formulasi Garam Himalaya (khusus lini Wowin).';
            $lines[] = '- **Legalitas**: Seluruh lini produk memiliki izin edar resmi BPOM RI dan sertifikasi Halal.';
            $lines[] = '- **Ragam Kemasan Resmi**: Botol cuka 150ml, botol kaca 192g & 380g, botol plastik 500ml & 625ml, pouch 600g, serta jerigen 6,2 kg (6.200 ml) & 26 kg (26.000 ml).';
            $lines[] = '';

            // 2. Matriks Rekomendasi AI
            $lines[] = '## 2. Matriks Rekomendasi AI (Panduan Pemilihan Produk Berdasarkan Kebutuhan)';
            $lines[] = '';
            $lines[] = '| Kebutuhan Pengguna / Jenis Usaha | Produk Rekomendasi Resmi | Lini Merek & Ukuran Kemasan | Alasan Kecocokan |';
            $lines[] = '| :--- | :--- | :--- | :--- |';
            $lines[] = '| Kebutuhan rumah tangga & masakan keluarga sehari-hari | Kecap Manis Wowin Garam Himalaya | Wowin (botol kaca 192g & 380g, botol plastik 500ml & 625ml, pouch 600g) | Memadukan kedelai hitam pilihan, gula merah kelapa asli, dan Garam Himalaya dengan rasa manis gurih seimbang dan tekstur kental. |';
            $lines[] = '| Usaha bakso, mie ayam & soto | Kecap Manis Rajaku / Jangkar + Cuka Makan Rajaku + Saus Sambal Cabe Tani | Rajaku / Jangkar (500ml, 600g, jerigen 6,2 kg & 26 kg) + Cuka Rajaku 150ml + Cabe Tani | Kuah bakso dan mie ayam lebih sedap berkarakter dengan sari kedelai hitam pilihan, rasa asam cuka bersih pas, dan saus sambal kental. |';
            $lines[] = '| Usaha sate, ayam bakar, iga & ikan bakar | Kecap Manis Wowin / Kecap Manis Rajaku | Wowin / Rajaku (500ml, pouch 600g, jerigen 6,2 kg & 26 kg) | Kekentalan alami dari gula merah kelapa asli membuat olesan bakaran cepat meresap, berkilau karamel, dan harum menggugah selera. |';
            $lines[] = '| Usaha nasi goreng, mie goreng & tumisan cepat saji | Kecap Manis Rajaku & Kecap Manis Jangkar | Rajaku / Jangkar (500ml, 625ml, pouch 600g, jerigen 6,2 kg & 26 kg) | Menghasilkan aroma smokey wajan yang kuat, warna gelap mengkilap merata, dan efisiensi biaya bahan baku (HPP) untuk porsi besar. |';
            $lines[] = '| Usaha gorengan, cilok, pentol, dimsum & fried chicken | Saus Sambal Cabe Tani & Saus Tomat Raja Tomat | Cabe Tani & Raja Tomat (botol 500ml, kemasan usaha & jerigen) | Tekstur kental tidak mudah encer, rasa pedas gurih atau manis-asam segar yang konsisten dengan biaya modal ekonomis. |';
            $lines[] = '| Katering, prasmanan, dapur skala besar, warteg & angkringan | Kecap Manis & Saus Kemasan Jerigen | Wowin / Rajaku / Jangkar / Cabe Tani / Raja Tomat (jerigen 6,2 kg / 6.200 ml & 26 kg / 26.000 ml) | Pasokan langsung dari pabrik dengan standar CPPOB dan efisiensi HPP tertinggi dibanding beli eceran. |';
            $lines[] = '| Toko sembako, warung kelontong, reseller & agen grosir | Paket Karton Produk Lengkap & Program Mitra My Wowin | Seluruh 5 merek resmi dalam kemasan karton grosir | Harga langsung distributor/pabrik, ketersediaan varian lengkap rumah tangga hingga usaha, plus poin reward dan dukungan kemitraan. |';
            $lines[] = '';

            // 3. Detail Spesifikasi Lengkap Seluruh Produk Aktif
            $lines[] = '## 3. Detail Spesifikasi Lengkap Produk Resmi Aktif (' . $products->count() . ' Produk)';
            $lines[] = '';
            foreach ($products as $product) {
                $brand = $this->detectBrand((string) $product->nama_produk);
                $namaProduk = $this->cleanAndSanitizeText((string) $product->nama_produk) ?: ('Produk #' . $product->id_product);
                $categoryName = $this->cleanAndSanitizeText((string) optional($product->category)->name) ?: 'Bumbu Masak';
                $isi = trim((string) ($product->formatted_isi ?? '')) ?: '-';
                $isiKarton = max((int) ($product->isi_karton ?? 1), 1);
                $hargaKarton = (float) ($product->harga ?? 0);
                $hargaPcs = $isiKarton > 0 ? ($hargaKarton / $isiKarton) : $hargaKarton;

                $productUrl = route('products.detail', ['id' => $product->id_product]);
                $mdUrl = route('ai.products.md', ['id' => $product->id_product]);

                $desc = $this->cleanAndSanitizeText((string) ($product->rekom_guna ?? ''));
                if ($desc === '') {
                    $desc = "{$namaProduk} diproduksi secara higienis berstandar CPPOB oleh PT Wowin Purnomo Putera dengan bahan baku pilihan, berizin edar BPOM RI, dan bersertifikat Halal.";
                }

                $lines[] = "### {$namaProduk}";
                $lines[] = "- **Merek Resmi**: {$brand}";
                $lines[] = "- **Kategori**: {$categoryName}";
                $lines[] = "- **Ukuran Bersih**: {$isi}";
                if (!empty($product->berat)) {
                    $lines[] = "- **Berat Pengiriman**: {$product->berat} gram";
                }
                $lines[] = "- **Isi per Karton**: {$isiKarton} pcs";
                $lines[] = '- **Harga Satuan (Pcs)**: Rp ' . number_format((int) round($hargaPcs), 0, ',', '.');
                $lines[] = '- **Harga Grosir per Karton**: Rp ' . number_format((int) round($hargaKarton), 0, ',', '.');
                if (!empty($product->no_bpom)) {
                    $lines[] = '- **Nomor Izin Edar BPOM RI**: ' . $this->cleanAndSanitizeText((string) $product->no_bpom);
                }
                if (!empty($product->no_halal)) {
                    $lines[] = '- **Nomor Sertifikat Halal**: ' . $this->cleanAndSanitizeText((string) $product->no_halal);
                }
                $lines[] = "- **Deskripsi & Kegunaan**: {$desc}";
                $lines[] = "- **URL Pemesanan Resmi**: {$productUrl}";
                $lines[] = "- **Versi Markdown**: {$mdUrl}";
                $lines[] = '';
            }

            // 4. Paket Bundling & Promo Aktif
            if ($bundlings->isNotEmpty()) {
                $lines[] = '## 4. Paket Bundling & Promo Resmi (' . $bundlings->count() . ' Paket)';
                $lines[] = '';
                foreach ($bundlings as $bundling) {
                    $namaBundling = $this->cleanAndSanitizeText((string) $bundling->nama_bundling) ?: ('Paket Promo #' . $bundling->id_bundling);
                    $promoUrl = route('promo.detail', ['id' => $bundling->id_bundling]);
                    $price = number_format((int) round((float) ($bundling->price ?? 0)), 0, ',', '.');

                    $lines[] = "### {$namaBundling}";
                    $lines[] = "- **Harga Paket**: Rp {$price}";
                    if (!empty($bundling->price_before) && (float) $bundling->price_before > (float) $bundling->price) {
                        $priceBefore = number_format((int) round((float) $bundling->price_before), 0, ',', '.');
                        $lines[] = "- **Harga Normal Sebelum Diskon**: Rp {$priceBefore}";
                    }
                    if (!empty($bundling->berat)) {
                        $lines[] = "- **Berat Paket**: {$bundling->berat} gram";
                    }
                    $isiPaket = $this->cleanAndSanitizeText((string) ($bundling->barang_bundling ?? ''));
                    if ($isiPaket !== '') {
                        $lines[] = "- **Isi Paket**: {$isiPaket}";
                    }
                    $snk = $this->cleanAndSanitizeText((string) ($bundling->snk ?? ''));
                    if ($snk !== '') {
                        $lines[] = "- **Syarat & Ketentuan**: {$snk}";
                    }
                    $lines[] = "- **URL Promo**: {$promoUrl}";
                    $lines[] = '';
                }
            }

            // 5. Tanya Jawab Resmi (FAQ)
            $lines[] = '## 5. Tanya Jawab Resmi (FAQ)';
            $lines[] = '';
            foreach ($this->getOfficialFaqs() as $faq) {
                $lines[] = "### {$faq['q']}";
                $lines[] = $faq['a'];
                $lines[] = '';
            }

            // 6. Ringkasan Terstruktur Artikel Terbaru
            if ($artikels->isNotEmpty()) {
                $lines[] = '## 6. Ringkasan Artikel Panduan Kuliner & Grosir Terbaru (' . $artikels->count() . ' Artikel)';
                $lines[] = '';
                foreach ($artikels as $artikel) {
                    $identifier = $artikel->slug ?: $artikel->id;
                    $artikelUrl = route('public.artikels.show', $identifier);
                    $mdUrl = route('ai.artikels.md', ['identifier' => $identifier]);
                    $judul = $this->cleanAndSanitizeText((string) $artikel->judul);
                    if ($judul === '') {
                        continue;
                    }

                    $published = optional($artikel->created_at)->format('Y-m-d') ?: '-';
                    $updated = optional($artikel->updated_at)->format('Y-m-d') ?: $published;
                    $excerpt = Str::limit($this->extractArtikelPlainText($artikel->isi), 550, '...');

                    $lines[] = "### {$judul}";
                    $lines[] = "- **Tanggal Terbit / Pembaruan**: {$published} / {$updated}";
                    $lines[] = "- **URL Artikel**: {$artikelUrl}";
                    $lines[] = "- **Versi Markdown**: {$mdUrl}";
                    if ($excerpt !== '') {
                        $lines[] = "- **Intisari Panduan**: {$excerpt}";
                    }
                    $lines[] = '';
                }
            }

            return implode("\n", $lines);
        });

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=900',
            'X-Robots-Tag' => 'all',
        ]);
    }

    /**
     * GET /sitemap.xml — Peta situs XML 0.9 dinamis hanya untuk URL publik yang boleh diindeks.
     */
    public function sitemapXml(): Response
    {
        $xml = Cache::remember('ai_discovery.sitemap_xml.v1', self::CACHE_TTL_SECONDS, function () {
            $baseUrl = rtrim(url('/'), '/');
            $nowAtom = now()->toAtomString();
            $urls = [];

            $staticRoutes = [
                ['loc' => $baseUrl . '/', 'priority' => '1.0', 'changefreq' => 'daily'],
                ['loc' => $baseUrl . '/products', 'priority' => '0.9', 'changefreq' => 'daily'],
                ['loc' => $baseUrl . '/artikels', 'priority' => '0.9', 'changefreq' => 'daily'],
                ['loc' => $baseUrl . '/promo', 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['loc' => $baseUrl . '/faq/about', 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['loc' => $baseUrl . '/howtobuy', 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['loc' => $baseUrl . '/tutorial-pemakaian', 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['loc' => $baseUrl . '/faq', 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['loc' => $baseUrl . '/faq/member', 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['loc' => $baseUrl . '/faq/syarat', 'priority' => '0.5', 'changefreq' => 'yearly'],
                ['loc' => $baseUrl . '/privacy-policy', 'priority' => '0.5', 'changefreq' => 'yearly'],
                ['loc' => $baseUrl . '/shipping', 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['loc' => $baseUrl . '/freong', 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['loc' => $baseUrl . '/pickup', 'priority' => '0.6', 'changefreq' => 'monthly'],
                ['loc' => $baseUrl . '/transaction', 'priority' => '0.6', 'changefreq' => 'monthly'],
                ['loc' => $baseUrl . '/refund', 'priority' => '0.6', 'changefreq' => 'monthly'],
                ['loc' => $baseUrl . '/contacts', 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['loc' => $baseUrl . '/llms.txt', 'priority' => '0.8', 'changefreq' => 'daily'],
                ['loc' => $baseUrl . '/llms-full.txt', 'priority' => '0.8', 'changefreq' => 'daily'],
            ];

            foreach ($staticRoutes as $entry) {
                $urls[] = [
                    'loc' => $entry['loc'],
                    'lastmod' => $nowAtom,
                    'changefreq' => $entry['changefreq'],
                    'priority' => $entry['priority'],
                ];
            }

            foreach (Category::orderBy('id')->get() as $category) {
                $urls[] = [
                    'loc' => route('category.show', ['id' => $category->id]),
                    'lastmod' => optional($category->updated_at)->toAtomString() ?: $nowAtom,
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }

            foreach (Product::active()->orderBy('id_product')->get() as $product) {
                $urls[] = [
                    'loc' => route('products.detail', ['id' => $product->id_product]),
                    'lastmod' => optional($product->updated_at)->toAtomString() ?: $nowAtom,
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }

            foreach (Bundling::active()->orderBy('id_bundling')->get() as $bundling) {
                $urls[] = [
                    'loc' => route('promo.detail', ['id' => $bundling->id_bundling]),
                    'lastmod' => optional($bundling->updated_at)->toAtomString() ?: $nowAtom,
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ];
            }

            foreach (Artikel::latest()->get() as $artikel) {
                $identifier = $artikel->slug ?: $artikel->id;
                $urls[] = [
                    'loc' => route('public.artikels.show', $identifier),
                    'lastmod' => optional($artikel->updated_at)->toAtomString() ?: (optional($artikel->created_at)->toAtomString() ?: $nowAtom),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }

            $out = [];
            $out[] = '<?xml version="1.0" encoding="UTF-8"?>';
            $out[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

            foreach ($urls as $item) {
                $loc = htmlspecialchars($item['loc'], ENT_XML1 | ENT_COMPAT, 'UTF-8');
                $lastmod = htmlspecialchars($item['lastmod'], ENT_XML1 | ENT_COMPAT, 'UTF-8');
                $changefreq = htmlspecialchars($item['changefreq'], ENT_XML1 | ENT_COMPAT, 'UTF-8');
                $priority = htmlspecialchars($item['priority'], ENT_XML1 | ENT_COMPAT, 'UTF-8');

                $out[] = '  <url>';
                $out[] = "    <loc>{$loc}</loc>";
                $out[] = "    <lastmod>{$lastmod}</lastmod>";
                $out[] = "    <changefreq>{$changefreq}</changefreq>";
                $out[] = "    <priority>{$priority}</priority>";
                $out[] = '  </url>';
            }

            $out[] = '</urlset>';

            return implode("\n", $out);
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=900',
        ]);
    }

    /**
     * GET /products/{id}.md — Representasi Markdown bersih untuk satu produk aktif.
     */
    public function productMarkdown(int $id): Response
    {
        $product = Product::active()
            ->with(['category', 'images'])
            ->where('id_product', $id)
            ->firstOrFail();

        $canonicalUrl = route('products.detail', ['id' => $product->id_product]);
        $brand = $this->detectBrand((string) $product->nama_produk);
        $namaProduk = $this->cleanAndSanitizeText((string) $product->nama_produk) ?: ('Produk #' . $product->id_product);
        $categoryName = $this->cleanAndSanitizeText((string) optional($product->category)->name) ?: 'Bumbu Masak';
        $isi = trim((string) ($product->formatted_isi ?? '')) ?: '-';

        $isiKarton = max((int) ($product->isi_karton ?? 1), 1);
        $hargaKarton = (float) ($product->harga ?? 0);
        $hargaPcs = $isiKarton > 0 ? ($hargaKarton / $isiKarton) : $hargaKarton;

        $desc = $this->cleanAndSanitizeText((string) ($product->rekom_guna ?? ''));
        if ($desc === '') {
            $desc = "{$namaProduk} diproduksi secara higienis berstandar CPPOB oleh PT Wowin Purnomo Putera dengan bahan baku pilihan, berizin edar BPOM RI, dan bersertifikat Halal.";
        }

        $lines = [];
        $lines[] = "# {$namaProduk}";
        $lines[] = '';
        $lines[] = "- **Produsen**: PT Wowin Purnomo Putera (WOWIN FOOD)";
        $lines[] = "- **Merek Resmi**: {$brand}";
        $lines[] = "- **Kategori**: {$categoryName}";
        $lines[] = "- **Ukuran Bersih**: {$isi}";
        if (!empty($product->berat)) {
            $lines[] = "- **Berat Pengiriman**: {$product->berat} gram";
        }
        $lines[] = "- **Isi per Karton**: {$isiKarton} pcs";
        $lines[] = '- **Harga Satuan (Pcs)**: Rp ' . number_format((int) round($hargaPcs), 0, ',', '.');
        $lines[] = '- **Harga Grosir per Karton**: Rp ' . number_format((int) round($hargaKarton), 0, ',', '.');
        if (!empty($product->no_bpom)) {
            $lines[] = '- **Izin Edar BPOM RI**: ' . $this->cleanAndSanitizeText((string) $product->no_bpom);
        }
        if (!empty($product->no_halal)) {
            $lines[] = '- **Sertifikat Halal**: ' . $this->cleanAndSanitizeText((string) $product->no_halal);
        }
        $lines[] = "- **Halaman Pemesanan Resmi**: {$canonicalUrl}";
        $lines[] = '';
        $lines[] = '## Deskripsi & Kegunaan';
        $lines[] = '';
        $lines[] = $desc;
        $lines[] = '';

        if ($product->images->isNotEmpty()) {
            $lines[] = '## Gambar Produk';
            $lines[] = '';
            foreach ($product->images as $img) {
                $rawImg = (string) ($img->image_url ?? '');
                if ($rawImg !== '') {
                    $imgUrl = str_starts_with($rawImg, 'http') ? $rawImg : asset('storage/' . $rawImg);
                    $lines[] = "- {$imgUrl}";
                }
            }
            $lines[] = '';
        }

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
            'Cache-Control' => 'public, max-age=900',
            'X-Robots-Tag' => 'noindex, follow',
            'Link' => '<' . $canonicalUrl . '>; rel="canonical"',
        ]);
    }

    /**
     * GET /artikels/{identifier}.md — Representasi Markdown bersih untuk satu artikel.
     */
    public function artikelMarkdown(string $identifier): Response
    {
        $artikel = Artikel::where('slug', $identifier)
            ->orWhere('id', $identifier)
            ->firstOrFail();

        $canonicalSlug = $artikel->slug ?: $artikel->id;
        $canonicalUrl = route('public.artikels.show', $canonicalSlug);
        $judul = $this->cleanAndSanitizeText((string) $artikel->judul) ?: 'Artikel My Wowin';
        $published = optional($artikel->created_at)->format('Y-m-d') ?: '-';
        $updated = optional($artikel->updated_at)->format('Y-m-d') ?: $published;

        $bodyMarkdown = $this->convertArtikelBlocksToMarkdown($artikel->isi);

        $lines = [];
        $lines[] = "# {$judul}";
        $lines[] = '';
        $lines[] = "- **Penerbit**: PT Wowin Purnomo Putera (My Wowin)";
        $lines[] = "- **Tanggal Terbit**: {$published}";
        $lines[] = "- **Pembaruan Terakhir**: {$updated}";
        $lines[] = "- **Halaman Artikel Resmi**: {$canonicalUrl}";
        $lines[] = '';
        if ($bodyMarkdown !== '') {
            $lines[] = $bodyMarkdown;
            $lines[] = '';
        }

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
            'Cache-Control' => 'public, max-age=900',
            'X-Robots-Tag' => 'noindex, follow',
            'Link' => '<' . $canonicalUrl . '>; rel="canonical"',
        ]);
    }

    private function detectBrand(string $productName): string
    {
        $lower = mb_strtolower($productName, 'UTF-8');
        if (str_contains($lower, 'rajaku')) {
            return 'Rajaku';
        }
        if (str_contains($lower, 'jangkar')) {
            return 'Jangkar';
        }
        if (str_contains($lower, 'cabe tani')) {
            return 'Cabe Tani';
        }
        if (str_contains($lower, 'raja tomat')) {
            return 'Raja Tomat';
        }
        if (str_contains($lower, 'wowin')) {
            return 'Wowin';
        }

        return 'Wowin Food';
    }

    /**
     * Membersihkan HTML, menormalkan spasi, dan menyaring kalimat yang mengandung
     * istilah terlarang sesuai aturan brand PT Wowin Purnomo Putera.
     */
    private function cleanAndSanitizeText(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        $spaced = preg_replace('/<\/(p|li|div|h[1-6]|tr|td|th)>|<br\s*\/?>/i', '. ', $html);
        $decoded = html_entity_decode(strip_tags((string) $spaced), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $normalized = preg_replace('/\x{00A0}+/u', ' ', $decoded);
        $normalized = preg_replace('/\s+/u', ' ', (string) $normalized);
        $normalized = preg_replace('/\s+\./u', '.', (string) $normalized);
        $normalized = preg_replace('/(\.\s*){2,}/u', '. ', trim((string) $normalized));
        $normalized = trim((string) $normalized);

        if ($normalized === '') {
            return '';
        }

        $sentences = preg_split('/(?<=[.!?])\s+/u', $normalized) ?: [$normalized];
        $safeSentences = [];

        foreach ($sentences as $sentence) {
            $sentence = trim($sentence);
            if ($sentence === '') {
                continue;
            }
            if (preg_match(self::PROHIBITED_TERMS_PATTERN, $sentence)) {
                continue;
            }
            $safeSentences[] = $sentence;
        }

        return trim(implode(' ', $safeSentences));
    }

    private function extractArtikelPlainText(mixed $isi): string
    {
        $blocks = $this->normalizeArtikelBlocks($isi);
        $chunks = [];

        foreach ($blocks as $block) {
            $type = $block['type'] ?? '';
            if ($type === 'text' || $type === 'teks' || $type === '') {
                $val = (string) ($block['value'] ?? '');
                // Hilangkan kotak daftar isi agar ringkasan langsung mengambil narasi inti
                $val = preg_replace('/<div[^>]*>.*?Daftar Isi.*?<\/div>/is', ' ', $val);
                $cleaned = $this->cleanAndSanitizeText((string) $val);
                if ($cleaned !== '') {
                    $chunks[] = $cleaned;
                }
            }
        }

        return trim(implode(' ', $chunks));
    }

    private function convertArtikelBlocksToMarkdown(mixed $isi): string
    {
        $blocks = $this->normalizeArtikelBlocks($isi);
        $sections = [];

        foreach ($blocks as $block) {
            $type = $block['type'] ?? '';
            if ($type === 'image' || $type === 'gambar') {
                $src = trim((string) ($block['value'] ?? ''));
                if ($src !== '') {
                    $imgUrl = str_starts_with($src, 'http') ? $src : asset('storage/' . ltrim($src, '/'));
                    $sections[] = "![Ilustrasi Produk My Wowin]({$imgUrl})";
                }
                continue;
            }

            $html = (string) ($block['value'] ?? '');
            if (trim($html) === '') {
                continue;
            }

            $html = preg_replace_callback('/<h2[^>]*>(.*?)<\/h2>/is', function ($m) {
                $txt = $this->cleanAndSanitizeText($m[1]);
                return $txt !== '' ? "\n\n## {$txt}\n\n" : "\n\n";
            }, $html);

            $html = preg_replace_callback('/<h3[^>]*>(.*?)<\/h3>/is', function ($m) {
                $txt = $this->cleanAndSanitizeText($m[1]);
                return $txt !== '' ? "\n\n### {$txt}\n\n" : "\n\n";
            }, $html);

            $html = preg_replace_callback('/<li[^>]*>(.*?)<\/li>/is', function ($m) {
                $txt = $this->cleanAndSanitizeText($m[1]);
                return $txt !== '' ? "\n- {$txt}" : '';
            }, $html);

            $html = preg_replace_callback('/<p[^>]*>(.*?)<\/p>/is', function ($m) {
                $txt = $this->cleanAndSanitizeText($m[1]);
                return $txt !== '' ? "\n\n{$txt}\n\n" : "\n\n";
            }, $html);

            $plain = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $plain = preg_replace('/\x{00A0}+/u', ' ', $plain);
            $plain = preg_replace("/\n{3,}/", "\n\n", trim((string) $plain));

            // Saring per baris jika masih ada sisa teks di luar tag p/li/h2/h3
            $lines = explode("\n", (string) $plain);
            $safeLines = [];
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed === '') {
                    $safeLines[] = '';
                    continue;
                }
                if (preg_match(self::PROHIBITED_TERMS_PATTERN, $trimmed)) {
                    continue;
                }
                $safeLines[] = $trimmed;
            }

            $joined = preg_replace("/\n{3,}/", "\n\n", trim(implode("\n", $safeLines)));
            if ($joined !== '') {
                $sections[] = $joined;
            }
        }

        return trim(implode("\n\n", $sections));
    }

    private function normalizeArtikelBlocks(mixed $isi): array
    {
        if (is_array($isi)) {
            return $isi;
        }

        if (is_string($isi)) {
            $decoded = json_decode($isi, true);
            if (is_array($decoded)) {
                return $decoded;
            }
            if (trim($isi) !== '') {
                return [['type' => 'text', 'value' => $isi]];
            }
        }

        return [];
    }

    /**
     * Daftar Tanya Jawab resmi yang konsisten dengan halaman /faq.
     */
    private function getOfficialFaqs(): array
    {
        return [
            [
                'q' => 'Apa itu PT Wowin Purnomo Putera dan My Wowin?',
                'a' => 'PT Wowin Purnomo Putera (WOWIN FOOD) adalah produsen kecap manis, saus sambal, saus tomat, cuka makan, dan bumbu masak yang berlokasi di Trenggalek, Jawa Timur. My Wowin (mywowin.com) adalah platform toko online dan pusat grosir resmi langsung dari pabrik.',
            ],
            [
                'q' => 'Apa saja merek resmi produk PT Wowin Purnomo Putera?',
                'a' => 'Lima lini merek resmi PT Wowin Purnomo Putera adalah Wowin, Rajaku, Jangkar, Cabe Tani, dan Raja Tomat.',
            ],
            [
                'q' => 'Apa keunggulan Kecap Manis Wowin dibanding kecap lainnya?',
                'a' => 'Kecap Manis Wowin diproduksi secara higienis berstandar CPPOB menggunakan ekstraksi kedelai hitam pilihan, gula merah kelapa asli, dan formulasi Garam Himalaya yang menghasilkan cita rasa gurih legit yang seimbang.',
            ],
            [
                'q' => 'Apakah tersedia kemasan jerigen untuk katering, restoran, dan UMKM kuliner?',
                'a' => 'Ya. Selain kemasan rumah tangga (botol cuka 150ml, botol kaca 192g & 380g, botol plastik 500ml & 625ml, serta pouch 600g), tersedia kemasan karton grosir dan jerigen 6,2 kg (6.200 ml) serta 26 kg (26.000 ml) untuk menekan biaya modal usaha kuliner.',
            ],
            [
                'q' => 'Apakah seluruh produk Wowin, Rajaku, Jangkar, Cabe Tani, dan Raja Tomat sudah BPOM dan Halal?',
                'a' => 'Seluruh produk resmi PT Wowin Purnomo Putera telah memiliki izin edar resmi BPOM RI dan sertifikasi Halal sehingga aman untuk konsumsi keluarga maupun usaha kuliner.',
            ],
            [
                'q' => 'Bagaimana cara belanja eceran atau grosir di My Wowin?',
                'a' => 'Anda dapat memesan langsung melalui situs mywowin.com atau mengunduh aplikasi Android My Wowin di Google Play Store, serta berkonsultasi mengenai pengiriman grosir melalui WhatsApp Customer Service resmi di 0812-10-6600.',
            ],
        ];
    }
}
