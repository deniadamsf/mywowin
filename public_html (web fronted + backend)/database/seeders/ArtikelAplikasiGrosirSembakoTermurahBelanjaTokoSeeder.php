<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelAplikasiGrosirSembakoTermurahBelanjaTokoSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Aplikasi Grosir Sembako Termurah untuk Belanja Toko';
        $slug = 'aplikasi-grosir-sembako-termurah-untuk-belanja-toko';

        $coverPath = 'foto_artikel/cover-aplikasi-grosir-sembako-termurah-untuk-belanja-toko.jpg';
        $bodyImage1 = 'foto_artikel/katalog-produk-aplikasi-grosir-sembako-termurah-wowin.jpg';
        $bodyImage2 = 'foto_artikel/belanja-toko-sembako-grosir-online-langsung-pabrik-wowin.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Memanfaatkan aplikasi grosir sembako termurah untuk belanja toko secara langsung dari produsen resmi kini menjadi strategi paling efektif bagi pemilik warung kelontong, agen bahan pokok, hingga pengelola minimarket lokal dalam mengamankan margin keuntungan harian. Di tengah persaingan harga pasar yang makin dinamis, mengandalkan rantai distribusi konvensional yang panjang sering membuat harga modal barang menjadi mahal dan memangkas laba bersih pemilik usaha.</p>

<p>Melalui transformasi layanan niaga digital yang dibangun oleh PT Wowin Purnomo Putera (Wowin Food)—produsen bumbu pangan nasional berpengalaman sejak tahun 1997 di Trenggalek, Jawa Timur—para pedagang ritel kini dapat mengisi ulang rak toko cukup dari genggaman ponsel. Platform My Wowin memfasilitasi pemesanan stok kecap manis kedelai hitam, saos sambal, hingga cuka makan dengan harga pabrik tangan pertama yang transparan tanpa perlu menutup toko untuk pergi berbelanja ke pasar induk.</p>

<p>Seluruh komoditas yang dipasarkan melalui aplikasi mobile maupun situs resmi My Wowin diproduksi sesuai standar Cara Produksi Pangan Olahan yang Baik (CPPOB), telah mengantongi izin edar resmi <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a>, serta tersertifikasi <a href="https://bpjph.halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a> sehingga sangat dipercaya oleh konsumen akhir.</p>

<div style="background-color: #fdfaf6; border: 1px solid #e2d9c8; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #7c2d12; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Belanja Stok Toko Modern:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#mengapa-toko-kelontong-beralih-ke-aplikasi" style="color: #b45309; text-decoration: none;">Mengapa Pemilik Usaha Ritel Memilih Kulakan via Platform Digital Pabrik?</a></li>
        <li><a href="#fitur-unggulan-aplikasi-my-wowin" style="color: #b45309; text-decoration: none;">Keunggulan My Wowin dalam Layanan Pemesanan Stok Usaha Kelontong</a></li>
        <li><a href="#katalog-produk-fast-moving-belanja-toko" style="color: #b45309; text-decoration: none;">Rekomendasi Produk Perputaran Cepat untuk Etalase Agen &amp; Warung</a></li>
        <li><a href="#tabel-komparasi-aplikasi-vs-tengkulak" style="color: #b45309; text-decoration: none;">Tabel Perbandingan: Belanja via Aplikasi Resmi Pabrik vs Tengkulak Konvensional</a></li>
        <li><a href="#simulasi-margin-dan-poin-mitra-vip" style="color: #b45309; text-decoration: none;">Simulasi Margin Laba Toko &amp; Keuntungan Poin Mitra VIP</a></li>
        <li><a href="#panduan-langkah-order-aplikasi-my-wowin" style="color: #b45309; text-decoration: none;">4 Langkah Mudah Memesan Stok Toko dari Genggaman Ponsel</a></li>
        <li><a href="#faq-aplikasi-grosir-toko" style="color: #b45309; text-decoration: none;">Pertanyaan Umum (FAQ) Belanja Stok Grosir &amp; Pengiriman Toko</a></li>
    </ul>
</div>

<h2 id="mengapa-toko-kelontong-beralih-ke-aplikasi">Mengapa Pemilik Usaha Ritel Memilih Kulakan via Platform Digital Pabrik?</h2>

