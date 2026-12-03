<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelKecapKedelaiHitamAlamiTanpaPemanisBuatanGrosirSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Kecap Kedelai Hitam Alami Tanpa Pemanis Buatan Grosir';
        $slug = 'kecap-kedelai-hitam-alami-tanpa-pemanis-buatan-grosir';

        $coverPath = 'foto_artikel/cover-kecap-kedelai-hitam-alami-tanpa-pemanis-buatan-grosir.jpg';
        $bodyImage1 = 'foto_artikel/fermentasi-kecap-kedelai-hitam-alami-gula-kelapa-wowin.jpg';
        $bodyImage2 = 'foto_artikel/aplikasi-kuliner-grosir-kecap-kedelai-hitam-alami-wowin.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Memilih pasokan kecap kedelai hitam alami tanpa pemanis buatan grosir langsung dari pabrik produsen merupakan langkah strategis bagi agen sembako, distributor bahan pangan, hingga pelaku usaha kuliner yang mengutamakan kemurnian cita rasa dan efisiensi modal. Tren konsumen Indonesia saat ini menunjukkan pergeseran nyata menuju produk bumbu dapur berbahan baku otentik, karena rasa legit yang berasal dari gula merah kelapa asli selalu menghadirkan keharuman karamel yang jauh lebih mendalam pada setiap masakan.</p>

<p>Sebaliknya, penggunaan bumbu masak berkualitas rendah yang mengandalkan zat pemanis sintetis seperti siklamat, sakarin, maupun sirup buatan kerap merusak karakter hidangan komersial. Selain menimbulkan rasa manis getir yang meninggalkan jejak pahit di pangkal tenggorokan, bumbu semacam itu mudah gosong saat menyentuh wajan panas maupun panggangan arang, sehingga menurunkan kepuasan pelanggan rumah makan dan memperlambat perputaran stok di toko kelontong Anda.</p>

<p>Berdiri kokoh sejak tahun 1997 di Kabupaten Trenggalek, Jawa Timur, PT Wowin Purnomo Putera (Wowin Food) hadir sebagai mitra manufaktur tangan pertama untuk seluruh lini produk kecap bermutu tinggi berbasis ekstraksi kedelai hitam pilihan dan gula kelapa murni. Seluruh proses pengolahan menerapkan standar Cara Produksi Pangan Olahan yang Baik (CPPOB) serta telah terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a> dan mengantongi sertifikat dari <a href="https://bpjph.halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a>.</p>

<div style="background-color: #fdfaf6; border: 1px solid #e2d9c8; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #7c2d12; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Pasokan Grosir &amp; Mutu Bahan:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#mengapa-memilih-kemurnian-gula-kelapa" style="color: #b45309; text-decoration: none;">Mengapa Konsumen &amp; Pelaku Boga Beralih ke Bumbu Gula Kelapa Asli?</a></li>
        <li><a href="#keunggulan-kecap-kedelai-hitam-wowin" style="color: #b45309; text-decoration: none;">Keunggulan Lini Produk Berbasis Ekstrak Kedelai Hitam PT Wowin</a></li>
        <li><a href="#katalog-varian-grosir-pt-wowin" style="color: #b45309; text-decoration: none;">Pilihan Merek &amp; Kemasan Grosir untuk Agen, Toko, dan HoReCa</a></li>
        <li><a href="#tabel-perbandingan-gula-kelapa-vs-sintetis" style="color: #b45309; text-decoration: none;">Tabel Perbandingan: Formula Gula Kelapa Murni vs Pemanis Sintetis</a></li>
        <li><a href="#simulasi-margin-grosir-dan-hpp" style="color: #b45309; text-decoration: none;">Simulasi Margin Grosir Distributor &amp; Efisiensi HPP Dapur Kuliner</a></li>
        <li><a href="#panduan-kulakan-dan-mitra-vip" style="color: #b45309; text-decoration: none;">Alur Pemesanan Partai Karton/Jerigen &amp; Manfaat Mitra VIP</a></li>
        <li><a href="#faq-grosir-kecap-kedelai-hitam" style="color: #b45309; text-decoration: none;">Pertanyaan Umum (FAQ) Kemitraan Grosir &amp; Spesifikasi Produk</a></li>
    </ul>
