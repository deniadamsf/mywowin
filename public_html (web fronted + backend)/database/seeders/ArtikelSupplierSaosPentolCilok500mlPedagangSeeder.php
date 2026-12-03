<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\User;

class ArtikelSupplierSaosPentolCilok500mlPedagangSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('role', 'superadmin')
            ->orWhere('role', 'admin')
            ->first();

        $userId = $adminUser ? $adminUser->id : 24;

        $judul = 'Supplier Saos Pentol Cilok 500ml Murah untuk Pedagang';
        $slug = 'supplier-saos-pentol-cilok-500ml-murah-untuk-pedagang';

        $coverPath = 'foto_artikel/cover-supplier-saos-pentol-cilok-500ml-murah-untuk-pedagang.jpg';
        $bodyImage1 = 'foto_artikel/paket-bumbu-gerobak-pentol-cilok-500ml-cabe-tani-jangkar-rajaku.jpg';
        $bodyImage2 = 'foto_artikel/stok-grosir-karton-saos-500ml-cabe-tani-raja-tomat-pedagang.jpg';

        $fotoArtikel = [
            $coverPath,
            $bodyImage1,
            $bodyImage2,
        ];

        $blokText1 = <<<'HTML'
<p>Supplier saos pentol cilok 500ml murah untuk pedagang langsung dari pabrik resmi PT Wowin Purnomo Putera membantu penjual jajanan keliling, gerobak sekolah, dan stan UMKM mendapatkan saos merah kental gurih berizin BPOM dengan modal harian hemat. Kemasan botol plastik 500 ml yang kokoh sangat praktis dibawa berjualan setiap hari.</p>

<p>Dalam bisnis jajanan kaki lima seperti pentol daging, cilok kenyal, siomay tusuk, tahu walik, maupun cireng isi, kelezatan saus cocolan merupakan kunci utama yang membuat pembeli kembali membeli. Sebaik apa pun tekstur adonan pentol dan cilok yang Anda kukus, siraman saus yang terlalu encer atau beraroma asam menyengat akan langsung menurunkan minat pelanggan.</p>

<p>Kemasan botol plastik ukuran 500 ml berulir antiselip menjadi solusi favorit pedagang pemula hingga gerobak berpengalaman. Ukurannya pas digenggam, mudah dibuka-tutup saat melayani antrean pembeli, tidak mudah pecah ketika terguncang di atas motor keliling, serta hemat ruang di dalam etalase kaca gerobak.</p>

<div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 20px 24px; margin: 24px 0;">
    <p style="font-weight: 700; color: #14532d; margin-top: 0; margin-bottom: 12px; font-size: 1.05rem;">Daftar Isi Panduan Pasokan Saos 500ml untuk Usaha Pentol &amp; Cilok:</p>
    <ul style="margin-bottom: 0; line-height: 1.8;">
        <li><a href="#alasan-saos-botol-500ml-bpom" style="color: #15803d; text-decoration: none;">Mengapa Pedagang Jajanan Wajib Memilih Saos Botol 500ml Berizin BPOM?</a></li>
        <li><a href="#keunggulan-saos-500ml-wowin" style="color: #15803d; text-decoration: none;">6 Keunggulan Saos Cabe Tani &amp; Raja Tomat 500ml Produksi Wowin Food</a></li>
        <li><a href="#resep-racikan-dan-pilihan-produk" style="color: #15803d; text-decoration: none;">Tips Racikan Saos Pentol Cilok Legendaris &amp; Paket Lengkap Gerobak</a></li>
        <li><a href="#tabel-simulasi-hpp-pentol-cilok" style="color: #15803d; text-decoration: none;">Tabel Perbandingan Varian Saos &amp; Estimasi Modal Kondimen Harian</a></li>
        <li><a href="#jaringan-cabang-my-wowin" style="color: #15803d; text-decoration: none;">Jaringan 9 Cabang Resmi &amp; Kemudahan Belanja Stok via My Wowin</a></li>
        <li><a href="#cara-pesan-grosir-pedagang" style="color: #15803d; text-decoration: none;">Langkah Praktis Belanja Kartonan Langsung Pabrik untuk Pedagang</a></li>
        <li><a href="#faq-saos-pentol-cilok" style="color: #15803d; text-decoration: none;">Pertanyaan Umum Seputar Saos Botol 500ml Pentol &amp; Cilok (FAQ)</a></li>
    </ul>
