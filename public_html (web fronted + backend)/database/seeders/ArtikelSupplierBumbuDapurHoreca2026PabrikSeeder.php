<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelSupplierBumbuDapurHoreca2026PabrikSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Supplier Bumbu Dapur Horeca 2026 Murah Langsung Pabrik';
        $slug = 'supplier-bumbu-dapur-horeca-2026-murah-langsung-pabrik';

        $coverPath = 'foto_artikel/cover-supplier-bumbu-dapur-horeca-2026-murah-langsung-pabrik.jpg';
        $bodyImage1 = 'foto_artikel/dapur-hotel-restoran-katering-jerigen-kecap-saos-wowin.jpg';
        $bodyImage2 = 'foto_artikel/gudang-distribusi-bumbu-dapur-horeca-pt-wowin-purnomo-putera.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Supplier bumbu dapur Horeca 2026 murah langsung pabrik dari PT Wowin Purnomo Putera menghadirkan pasokan kecap manis jerigen, saus sambal, saus tomat, hingga cuka makan berstandar CPPOB bagi pengelola hotel, restoran, dan katering di Indonesia. Kemitraan tangan pertama ini menjaga rasio food cost tetap efisien sepanjang tahun.</p>

<p>Memasuki tahun 2026, fluktuasi biaya bahan baku pangan menjadi tantangan nyata bagi tim purchasing hotel, manajer dapur restoran berantai, maupun penyedia katering korporat. Menjaga porsi biaya bahan baku di kisaran 28 hingga 35 persen menuntut keputusan cermat dalam memilih mitra pengadaan bumbu cair yang dipakai setiap hari di ratusan porsi hidangan.</p>

<p>Ketika pengadaan masih melewati rantai distributor berlapis, selisih harga per kilogram akan cepat menggerus margin keuntungan dapur sekaligus membuka celah keterlambatan stok saat musim ramai acara. Bermitra langsung dengan produsen mapan memberi kepastian harga transparan, keseragaman karakter rasa antarpengiriman, serta kemudahan integrasi pengiriman satu pintu.</p>

<div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #14532d; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Pengadaan Bumbu Dapur HORECA 2026:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#tantangan-pengadaan-horeca" style="color: #15803d; text-decoration: none;">Tantangan Dapur Hotel &amp; Urgensi Memilih Pemasok Resmi Pabrik</a></li>
        <li><a href="#keunggulan-pt-wowin-horeca" style="color: #15803d; text-decoration: none;">6 Keunggulan PT Wowin Purnomo Putera untuk Segmen Hotel, Resto &amp; Katering</a></li>
        <li><a href="#katalog-produk-horeca-lengkap" style="color: #15803d; text-decoration: none;">Katalog Lengkap Kemasan Dapur Utama (Jerigen) hingga Meja Makan</a></li>
        <li><a href="#tabel-estimasi-hpp-horeca" style="color: #15803d; text-decoration: none;">Tabel Perbandingan SKU Unggulan, Nomor BPOM, &amp; Peruntukan Dapur</a></li>
        <li><a href="#jaringan-distribusi-9-cabang" style="color: #15803d; text-decoration: none;">Jaringan 9 Kantor Cabang Resmi &amp; Strategi Pengadaan Terjadwal</a></li>
        <li><a href="#alur-kerjasama-procurement" style="color: #15803d; text-decoration: none;">Alur Kemitraan Purchasing &amp; Pengadaan Rutin HORECA</a></li>
        <li><a href="#faq-pengadaan-horeca" style="color: #15803d; text-decoration: none;">Pertanyaan Umum Seputar Pasokan Dapur Komersial (FAQ)</a></li>
    </ul>
</div>

<h2 id="tantangan-pengadaan-horeca">Tantangan Pengadaan Dapur Hotel &amp; Pentingnya Supplier Bumbu Dapur Horeca Resmi</h2>

<p>Dapur hotel berbintang, katering industri, maupun restoran keluarga melayani ratusan hingga ribuan piring setiap hari dengan ekspektasi cita rasa yang harus identik pada setiap kunjungan tamu. Penggunaan bumbu curah tanpa identitas pabrik sering memicu variasi kekentalan dan tingkat kemanisan yang membuat standar resep juru masak berubah mendadak.</p>