</div>

<h2 id="mengapa-memilih-kemurnian-gula-kelapa">Mengapa Konsumen &amp; Pelaku Boga Beralih ke Bumbu Gula Kelapa Asli?</h2>

<p>Dalam dunia tata boga Nusantara, kelezatan semur daging, ayam bakar madu, sate maranggi, hingga nasi goreng spesial bergantung pada keselarasan antara gurih umami kedelai dan legitnya karamel gula merah. Gula merah kelapa asli menyimpan senyawa aromatik alami yang langsung menguarkan harum karamel menggugah selera begitu tersentuh suhu panas wajan.</p>

<p>Bagi pemilik toko grosir, agen pasar, maupun koki profesional, memasok kecap kedelai hitam alami merupakan investasi reputasi usaha jangka panjang. Pelanggan rumah tangga masa kini semakin cermat membaca daftar komposisi pada label kemasan, sehingga produk berbahan dasar kedelai pilihan dan gula kelapa murni jauh lebih mudah laris berulang (<em>repeat order</em>) dibandingkan barang murah berbahan pemanis buatan yang rasanya hambar.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="keunggulan-kecap-kedelai-hitam-wowin">Keunggulan Kecap Kedelai Hitam Alami Tanpa Pemanis Buatan Grosir Produksi Wowin</h2>

<p>Sebagai perusahaan manufaktur pangan berpengalaman lebih dari dua dekade, PT Wowin Purnomo Putera menjaga keaslian resep tradisional sambil memodernisasi fasilitas higienitas pabrik. Berikut adalah enam keunggulan kompetitif yang menjadikan produk kami primadona pasar grosir dan kulakan nasional:</p>

<ol>
    <li><strong>Ekstraksi Sari Kedelai Hitam Berkualitas Tinggi:</strong> Proses fermentasi biji kedelai hitam pilihan (hingga 22% sari kedelai pada lini Rajaku) menghasilkan warna hitam pekat berkilau dan aroma gurih umami yang kuat secara alami.</li>
    <li><strong>100% Gula Merah Kelapa Asli Pilihan Petani:</strong> Kemurnian rasa manis bersumber dari nira kelapa pilihan yang dimasak hingga mengental merata, memberikan daya rekat sempurna pada daging bakaran tanpa jejak rasa pahit maupun getir.</li>
    <li><strong>Inovasi Pelopor Garam Kristal Pink Himalaya:</strong> Khusus lini unggulan Wowin, racikan bumbu diperkaya kristal garam merah muda Himalaya yang mengandung mineral mikro seimbang, menciptakan sensasi gurih lembut di lidah.</li>
    <li><strong>Stabilitas Viskositas Tinggi di Suhu Wajan &amp; Bara Arang:</strong> Karena kekentalan terbentuk dari reduksi karamel gula kelapa murni, bumbu tidak mudah encer ketika ditumis maupun mudah hangus pahit saat dioleskan di atas panggangan sate.</li>
    <li><strong>Kualitas Seragam Berstandar CPPOB, BPOM RI, &amp; Halal:</strong> Pengolahan di jalur pipa <em>stainless steel food-grade</em> menjamin keamanan pangan, kebersihan tiap botol maupun jerigen, serta masa simpan yang andal di gudang distributor.</li>
    <li><strong>Harga Pabrik Tangan Pertama &amp; Poin Loyalitas Mitra VIP:</strong> Pembelian grosir kartonan dan jerigen langsung dari pabrik memangkas lapisan margin perantara sekaligus membuka akses pengumpulan poin hadiah melalui program Mitra VIP.</li>
</ol>

<h2 id="katalog-varian-grosir-pt-wowin">Pilihan Merek &amp; Kemasan Grosir untuk Agen, Toko, dan HoReCa</h2>

<p>PT Wowin Purnomo Putera mengelompokkan portofolio produk resmi ke dalam tiga merek unggulan agar mitra grosir dan pengelola dapur usaha dapat membidik setiap segmen daya beli konsumen secara presisi:</p>

