<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelGrosirCukaMakan150mlAgenTokoKulinerSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Grosir Cuka Makan 150ml Murah untuk Agen Toko & Kuliner';
        $slug = 'grosir-cuka-makan-150ml-murah-untuk-agen-toko-kuliner';

        $coverPath = 'foto_artikel/cover-grosir-cuka-makan-150ml-murah-untuk-agen-toko-kuliner.jpg';
        $bodyImage1 = 'foto_artikel/paket-bumbu-meja-kuliner-cuka-makan-150ml-kecap-saos-wowin.jpg';
        $bodyImage2 = 'foto_artikel/aplikasi-kuliner-acar-bakso-grosir-cuka-makan-150ml-rajaku.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Menyediakan pasokan grosir cuka makan 150ml murah untuk agen toko &amp; kuliner langsung dari pabrik produsen resmi merupakan peluang usaha berputar cepat yang selalu dicari oleh pemilik warung sembako maupun pedagang makanan berkuah di seluruh Indonesia. Di sektor tata boga maupun dapur rumah tangga harian, cuka makan higienis berperan penting menyeimbangkan rasa gurih berlemak, menjaga kesegaran acar sayuran, serta melengkapi bumbu racikan meja makan.</p>

<p>Kemasan botol berukuran 150 ml berdiri sebagai format paling populer di pasaran karena ergonomis digenggam satu tangan, ringan ditata di rak toko kelontong, sekaligus sangat pas diletakkan berjajar bersama kecap manis dan saus sambal di atas meja pelanggan. Bagi pedagang bakso, mie ayam, soto daging, hingga pempek, botol tetes berkapasitas ringkas ini mencegah pemborosan akibat penuangan berlebih saat pengunjung meracik mangkuknya sendiri.</p>

<p>Sebagai perusahaan manufaktur bumbu pangan nasional yang berdiri sejak tahun 1997 di Kabupaten Trenggalek, Jawa Timur, PT Wowin Purnomo Putera (Wowin Food) memproduksi <a href="/products/35">Cuka Makan Rajaku 150 ml</a> dengan standar Cara Produksi Pangan Olahan yang Baik (CPPOB). Seluruh lini produk kami telah terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a> (MD 255713054284) serta mengantongi sertifikat dari <a href="https://halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a> guna memastikan mutu dan keamanan konsumsi jangka panjang.</p>

<div style="background-color: #fdfaf6; border: 1px solid #e2d9c8; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #7c2d12; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Stok &amp; Aplikasi Kuliner Cuka Makan:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#mengapa-memilih-cuka-bpom-ketimbang-curah" style="color: #b45309; text-decoration: none;">Mengapa Agen Toko &amp; Pedagang Kuliner Wajib Beralih dari Cuka Curah ke Produk BPOM?</a></li>
        <li><a href="#keunggulan-cuka-makan-rajaku-150ml" style="color: #b45309; text-decoration: none;">6 Keunggulan Cuka Makan Rajaku 150 ml Produksi PT Wowin Purnomo Putera</a></li>
        <li><a href="#lima-aplikasi-kuliner-cuka-makan" style="color: #b45309; text-decoration: none;">5 Sektor Kuliner &amp; Rumah Tangga dengan Permintaan Cuka Tertinggi</a></li>
        <li><a href="#tabel-komparasi-cuka-rajaku-vs-curah" style="color: #b45309; text-decoration: none;">Tabel Perbandingan Mutu: Cuka Makan Rajaku 150 ml vs Cuka Curah Tanpa Izin</a></li>
        <li><a href="#strategi-bundling-stok-agen-dan-efisiensi-hpp" style="color: #b45309; text-decoration: none;">Strategi Bundling Toko Agen &amp; Simulasi Efisiensi HPP Warung Kuliner</a></li>
        <li><a href="#langkah-order-karton-mix-dan-mitra-vip" style="color: #b45309; text-decoration: none;">Cara Order Grosir Kartonan Campur Varian &amp; Poin Mitra VIP</a></li>
        <li><a href="#faq-grosir-cuka-makan-150ml" style="color: #b45309; text-decoration: none;">Pertanyaan Umum (FAQ) Kemitraan Agen &amp; Penggunaan Kuliner</a></li>
    </ul>
</div>