<p>Selain faktor kelezatan, pengadaan sektor perhotelan, rumah sakit, serta penyedia katering institusi wajib mematuhi prosedur audit vendor yang menuntut kelengkapan izin edar pangan resmi. Setiap jerigen maupun botol bumbu dari PT Wowin Purnomo Putera memiliki nomor registrasi yang dapat ditelusuri langsung lewat <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">portal resmi BPOM RI</a> serta direktori sertifikasi <a href="https://halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a> guna mempermudah kelengkapan administrasi pengadaan Anda.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="keunggulan-pt-wowin-horeca">6 Keunggulan PT Wowin sebagai Supplier Bumbu Dapur Horeca 2026 Murah Langsung Pabrik</h2>

<p>Berpengalaman memproduksi aneka bumbu cair sejak tahun 1997 di Kabupaten Trenggalek, Jawa Timur, PT Wowin Purnomo Putera menghadirkan enam nilai tambah utama yang menjawab kebutuhan operasional tim dapur dan bagian pembelian modern:</p>

<ol>
    <li><strong>Harga Tangan Pertama Langsung Pabrik:</strong> Pemangkasan rantai perantara memungkinkan pengelola hotel, restoran, serta katering memperoleh struktur harga grosir pabrik untuk pembelian kemasan jerigen 5,2 kg, 6,2 kg, 26 kg, maupun karton botol meja.</li>
    <li><strong>Portofolio Satu Pintu Lima Merek Resmi:</strong> Seluruh kebutuhan kecap manis, saus sambal, saus tomat, hingga cuka makan tersedia lengkap melalui merek resmi Wowin, Rajaku, Jangkar, Cabe Tani, dan Raja Tomat dalam satu faktur pengiriman.</li>
    <li><strong>Standar Produksi CPPOB &amp; Bahan Baku Terpilih:</strong> Proses ekstraksi kedelai hitam pilihan berpadu gula merah kelapa asli serta sentuhan Garam Himalaya pada lini Wowin menghasilkan warna cokelat pekat mengilap dan aroma karamel yang stabil di suhu kompor tinggi.</li>
    <li><strong>Dokumen Legalitas BPOM RI MD &amp; Halal BPJPH Lengkap:</strong> Setiap varian kemasan membawa izin edar BPOM RI MD spesifik dan sertifikat Halal Indonesia yang siap dilampirkan untuk kebutuhan verifikasi mitra hotel, katering proyek, maupun restoran berjaringan.</li>
    <li><strong>Ragam Kapasitas Sesuai Zona Operasional Dapur:</strong> Tersedia pilihan efisien mulai dari jerigen besar untuk stasiun tumis dan panggangan hingga botol kaca bersegel merah dan botol cuka lancip yang rapi ditata di meja makan tamu.</li>
    <li><strong>Dukungan Pengiriman 9 Cabang &amp; Sistem Mitra VIP:</strong> Ketersediaan gudang cabang regional serta aplikasi My Wowin mempermudah pencatatan pesanan berulang sekaligus memberikan keuntungan poin loyalitas Mitra VIP bagi pemilik usaha kuliner.</li>
</ol>

<p>Dengan dukungan infrastruktur manufaktur yang matang, peran supplier bumbu dapur Horeca 2026 dari PT Wowin Purnomo Putera menjaga kesinambungan mutu masakan dari cabang pusat hingga gerai mitra. Pelajari rekam jejak produksi lengkapnya melalui profil <a href="/artikels/pabrik-kecap-manis-trenggalek-terbaik-resmi-sejak-tahun-1997">pabrik resmi di Trenggalek sejak tahun 1997</a>, standar kepatuhan di <a href="/artikels/kecap-manis-bpom-dan-halal-resmi-untuk-standar-restoran">kecap manis BPOM dan Halal untuk standar restoran</a>, serta panduan <a href="/artikels/pabrik-kecap-manis-terpercaya-untuk-kebutuhan-industri">pemasok untuk kebutuhan skala industri</a>.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="katalog-produk-horeca-lengkap">Katalog Lengkap Bumbu Dapur &amp; Kondimen Meja untuk Segmen HORECA</h2>