<p>Selama bertahun-tahun, pemilik warung sembako menghadapi tiga kendala klasik saat mengisi ulang stok barang: biaya BBM transportasi menuju pasar grosir induk, waktu toko terpaksa tutup atau dijaga orang lain selama jam belanja, serta ketidakpastian ketersediaan varian ukuran yang sedang paling laris. Kondisi tersebut kerap memperlambat perputaran arus kas usaha kecil dan menengah.</p>

<p>Kehadiran aplikasi grosir sembako termurah memangkas hambatan operasional tersebut secara menyeluruh. Pemilik toko dapat memantau katalog produk resmi kapan saja di sela melayani pembeli, membandingkan ukuran kemasan karton maupun jerigen secara leluasa, serta mengunci harga tebus pabrik terbaru dalam hitungan menit tanpa terbebani biaya tengkulak tambahan.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="fitur-unggulan-aplikasi-my-wowin">Keunggulan My Wowin sebagai Aplikasi Grosir Sembako Termurah untuk Belanja Toko</h2>

<p>Dirancang khusus mengikuti alur kerja pedagang sembako, agen pasar, dan pemilik warung di seluruh Indonesia, aplikasi resmi My Wowin menghadirkan enam fitur unggulan yang membuat aktivitas restok toko menjadi lebih hemat dan terukur:</p>

<ol>
    <li><strong>Harga Pabrik Tangan Pertama yang Transparan:</strong> Seluruh SKU bumbu dapur terlaris ditampilkan dengan daftar harga resmi PT Wowin Purnomo Putera tanpa perantara berlapis, menjaga daya saing harga eceran toko Anda terhadap kompetitor sekitar.</li>
    <li><strong>Kebebasan Campur Varian (Mix Order) dalam Satu Nota:</strong> Pemilik toko tidak dipaksa menimbun satu jenis barang saja dalam jumlah besar; Anda bebas menggabungkan pembelian botol kaca, pouch refill, botol PET 500 ml, saos sambal, cuka makan, hingga jerigen 6,2 kg dalam satu keranjang pesanan.</li>
    <li><strong>Terhubung Otomatis dengan Cabang Wilayah Terdekat:</strong> Saat mendaftarkan alamat lengkap toko dan memilih cabang resmi PT Wowin Purnomo Putera terdekat, sistem menyiapkan jalur pengiriman yang lebih cepat dan hemat ongkos kirim.</li>
    <li><strong>Jaminan Batch Produksi Baru &amp; Segel Pabrik Utuh:</strong> Setiap pengiriman berasal langsung dari gudang cabang atau pabrik pusat dengan tanggal kedaluwarsa panjang, label bersih, dan kemasan dus karton yang kokoh saat ditumpuk di toko.</li>
    <li><strong>Nota Digital &amp; Pembukuan Riwayat Belanja Otomatis:</strong> Pemilik usaha dapat memeriksa riwayat pemesanan serta mengunduh dokumen nota invoice resmi kapan pun dibutuhkan untuk mencatat keluar-masuk modal belanja bulanan.</li>
    <li><strong>Akumulasi Poin Loyalitas Program Mitra VIP:</strong> Setiap transaksi pengadaan stok toko melalui ekosistem My Wowin mencatat poin penghargaan yang bernilai ekonomis bagi kelangsungan perkembangan usaha Anda.</li>
</ol>

<h2 id="katalog-produk-fast-moving-belanja-toko">Rekomendasi Produk Perputaran Cepat untuk Etalase Agen &amp; Warung</h2>

<p>Memilih aplikasi grosir sembako yang menyediakan lini produk lengkap dalam satu pintu memudahkan toko Anda melayani dua tipe pelanggan sekaligus: ibu rumah tangga pembeli harian dan pedagang kuliner sekitar. Berikut jajaran merek resmi PT Wowin Purnomo Putera yang wajib tersedia di rak toko Anda:</p>