<h3>1. Merek Wowin (Segmen Unggulan Garam Himalaya — Keluarga &amp; Resto Modern)</h3>
<p>Menghadirkan cita rasa kental premium dengan Garam Himalaya dan gula merah kelapa murni. Untuk pajangan etalase toko dan meja makan rumah makan, tersedia <a href="/products/16">Kecap Manis Wowin Botol Kaca 192g</a> dan <a href="/products/17">Kecap Manis Wowin Botol Kaca 380g</a>. Untuk kebutuhan isi ulang rumah tangga modern tersedia <a href="/products/23">Kecap Manis Wowin Pouch 600g</a> berfitur corong <em>AutoLock</em> dan <a href="/products/11">Botol Plastik 625ml</a>, sedangkan dapur usaha dapat memesan <a href="/products/26">Jerigen 6,2 Kg</a> serta <a href="/products/24">Jerigen 26 Kg</a>.</p>

<h3>2. Merek Rajaku (Segmen Ekstra Gurih 22% Sari Kedelai — Spesialis Bakar &amp; Tumis)</h3>
<p>Mengandalkan kekayaan 22% sari ekstrak kacang kedelai hitam yang meresap kuat hingga ke bagian dalam serat daging iga, ayam, maupun sate kambing. Mitra agen dapat menyetok kemasan ritel favorit <a href="/products/48">Kecap Manis Rajaku Botol 500ml</a> bersama kemasan dapur komersial <a href="/products/47">Kecap Manis Rajaku Jerigen 6,2 Kg</a>.</p>

<h3>3. Merek Jangkar (Segmen Volume Besar &amp; Kaki Lima — Juara Efisiensi HPP)</h3>
<p>Memberikan warna cokelat kehitaman yang mengkilap serta daya campur optimal untuk nasi goreng wajan tinggi, mie tek-tek, soto, dan katering prasmanan dengan biaya per porsi paling ekonomis. Tersedia dalam varian <a href="/products/45">Kecap Manis Jangkar Botol 500ml</a> dan <a href="/products/46">Kecap Manis Jangkar Jerigen 6,2 Kg</a>.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="tabel-perbandingan-gula-kelapa-vs-sintetis">Tabel Perbandingan: Formula Gula Kelapa Murni vs Pemanis Sintetis</h2>

<p>Para pedagang kuliner berpengalaman maupun pemilik toko bahan pokok perlu memahami perbedaan nyata saat menjual atau mengolah kecap kedelai hitam alami tanpa pemanis sintetis dibandingkan produk bermutu rendah berbahan zat manis buatan:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb; font-size: 0.95rem;">
        <thead>
            <tr style="background-color: #7c2d12; color: #ffffff; text-align: left;">
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Aspek Penilaian</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Lini Resmi PT Wowin (Kedelai Hitam &amp; Gula Kelapa)</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Bumbu Murahan dengan Pemanis Buatan</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Sumber Rasa Manis</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">100% gula merah kelapa murni yang dimasak karamel perlahan.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Menggunakan pemanis sintetis dosis tinggi dan sirup pati murah.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Profil Rasa Setelah Ditelan</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Legit bulat, gurih umami lembut, serta nyaman di tenggorokan.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Terasa manis tajam sesaat lalu meninggalkan rasa pahit/getir.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Ketahanan di Panggangan &amp; Wajan</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Membentuk lapisan karamel mengkilap dan aroma bakaran harum.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Cairan cepat menguap encer atau langsung berkerak pahit hitam.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Daya Tarik Repeat Order Toko</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Tinggi karena ibu rumah tangga dan juru masak puas pada hasil masakan.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Pembeli kerap enggan membeli kembali setelah mencicipi kualitasnya.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Legalitas &amp; Kepercayaan Audit</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Terdaftar lengkap BPOM RI MD &amp; Halal BPJPH di setiap label.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Sering tidak memiliki kejelasan komposisi maupun registrasi resmi.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-margin-grosir-dan-hpp">Simulasi Margin Grosir Distributor &amp; Efisiensi HPP Dapur Kuliner</h2>

<p>Mengambil stok kecap kedelai hitam alami dalam partai grosir langsung dari PT Wowin Purnomo Putera membuka keuntungan ganda bagi toko bahan kue/sembako maupun pengusaha katering:</p>