<p>Memisahkan pilihan kemasan berdasarkan zona kerja dapur membantu tim logistik restoran mengendalikan pemakaian harian dan meminimalkan sisa terbuang. Berikut rekomendasi kombinasi produk resmi PT Wowin Purnomo Putera yang paling banyak dipesan oleh mitra kuliner:</p>

<h3>1. Zona Dapur Utama (Back-of-House): Jerigen 5,2 Kg, 6,2 Kg, dan 26 Kg</h3>
<p>Untuk aktivitas memasak volume tinggi seperti bumbu oles bakaran, marinasi daging, tumis mi goreng massal, dan kuah semur katering, kemasan jerigen HDPE bersegel rapat memberi efisiensi harga per gram terbaik. Anda dapat mengandalkan <a href="/products/16">Kecap Manis Wowin Jirigen 6,2 Kg</a> (Rp198.999, BPOM RI MD 257213002284) atau <a href="/products/17">Wowin Jirigen 26 Kg</a> (Rp470.800) untuk menu signature bernuansa Garam Himalaya.</p>

<p>Untuk lini kuliner ekstra gurih dan ekonomis wajan api besar, tersedia <a href="/products/28">Rajaku Premium Gold Jirigen 6,2 Kg</a> (Rp145.000, BPOM RI MD 257213032284), <a href="/products/45">KM Jangkar Jirigen 6,2 Kg</a> (Rp124.500, BPOM RI MD 257213024284), serta <a href="/products/46">KM Jangkar Jirigen 26 Kg</a> (Rp229.800). Sementara itu, kebutuhan saus dapur dalam skala besar dilayani oleh <a href="/products/44">Saos Cabe Tani Jirigen 5,2 Kg</a> (Rp30.400, BPOM RI MD 256313058284) dan <a href="/products/39">Saos Raja Tomat Jirigen 5,2 Kg</a> (Rp22.650, BPOM RI MD 256513052284).</p>

<h3>2. Zona Ruang Makan (Front-of-House): Botol Kaca, Botol Meja, dan Isi Ulang</h3>
<p>Di area meja makan tamu, estetika kemasan dan kemudahan tuang memengaruhi kepuasan bersantap pelanggan. Tata rapi <a href="/products/52">Kecap Manis Wowin Botol Kaca 380 Gram</a> (Rp14.999, BPOM RI MD 223771000400832, 1 karton isi 24 botol) atau <a href="/products/51">Botol Kaca 192 Gram</a> (Rp8.888, 1 karton isi 48 botol) bersama <a href="/products/35">Cuka Makan Rajaku 150 ml</a> (Rp6.500, BPOM RI MD 255713054284) yang dilengkapi tutup corong lancip.</p>

<p>Pelengkap kondimen pedas dan tomat untuk botol pencet maupun saji langsung tersedia praktis dalam wujud <a href="/products/42">Saos Cabe Tani Botol 500 ml</a> (Rp6.999), isi ulang bantal <a href="/products/40">Saos Cabe Tani Ball 600 gr</a> (Rp5.999), <a href="/products/37">Saos Raja Tomat Botol 500 ml</a> (Rp6.999), serta <a href="/products/36">Saos Raja Tomat Ball 600 gr</a> (Rp5.999). Untuk stok cadangan dapur yang ringkas, manfaatkan pula <a href="/products/11">Wowin Pouch 600 gr</a> (Rp25.500) dan <a href="/products/12">Wowin Botol Plastik 625 ml</a> (Rp24.999).</p>