<h2 id="mengapa-memilih-cuka-bpom-ketimbang-curah">Mengapa Agen Toko &amp; Pedagang Kuliner Wajib Beralih dari Cuka Curah ke Produk BPOM?</h2>

<p>Di pasar tradisional masih kerap ditemui cairan cuka tanpa merek resmi yang dijual dalam botol bekas atau jerigen polos dengan aroma asam tajam menusuk hidung. Cuka semacam itu umumnya tidak memiliki kejelasan takaran pengenceran pangan, sehingga rasa asamnya terasa getir menyengat di tenggorokan, mengubah warna kuah kaldu menjadi keruh, serta berisiko menurunkan kepercayaan pelanggan setia warung makan Anda.</p>

<p>Mengandalkan pasokan grosir cuka makan 150ml murah dari pabrikan resmi memastikan setiap botol yang terpajang di toko agen maupun meja saji restoran memiliki tingkat keasaman <em>food-grade</em> yang konsisten, bersih, dan lembut menyatu bersama kaldu daging. Dengan kejelasan izin edar MD serta segel pengaman pabrik yang utuh, pemilik toko terhindar dari komplain pembeli sekaligus lebih mudah masuk ke jaringan minimarket lokal maupun katering korporasi.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="keunggulan-cuka-makan-rajaku-150ml">6 Keunggulan Grosir Cuka Makan 150ml Murah untuk Agen Toko &amp; Kuliner dari PT Wowin</h2>

<p>Dirancang menjawab kebutuhan konsumen ritel modern dan pedagang kuliner Nusantara sejak dekade lalu, <a href="/products/35">Cuka Makan Rajaku 150 ml</a> menghadirkan enam keunggulan operasional yang langsung menguntungkan toko agen maupun dapur usaha:</p>

<ol>
    <li><strong>Kemasan Botol 150 ml Ergonomis &amp; Anti-Pecah:</strong> Menggunakan material botol plastik putih <em>food-grade</em> semi-transparan yang ringan ditumpuk di kardus pengiriman maupun dipegang pembeli di meja makan warung bakso tanpa takut jatuh retak seperti botol kaca.</li>
    <li><strong>Tutup Tetes Kerucut (Dropper Nozzle) Bersegel Resmi WOWIN:</strong> Ujung corong botol yang meruncing disertai lapisan segel plastik berlogo WOWIN memungkinkan pengguna meneteskan cuka secara terukur tanpa luber, menjaga keawetan isi botol di meja pelanggan hingga berhari-hari.</li>
    <li><strong>Keasaman Food-Grade Bersih &amp; Aroma Lembut:</strong> Kadar asam asetat pangan telah ditakar presisi menggunakan air murni terfiltrasi sehingga mampu menyegarkan kuah kaldu berlemak tanpa menutupi wangi bawang putih goreng, seledri, atau rempah daging sapi.</li>
    <li><strong>Legalitas Resmi BPOM RI MD 255713054284 &amp; Halal BPJPH:</strong> Identitas manufaktur PT Wowin Purnomo Putera Trenggalek, nomor registrasi izin edar, kode produksi, dan batas kedaluwarsa tercetak jelas pada label biru-merah yang mudah dikenali masyarakat.</li>
    <li><strong>Harga Tangan Pertama Pabrik dengan Perputaran Stok Cepat:</strong> Dengan harga acuan katalog ritel yang sangat terjangkau (Rp6.500/botol), pembelian partai karton langsung dari pabrik memberi selisih margin menarik bagi agen toko sembako sekaligus biaya sangat irit per mangkuk bagi warung kuliner.</li>
    <li><strong>Fleksibel Dipesan Campur (Mix Order) Bersama Kecap &amp; Saos:</strong> Pemilik toko maupun pengusaha kuliner tidak perlu memesan satu truk penuh hanya untuk cuka makan; stok cuka dapat digabungkan bersama karton kecap manis dan saos sambal dalam satu pengiriman terpadu.</li>
</ol>

<h2 id="lima-aplikasi-kuliner-cuka-makan">5 Sektor Kuliner &amp; Rumah Tangga dengan Permintaan Cuka Tertinggi</h2>

<p>Memahami luasnya segmen pemakai membantu tim penjualan toko agen memasarkan grosir cuka makan 150ml secara tepat sasaran kepada para pelanggan harian maupun pemilik gerai kuliner sekitar:</p>