<div style="background-color: #fffbeb; border-left: 5px solid #d97706; padding: 20px 24px; border-radius: 8px; margin: 24px 0;">
    <p style="font-weight: 700; color: #92400e; margin-top: 0; margin-bottom: 10px;">Keuntungan Finansial Pembelian Partai Grosir Tangan Pertama:</p>
    <ul style="margin-bottom: 0; line-height: 1.8; color: #78350f;">
        <li><strong>Hemat Takaran Pemakaian hingga 20%:</strong> Berkat kepekatan karamel gula kelapa dan sari kedelai hitam murni, juru masak cukup menuangkan porsi bumbu lebih sedikit untuk mewarnai dan membumbui semur, mie ayam, maupun sate bakar secara merata.</li>
        <li><strong>Margin Keuntungan Sehat bagi Toko &amp; Agen:</strong> Struktur harga pabrik tanpa perantara memberi ruang margin ritel yang menarik ketika Anda memasarkan <a href="/products/23">Wowin Pouch 600g</a>, <a href="/products/48">Rajaku 500ml</a>, dan <a href="/products/45">Jangkar 500ml</a> kepada warung kelontong maupun konsumen akhir.</li>
        <li><strong>Efisiensi Biaya per Kilogram pada Kemasan Jerigen:</strong> Pengadaan <a href="/products/26">Jerigen 6,2 Kg</a> dan <a href="/products/24">Jerigen 26 Kg</a> memangkas biaya kemasan eceran secara drastis bagi pelanggan tetap katering maupun pedagang nasi goreng di wilayah Anda.</li>
        <li><strong>Bonus Akumulasi Poin Mitra VIP:</strong> Setiap transaksi pengadaan rutin bernilai poin loyalitas yang dapat dimonitor langsung secara transparan oleh pemilik usaha binaan.</li>
    </ul>
</div>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="panduan-kulakan-dan-mitra-vip">Alur Pemesanan Partai Karton/Jerigen &amp; Manfaat Mitra VIP</h2>

<p>PT Wowin Purnomo Putera menyediakan saluran pengadaan yang ringkas agar stok etalase toko grosir maupun gudang restoran Anda selalu terisi dengan produk batch produksi terbaru. Sebagai bahan referensi pengadaan lainnya, Anda dapat membaca panduan kami tentang <a href="/artikels/pabrik-produsen-kecap-kedelai-hitam-kualitas-terbaik">pabrik produsen kecap kedelai hitam kualitas terbaik</a> serta ulasan nutrisi keluarga dalam <a href="/artikels/kecap-rendah-natrium-untuk-pola-hidup-lebih-sehat">kecap rendah natrium untuk pola hidup lebih sehat</a>.</p>

<ol>
    <li><strong>Konsultasi Daftar Harga Grosir &amp; Campur Varian:</strong> Hubungi tim B2B PT Wowin Purnomo Putera melalui WhatsApp untuk memperoleh daftar harga kartonan terbaru, sekaligus menentukan kombinasi SKU (botol kaca meja, pouch 600g, botol 500ml, hingga jerigen 6,2 kg).</li>
    <li><strong>Pemilihan Skema Pengiriman Armada / Ekspedisi Kargo:</strong> Tim logistik kami membantu mencarikan rute pengantaran paling ekonomis menuju alamat toko, gudang distributor, maupun dapur sentral Anda.</li>
    <li><strong>Kelengkapan Faktur Resmi &amp; Salinan Dokumen Legalitas:</strong> Untuk kebutuhan toko ritel modern dan dapur katering berstandar <a href="/artikels/kecap-manis-bpom-dan-halal-resmi-untuk-standar-restoran">kecap manis BPOM dan Halal resmi untuk standar restoran</a>, kami siap melampirkan dokumen izin edar BPOM dan sertifikasi Halal.</li>
    <li><strong>Aktivasi Akun Mitra VIP &amp; Layanan Repeat Order Prioritas:</strong> Nikmati kemudahan pemesanan ulang berkala lengkap dengan perolehan poin loyalitas Mitra VIP di setiap faktur kulakan.</li>
</ol>

