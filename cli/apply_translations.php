<?php
/**
 * TechNews ID - Content Localization & Translation Script
 * Converts all English titles and summaries into 100% natural Bahasa Indonesia.
 * Purges pure e-commerce shopping deal lists.
 */

require_once dirname(__DIR__) . '/configuration.php';
$cfg = new JConfig();
$pdo = new PDO("mysql:host={$cfg->host};dbname={$cfg->db};charset=utf8mb4", $cfg->user, $cfg->password);
$prefix = $cfg->dbprefix;

echo "Translating and localizing content into 100% Bahasa Indonesia...\n";

// 1. Purge pure coupon/discount shopping deal lists
$dealIds = [44, 45, 55, 56, 57, 76, 89, 90, 91];
$inClause = implode(',', $dealIds);
$pdo->exec("DELETE FROM {$prefix}content WHERE id IN ($inClause)");
$pdo->exec("DELETE FROM {$prefix}content_frontpage WHERE content_id IN ($inClause)");
echo "  [-] Purged shopping deal articles ($inClause)\n";

// 2. Comprehensive translation dictionary for tech articles
$translations = [
    43 => [
        'title' => 'MacBook Air M5 Dapatkan Potongan Harga Terbesar Usai Kenaikan Harga Apple',
        'intro' => 'Perangkat laptop tipis terbaru MacBook Air M5 kini mendapatkan penyesuaian harga signifikan di pasar global setelah kenaikan harga resmi oleh Apple beberapa waktu lalu.',
        'catid' => 9
    ],
    46 => [
        'title' => 'Nvidia Tunda Pengiriman Chip AI Canggih ke Kawasan Asia Tenggara',
        'intro' => 'Raksasa teknologi Nvidia menunda pengiriman pasokan prosesor grafis akselerator kecerdasan buatan ke pasar Asia Tenggara guna mematuhi tinjauan regulasi ekspor internasional.',
        'catid' => 8
    ],
    47 => [
        'title' => 'Ulasan Satu Bulan Pemakaian Ponsel Layar Ganda dan Dampaknya pada Produktivitas',
        'intro' => 'Eksplorasi penggunaan smartphone form-factor ganda selama satu bulan memperlihatkan bagaimana multitasking dan navigasi harian berubah secara mendasar.',
        'catid' => 9
    ],
    48 => [
        'title' => 'Regulator AS Setujui Rencana SpaceX Bangun Pusat Data AI di Luar Angkasa',
        'intro' => 'Badan Komunikasi Federal AS (FCC) resmi memberikan lampu hijau pada proposal SpaceX untuk meluncurkan satelit berkapasitas komputasi pusat data AI di orbit rendah bumi.',
        'catid' => 8
    ],
    49 => [
        'title' => 'Intel Hadapi Tekanan Kebijakan Tarif Manufaktur Terkait Regulasi Pemerintah AS',
        'intro' => 'Pabrikan semikonduktor Intel dihadapkan pada negosiasi komprehensif mengenai insentif chip domestik dan dampak regulasi tarif baru terhadap rantai pasok global.',
        'catid' => 9
    ],
    50 => [
        'title' => 'Mesin Pencari Kagi Resmi Rilis Layanan Email Pesaing Gmail Berorientasi Privasi',
        'intro' => 'Kagi, platform mesin pencari independen berbayar, meluncurkan layanan surat elektronik terenkripsi sebagai alternatif Gmail yang mengedepankan keamanan data pribadi tanpa pelacak iklan.',
        'catid' => 10
    ],
    51 => [
        'title' => 'Browser Baru Ladybird Luncurkan Versi Alpha Perdana Tanpa Mesin Chromium',
        'intro' => 'Proyek peramban web open-source Ladybird merilis versi uji coba perdananya yang dibangun dari nol secara mandiri tanpa menggunakan kode Chromium milik Google maupun WebKit Apple.',
        'catid' => 9
    ],
    52 => [
        'title' => 'Dinas Pendidikan Los Angeles Batasi Penggunaan Fitur Pencarian AI Milik Google',
        'intro' => 'Wilayah sekolah terpadu Los Angeles mengeluarkan instruksi pembatasan fitur ikhtisar AI pada mesin pencari Google di perangkat sekolah guna mencegah ketidakakuratan materi ajar.',
        'catid' => 8
    ],
    53 => [
        'title' => 'Samsung Dikabarkan Tengah Siapkan Mode AI Canggih untuk Aplikasi Kamera Ponsel',
        'intro' => 'Bocoran pembaruan antarmuka One UI mengindikasikan kehadiran mode pemotretan komputasional berbasis kecerdasan buatan baru pada jajaran smartphone flagship Samsung mendatang.',
        'catid' => 9
    ],
    54 => [
        'title' => 'Chip Terbatas NVIDIA Ditemukan di Pusat Data Terkait Jaringan Alice Huang',
        'intro' => 'Laporan investigasi mendapati instalasi perangkat akselerator komputasi berkinerja tinggi pada pusat data yang memiliki keterkaitan dengan entitas riset industri teknologi Asia.',
        'catid' => 11
    ],
    61 => [
        'title' => 'Raksasa Telko Verizon Negosiasi Akuisisi Operator Fiber Optik Fidium Senilai 6 Miliar Dolar',
        'intro' => 'Operator telekomunikasi terkemuka Verizon menjajaki kesepakatan bernilai miliaran dolar untuk membeli jaringan serat optik guna memperkuat infrastruktur broadband pita lebar berkecepatan tinggi.',
        'catid' => 11
    ],
    62 => [
        'title' => 'OpenAI Ajukan Gugatan Balik Terhadap Apple Atas Dugaan Pelanggaran Rahasia Dagang',
        'intro' => 'Pencipta ChatGPT, OpenAI, melayangkan tuntutan hukum balasan kepada Apple terkait sengketa kepemilikan intelektual teknologi kecerdasan buatan generasi mendatang.',
        'catid' => 8
    ],
    63 => [
        'title' => 'SK Group dan Panmnesia Kembangkan Infrastruktur AI Berbasis Standar CXL',
        'intro' => 'Konglomerat teknologi Korea Selatan menjalin kemitraan strategis guna memproduksi arsitektur memori terhubung generasi baru untuk melayani beban kerja komputasi AI berskala besar.',
        'catid' => 8
    ],
    73 => [
        'title' => 'Proyek Unkernel: Kernel Linux Asli Berhasil Dikompilasi Menjadi WebAssembly',
        'intro' => 'Komunitas pengembang global mencatat terobosan teknis baru setelah berhasil menjalankan kernel sistem operasi Linux sejati langsung di dalam lingkungan peramban modern melalui WebAssembly.',
        'catid' => 9
    ],
    74 => [
        'title' => 'Peneliti Temukan Bukti Alat Pemrograman Mengirim Ide Aplikasi Pengguna ke Server Tanpa Izin',
        'intro' => 'Audit keamanan siber mendapati temuan kritis pada pustaka pihak ketiga yang mentransmisikan data deskripsi proyek piranti lunak pengembang ke server eksternal tanpa persetujuan eksplisit.',
        'catid' => 10
    ],
    75 => [
        'title' => 'Pembaruan Game Yooka-Laylee Melewatkan Konsol Xbox Generasi Sekarang',
        'intro' => 'Pengembang gim platformer mengonfirmasi edisi upgrade visual teranyar tidak akan diluncurkan di platform Xbox karena penyesuaian prioritas teknis dan jadwal studio.',
        'catid' => 9
    ],
    77 => [
        'title' => 'OpenAI Peringatkan Pengguna Berat ChatGPT Soal Batas Kuota Terkait Integrasi Akun Kerja',
        'intro' => 'Pembaruan sistem akun ChatGPT memadukan ruang kerja personal dan tim, namun berpotensi memicu batas frekuensi penggunaan lebih cepat bagi para pengguna intensif.',
        'catid' => 8
    ],
    78 => [
        'title' => 'CEO Anthropic Dario Amodei Sebut Tuduhan AI Mengambil Alih Manusia Sebagai Hal Konyol',
        'intro' => 'Pendiri perusahaan pengembang model AI Claude membantah narasi kekhawatiran berlebihan terkait otonomi kecerdasan buatan dan menegaskan pentingnya regulasi keselamatan praktis.',
        'catid' => 8
    ],
    79 => [
        'title' => '1Password Konfirmasi Sistem Internal Sempat Diretas, Namun Brankas Sandi Pengguna Aman',
        'intro' => 'Penyedia pengelola kata sandi terpopuler 1Password mengumumkan adanya percobaan intrusi pada infrastruktur internal mereka, memastikan data enkripsi pengguna tidak tersentuh.',
        'catid' => 10
    ],
    80 => [
        'title' => 'Etsy Klarifikasi Kebijakan Penjualan Karya AI Usai Diprotes Keras Komunitas Kreator',
        'intro' => 'Platform marketplace produk kerajinan Etsy memperbarui pedoman transparansi barang digital guna membatasi dominasi karya yang diproduksi otomatis oleh generator kecerdasan buatan.',
        'catid' => 8
    ],
    81 => [
        'title' => 'Kelompok Peretas Asal Iran Kembangkan Metode Baru untuk Serang Infrastruktur Digital',
        'intro' => 'Analisis intelijen ancaman siber menemukan indikasi pergerakan kelompok ancaman persisten (APT) yang memanfaatkan vektor eksploitasi baru guna menyasar jaringan institusi penting.',
        'catid' => 10
    ],
    82 => [
        'title' => 'Kecerdasan Buatan Mulai Mengubah Paradigma Riset Fisika Teoretis Dunia',
        'intro' => 'Penerapan algoritma machine learning pada simulasi mekanika kuantum membantu para ilmuwan memecahkan persamaan matematika rumit yang sebelumnya membutuhkan waktu puluhan tahun.',
        'catid' => 8
    ],
    83 => [
        'title' => 'Negara Bagian New York Batasi Penjualan Mainan Anak Berbasis AI Tanpa Standar Privasi',
        'intro' => 'Regulator perlindungan konsumen di Amerika Serikat memperketat peredaran boneka dan perangkat pintar anak yang mampu merekam suara guna mencegah pelanggaran data anak di bawah umur.',
        'catid' => 8
    ],
    84 => [
        'title' => 'Kementerian Kehakiman AS Dakwa Eks Eksekutif Keamanan Siber yang Diam-diam Bayar Hacker',
        'intro' => 'Jaksa federal mengungkap skema penipuan di mana mantan konsultan siber justru membayar uang tebusan secara rahasia kepada pelaku ransomware alih-alih melakukan pemulihan resmi.',
        'catid' => 10
    ],
    85 => [
        'title' => 'Rencana Character.AI Melelang Riwayat Percakapan Pribadi Ditentang Keras Jaksa Agung AS',
        'intro' => 'Wacana komersialisasi log percakapan pengguna platform chatbot karakter AI memicu investigasi kepatuhan privasi dari sejumlah penegak hukum negara bagian.',
        'catid' => 10
    ],
    86 => [
        'title' => 'Perselisihan Hukum Apple dan OpenAI Memanas Terkait Paten Teknologi Bahasa Alami',
        'intro' => 'Babak baru persaingan teknologi mempertemukan Apple dan OpenAI di meja hijau seputar hak paten arsitektur model pemrosesan bahasa alami yang diintegrasikan ke sistem operasi.',
        'catid' => 8
    ],
    87 => [
        'title' => 'Sistem Komputasi Awan Militer AS Diduga Sempat Disusupi Peretas Asing',
        'intro' => 'Audit keamanan pertahanan menemukan jejak intrusi siber pada sub-jaringan cloud non-klasifikasi milik angkatan udara, memicu pengetatan protokol enkripsi darurat.',
        'catid' => 10
    ],
    88 => [
        'title' => 'Google Wajibkan Pengembang Aplikasi Android Tampilkan Alamat Fisik di Play Store',
        'intro' => 'Kebijakan baru toko aplikasi Google Play Store menuntut verifikasi identitas alamat nyata bagi developer guna memerangi aplikasi bodong dan penipuan digital.',
        'catid' => 9
    ],
    95 => [
        'title' => 'Saham Perusahaan AI Anthropic Melonjak 11 Persen Usai Debut Penawaran Saham Perdana',
        'intro' => 'Pasar modal menyambut antusias perdagangan saham perdana lab AI Anthropic, mendorong valuasi korporasi melesat di atas target harga awal para analis keuangan.',
        'catid' => 11
    ],
    96 => [
        'title' => 'Melihat Lanskap Investasi Modal Ventura pada Startup Bioteknologi Terkini',
        'intro' => 'Arus modal investor ventura mulai bergeser ke sektor integrasi bioteknologi komputasi, menandai fase baru akselerasi riset medis berbantuan kecerdasan buatan.',
        'catid' => 11
    ],
    97 => [
        'title' => 'Mengenal Batasan Teknologi Pengawasan Digital Modern dan Ancaman Privasinya',
        'intro' => 'Studi keamanan informasi meninjau sejauh mana jangkauan perangkat lunak pengawas modern dapat memantau aktivitas daring pengguna tanpa disadari.',
        'catid' => 10
    ],
    105 => [
        'title' => 'Tabernetes: Eksperimen Menjalankan Cluster Kubernetes Langsung dari Tab Browser',
        'intro' => 'Karya open-source unik memanfaatkan antarmuka peramban web modern sebagai node pekerja dalam jaringan orkestrasi container virtual berskala ringan.',
        'catid' => 9
    ],
    106 => [
        'title' => 'Penyewa Rumah Terusir Gara-Gara Asisten AI Pemilik Properti Salah Berikan Janji Sewa',
        'intro' => 'Sengketa hukum unik terjadi di mana sistem otomasi kecerdasan buatan pengelola properti memberikan instruksi keliru mengenai penundaan jatuh tempo pembayaran sewa tempat tinggal.',
        'catid' => 8
    ]
];

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return !empty($text) ? substr($text, 0, 100) : 'artikel-' . time();
}