<h3 id="tabel-estimasi-hpp-horeca">Tabel Perbandingan SKU Unggulan HORECA, Nomor BPOM, dan Peruntukan Dapur</h3>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem; background-color: #ffffff; border: 1px solid #d1d5db;">
        <thead>
            <tr style="background-color: #166534; color: #ffffff;">
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Produk Unggulan HORECA</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Kemasan &amp; Harga Acuan</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Nomor BPOM RI MD</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Peruntukan Operasional Utama</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Kecap Manis Wowin</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Jirigen 6,2 Kg (Rp198.999) &amp; 26 Kg (Rp470.800)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">MD 257213002284</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Dapur hotel, katering korporat, menu panggang premium Garam Himalaya</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Rajaku Premium Gold</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Jirigen 6,2 Kg (Rp145.000)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">MD 257213032284</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Tumisan restoran Nusantara, marinasi daging, katering prasmanan</td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Kecap Manis Jangkar</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Jirigen 6,2 Kg (Rp124.500) &amp; 26 Kg (Rp229.800)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">MD 257213024284</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Warung sate, nasi goreng, bakaran seafood, dapur katering ekonomis</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Saos Cabe Tani &amp; Raja Tomat</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Jirigen 5,2 Kg (Rp22.650–Rp30.400) &amp; Ball 600g (Rp5.999)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">MD 256313058284 / MD 256513052284</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Saus cocolan prasmanan, gorengan, sosis bakar, isian botol pencet</td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Wowin Kaca 380g &amp; Cuka 150ml</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Botol Kaca 380g (Rp14.999) &amp; Cuka 150ml (Rp6.500)</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">MD 223771000400832 / MD 255713054284</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Penataan meja tamu depot soto, bakso, mie ayam, dan restoran keluarga</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="jaringan-distribusi-9-cabang">Jaringan 9 Kantor Cabang Resmi &amp; Strategi Pengadaan Terjadwal 2026</h2>

<p>Kelancaran rantai pasok merupakan pilar utama keandalan sebuah supplier bumbu dapur Horeca 2026 agar tim dapur tidak pernah menanggung risiko kehabisan stok saat menerima reservasi rombongan besar. PT Wowin Purnomo Putera mengoperasikan sembilan kantor cabang resmi di Trenggalek, Kediri, Madiun, Solo, Jogja, Cirebon, Kudus, Bogor, dan Serang untuk mempercepat proses pengantaran dari gudang regional terdekat.</p>

<p>Setiap cabang terintegrasi langsung dengan layanan digital My Wowin yang memudahkan bagian purchasing memeriksa katalog, menggabungkan pesanan jerigen dan botol meja, serta menjaga keteraturan arsip faktur. Anda juga dapat membaca panduan terpisah mengenai <a href="/artikels/grosir-kecap-botol-kaca-380g-murah-untuk-depot-resto">grosir kecap botol kaca 380g untuk depot dan resto</a>, <a href="/artikels/supplier-saos-bantal-600g-murah-untuk-pedagang-kuliner">pasokan saos bantal 600g</a>, <a href="/artikels/grosir-cuka-makan-150ml-murah-untuk-agen-toko-kuliner">grosir cuka makan 150 ml</a>, hingga cara transaksi via <a href="/artikels/aplikasi-grosir-sembako-termurah-untuk-belanja-toko">aplikasi grosir sembako My Wowin</a>.</p>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="alur-kerjasama-procurement">Alur Kemitraan Purchasing &amp; Pengadaan Rutin HORECA</h2>

<p>Menjalin kerja sama pasokan berkala bersama pabrik resmi tidak membutuhkan prosedur birokrasi yang rumit. Tim purchasing maupun pemilik usaha kuliner dapat memulai pengadaan rutin melalui empat langkah terstruktur berikut:</p>

<ol>
    <li><strong>Pemetaan Volume Konsumsi Bulanan:</strong> Hitung rata-rata pemakaian kecap jerigen, saus sambal, saus tomat, cuka makan, serta kebutuhan botol kaca meja per minggu agar jadwal pemesanan selaras dengan kapasitas gudang kering dapur.</li>
    <li><strong>Registrasi Akun &amp; Pemilihan Cabang Terdekat:</strong> Daftarkan profil usaha Anda di platform My Wowin dan pilih kantor cabang regional terdekat guna mendapatkan estimasi waktu tempuh pengiriman paling efisien.</li>
    <li><strong>Permintaan Penawaran B2B &amp; Aktivasi Mitra VIP:</strong> Hubungi admin grosir melalui WhatsApp resmi untuk berkonsultasi mengenai harga partai karton atau jerigen sekaligus mengaktifkan keanggotaan Mitra VIP berhadiah poin transaksi.</li>
    <li><strong>Penjadwalan Kirim &amp; Manajemen Stok FIFO:</strong> Atur jadwal pengiriman mingguan atau dua mingguan yang konsisten sambil menerapkan prinsip barang masuk pertama keluar pertama agar kesegaran rasa seluruh stok dapur tetap optimal.</li>