</div>

<h2 id="alasan-saos-botol-500ml-bpom">Mengapa Pedagang Jajanan Wajib Memilih Supplier Saos Pentol Cilok Berizin BPOM?</h2>

<p>Sebagian pedagang jajanan jalanan masih tergoda membeli saus curah tanpa merek di pasar tradisional demi menghemat beberapa ribu rupiah. Padahal, saus curah ilegal kerap terpisah antara air dan patinya di dalam botol pencet, meninggalkan rasa getir yang memicu batuk pada anak sekolah, serta rentan terkena penertiban keamanan pangan di lingkungan kantin maupun area publik.</p>

<p>Beralih ke pasokan resmi dari fasilitas produksi PT Wowin Purnomo Putera memberi ketenangan jangka panjang bagi reputasi lapak Anda. Varian <a href="/products/42">Saos Cabe Tani 500 ml</a> tercatat dengan izin resmi BPOM RI MD 256313014284, sedangkan <a href="/products/37">Saos Raja Tomat Botol 500 ml</a> juga terdaftar resmi di <a href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Badan Pengawas Obat dan Makanan (BPOM RI)</a> serta bersertifikat dari <a href="https://halal.go.id/" target="_blank" rel="noopener noreferrer">Badan Penyelenggara Jaminan Produk Halal (BPJPH)</a>.</p>
HTML;

        $blokText2 = <<<'HTML'
<h2 id="keunggulan-saos-500ml-wowin">6 Keunggulan Wowin Food sebagai Supplier Saos Pentol Cilok 500ml Murah untuk Pedagang</h2>

<p>Diproduksi melalui pengawasan mutu Cara Produksi Pangan Olahan yang Baik (CPPOB) sejak tahun 1997 di Kabupaten Trenggalek, Jawa Timur, lini saus botol 500 ml PT Wowin Purnomo Putera menawarkan enam keunggulan nyata bagi pelaku usaha pentol, cilok, dan aneka gorengan:</p>

<ol>
    <li><strong>Tekstur Kental Stabil Menempel Sempurna di Pentol &amp; Cilok:</strong> Melalui proses pemasakan dan homogenisasi modern, cairan saus tidak gampang pecah atau mengencer meski terpapar uap panas dandang kukusan seharian, sehingga tetap melapisi pentol dengan cantik di dalam plastik atau mika.</li>
    <li><strong>Perpaduan Pedas Gurih Bawang Putih &amp; Manis-Asam Tomat Segar:</strong> Saos Cabe Tani membawa aroma bawang putih gurih dan sensasi pedas mantap, sementara Saos Raja Tomat menghadirkan warna merah cerah segar dengan keseimbangan rasa manis-asam yang disukai anak-anak maupun dewasa.</li>
    <li><strong>Botol Plastik Berulir Kuat, Ringan, &amp; Anti-Pecah:</strong> Desain lekuk ulir horizontal memudahkan genggaman tangan saat menuang cepat di tengah ramainya pembeli, sekaligus aman dibawa berkeliling menggunakan gerobak dorong maupun motor tanpa khawatir risiko botol pecah.</li>
    <li><strong>Harga Grosir Pabrik Paket 1 Karton Isi 30 Botol:</strong> Dengan harga acuan katalog satuan Rp6.999 per botol 500 ml dan potongan grosir khusus pembelian karton isi 30 pcs, modal saus per porsi jajanan tetap sangat rendah sehingga keuntungan harian pedagang terjaga maksimal.</li>
    <li><strong>Legalitas Lengkap BPOM RI MD &amp; Halal BPJPH Tercetak Jelas:</strong> Identitas produsen PT Wowin Purnomo Putera, kode produksi, tanggal kedaluwarsa, nomor BPOM RI, serta logo Halal tercetak rapi pada etiket botol sehingga menumbuhkan rasa percaya orang tua dan pembeli di sekitar sekolah.</li>
    <li><strong>Pasokan Stabil via 9 Cabang Resmi &amp; Poin Mitra VIP:</strong> Ketersediaan stok pabrik yang kontinyu mencegah kelangkaan barang saat momen ramai seperti pasar malam, acara sekolah, maupun bulan puasa, sekaligus mengumpulkan poin hadiah Mitra VIP setiap kali belanja ulang.</li>
</ol>