<h3>1. Warung Bakso, Mie Ayam, &amp; Bakwan Malang</h3>
<p>Cuka merupakan kondimen meja paling wajib mendampingi <a href="/products/42">Saos Cabe Tani 500 ml</a>, <a href="/products/47">KM Jangkar Merah 500 ml</a>, serta botol kaca <a href="/products/52">Kecap Manis Wowin 380 Gram</a> dan <a href="/products/51">Wowin 192 Gram</a>. Tiga tetes Cuka Makan Rajaku langsung memecah kepekatan lemak kaldu tulang sapi sehingga kuah bakso terasa jauh lebih segar.</p>

<h3>2. Pedagang Nasi Goreng, Martabak Telur, &amp; Sate (Acar Sayuran Segar)</h3>
<p>Sebagai penjaga kesegaran dan kerenyahan acar timun, wortel, bawang merah, dan cabai rawit hijau, rasa asam bersih cuka makan memastikan acar tetap renyah menggugah selera tanpa meninggalkan aroma kimia tajam yang mengganggu wangi hidangan bakar maupun goreng.</p>

<h3>3. Usaha Pempek Palembang, Asinan Buah/Sayur, &amp; Rujak Pengantin</h3>
<p>Pelaku usaha pempek maupun asinan membutuhkan pasokan cuka konsisten guna menyempurnakan keasaman kuah cuko yang memadukan gula merah aren kental, bawang putih, cabai rawit, dan ebi tumbuk sehingga menghasilkan rasa asam-manis-pedas yang seimbang di lidah pembeli.</p>

<h3>4. Rumah Makan Ikan Bakar, Seafood, &amp; Olahan Unggas</h3>
<p>Sebelum proses marinasi bumbu kuning dan karamelisasi kecap, pembilasan singkat daging ikan air tawar (gurame, nila, lele) maupun makanan laut memakai campuran air matang dan <a href="/products/35">Cuka Makan Rajaku 150 ml</a> efektif meluruhkan lendir serta bau amis secara alami.</p>

<h3>5. Konsumsi Rumah Tangga &amp; Paket Sembako Harian</h3>
<p>Setiap keluarga di perkotaan maupun pedesaan rutin menyimpan sebotol cuka ukuran 150 ml di rak bumbu dapur untuk keperluan memasak tumis asam manis, membersihkan peralatan masak, maupun pelengkap santapan mie rebus di rumah.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="tabel-komparasi-cuka-rajaku-vs-curah">Tabel Perbandingan Mutu: Cuka Makan Rajaku 150 ml vs Cuka Curah Tanpa Izin</h2>

<p>Bagi pemilik toko bahan pokok maupun pengelola rumah makan yang mengutamakan kepuasan pelanggan jangka panjang, tabel berikut merangkum perbedaan nyata antara memilih grosir cuka makan 150ml murah resmi dari pabrik dibandingkan produk curah tanpa kejelasan asal:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb; font-size: 0.95rem;">
        <thead>
            <tr style="background-color: #7c2d12; color: #ffffff; text-align: left;">
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Aspek Penilaian Mutu</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Cuka Makan Rajaku 150 ml (PT Wowin)</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Cuka Curah Polos Tanpa Izin Edar</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Legalitas &amp; Keamanan Pangan</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><em>Food-grade</em> resmi terdaftar BPOM RI MD 255713054284 &amp; Halal BPJPH.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Tidak mencantumkan izin edar maupun takaran asam terukur.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Profil Aroma &amp; Rasa Kuah</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Segar bersih, menyatu lembut dengan kaldu tanpa mengalahkan rasa daging.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Berbau tajam menyengat dan meninggalkan rasa getir di tenggorokan.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kebersihan Kemasan &amp; Tutup</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Botol baru steril dengan tutup lancip bersegel shrink-wrap WOWIN.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Kerap memakai botol daur ulang atau tutup tipis mudah bocor.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kontrol Takaran Meja Makan</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Keluar tetes demi tetes lewat corong kerucut, sangat hemat HPP harian.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Lubang botol terlalu besar sehingga pelanggan sering menuang berlebihan.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Daya Terima Pasar Agen</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Laris cepat di warung tradisional, minimarket, hingga dapur restoran.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Ditolak oleh toko modern dan pelanggan yang sadar kesehatan.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="strategi-bundling-stok-agen-dan-efisiensi-hpp">Strategi Bundling Toko Agen &amp; Simulasi Efisiensi HPP Warung Kuliner</h2>