</ol>

<h2 id="faq-pengadaan-horeca">Pertanyaan Umum Seputar Pasokan Dapur Hotel, Restoran &amp; Katering (FAQ)</h2>

<h3>1. Apakah satu Purchase Order (PO) dapat mencampur jerigen dapur dengan botol kaca dan cuka meja?</h3>
<p>Sangat bisa. Tim purchasing bebas menggabungkan kecap jerigen 6,2 kg atau 26 kg, saos jerigen 5,2 kg, saos bantal 600g, cuka makan 150 ml, dan botol kaca 380g dalam satu pemesanan terpadu untuk menghemat biaya logistik pengiriman.</p>

<h3>2. Apakah tersedia dokumen BPOM RI dan sertifikat Halal untuk keperluan audit vendor hotel atau rumah sakit?</h3>
<p>Tersedia. Seluruh varian merek di bawah PT Wowin Purnomo Putera telah terdaftar resmi di BPOM RI MD dan tersertifikasi Halal BPJPH, dengan informasi registrasi yang tercetak jelas pada label maupun dapat diakses untuk kebutuhan verifikasi mitra pengadaan.</p>

<h3>3. Bagaimana tip menyimpan jerigen 6,2 kg atau 26 kg setelah segelnya dibuka agar mutu tetap terjaga?</h3>
<p>Setelah menuangkan isi secukupnya ke wadah saji atau botol pencet stasiun masak, pastikan tutup ulir putih jerigen dikencangkan kembali hingga rapat. Simpan di rak penyimpanan bahan kering yang bersih, sejuk, dan terhindar dari paparan langsung panas kompor.</p>

<h3>4. Bagaimana layanan pengiriman untuk restoran atau katering di luar kota kantor cabang?</h3>
<p>Selain pengantaran langsung dari sembilan wilayah cabang resmi (Trenggalek, Kediri, Madiun, Solo, Jogja, Cirebon, Kudus, Bogor, dan Serang), pemesanan partai besar ke luar kota maupun luar pulau juga dapat dikoordinasikan bersama admin WhatsApp resmi melalui jaringan ekspedisi terpercaya.</p>

<h2 id="kesimpulan">Kesimpulan</h2>

<p>Menekan biaya operasional dapur sekaligus mempertahankan standar rasa bintang lima menuntut dukungan mitra produksi yang tangguh dan transparan. Mengandalkan supplier bumbu dapur Horeca 2026 murah langsung pabrik dari PT Wowin Purnomo Putera memberi bisnis hotel, restoran, dan katering Anda kepastian stok lengkap dari dapur belakang hingga meja tamu, kualitas berizin BPOM RI serta Halal BPJPH, dan harga grosir tangan pertama yang menjaga daya saing usaha Anda.</p>

<div style="background: linear-gradient(135deg, #14532d 0%, #166534 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(20, 83, 45, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Siap Dapatkan Penawaran Harga Pabrik untuk Dapur Hotel, Resto &amp; Katering?</h3>
    <p style="color: #dcfce7; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Konsultasikan rencana pengadaan jerigen 5,2 kg, 6,2 kg, 26 kg, serta kondimen meja resmi bersama tim B2B PT Wowin Purnomo Putera sekarang juga.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20Grosir%20B2B%20Wowin%20Food%2C%20saya%20ingin%20minta%20penawaran%20pengadaan%20bumbu%20dapur%20HORECA%20langsung%20pabrik." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp B2B: 0851-4770-4793</a>
        <a href="/products" style="background-color: #ffffff; color: #14532d; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Jelajahi Katalog Produk My Wowin</a>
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