<h2 id="faq-grosir-kecap-kedelai-hitam">Pertanyaan Umum (FAQ) Kemitraan Grosir &amp; Spesifikasi Produk</h2>

<h3>1. Apakah seluruh merek PT Wowin menggunakan gula merah kelapa asli tanpa pemanis sintetis?</h3>
<p>Ya. Seluruh produk kecap kami diolah memadukan sari fermentasi kedelai hitam berkualitas dengan gula merah kelapa murni yang dimasak karamel perlahan sehingga menghasilkan manis legit alami tanpa rasa pahit di tenggorokan.</p>

<h3>2. Bisakah agen toko baru memesan campuran berbagai ukuran dalam satu faktur kulakan?</h3>
<p>Tentu saja. Anda dapat menggabungkan stok ritel seperti <a href="/products/17">Wowin 380g</a>, <a href="/products/23">Wowin Pouch 600g</a>, dan <a href="/products/48">Rajaku 500ml</a> bersama stok pedagang kuliner seperti <a href="/products/46">Jangkar Jerigen 6,2 Kg</a> atau <a href="/products/47">Rajaku Jerigen 6,2 Kg</a> dalam satu pengiriman terpadu.</p>

<h3>3. Berapa lama daya tahan simpan stok di gudang toko sembako atau restoran?</h3>
<p>Berkat pengolahan higienis berstandar CPPOB serta kemasan botol kaca, botol PET food-grade, pouch multi-layer AutoLock, dan jerigen HDPE bersegel rapat, seluruh produk memiliki masa simpan yang panjang dan stabil selama disimpan di tempat kering sejuk yang terhindar dari sinar matahari langsung.</p>

<h2>Kesimpulan: Kunci Keuntungan Bisnis Kuliner &amp; Grosir Bermutu Tinggi</h2>

<p>Kepuasan pelanggan rumah makan maupun pembeli di toko bahan pangan selalu bermula dari keaslian cita rasa bumbu yang Anda sediakan. Mengandalkan kecap kedelai hitam alami tanpa pemanis buatan grosir langsung dari pabrik PT Wowin Purnomo Putera memberi bisnis Anda jaminan kelezatan gula kelapa murni, ekstrak kedelai hitam pilihan, legalitas resmi BPOM RI serta Halal BPJPH, dan struktur harga pabrik tangan pertama yang paling menguntungkan.</p>

<div style="background: linear-gradient(135deg, #7c2d12 0%, #9a3412 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(124, 45, 18, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Dapatkan Harga Grosir Pabrik &amp; Daftar Jadi Mitra VIP Wowin Sekarang!</h3>
    <p style="color: #ffedd5; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Konsultasikan kebutuhan stok karton, pouch, botol, maupun jerigen komersial untuk toko grosir, agen sembako, dan dapur usaha kuliner Anda langsung dengan tim resmi PT Wowin Purnomo Putera.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20B2B%20Wowin%20Food%2C%20saya%20ingin%20tanya%20daftar%20harga%20grosir%20Kecap%20Kedelai%20Hitam%20Alami%20Tanpa%20Pemanis%20Buatan." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp Grosir: 0851-4770-4793</a>
        <a href="/products" style="background-color: #ffffff; color: #7c2d12; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Lihat Katalog Produk Lengkap</a>
    </div>
</div>
HTML;

        $kontenBlok = [
            [
                'type' => 'text',
                'value' => $blokText1,
            ],
            [
                'type' => 'image',
                'value' => $coverPath,
            ],
            [
                'type' => 'text',
                'value' => $blokText2,
            ],
            [
                'type' => 'image',
                'value' => $bodyImage1,
            ],
            [
                'type' => 'text',
                'value' => $blokText3,
            ],
            [
                'type' => 'image',
                'value' => $bodyImage2,
            ],
            [
                'type' => 'text',
                'value' => $blokText4,
            ],
        ];

        Artikel::updateOrCreate(
            ['slug' => $slug],
            [
                'user_id' => $userId,
                'judul' => $judul,
                'slug' => $slug,
                'isi' => $kontenBlok,
                'foto_artikel' => $fotoArtikel,
            ]
        );

        $this->command->info("Artikel '{$judul}' berhasil di-seed!");
    }
}