<p>Kunci memaksimalkan omzet produk kondimen di toko agen maupun efisiensi dapur usaha makanan adalah menyandingkan cuka makan bersama pasangan kecap manis dan saos sambal dalam satu keranjang pengadaan:</p>

<div style="background-color: #fffbeb; border-left: 5px solid #d97706; padding: 20px 24px; border-radius: 8px; margin: 24px 0;">
    <p style="font-weight: 700; color: #92400e; margin-top: 0; margin-bottom: 10px;">Peluang Profit Agen Sembako &amp; Hemat Biaya Warung Bakso/Kuliner:</p>
    <ul style="margin-bottom: 0; line-height: 1.8; color: #78350f;">
        <li><strong>Pemakaian Super Irit Hanya ~Rp30 per Mangkuk:</strong> Satu botol <a href="/products/35">Cuka Makan Rajaku 150 ml</a> mampu membumbui kurang lebih 180 hingga 220 mangkuk bakso atau mie ayam berkat ujung tutup tetes yang presisi, membuat biaya cuka per porsi nyaris tidak membebani HPP dapur.</li>
        <li><strong>Paket Bundling "Empat Sekawan" di Toko Agen:</strong> Agen toko dapat menawarkan paket kulakan hemat bagi pedagang keliling berupa karton <a href="/products/35">Cuka Makan Rajaku 150 ml</a> ditambah <a href="/products/42">Saos Cabe Tani 500 ml</a> (atau <a href="/products/37">Saos Raja Tomat 500 ml</a>) dan <a href="/products/47">KM Jangkar Merah 500 ml</a> untuk meningkatkan nilai belanja per pembeli.</li>
        <li><strong>Kombinasi Jerigen Dapur &amp; Botol Saji Restoran:</strong> Pelaku usaha bakso, mie ayam, maupun nasi goreng besar dapat memesan cuka 150 ml untuk meja tamu sekaligus menyertakan <a href="/products/44">Saos Cabe Tani Jirigen 5,2 Kg</a>, <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a>, atau <a href="/products/28">Rajaku Premium Gold Jirigen 6,2 Kg</a> untuk stasiun masak belakang.</li>
        <li><strong>Akumulasi Poin Mitra VIP:</strong> Setiap transaksi kartonan resmi melalui ekosistem PT Wowin Purnomo Putera tercatat untuk mengumpulkan poin hadiah Mitra VIP bagi pemilik toko agen maupun mitra kuliner.</li>
    </ul>
</div>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="langkah-order-karton-mix-dan-mitra-vip">Cara Order Grosir Kartonan Campur Varian &amp; Poin Mitra VIP</h2>

<p>PT Wowin Purnomo Putera mempermudah toko kelontong, agen sembako, serta pemilik usaha kuliner memesan stok langsung dari pabrik maupun cabang wilayah terdekat. Pelajari juga panduan bisnis kami pada artikel <a href="/artikels/supplier-cuka-makan-murah-berkualitas-untuk-usaha-bakso">supplier cuka makan murah berkualitas untuk usaha bakso</a> serta referensi stok kecap pada <a href="/artikels/grosir-kecap-botol-plastik-500-ml-murah-untuk-toko-agen">grosir kecap botol plastik 500 ml murah untuk toko agen</a>:</p>