<h3>1. Kecap Manis Wowin (Inovasi Garam Himalaya &amp; Gula Merah Asli)</h3>
<p>Menjadi pilihan favorit keluarga modern karena memadukan ekstraksi kedelai hitam berkualitas dengan gula merah kelapa murni serta Garam Kristal Pink Himalaya. Sediakan varian meja populer <a href="/products/16">Kecap Manis Wowin Botol Kaca 192g</a> dan <a href="/products/17">Kecap Manis Wowin Botol Kaca 380g</a>, kemasan isi ulang hemat anti-tumpah <a href="/products/23">Kecap Manis Wowin Pouch 600g</a> berfitur corong <em>AutoLock</em>, serta <a href="/products/11">Botol Plastik 625ml</a>. Untuk memenuhi belanja pelanggan katering maupun warung makan, lengkapi stok gudang dengan <a href="/products/26">Jerigen 6,2 Kg</a> dan <a href="/products/24">Jerigen 26 Kg</a>.</p>

<h3>2. Kecap Manis Rajaku (22% Sari Ekstrak Kedelai Hitam Ekstra Gurih)</h3>
<p>Memiliki reputasi kuat di kalangan penjual nasi goreng, mie ayam, sate, dan ibu rumah tangga berkat kekayaan 22% sari kedelai hitam yang harum saat terkena panas kuali. Stok kemasan ritel laris <a href="/products/48">Kecap Manis Rajaku Botol 500ml</a> bersama <a href="/products/47">Kecap Manis Rajaku Jerigen 6,2 Kg</a> memastikan toko Anda selalu dicari pelanggan kuliner.</p>

<h3>3. Kecap Manis Jangkar (Segmen Ekonomis Perputaran Tercepat)</h3>
<p>Menggabungkan kepekatan warna karamel yang merata dengan harga jual eceran paling terjangkau di kelasnya, menjadikan <a href="/products/45">Kecap Manis Jangkar Botol 500ml</a> dan <a href="/products/46">Kecap Manis Jangkar Jerigen 6,2 Kg</a> komoditas cepat habis di pasar tradisional dan warung pemukiman.</p>

<h3>4. Lini Saos Sambal Cabe Tani &amp; Cuka Makan Rajaku</h3>
<p>Perbesar nilai belanja rata-rata per pelanggan toko dengan menambahkan <a href="/products/51">Saos Sambal Cabe Tani Botol 500ml</a>, ukuran curah <a href="/products/52">Saos Sambal Cabe Tani Jerigen 6,2 Kg</a> untuk penjual gorengan dan bakso, serta <a href="/products/42">Cuka Makan Rajaku Botol 150ml</a> dalam satu faktur pengiriman pabrik.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="tabel-komparasi-aplikasi-vs-tengkulak">Tabel Perbandingan: Belanja via Aplikasi Resmi Pabrik vs Tengkulak Konvensional</h2>

<p>Untuk mengukur secara objektif efisiensi penggunaan aplikasi grosir sembako termurah milik produsen langsung dibandingkan pola kulakan lama melalui perantara lapangan, simak tabel perbandingan operasional berikut:</p>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb; font-size: 0.95rem;">
        <thead>
            <tr style="background-color: #7c2d12; color: #ffffff; text-align: left;">
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Aspek Operasional Toko</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Aplikasi Resmi My Wowin (Langsung Pabrik)</th>
                <th style="padding: 14px 16px; border: 1px solid #e5e7eb;">Belanja Pasar Induk / Tengkulak Lama</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Struktur Harga Modal</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Harga distributor pabrik tangan pertama yang transparan.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Terdapat selisih margin berjenjang dari agen sekunder.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Efisiensi Waktu &amp; Tenaga</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Checkout 5 menit lewat ponsel sambil tetap menjaga toko buka.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Menyita waktu setengah hari dan mengeluarkan biaya transport.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kesegaran Masa Kedaluwarsa</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Selalu stok segar <em>batch</em> produksi terbaru pabrik.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Terkadang menerima sisa stok lama di gudang penyalur.</td>
            </tr>
            <tr style="background-color: #fdfaf6;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Kebebasan Campur Produk</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Bebas gabung kecap botol, pouch, saos, cuka, dan jerigen.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Sering terikat syarat minimal pembelian per merek terpisah.</td>
            </tr>
            <tr style="background-color: #ffffff;">
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;"><strong>Keuntungan Program Loyalitas</strong></td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Tercatat rapi untuk perolehan poin <em>reward</em> Mitra VIP.</td>
                <td style="padding: 12px 16px; border: 1px solid #e5e7eb;">Umumnya pembelian tunai biasa tanpa akumulasi poin digital.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="simulasi-margin-dan-poin-mitra-vip">Simulasi Margin Laba Toko &amp; Keuntungan Poin Mitra VIP</h2>