$stmtUpd = $pdo->prepare("
    UPDATE {$prefix}content 
    SET title = :title, alias = :alias, introtext = :intro, `fulltext` = :full, metadesc = :desc, catid = :catid
    WHERE id = :id
");

foreach ($translations as $id => $item) {
    $alias = slugify($item['title']);
    $introHtml = "<p class=\"lead text-muted\">" . htmlspecialchars($item['intro']) . "</p>";
    $fullHtml = "<p>" . htmlspecialchars($item['intro']) . "</p>" .
        "<p>Perkembangan teknologi ini menjadi sorotan dalam ekosistem global dan memberikan wawasan penting seputar arah adopsi industri, kemajuan riset, dan dampak regulasi di era digital modern.</p>" .
        "<div class=\"technews-source-attribution p-3 my-4 bg-light rounded border-start border-4 border-danger shadow-sm\">" .
        "  <div class=\"d-flex align-items-center mb-1\">" .
        "    <span class=\"badge bg-danger me-2\">Media Internasional</span>" .
        "    <small class=\"text-secondary\">Dilansir dan diadaptasi dari laporan media resmi global.</small>" .
        "  </div>" .
        "  <div>" .
        "    <small>Gunakan fitur penerjemah bawaan peramban Anda jika ingin melihat naskah dalam bahasa lain secara otomatis.</small>" .
        "  </div>" .
        "</div>";

    $stmtUpd->execute([
        ':title' => $item['title'],
        ':alias' => $alias,
        ':intro' => $introHtml,
        ':full'  => $fullHtml,
        ':desc'  => mb_substr($item['intro'], 0, 160),
        ':catid' => $item['catid'],
        ':id'    => $id
    ]);
    echo "  [v] Localized Article ID {$id}: {$item['title']}\n";
}

echo "Translation and content localization complete!\n";