<ol>
    <li><strong>Cek Pricelist Karton via WhatsApp / Aplikasi My Wowin:</strong> Hubungi tim B2B PT Wowin Purnomo Putera atau buka akun toko Anda di <a href="/artikels/aplikasi-grosir-sembako-termurah-untuk-belanja-toko">aplikasi grosir sembako termurah untuk belanja toko</a> untuk melihat daftar harga tangan pertama terbaru.</li>
    <li><strong>Rancang Mix Order Sesuai Kebutuhan Pasar:</strong> Gabungkan pembelian dus <a href="/products/35">Cuka Makan Rajaku 150 ml</a> dengan produk perputaran cepat seperti <a href="/products/11">Kecap Manis Wowin Pouch 600 gr</a>, <a href="/products/26">Rajaku Premium Gold 500 ml</a>, <a href="/products/54">Rajaku Hijau 500 ml</a>, serta <a href="/products/16">Wowin Jirigen 6,2 Kg</a>.</li>
    <li><strong>Pengiriman Terjamin Segel Utuh ke Gudang atau Kedai:</strong> Barang dikirimkan dari batch produksi segar dalam kemasan kardus pabrik yang rapi dan terlindungi dari risiko bocor di perjalanan.</li>
    <li><strong>Klaim Poin Loyalitas Mitra VIP:</strong> Setiap faktur pembelanjaan rutin otomatis terakumulasi ke dalam saldo poin Mitra VIP milik akun usaha Anda.</li>
</ol>

<h2 id="faq-grosir-cuka-makan-150ml">Pertanyaan Umum (FAQ) Kemitraan Agen &amp; Penggunaan Kuliner</h2>

<h3>1. Apakah Cuka Makan Rajaku 150 ml aman disajikan langsung di atas meja makan warung bakso atau mie ayam?</h3>
<p>Ya. Cuka Makan Rajaku diproduksi menggunakan bahan <em>food-grade</em> berstandar higienis CPPOB dengan izin edar resmi BPOM RI MD 255713054284 dan sertifikasi Halal BPJPH. Tutup tetes kerucut bersegel WOWIN juga menjamin kehigienisan isi botol selama diletakkan di meja pelanggan.</p>

<h3>2. Berapa lama masa simpan stok cuka makan di gudang toko agen sembako?</h3>
<p>Selama disimpan di ruangan bersih bersuhu sejuk dan terlindung dari paparan sinar matahari langsung dengan segel tutup masih terpasang rapat, stok cuka dalam partai kartonan memiliki masa kedaluwarsa yang panjang sehingga aman dari risiko barang mengendap atau rusak di rak toko.</p>

<h3>3. Selain cuka makan 150 ml, produk bumbu apa saja yang paling sering dibeli bersamaan oleh pengusaha kuliner?</h3>
<p>Pelanggan kuliner seperti penjual ikan bakar, pecel lele, mie ayam, dan bakso biasanya memesan bersamaan dengan <a href="/products/42">Saos Cabe Tani 500 ml</a>, <a href="/products/47">KM Jangkar Merah 500 ml</a>, hingga lini <a href="/artikels/rekomendasi-kecap-ikan-bakar-terbaik-2026-yang-hemat-hpp">rekomendasi kecap ikan bakar terbaik 2026 yang hemat HPP</a> untuk melengkapi seluruh kebutuhan meja saji maupun dapur.</p>

<h2>Kesimpulan: Lengkapi Etalase Agen &amp; Dapur Usaha dengan Cuka Makan Berkualitas</h2>

<p>Memilih kondimen pendukung yang resmi dan higienis sama pentingnya dengan menjaga cita rasa bumbu utama di toko maupun rumah makan Anda. Mengandalkan pasokan grosir cuka makan 150ml murah untuk agen toko &amp; kuliner dari produk Cuka Makan Rajaku PT Wowin Purnomo Putera menghadirkan jaminan keamanan pangan BPOM RI serta Halal BPJPH, botol tetes praktis anti-tumpah, perputaran stok ritel yang kencang, dan efisiensi biaya langsung dari pabrik tangan pertama.</p>

<div style="background: linear-gradient(135deg, #7c2d12 0%, #9a3412 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(124, 45, 18, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Dapatkan Harga Grosir Kartonan Cuka Makan Rajaku 150 ml Langsung Pabrik?</h3>
    <p style="color: #ffedd5; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Hubungi tim grosir B2B PT Wowin Purnomo Putera sekarang untuk meminta pricelist kartonan terbaru, konsultasi paket campur kecap dan saos, serta aktivasi Mitra VIP.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20Grosir%20Wowin%20Food%2C%20saya%20ingin%20tanya%20harga%20grosir%20Cuka%20Makan%20Rajaku%20150ml%20untuk%20agen%20toko%20dan%20kuliner." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp Grosir: 0851-4770-4793</a>
        <a href="/products" style="background-color: #ffffff; color: #7c2d12; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Lihat Katalog Produk My Wowin</a>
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