<p>Mengelola arus modal kerja secara cermat menentukan seberapa cepat toko sembako Anda berkembang dari warung ritel menjadi agen pemasok wilayah. Berikut gambaran keuntungan finansial yang diperoleh pemilik toko ketika rutin memesan stok barang melalui jalur resmi My Wowin:</p>

<div style="background-color: #fffbeb; border-left: 5px solid #d97706; padding: 20px 24px; border-radius: 8px; margin: 24px 0;">
    <p style="font-weight: 700; color: #92400e; margin-top: 0; margin-bottom: 10px;">Strategi Optimalisasi Profit Toko Kelontong &amp; Agen:</p>
    <ul style="margin-bottom: 0; line-height: 1.8; color: #78350f;">
        <li><strong>Penghematan Modal Belanja 15%–25%:</strong> Memangkas perantara lewat pemesanan kartonan <a href="/products/23">Wowin Pouch 600g</a>, <a href="/products/48">Rajaku 500ml</a>, dan <a href="/products/45">Jangkar 500ml</a> memberi selisih harga modal yang lebih rendah untuk mempertebal margin jual harian.</li>
        <li><strong>Memperluas Segmen Pembeli Warung Makan:</strong> Dengan menyelipkan 3 hingga 5 jerigen <a href="/products/26">Wowin 6,2 Kg</a>, <a href="/products/46">Jangkar 6,2 Kg</a>, atau <a href="/products/52">Cabe Tani 6,2 Kg</a> di dalam pesanan bulanan, toko Anda langsung menjadi langganan tetap pedagang mie ayam, sate, dan gorengan sekitar.</li>
        <li><strong>Perputaran Modal Tanpa Risiko Stok Mengendap:</strong> Fitur <em>mix order</em> memungkinkan Anda mengatur kuota pembelian sesuai kecepatan laku tiap varian di lingkungan sekitar toko.</li>
        <li><strong>Nilai Tambah Keanggotaan Mitra VIP:</strong> Setiap faktur pembelanjaan yang diselesaikan terakumulasi ke saldo poin Mitra VIP sehingga mendatangkan bonus pengembalian nilai usaha jangka panjang.</li>
    </ul>
</div>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="panduan-langkah-order-aplikasi-my-wowin">4 Langkah Mudah Memesan Stok Toko dari Genggaman Ponsel</h2>

<p>Anda tidak memerlukan keahlian teknis khusus untuk mulai berbelanja di platform digital PT Wowin Purnomo Putera. Pelajari pula referensi pendukung kami mengenai <a href="/artikels/pusat-kulakan-sembako-online-murah-langsung-dari-pabrik">pusat kulakan sembako online murah langsung dari pabrik</a> serta manfaat keanggotaan di <a href="/artikels/keuntungan-gabung-mitra-vip-my-wowin-untuk-agen-sembako">keuntungan gabung Mitra VIP My Wowin untuk agen sembako</a>:</p>

<ol>
    <li><strong>Unduh Aplikasi atau Buka Website Resmi My Wowin:</strong> Daftarkan akun toko Anda menggunakan nama pemilik, nama toko, email aktif, nomor WhatsApp untuk verifikasi kode OTP, serta pilih cabang atau pabrik PT Wowin terdekat.</li>
    <li><strong>Lengkapi Alamat Pengiriman Berjenjang Secara Akurat:</strong> Isi data provinsi, kota/kabupaten, kecamatan, kelurahan, dan detail lokasi toko agar perhitungan pengiriman cabang dan subsidi logistik bekerja otomatis.</li>
    <li><strong>Pilih Katalog Produk Ritel maupun Grosir Karton/Jerigen:</strong> Masukkan varian <a href="/products/17">Kecap Manis Wowin 380g</a>, <a href="/products/23">Pouch 600g</a>, <a href="/products/48">Rajaku 500ml</a>, <a href="/products/45">Jangkar 500ml</a>, <a href="/products/51">Saos Cabe Tani 500ml</a>, hingga <a href="/products/42">Cuka Rajaku 150ml</a> sesuai kebutuhan rak toko.</li>
    <li><strong>Konfirmasi Checkout, Pantau Status Pengiriman, &amp; Simpan Nota Digital:</strong> Cek rincian tagihan, selesaikan konfirmasi pesanan, tunggu kiriman armada langsung ke depan toko Anda, dan simpan nota PDF otomatis untuk pembukuan.</li>
