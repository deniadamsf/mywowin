@extends('public.layouts.app')

@section('title', 'Terms of Service (Syarat dan Ketentuan) | My Wowin - PT Wowin Purnomo Putera')
@section('meta_description', 'Syarat dan Ketentuan resmi (Terms of Service) penggunaan aplikasi mobile Android My Wowin (com.wowinfood.mywowin) dan situs web mywowin.com milik PT Wowin Purnomo Putera.')
@section('canonical_url', url('/terms'))

@section('head')
<link rel="icon" href="{{ asset('images/lg-h.png') }}" type="image/png">
<style>
    html {
        scroll-behavior: smooth;
    }
    .tos-page {
        background-color: #f8f9f7;
        color: #1f2933;
    }
    .tos-section[id] {
        scroll-margin-top: 112px;
    }
    .tos-page a:focus-visible,
    .tos-page button:focus-visible {
        outline: 2px solid #0e6a24;
        outline-offset: 3px;
    }
    .tos-toc-link {
        display: block;
        padding: 0.5rem 0.75rem;
        border-left: 2px solid #e2e8e4;
        color: #475569;
        transition: color 150ms ease, border-color 150ms ease, background-color 150ms ease;
    }
    .tos-toc-link:hover {
        color: #0e6a24;
        border-left-color: #0e6a24;
        background-color: #f0f7f2;
    }
</style>
@endsection