<p>Kualitas rasa yang konsisten dan harga tangan pertama inilah yang menjadikan layanan supplier saos pentol cilok 500ml dari PT Wowin Purnomo Putera banyak dipilih pedagang UMKM maupun agen sembako daerah. Kenali lebih dekat reputasi fasilitas produksinya pada profil <a href="/artikels/pabrik-kecap-manis-trenggalek-terbaik-resmi-sejak-tahun-1997">pabrik resmi di Trenggalek sejak tahun 1997</a>.</p>
HTML;

        $blokText3 = <<<'HTML'
<h2 id="resep-racikan-dan-pilihan-produk">Tips Racikan Saos Pentol Cilok Legendaris &amp; Paket Lengkap Gerobak</h2>

<p>Salah satu rahasia gerobak pentol dan cilok yang selalu antre pembeli terletak pada racikan saus campuran yang seimbang antara pedas, gurih, dan sedikit manis segar. Banyak pedagang sukses mengombinasikan <a href="/products/42">Saos Cabe Tani 500 ml</a> dengan <a href="/products/37">Saos Raja Tomat Botol 500 ml</a> menggunakan perbandingan 2:1 untuk segmen pembeli umum, atau rasio 1:1 khusus lapak dekat sekolah dasar agar pedasnya ramah bagi anak-anak.</p>

<p>Untuk menghasilkan saus siraman yang lebih harum dan lumer di lidah, Anda dapat mengencerkan sedikit racikan kedua saus tersebut memakai air matang hangat secukupnya sambil menambahkan cincangan bawang putih goreng halus. Jangan lupa melengkapi gerobak Anda dengan kecap manis ukuran seragam yang ekonomis seperti <a href="/products/47">KM Jangkar Merah Botol 500 ml</a> (Rp9.999, 1 karton isi 20 pcs), <a href="/products/26">Rajaku Premium Gold 500 ml</a> (Rp9.100), atau <a href="/products/54">Rajaku Hijau 500 ml</a> (Rp14.300), serta <a href="/products/35">Cuka Makan Rajaku 150 ml</a> (Rp6.500) bagi penjual cilok kuah dan pentol bakso.</p>

<p>Apabila volume penjualan harian gerobak Anda terus melonjak hingga puluhan kilogram adonan per hari, PT Wowin Purnomo Putera juga menyediakan pilihan kemasan isi ulang yang jauh lebih ekonomis untuk mengisi botol pencet. Anda dapat menambahkan <a href="/products/40">Saos Cabe Tani Ball 600 gr</a> (Rp5.999, 1 karton isi 12 pcs), paket karton <a href="/products/41">Saos Cabe Tani Dos</a>, <a href="/products/36">Saos Raja Tomat Ball 600 gr</a> (Rp5.999), <a href="/products/53">Saos Raja Tomat Dus</a>, hingga kemasan curah higienis <a href="/products/44">Saos Cabe Tani Jirigen 5,2 Kg</a> (Rp30.400) dan <a href="/products/39">Raja Tomat Jirigen 5,2 Kg</a> (Rp22.650).</p>

<h3>Manajemen Stok Karton Harian agar Modal Pedagang Cepat Berputar</h3>
<p>Pedagang pentol dan cilok keliling yang rata-rata menghabiskan dua hingga tiga botol saus per hari cukup menyetok satu hingga dua karton isi 30 botol setiap dua pekan agar ruang penyimpanan di rumah tetap lega. Sistem rotasi stok masuk pertama dipakai pertama membantu menjaga warna saus selalu merah cerah segar dan mencegah kehabisan stok mendadak ketika hujan reda dan pembeli berdatangan serentak.</p>

<h3 id="tabel-simulasi-hpp-pentol-cilok">Tabel Perbandingan Varian Saos &amp; Estimasi Modal Kondimen Harian</h3>