</ol>

<h2 id="faq-aplikasi-grosir-toko">Pertanyaan Umum (FAQ) Belanja Stok Grosir &amp; Pengiriman Toko</h2>

<h3>1. Apakah warung kelontong skala kecil boleh menggunakan aplikasi grosir sembako resmi My Wowin?</h3>
<p>Tentu saja. Baik warung rumahan skala kecil, toko kelontong modern, koperasi, maupun agen grosir besar dapat mendaftar dan berbelanja sesuai kebutuhan kapasitas modal masing-masing. Anda juga dapat menyimak panduan <a href="/artikels/tempat-kulakan-kecap-manis-terdekat-untuk-usaha-toko">tempat kulakan kecap manis terdekat untuk usaha toko</a> dan skema <a href="/artikels/beli-kecap-manis-grosir-eceran-online-di-my-wowin">beli kecap manis grosir dan eceran online di My Wowin</a>.</p>

<h3>2. Bagaimana jaminan kualitas barang yang dikirimkan jika lokasi toko berada di luar kota pabrik pusat?</h3>
<p>Setiap kemasan karton dan jerigen melewati kontrol mutu gudang cabang atau pusat berstandar CPPOB serta dikemas rapi agar terlindungi selama perjalanan logistik. Seluruh produk dijamin 100% asli produksi PT Wowin Purnomo Putera dengan batas masa simpan yang panjang.</p>

<h3>3. Apakah pemilik toko bisa berkonsultasi terlebih dahulu sebelum memesan partai besar?</h3>
<p>Ya, tim sales dan layanan pelanggan B2B kami siap mendampingi Anda melalui WhatsApp resmi untuk merekomendasikan komposisi produk paling laris sesuai karakteristik pembeli di wilayah toko Anda maupun membantu proses aktivasi akun Mitra VIP.</p>

<h2>Kesimpulan: Maksimalkan Keuntungan Usaha Ritel Melalui Jalur Resmi Pabrik</h2>

<p>Efisiensi belanja modal merupakan fondasi terpenting dalam menjaga ketahanan dan pertumbuhan toko bahan pokok di era persaingan modern. Mengandalkan aplikasi grosir sembako termurah untuk belanja toko melalui platform resmi My Wowin dari PT Wowin Purnomo Putera memberi toko Anda keunggulan harga tangan pertama pabrik, kelengkapan produk kecap manis, saos sambal, hingga cuka makan bersertifikat BPOM RI serta Halal BPJPH, kepraktisan pemesanan kapan saja, dan bonus poin loyalitas Mitra VIP.</p>

<div style="background: linear-gradient(135deg, #7c2d12 0%, #9a3412 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(124, 45, 18, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Isi Stok Toko dengan Harga Pabrik Tangan Pertama di My Wowin?</h3>
    <p style="color: #ffedd5; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Hubungi tim grosir PT Wowin Purnomo Putera melalui WhatsApp resmi untuk mendapatkan daftar harga kartonan terbaru, panduan aktivasi toko di aplikasi, dan pendaftaran Mitra VIP.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20My%20Wowin%2C%20saya%20pemilik%20toko%20ingin%20konsultasi%20belanja%20grosir%20sembako%20harga%20pabrik%20dan%20aktivasi%20Mitra%20VIP." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp Grosir: 0851-4770-4793</a>
        <a href="/products" style="background-color: #ffffff; color: #7c2d12; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Buka Katalog Produk My Wowin</a>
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