@section('content')
<main id="main-content" class="tos-page">
    <header class="bg-[#0e6a24] text-white border-b border-[#0a4d1a]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 md:py-16">
            <nav aria-label="Breadcrumb" class="mb-6 text-xs tracking-wide text-green-100">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="{{ url('/') }}" class="underline hover:text-white">Beranda</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="text-white font-semibold">Terms of Service</li>
                </ol>
            </nav>
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-green-200 mb-3">
                Dokumen Hukum Resmi Aplikasi &amp; Web
            </p>
            <h1 class="text-3xl md:text-4xl font-bold tracking-tight text-white mb-4">
                Syarat dan Ketentuan Layanan (<span lang="en">Terms of Service</span>)
            </h1>
            <p class="text-sm md:text-base text-green-50 max-w-3xl leading-relaxed">
                Ketentuan resmi penggunaan aplikasi seluler Android <strong>My Wowin</strong> (ID Paket: <code class="bg-black/20 px-1.5 py-0.5 text-green-50">com.wowinfood.mywowin</code>) dan situs web resmi <strong>mywowin.com</strong> yang dikelola oleh <strong>PT Wowin Purnomo Putera</strong>.
            </p>
            <dl class="mt-8 pt-6 border-t border-white/20 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div>
                    <dt class="uppercase tracking-[0.12em] text-green-200">Penyelenggara / Trader</dt>
                    <dd class="mt-1 font-semibold text-white">PT Wowin Purnomo Putera (WOWIN FOOD)</dd>
                </div>
                <div>
                    <dt class="uppercase tracking-[0.12em] text-green-200">Berlaku Untuk</dt>
                    <dd class="mt-1 font-semibold text-white">Aplikasi My Wowin &amp; Web mywowin.com</dd>
                </div>
                <div>
                    <dt class="uppercase tracking-[0.12em] text-green-200">Pembaruan Terakhir</dt>
                    <dd class="mt-1 font-semibold text-white"><time datetime="2026-12-21">21 Desember 2026</time></dd>
                </div>
            </dl>
        </div>
    </header>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <aside class="lg:col-span-3 lg:sticky lg:top-24">
                <nav aria-label="Daftar Isi Syarat dan Ketentuan" class="bg-white border border-gray-200 p-5">
                    <h2 class="text-xs font-bold uppercase tracking-[0.15em] text-gray-500 mb-4">
                        Daftar Pasal
                    </h2>
                    <ol class="space-y-1 text-xs font-medium">
                        <li><a href="#identitas" class="tos-toc-link">1. Identitas Penyelenggara</a></li>
                        <li><a href="#ruang-lingkup" class="tos-toc-link">2. Ruang Lingkup &amp; Persetujuan</a></li>
                        <li><a href="#akun-mitra" class="tos-toc-link">3. Akun, Verifikasi &amp; Kemitraan</a></li>
                        <li><a href="#pemesanan-pembayaran" class="tos-toc-link">4. Pemesanan &amp; Pembayaran</a></li>
                        <li><a href="#pengiriman-klaim" class="tos-toc-link">5. Pengiriman &amp; Pemeriksaan Barang</a></li>
                        <li><a href="#pembatalan-refund" class="tos-toc-link">6. Pembatalan, Retur &amp; Pengembalian Dana</a></li>
                        <li><a href="#poin-promo" class="tos-toc-link">7. Poin Loyalitas &amp; Promo</a></li>
                        <li><a href="#haki-larangan" class="tos-toc-link">8. Kekayaan Intelektual &amp; Larangan</a></li>
                        <li><a href="#privasi-hapus-akun" class="tos-toc-link">9. Privasi &amp; Penghapusan Akun</a></li>
                        <li><a href="#tanggung-jawab" class="tos-toc-link">10. Batasan Tanggung Jawab &amp; Hukum</a></li>
                        <li><a href="#english-summary" class="tos-toc-link" lang="en">11. English Summary (Google Play)</a></li>
                        <li><a href="#kontak-resmi" class="tos-toc-link">12. Kontak Resmi</a></li>
                    </ol>
                </nav>
            </aside>

            <article class="lg:col-span-9 bg-white border border-gray-200 divide-y divide-gray-200">
                <section id="identitas" class="tos-section p-6 sm:p-10">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-4">
                        1. Identitas Penyelenggara (<span lang="en">Trader Information</span>)
                    </h2>
                    <p class="text-sm text-gray-700 leading-relaxed mb-5">
                        Layanan perdagangan elektronik <strong>My Wowin</strong> (aplikasi seluler Android <code>com.wowinfood.mywowin</code> yang tersedia di Google Play Store serta situs web <code>https://mywowin.com</code>) dioperasikan secara resmi oleh badan usaha berikut:
                    </p>
                    <dl class="border border-gray-200 divide-y divide-gray-200 text-sm">
                        <div class="grid grid-cols-1 sm:grid-cols-3 p-3.5 gap-2">
                            <dt class="font-semibold text-gray-900">Nama Perusahaan</dt>
                            <dd class="sm:col-span-2 text-gray-700">PT Wowin Purnomo Putera (WOWIN FOOD)</dd>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 p-3.5 gap-2">
                            <dt class="font-semibold text-gray-900">Distributor Resmi &amp; Pengelola Transaksi</dt>
                            <dd class="sm:col-span-2 text-gray-700">CV Asagi Raih Gemilang (Distributor Resmi Penjualan, Penerbitan Nota/Resi &amp; Penerima Pembayaran Ekosistem My Wowin)<br><span class="text-xs text-gray-600">NPWP: 1000 0000 1207 1847 &bull; Alamat Terdaftar: Dusun Duwet RT. 003 RW. 001, Ngetal, Pogalan, Kab. Trenggalek, Jawa Timur</span></dd>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 p-3.5 gap-2">
                            <dt class="font-semibold text-gray-900">Alamat Kantor &amp; Pabrik</dt>
                            <dd class="sm:col-span-2 text-gray-700">Jl. Raya No. KM 07, Duwet, Ngetal, Kec. Pogalan, Kab. Trenggalek, Jawa Timur 66371, Indonesia</dd>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 p-3.5 gap-2">
                            <dt class="font-semibold text-gray-900">Aplikasi &amp; Website Resmi</dt>
                            <dd class="sm:col-span-2 text-gray-700">My Wowin (<code>com.wowinfood.mywowin</code>) dan <a href="https://mywowin.com" class="text-[#0e6a24] underline font-medium">https://mywowin.com</a></dd>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 p-3.5 gap-2">
                            <dt class="font-semibold text-gray-900">Email Layanan Pelanggan</dt>
                            <dd class="sm:col-span-2 text-gray-700"><a href="mailto:cs@mywowin.com" class="text-[#0e6a24] underline font-medium">cs@mywowin.com</a> / <a href="mailto:admin@mywowin.com" class="text-[#0e6a24] underline font-medium">admin@mywowin.com</a></dd>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 p-3.5 gap-2">
                            <dt class="font-semibold text-gray-900">Telepon / WhatsApp Resmi</dt>
                            <dd class="sm:col-span-2 text-gray-700">+62 812-1066-00 / +62 812-1630-1220</dd>
                        </div>
                    </dl>
                </section>

                <section id="ruang-lingkup" class="tos-section p-6 sm:p-10">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-4">
                        2. Ruang Lingkup Layanan &amp; Persetujuan Pengguna
                    </h2>
                    <p class="text-sm text-gray-700 leading-relaxed mb-4">
                        Dengan mengunduh, mendaftar, mengakses, atau melakukan transaksi melalui aplikasi <strong>My Wowin</strong> maupun situs web <strong>mywowin.com</strong>, Anda menyatakan telah membaca, memahami, dan menyetujui untuk terikat oleh seluruh Syarat dan Ketentuan ini.
                    </p>
                    <ul class="list-disc pl-5 space-y-2 text-sm text-gray-700 leading-relaxed">
                        <li>Platform My Wowin memfasilitasi pemesanan eceran maupun grosir produk pangan dan bumbu masak resmi PT Wowin Purnomo Putera (merek Wowin, Rajaku, Jangkar, Cabe Tani, dan Raja Tomat).</li>
                        <li>Pengguna wajib berusia minimal 18 (delapan belas) tahun atau cakap hukum berdasarkan peraturan perundang-undangan yang berlaku, atau menggunakan layanan di bawah pengawasan orang tua atau wali yang sah.</li>
                        <li>Apabila Anda mendaftar atas nama toko, restoran, katering, koperasi, atau badan usaha, Anda menyatakan memiliki kewenangan yang sah untuk mengikat entitas usaha tersebut pada ketentuan ini.</li>
                    </ul>
                </section>

                <section id="akun-mitra" class="tos-section p-6 sm:p-10">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-4">
                        3. Pendaftaran Akun, Verifikasi OTP &amp; Keanggotaan Mitra
                    </h2>
                    <ul class="list-disc pl-5 space-y-2.5 text-sm text-gray-700 leading-relaxed">
                        <li>Pengguna wajib memberikan data yang benar, akurat, dan terkini saat mendaftar (nama lengkap, email aktif, nomor telepon/WhatsApp, kantor cabang terdekat, serta alamat pengiriman berjenjang yang valid).</li>
                        <li>Aktivasi akun baru memerlukan verifikasi kode OTP yang dikirim ke alamat email terdaftar.</li>
                        <li>Anda bertanggung jawab penuh menjaga kerahasiaan kata sandi, kode OTP, dan seluruh aktivitas transaksi yang dilakukan melalui akun Anda.</li>
                        <li>Status keanggotaan Mitra (tier <strong>Bronze, Silver, Gold, Platinum, dan Diamond</strong>) beserta hak diskon kuantitas karton berlaku setelah pengajuan kemitraan diverifikasi dan disetujui oleh Admin PT Wowin Purnomo Putera.</li>
                        <li>Kami berhak menangguhkan, membatasi, atau menonaktifkan akun yang terbukti memberikan data palsu, menyalahgunakan sistem, atau melanggar hukum yang berlaku.</li>
                    </ul>
                </section>

                <section id="pemesanan-pembayaran" class="tos-section p-6 sm:p-10">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-4">
                        4. Pemesanan, Harga &amp; Pembayaran
                    </h2>
                    <ul class="list-disc pl-5 space-y-2.5 text-sm text-gray-700 leading-relaxed">
                        <li>Harga produk (satuan pcs, karton, jerigen, maupun paket promo bundling) ditampilkan dalam mata uang Rupiah (IDR) dan dapat berubah sewaktu-waktu sesuai kebijakan pabrik tanpa memengaruhi pesanan yang telah dibayar dan dikonfirmasi.</li>
                        <li>Metode pembayaran yang tersedia mengikuti pengaturan aktif pada aplikasi (seperti Transfer Bank resmi, Bayar di Tempat / COD, atau konfirmasi WhatsApp sesuai cakupan layanan).</li>
                        <li>Pembayaran transfer bank atas transaksi di aplikasi dan situs web My Wowin diterima secara resmi oleh <strong>CV Asagi Raih Gemilang</strong> selaku Distributor Resmi produk PT Wowin Purnomo Putera melalui <strong>Bank BCA No. Rekening 3240831936 a.n. ASAGI RAIH GEMILANG CV</strong>.</li>
                        <li>Untuk pesanan dengan metode <strong>Transfer Bank</strong>, pengguna wajib mengunggah bukti transfer yang sah dalam batas waktu 24 jam sejak pesanan dibuat. Pesanan transfer yang belum mengunggah bukti pembayaran melewati batas waktu 24 jam dapat dibatalkan secara otomatis oleh sistem.</li>
                        <li>Pesanan yang telah mengunggah bukti pembayaran akan berstatus menunggu verifikasi dan tidak dibatalkan otomatis oleh sistem; proses verifikasi pelunasan sepenuhnya dilakukan oleh Admin PT Wowin Purnomo Putera. Apabila bukti pembayaran tidak valid atau ditolak, pengguna dapat mengunggah ulang bukti pembayaran yang benar.</li>
                    </ul>
                </section>

                <section id="pengiriman-klaim" class="tos-section p-6 sm:p-10">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-4">
                        5. Pengiriman, Ongkos Kirim &amp; Pemeriksaan Barang
                    </h2>
                    <ul class="list-disc pl-5 space-y-2.5 text-sm text-gray-700 leading-relaxed">
                        <li>Pengiriman barang dilakukan melalui armada distribusi resmi PT Wowin Purnomo Putera maupun jasa ekspedisi mitra resmi (seperti J&amp;T Express) sesuai alamat pengiriman yang dipilih saat checkout.</li>
                        <li>Ongkos kirim dihitung berdasarkan estimasi berat fisik pesanan, zonasi wilayah alamat tujuan, serta ketentuan voucher subsidi/potongan ongkir yang sedang aktif.</li>
                        <li>Pengguna wajib memastikan alamat pengiriman (provinsi, kabupaten/kota, kecamatan, desa/kelurahan, detail jalan, dan nomor telepon penerima) diisi secara benar dan dapat dihubungi.</li>
                        <li>Pembeli wajib memeriksa kelengkapan jumlah dan kondisi fisik barang pada saat barang diterima. Segala bentuk komplain atas kerusakan fisik atau ketidaksesuaian item wajib disampaikan melalui Customer Care maksimal 1x24 jam setelah paket diterima, disertai foto atau video pembukaan kemasan (<span lang="en">unboxing</span>).</li>
                    </ul>
                </section>

                <section id="pembatalan-refund" class="tos-section p-6 sm:p-10">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-4">
                        6. Pembatalan, Retur &amp; Pengembalian Dana (<span lang="en">Refund</span>)
                    </h2>
                    <ul class="list-disc pl-5 space-y-2.5 text-sm text-gray-700 leading-relaxed">
                        <li>Pesanan yang telah diproses pengemasan atau diserahkan ke ekspedisi tidak dapat dibatalkan sepihak tanpa persetujuan Admin.</li>
                        <li>Pengembalian barang (retur) atau pengembalian dana (<span lang="en">refund</span>) dapat diajukan apabila terjadi kekosongan stok dari pihak kami, kesalahan pengiriman produk, atau kerusakan produk saat diterima yang terverifikasi oleh tim Customer Care.</li>
                        <li>Apabila pesanan yang menggunakan potongan poin loyalitas dibatalkan sebelum diproses sesuai ketentuan sistem, poin loyalitas yang terpakai akan dikembalikan ke saldo akun pengguna secara otomatis.</li>
                    </ul>
                </section>

                <section id="poin-promo" class="tos-section p-6 sm:p-10">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-4">
                        7. Poin Loyalitas, Hadiah &amp; Promo Bundling
                    </h2>
                    <ul class="list-disc pl-5 space-y-2.5 text-sm text-gray-700 leading-relaxed">
                        <li>Program poin loyalitas harian, potongan transaksi dengan poin, serta penukaran hadiah reward berlaku khusus bagi akun aktif dan tidak dapat diuangkan atau dipindahtangankan ke akun lain.</li>
                        <li>Paket promo bundling dan voucher ongkos kirim berlaku selama periode promosi aktif serta selama persediaan masih tersedia.</li>
                        <li>PT Wowin Purnomo Putera berhak membatalkan perolehan poin atau transaksi promo yang terindikasi berasal dari penyalahgunaan sistem atau akun ganda.</li>
                    </ul>
                </section>

                <section id="haki-larangan" class="tos-section p-6 sm:p-10">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-4">
                        8. Hak Kekayaan Intelektual &amp; Larangan Penggunaan
                    </h2>
                    <p class="text-sm text-gray-700 leading-relaxed mb-4">
                        Seluruh hak cipta, merek dagang (termasuk Wowin, Rajaku, Jangkar, Cabe Tani, Raja Tomat, dan My Wowin), desain antarmuka, foto produk, teks katalog, serta perangkat lunak aplikasi merupakan milik sah PT Wowin Purnomo Putera dan dilindungi oleh hukum kekayaan intelektual.
                    </p>
                    <p class="text-sm text-gray-700 leading-relaxed mb-3">
                        Pengguna dilarang melakukan tindakan berikut saat menggunakan aplikasi atau website My Wowin:
                    </p>
                    <ul class="list-disc pl-5 space-y-2 text-sm text-gray-700 leading-relaxed">
                        <li>Mengunggah bukti pembayaran palsu, ulasan mengandung konten melanggar hukum/SARA, atau data identitas fiktif.</li>
                        <li>Melakukan rekayasa balik (<span lang="en">reverse engineering</span>), peretasan, pengambilan data otomatis secara ilegal, atau gangguan terhadap infrastruktur server.</li>
                        <li>Menggunakan merek, logo, atau materi visual PT Wowin Purnomo Putera secara komersial tanpa izin tertulis.</li>
                    </ul>
                </section>

                <section id="privasi-hapus-akun" class="tos-section p-6 sm:p-10">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-4">
                        9. Perlindungan Data Pribadi &amp; Penghapusan Akun
                    </h2>
                    <p class="text-sm text-gray-700 leading-relaxed mb-4">
                        Pengumpulan, pemrosesan, dan perlindungan data pribadi Anda diatur lebih rinci dalam <a href="{{ route('privacy.policy') }}" class="text-[#0e6a24] font-semibold underline">Kebijakan Privasi My Wowin</a> yang menjadi satu kesatuan tidak terpisahkan dari Syarat dan Ketentuan ini.
                    </p>
                    <p class="text-sm text-gray-700 leading-relaxed">
                        Anda berhak mengajukan permohonan penutupan dan penghapusan akun beserta data pribadi kapan saja melalui halaman resmi <a href="{{ route('account.delete.request') }}" class="text-[#0e6a24] font-semibold underline">Formulir Penghapusan Akun My Wowin</a>.
                    </p>
                </section>

                <section id="tanggung-jawab" class="tos-section p-6 sm:p-10">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-4">
                        10. Batasan Tanggung Jawab, Hukum yang Berlaku &amp; Perubahan
                    </h2>
                    <ul class="list-disc pl-5 space-y-2.5 text-sm text-gray-700 leading-relaxed">
                        <li>PT Wowin Purnomo Putera berupaya menjaga ketersediaan dan keandalan layanan secara berkelanjutan, namun tidak bertanggung jawab atas gangguan di luar kendali wajar (<span lang="en">force majeure</span>), gangguan jaringan operator seluler pengguna, maupun keterlambatan pihak ekspedisi di luar kendali kami.</li>
                        <li>Syarat dan Ketentuan ini diatur dan ditafsirkan berdasarkan hukum Negara Kesatuan Republik Indonesia. Setiap perselisihan yang timbul akan diupayakan penyelesaiannya secara musyawarah terlebih dahulu sebelum ditempuh melalui jalur hukum yang berwenang.</li>
                        <li>Kami dapat memperbarui Syarat dan Ketentuan ini dari waktu ke waktu untuk menyesuaikan perkembangan fitur layanan maupun ketentuan hukum yang berlaku. Tanggal pembaruan terbaru akan selalu dicantumkan di bagian atas halaman ini.</li>
                    </ul>
                </section>

                <section id="english-summary" lang="en" class="tos-section p-6 sm:p-10 bg-[#fafbf9]">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-4">
                        11. English Summary (Terms of Service for My Wowin App)
                    </h2>
                    <p class="text-sm text-gray-700 leading-relaxed mb-4">
                        These Terms of Service govern your access to and use of the <strong>My Wowin</strong> Android application (package ID: <code>com.wowinfood.mywowin</code>) and the official website <strong>https://mywowin.com</strong>, operated by <strong>PT Wowin Purnomo Putera (WOWIN FOOD)</strong>, Jl. Raya No. KM 07, Duwet, Ngetal, Kec. Pogalan, Kab. Trenggalek, East Java 66371, Indonesia.
                    </p>
                    <ul class="list-disc pl-5 space-y-2 text-sm text-gray-700 leading-relaxed">
                        <li><strong>Eligibility &amp; Accounts:</strong> Users must be at least 18 years old (or have legal guardian consent), verify their account via email OTP, and keep login credentials confidential.</li>
                        <li><strong>Orders &amp; Payments:</strong> All product orders (retail and wholesale) are priced in Indonesian Rupiah (IDR). Sales distribution, invoice/receipt issuance, and bank transfer payments on My Wowin are managed by authorized distributor <strong>CV Asagi Raih Gemilang</strong> (Bank BCA 3240831936). Bank transfer orders without uploaded payment proof within 24 hours may be automatically canceled; once payment proof is uploaded, orders remain pending admin verification.</li>
                        <li><strong>Shipping &amp; Claims:</strong> Orders are fulfilled via PT Wowin Purnomo Putera's official fleet or partnered carriers (such as J&amp;T Express). Damaged or incorrect deliveries must be reported within 24 hours of receipt with unboxing evidence.</li>
                        <li><strong>Privacy &amp; Account Deletion:</strong> Personal data handling is detailed in our <a href="{{ route('privacy.policy') }}" class="text-[#0e6a24] font-semibold underline">Privacy Policy</a>, and users may request account deletion at any time via <a href="{{ route('account.delete.request') }}" class="text-[#0e6a24] font-semibold underline">https://mywowin.com/delete-account</a>.</li>
                        <li><strong>Governing Law &amp; Contact:</strong> These terms are governed by the laws of the Republic of Indonesia. For inquiries or support, contact <a href="mailto:cs@mywowin.com" class="text-[#0e6a24] font-semibold underline">cs@mywowin.com</a>.</li>
                    </ul>
                </section>

                <section id="kontak-resmi" class="tos-section p-6 sm:p-10">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-3">
                        12. Kontak Resmi &amp; Layanan Pelanggan
                    </h2>
                    <p class="text-sm text-gray-700 leading-relaxed mb-6">
                        Jika Anda memiliki pertanyaan terkait Syarat dan Ketentuan ini, transaksi pesanan, atau kepatuhan layanan aplikasi My Wowin, silakan hubungi tim resmi PT Wowin Purnomo Putera:
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <a href="mailto:cs@mywowin.com" class="inline-flex items-center justify-center px-5 py-3 bg-[#0e6a24] hover:bg-[#0a4d1a] text-white text-xs font-semibold uppercase tracking-[0.12em] transition-colors">
                            Email: cs@mywowin.com
                        </a>
                        <a href="https://wa.me/62812106600" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center px-5 py-3 border border-gray-900 text-gray-900 hover:bg-gray-900 hover:text-white text-xs font-semibold uppercase tracking-[0.12em] transition-colors">
                            WhatsApp: 0812-1066-00
                        </a>
                        <a href="{{ route('privacy.policy') }}" class="inline-flex items-center justify-center px-5 py-3 border border-gray-300 text-gray-700 hover:border-[#0e6a24] hover:text-[#0e6a24] text-xs font-semibold uppercase tracking-[0.12em] transition-colors">
                            Kebijakan Privasi
                        </a>
                    </div>
                </section>
            </article>
        </div>
    </div>
</main>
@endsection