<div style="overflow-x: auto; margin: 24px 0;">
    <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem; background-color: #ffffff; border: 1px solid #d1d5db;">
        <thead>
            <tr style="background-color: #166534; color: #ffffff;">
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Varian Produk Resmi</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Isi Partai Karton</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Harga Acuan Katalog</th>
                <th style="padding: 12px 14px; text-align: left; border: 1px solid #15803d;">Fungsi Utama di Gerobak Pentol &amp; Cilok</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Saos Cabe Tani 500 ml</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">1 Karton isi 30 botol</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp6.999 / botol</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Saus utama pedas gurih bawang putih untuk pentol, cilok, siomay</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Saos Raja Tomat 500 ml</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">1 Karton isi 30 botol</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp6.999 / botol</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Penyeimbang rasa manis-asam &amp; saus pentol anak sekolah</td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Saos Ball 600 gr (Cabe / Tomat)</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">1 Karton isi 12 bantal</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp5.999 / ball</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Isi ulang botol pencet super hemat &amp; racikan saus cocolan</td>
            </tr>
            <tr style="background-color: #f9fafb;">
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>Saos Jirigen 5,2 Kg</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Satuan jerigen higienis</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp22.650 – Rp30.400</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Usaha cilok multi-gerobak, katering jajanan, stan pasar malam</td>
            </tr>
            <tr>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;"><strong>KM Jangkar / Rajaku 500 ml</strong></td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">1 Karton isi 20 botol</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Rp9.100 – Rp14.300</td>
                <td style="padding: 12px 14px; border: 1px solid #e5e7eb;">Pasangan kecap manis gurih untuk cilok bumbu kacang &amp; pentol kuah</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 id="jaringan-cabang-my-wowin">Jaringan 9 Cabang Resmi &amp; Kemudahan Belanja Stok via Aplikasi My Wowin</h2>

<p>Memiliki akses mudah menuju supplier saos pentol cilok 500ml yang dekat dari lokasi usaha membantu pedagang menghemat biaya ongkos kirim dan mempercepat perputaran modal harian. PT Wowin Purnomo Putera mengoperasikan sembilan kantor cabang distribusi resmi di Trenggalek, Kediri, Madiun, Solo, Jogja, Cirebon, Kudus, Bogor, dan Serang.</p>

<p>Melalui platform situs web dan aplikasi Android My Wowin, pedagang pentol maupun pemilik toko bahan jajanan dapat langsung memesan variasi saus, kecap, hingga cuka dalam satu keranjang belanja. Pelajari lebih lanjut referensi produk pelengkap lainnya pada panduan <a href="/artikels/supplier-saos-bantal-600g-murah-untuk-pedagang-kuliner">pasokan saos bantal 600g untuk pedagang kuliner</a>, <a href="/artikels/grosir-kecap-botol-plastik-500-ml-murah-untuk-toko-agen">grosir kecap botol plastik 500 ml</a>, <a href="/artikels/grosir-cuka-makan-150ml-murah-untuk-agen-toko-kuliner">grosir cuka makan 150 ml</a>, serta tata cara kulakan hemat via <a href="/artikels/aplikasi-grosir-sembako-termurah-untuk-belanja-toko">aplikasi grosir sembako My Wowin</a>.</p>
HTML;

        $blokText4 = <<<'HTML'
<h2 id="cara-pesan-grosir-pedagang">Langkah Praktis Belanja Kartonan Langsung Pabrik untuk Pedagang &amp; Agen</h2>

<p>Baik Anda pemilik satu gerobak pentol yang ingin menyetok kebutuhan sebulan maupun agen bumbu yang memasok puluhan penjual cilok keliling, proses pemesanan langsung ke jaringan pabrik PT Wowin Purnomo Putera sangat praktis:</p>

<ol>
    <li><strong>Registrasi Akun &amp; Pilih Cabang Terdekat:</strong> Daftar akun di mywowin.com atau aplikasi My Wowin di Play Store, kemudian pilih satu dari sembilan kantor cabang resmi terdekat dengan kota usaha Anda.</li>
    <li><strong>Tentukan Rasio Stok Saos &amp; Pelengkap:</strong> Pilih jumlah karton Saos Cabe Tani 500 ml (isi 30 botol/karton) dan Saos Raja Tomat 500 ml sesuai selera pembeli sekitar, lalu tambahkan kecap manis 500 ml atau cuka makan 150 ml.</li>
    <li><strong>Minta Daftar Harga Dus via WhatsApp Grosir:</strong> Hubungi admin grosir resmi untuk memperoleh penawaran harga karton terbaru serta mendaftarkan akun ke program Mitra VIP berhadiah poin transaksi.</li>
    <li><strong>Pengiriman Rapi &amp; Siap Pakai di Lapak:</strong> Pesanan dikemas dalam dus karton bergelombang pabrik yang kokoh dan dikirimkan sesuai jadwal armada cabang atau layanan ekspedisi antarkota pilihan Anda.</li>
</ol>

<h2 id="faq-saos-pentol-cilok">Pertanyaan Umum Seputar Saos Botol 500ml Pentol &amp; Cilok (FAQ)</h2>

<h3>1. Berapa jumlah botol dalam satu karton Saos Cabe Tani dan Raja Tomat 500 ml?</h3>
<p>Setiap satu karton resmi <a href="/products/42">Saos Cabe Tani 500 ml</a> maupun <a href="/products/37">Saos Raja Tomat Botol 500 ml</a> berisi tepat 30 botol plastik bersegel pabrik, sehingga sangat ringkas dan hemat saat dibeli sekaligus untuk kebutuhan operasional bulanan.</p>

<h3>2. Apa perbedaan peran Saos Cabe Tani dan Saos Raja Tomat pada jajanan cilok?</h3>
<p>Saos Cabe Tani menonjolkan karakter pedas gurih dengan aroma bawang putih yang kuat untuk pencinta pedas, sedangkan Saos Raja Tomat memberi warna merah cerah segar dan rasa manis-asam seimbang yang ideal sebagai bahan campuran agar saus pentol terasa lebih mantap dan tidak sepihak pedas saja.</p>

<h3>3. Bagaimana cara menjaga botol saos di gerobak keliling tetap bersih dan segar?</h3>
<p>Usahakan meletakkan botol saus di sisi etalase yang teduh dari terik matahari langsung, selalu kencangkan tutup ulir merah setiap selesai menuang, serta bersihkan bibir mulut botol memakai tisu bersih pada akhir jam berjualan agar tidak ada sisa saus mengering.</p>

<h3>4. Bisakah pedagang memesan campur antara botol 500 ml, bantal 600g, kecap, dan cuka makan?</h3>
<p>Sangat bisa. Pedagang kuliner maupun agen sembako dapat menggabungkan seluruh varian merek PT Wowin Purnomo Putera dalam satu transaksi pemesanan sehingga biaya logistik lebih hemat dan stok gerobak selalu lengkap.</p>

<h2 id="kesimpulan">Kesimpulan</h2>

<p>Membangun usaha pentol dan cilok yang laris manis tidak hanya bergantung pada resep adonan, melainkan juga pada mutu saus cocolan yang kental, lezat, dan aman dikonsumsi setiap hari. Bermitra bersama PT Wowin Purnomo Putera sebagai supplier saos pentol cilok 500ml murah untuk pedagang memastikan lapak Anda selalu mendapat pasokan Saos Cabe Tani serta Saos Raja Tomat berizin BPOM RI dan Halal BPJPH dengan harga pabrik paling menguntungkan.</p>

<div style="background: linear-gradient(135deg, #14532d 0%, #166534 100%); color: #ffffff; padding: 28px 32px; border-radius: 16px; margin-top: 32px; text-align: center; box-shadow: 0 10px 25px -5px rgba(20, 83, 45, 0.25);">
    <h3 style="color: #ffffff; margin-top: 0; font-size: 1.4rem; margin-bottom: 12px;">Dapatkan Harga Grosir Karton Saos Cabe Tani &amp; Raja Tomat 500ml Sekarang!</h3>
    <p style="color: #dcfce7; margin-bottom: 24px; font-size: 1.02rem; line-height: 1.6;">Hubungi tim grosir resmi PT Wowin Purnomo Putera untuk meminta daftar harga dus isi 30 botol, paket kecap 500ml, dan aktivasi akun Mitra VIP bagi pedagang kuliner maupun agen.</p>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;">
        <a href="https://wa.me/6285147704793?text=Halo%20Tim%20Grosir%20Wowin%20Food%2C%20saya%20ingin%20tanya%20harga%20grosir%20karton%20Saos%20Cabe%20Tani%20dan%20Raja%20Tomat%20500ml%20untuk%20usaha%20pentol%20cilok." target="_blank" rel="noopener noreferrer" style="background-color: #22c55e; color: #ffffff; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Hubungi WhatsApp Grosir: 0851-4770-4793</a>
        <a href="/products/42" style="background-color: #ffffff; color: #14532d; font-weight: 700; padding: 14px 28px; border-radius: 9999px; text-decoration: none; display: inline-block;">Lihat Saos Cabe Tani 500ml</a>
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
