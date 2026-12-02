<?php

/*
 * 25 artikel blog bertema pekerjaan: sistem yang saya bangun (TARA dan Garuda Bersinar),
 * kebendaharaan, serta data dan pelaporan. Isinya sengaja bersifat umum dan tidak memuat
 * data peserta, angka anggaran, atau dokumen internal.
 *
 * 'paragraphs' digabung dengan baris kosong menjadi satu kolom "content" di tabel blogs.
 */

return [

    // ---------------------------------------------------------------- Pengembangan Sistem

    [
        'category' => 'Pengembangan Sistem',
        'title' => 'Dari tugas kuliah menjadi aplikasi kantor: cerita di balik TARA',
        'date' => '2026-06-08',
        'paragraphs' => [
            'TARA bermula dari tugas kelas. Soalnya sederhana: pilih satu proses nyata, lalu rancang sistem yang membantunya. Saya memilih administrasi perjalanan dinas karena itu yang saya jalani setiap hari sebagai bendahara pengeluaran pembantu.',
            'Perbedaan paling terasa antara tugas dan aplikasi kantor adalah pengguna yang sungguhan. Di kelas, data bisa dibuat sendiri. Di kantor, ada peserta yang mengajukan, operator yang melengkapi, bendahara yang memverifikasi, dan PPK yang memvalidasi. Masing-masing punya kebiasaan dan kebutuhan yang tidak selalu sama dengan yang saya bayangkan.',
            'Karena itu, hal pertama yang saya lakukan setelah tugas selesai bukan menambah fitur, melainkan menulis ulang alur kerja yang ada: siapa mengerjakan apa, dokumen apa yang diperlukan, dan di tahap mana pekerjaan biasanya tersangkut. Dari catatan itu lahir tujuh modul TARA, dari autentikasi sampai dashboard.',
            'Saya menulisnya dengan PHP native karena itulah yang saya kuasai saat itu. Pilihan itu punya harga yang akan saya ceritakan di tulisan lain, tetapi sistemnya berjalan dan dipakai, dan itu pelajaran terbesarnya: aplikasi yang dipakai selalu mengajarkan lebih banyak daripada aplikasi yang sempurna di atas kertas.',
        ],
    ],
    [
        'category' => 'Pengembangan Sistem',
        'title' => 'Mengapa TARA bergerak dengan alur berbasis status',
        'date' => '2026-06-22',
        'paragraphs' => [
            'Setiap pengajuan di TARA selalu berada pada satu status: diajukan, diverifikasi, divalidasi, atau rampung. Kedengarannya sepele, tetapi keputusan ini mengubah cara semua orang bekerja.',
            'Sebelumnya, untuk tahu sebuah pengajuan sudah sampai mana, orang harus bertanya lewat pesan. Dengan status yang jelas, pertanyaan itu terjawab oleh layar. Peserta tahu pengajuannya sedang menunggu bendahara. Bendahara tahu mana yang perlu diperiksa hari ini. PPK tahu apa saja yang menunggu persetujuannya.',
            'Status juga menjadi pagar. Pengajuan yang belum diverifikasi tidak bisa divalidasi, dan pengajuan yang sudah rampung tidak bisa diubah sembarangan. Aturan yang sebelumnya hanya hidup di kebiasaan sekarang tertulis di dalam sistem.',
            'Jika ingin membuat alur serupa, mulailah dengan menggambar status dan perpindahannya di kertas. Tanyakan pada setiap panah: siapa yang berhak memindahkan, dan apa yang harus lengkap lebih dulu. Kode baru ditulis setelah gambarnya disepakati.',
        ],
    ],
    [
        'category' => 'Pengembangan Sistem',
        'title' => 'Lima peran, satu pengajuan: membagi kewenangan di TARA',
        'date' => '2026-07-06',
        'paragraphs' => [
            'TARA mengenal lima peran: peserta, operator, bendahara atau BPP, PPK, dan admin. Satu pengajuan perjalanan dinas melewati hampir semuanya, tetapi tidak ada satu pun yang melihat atau bisa mengerjakan semuanya.',
            'Peserta mengajukan dan mengunggah dokumen. Operator melengkapi detail kegiatan dan nominatif lalu mengirimkannya ke bendahara. Bendahara memverifikasi, menetapkan biaya, dan mencatat pembayaran. PPK memberi persetujuan atau penolakan disertai catatan. Admin mengurus akun dan penugasan anggaran, bukan isi pengajuan.',
            'Pembagian ini bukan sekadar soal keamanan. Layar yang hanya menampilkan bagian yang relevan membuat pengguna tidak tersesat. Bendahara tidak perlu menggulir bagian yang bukan urusannya, dan peserta tidak melihat kolom yang membingungkan.',
            'Pelajaran teknisnya: periksa hak akses di sisi server, bukan hanya dengan menyembunyikan tombol. Tombol yang tersembunyi tidak menghentikan siapa pun yang mengetik alamat halaman secara langsung.',
        ],
    ],
    [
        'category' => 'Pengembangan Sistem',
        'title' => 'Cetak dokumen otomatis: berhenti mengetik ulang nominatif dan kuitansi',
        'date' => '2026-07-20',
        'paragraphs' => [
            'Satu kegiatan luar kantor biasanya menuntut banyak dokumen: daftar pengeluaran riil, kuitansi, nominatif, surat perintah perjalanan dinas, daftar hadir, bahkan amplop. Isinya sama, hanya susunannya berbeda, dan semuanya sering diketik ulang.',
            'Di TARA, data dimasukkan sekali pada saat pengajuan dan dilengkapi sepanjang alur. Dokumen cetak disusun dari data yang sama. Ketika nama peserta atau nominal biaya diperbaiki, semua dokumen ikut berubah tanpa ada yang tertinggal.',
            'Manfaat yang paling terasa ada pada konsistensi. Selisih kecil antara nominatif dan kuitansi, yang dulu baru ketahuan saat pemeriksaan, hampir tidak mungkin terjadi karena keduanya berasal dari satu sumber.',
            'Tantangan terbesarnya bukan pemrograman, melainkan format. Setiap dokumen punya tata letak yang sudah dibiasakan, jadi saya harus mengikuti bentuk yang dikenal pengguna terlebih dahulu sebelum berani memperbaikinya.',
        ],
    ],
    [
        'category' => 'Pengembangan Sistem',
        'title' => 'Mengunci data setelah rampung, membuka lagi saat perlu dikoreksi',
        'date' => '2026-08-03',
        'paragraphs' => [
            'Dalam administrasi keuangan, dokumen yang sudah disetujui seharusnya tidak berubah diam-diam. Itu sebabnya di TARA data dan dokumen dikunci setelah PPK menyetujui dan pengajuan ditandai rampung.',
            'Namun kenyataan kerja tidak selalu rapi. Kadang ada salah ketik nama atau nominal yang baru ketahuan belakangan. Mengunci tanpa jalan keluar akan mendorong orang mencari cara lain, misalnya mengubah data langsung di database, dan itu jauh lebih berbahaya.',
            'Jalan tengahnya adalah membuka kembali status rampung oleh pihak yang berwenang, seperti yang disediakan TARA. Idealnya pembukaan itu sendiri tercatat: siapa yang membuka, kapan, dan mengapa. Jejak audit yang lebih lengkap memang masih ada di rencana pengembangan saya.',
            'Prinsip yang saya pegang: sistem yang baik tidak melarang koreksi, tetapi membuat koreksi terlihat. Jejak yang bisa ditelusuri lebih berharga bagi pemeriksa daripada data yang tidak pernah berubah.',
        ],
    ],
    [
        'category' => 'Pengembangan Sistem',
        'title' => 'Membangun Garuda Bersinar sendirian dengan Laravel',
        'date' => '2026-08-24',
        'paragraphs' => [
            'Garuda Bersinar adalah platform pendampingan berkelanjutan bagi peserta setelah menyelesaikan rehabilitasi. Seluruh aplikasinya saya bangun sendiri dengan Laravel, dari akun berjenjang sampai dashboard dan laporan.',
            'Bekerja sendirian memaksa saya disiplin pada hal-hal yang biasanya dibagi tim: merancang tabel sebelum menulis halaman, menulis aturan akses di satu tempat, dan mencatat keputusan agar bulan depan saya sendiri tidak lupa alasannya.',
            'Laravel sangat membantu di sini. Migrasi membuat perubahan basis data tercatat, Eloquent menjaga relasi tetap terbaca, dan validasi bawaan menghemat banyak waktu. Hal yang tadinya harus saya tulis dari nol di PHP native tersedia sebagai kebiasaan framework.',
            'Yang tidak disediakan framework adalah pemahaman tentang pengguna. Untuk itu saya mengandalkan percakapan dengan petugas Satker dan wilayah, termasuk uji coba bersama pada pertengahan September 2026. Dari sana banyak keputusan berubah, dan hampir semuanya berubah menjadi lebih sederhana.',
        ],
    ],
    [
        'category' => 'Pengembangan Sistem',
        'title' => 'Jadwal pemantauan yang terbentuk sendiri dari tanggal terminasi',
        'date' => '2026-09-07',
        'paragraphs' => [
            'Pemantauan keterpulihan dilakukan pada bulan ke-3 dan ke-6 setelah terminasi. Instrumennya berbeda untuk dua pihak: BARC untuk peserta dan Torehan Pena Raja untuk keluarga. Jika jadwal ini dicatat manual, mudah sekali ada yang terlewat.',
            'Di Garuda Bersinar, petugas cukup mengisi tanggal terminasi. Jadwal pemantauan terbentuk otomatis dan setiap pemantauan memiliki status: belum waktunya, terbuka, terlambat, atau selesai. Petugas melihat siapa yang perlu ditindaklanjuti tanpa membuka catatan satu per satu.',
            'Dari sisi desain, ini contoh yang menarik: aturan tanggalnya cukup ditulis sekali, dan tidak ada yang perlu mengingat jadwal secara manual.',
            'Pelajaran yang saya bawa ke proyek lain: status turunan sebaiknya dihitung dari tanggal, bukan disimpan sebagai angka mati. Status yang disimpan bisa basi, sedangkan status yang dihitung selalu mengikuti kenyataan.',
        ],
    ],
    [
        'category' => 'Pengembangan Sistem',
        'title' => 'Pengisian dibantu petugas: ketika peserta terkendala perangkat',
        'date' => '2026-09-21',
        'paragraphs' => [
            'Tidak semua peserta pendampingan nyaman dengan ponsel atau punya sinyal yang stabil. Sistem yang hanya mengandalkan pengisian mandiri akan diam-diam meninggalkan mereka.',
            'Karena itu Garuda Bersinar menyediakan pengisian yang dibantu petugas. Petugas bisa mengisikan instrumen atas nama peserta, dengan syarat mencatat alasannya dan siapa pelaksananya. Hasilnya tetap masuk ke alur yang sama dan tercatat sebagai pengisian yang dibantu.',
            'Catatan alasan itu penting. Ia membuat data tetap jujur: pembaca laporan tahu mana yang diisi sendiri dan mana yang dibantu. Ia juga mencegah fitur ini dipakai sebagai jalan pintas.',
            'Pelajaran umumnya: akses yang adil sering kali berarti menyediakan jalan kedua, bukan memaksa semua orang lewat satu pintu. Tugas perancang adalah memastikan jalan kedua itu tetap meninggalkan jejak.',
        ],
    ],
    [
        'category' => 'Pengembangan Sistem',
        'title' => 'PHP native dan Laravel: apa yang saya pelajari dari memakai keduanya',
        'date' => '2026-10-05',
        'paragraphs' => [
            'TARA ditulis dengan PHP native, Garuda Bersinar dengan Laravel. Memakai keduanya untuk aplikasi kantor memberi saya perbandingan yang tidak akan saya dapat dari membaca saja.',
            'PHP native mengajari saya apa yang sebenarnya terjadi di balik layar: bagaimana permintaan diterima, bagaimana sesi dan hak akses dijaga, bagaimana data dibersihkan sebelum masuk database. Semua itu harus saya tulis sendiri, dan karena itu saya paham mengapa setiap bagiannya ada.',
            'Laravel mengambil alih banyak pekerjaan berulang. Routing, validasi, migrasi, dan perlindungan dari serangan umum tersedia sejak awal, sehingga energi saya bisa dipakai untuk alur kerjanya. Perubahan juga lebih aman karena strukturnya seragam.',
            'Kalau ditanya mana yang lebih baik, jawaban saya: pelajari PHP native cukup lama untuk memahami dasarnya, lalu pakai framework untuk pekerjaan yang akan dirawat orang lain. Aplikasi kantor hampir selalu berumur lebih panjang daripada masa kerja pembuatnya.',
        ],
    ],

    // ---------------------------------------------------------------- Kebendaharaan

    [
        'category' => 'Kebendaharaan',
        'title' => 'Mengenal uang persediaan (UP) dan tambahan UP (TUP) dalam kerja bendahara',
        'date' => '2026-06-15',
        'paragraphs' => [
            'Uang persediaan atau UP adalah dana yang dipegang bendahara pengeluaran untuk membiayai kegiatan operasional sehari-hari yang tidak praktis dibayar langsung dari kas negara. Sifatnya revolving: dipakai, dipertanggungjawabkan, lalu diganti.',
            'Penggantian UP biasa disebut GUP. Bendahara mengumpulkan bukti pengeluaran, memastikan kelengkapannya, lalu mengajukan penggantian sebesar yang sudah terpakai. Karena itu kelengkapan dan ketepatan bukti menentukan lancar tidaknya perputaran dana.',
            'Tambahan UP atau TUP dipakai ketika UP tidak mencukupi untuk kebutuhan mendesak yang tidak bisa menunggu mekanisme biasa. Sifatnya khusus, dan ada batas waktu pertanggungjawabannya yang harus dipatuhi.',
            'Kebiasaan yang membantu saya: mencatat posisi UP setiap kali ada pengeluaran, bukan menunggu akhir bulan. Dengan begitu saldo di buku, saldo di tangan, dan bukti yang terkumpul selalu bisa dicocokkan kapan saja.',
        ],
    ],
    [
        'category' => 'Kebendaharaan',
        'title' => 'Dari SPP sampai SP2D: perjalanan satu pencairan dana',
        'date' => '2026-06-29',
        'paragraphs' => [
            'Bagi orang di luar bidang keuangan, istilah pencairan dana terdengar seperti satu langkah. Kenyataannya ada beberapa dokumen yang berpindah tangan.',
            'Secara garis besar, satuan kerja mengajukan Surat Permintaan Pembayaran (SPP). Setelah diperiksa, diterbitkan Surat Perintah Membayar (SPM) yang disampaikan ke KPPN. KPPN lalu menerbitkan Surat Perintah Pencairan Dana (SP2D) yang menjadi dasar dana berpindah.',
            'Di setiap tahap ada pemeriksaan yang berbeda. Dokumen yang tidak lengkap atau tidak konsisten akan dikembalikan, dan pengembalian di tahap akhir jauh lebih mahal waktunya daripada koreksi di tahap awal.',
            'Karena itu saya membiasakan diri membaca dokumen seolah-olah saya adalah pemeriksa berikutnya. Pertanyaan sederhananya: jika orang lain hanya memegang berkas ini, apakah ia bisa memahami apa yang dibayar, kepada siapa, dan atas dasar apa?',
        ],
    ],
    [
        'category' => 'Kebendaharaan',
        'title' => 'Daftar periksa SPJ perjalanan dinas sebelum diserahkan ke verifikasi',
        'date' => '2026-07-13',
        'paragraphs' => [
            'Pertanggungjawaban perjalanan dinas hampir selalu dikembalikan karena hal-hal kecil. Daftar periksa sederhana bisa mencegah sebagian besarnya.',
            'Mulai dari dasar penugasan: surat tugas dan SPPD harus konsisten dalam nama, tujuan, dan tanggal. Lalu bukti perjalanan, seperti tiket atau bukti transportasi lain, harus sesuai dengan tanggal berangkat dan pulang yang tertulis.',
            'Berikutnya bukti penginapan dan komponen biaya. Pastikan metode perhitungannya jelas untuk tiap komponen, apakah lumpsum atau sesuai bukti riil, dan nominal di rincian sama dengan nominal di kuitansi. Terakhir, laporan perjalanan dan tanda tangan yang diperlukan harus lengkap.',
            'Cara berpikir yang sama saya pakai saat merancang tahap verifikasi di TARA. Mesin lebih telaten membandingkan tanggal dan nominal daripada mata manusia yang sudah lelah di akhir hari, jadi pemeriksaan semacam ini layak diserahkan kepadanya.',
        ],
    ],
    [
        'category' => 'Kebendaharaan',
        'title' => 'Lumpsum atau at cost: dua cara menghitung biaya perjalanan dinas',
        'date' => '2026-07-27',
        'paragraphs' => [
            'Dalam perjalanan dinas, tidak semua komponen biaya dihitung dengan cara yang sama. Dua istilah yang paling sering muncul adalah lumpsum dan at cost.',
            'Pada lumpsum, nilai yang dibayarkan mengikuti ketentuan yang sudah ditetapkan, sehingga tidak perlu membuktikan setiap rupiah pengeluaran. Uang harian adalah contoh yang umum. Pada at cost, nilai yang dibayarkan mengikuti pengeluaran riil yang dibuktikan dengan dokumen, misalnya tiket atau tagihan penginapan.',
            'Tantangan di lapangan adalah mencampur keduanya dalam satu perjalanan. Satu komponen bisa lumpsum sementara komponen lain at cost, dan batas atas tiap komponen bisa berbeda. Kalau dihitung manual, kesalahan kecil mudah menumpuk.',
            'Di TARA, setiap komponen punya metodenya sendiri: uang harian, transportasi, taksi, dan akomodasi. Bendahara menetapkannya satu per satu, lalu total dan dokumen turunannya dihitung otomatis. Yang diatur adalah proses menghitungnya, sedangkan ketentuan biaya tetap mengacu pada aturan yang berlaku.',
        ],
    ],
    [
        'category' => 'Kebendaharaan',
        'title' => 'Rekonsiliasi anggaran bulanan: kebiasaan kecil yang menghemat waktu akhir tahun',
        'date' => '2026-08-10',
        'paragraphs' => [
            'Rekonsiliasi berarti mencocokkan dua catatan yang seharusnya sama, misalnya catatan bendahara dengan laporan realisasi di sistem. Selisihnya, sekecil apa pun, adalah petunjuk bahwa ada yang perlu ditelusuri.',
            'Kesalahan paling mahal adalah menunda. Selisih yang ditemukan bulan ini biasanya masih mudah dilacak karena dokumennya masih segar. Selisih yang baru ketahuan menjelang akhir tahun harus dicari di tumpukan berkas berbulan-bulan.',
            'Karena itu saya membiasakan rekonsiliasi dilakukan setiap bulan, dengan urutan yang tetap: cocokkan total, cocokkan per akun, lalu cocokkan per transaksi bila ada selisih. Setiap selisih dicatat beserta penyebabnya, baik yang sudah selesai maupun yang masih menunggu.',
            'Pekerjaan ini membosankan, dan itu justru tanda baik. Rekonsiliasi yang berjalan rutin hampir tidak menghasilkan kejutan, dan di bidang keuangan tidak ada kejutan adalah hasil terbaik.',
        ],
    ],
    [
        'category' => 'Kebendaharaan',
        'title' => 'PPh 21 pada honorarium kegiatan: pertanyaan yang sebaiknya dijawab sebelum membayar',
        'date' => '2026-08-31',
        'paragraphs' => [
            'Pembayaran honorarium kegiatan hampir selalu bersinggungan dengan PPh Pasal 21. Kesalahan paling sering bukan pada rumus, melainkan pada informasi yang tidak lengkap sebelum pembayaran dilakukan.',
            'Ada beberapa pertanyaan yang sebaiknya dijawab lebih dulu. Siapa penerimanya dan apa statusnya? Apakah nomor pokok wajib pajaknya tersedia? Apa dasar pengenaan yang berlaku untuk jenis penghasilan ini? Siapa yang menyiapkan bukti potongnya?',
            'Jawaban atas pertanyaan itu menentukan perlakuan pajaknya. Karena ketentuan perpajakan dan sistem pelaporannya bisa berubah, saya selalu memeriksa aturan dan petunjuk terbaru, bukan mengandalkan ingatan dari tahun sebelumnya.',
            'Membiasakan diri menyiapkan data penerima secara lengkap sejak awal jauh lebih murah daripada memperbaiki pemotongan setelah uang dibayarkan. Kebiasaan ini juga patut dijadikan isian wajib bila prosesnya dipindahkan ke sebuah sistem.',
        ],
    ],
    [
        'category' => 'Kebendaharaan',
        'title' => 'Nominatif dan daftar hadir rapat luar kantor: detail yang sering terlewat',
        'date' => '2026-09-14',
        'paragraphs' => [
            'Rapat luar kantor menghasilkan dua dokumen yang tampak sederhana tetapi sering jadi sumber koreksi: nominatif dan daftar hadir. Keduanya harus saling cocok.',
            'Kesalahan umum meliputi perbedaan penulisan nama antara nominatif dan daftar hadir, peserta yang tercantum di satu dokumen tetapi tidak di dokumen lain, dan tanggal yang tidak sesuai dengan agenda. Masing-masing tampak kecil, tetapi bisa membuat berkas dikembalikan.',
            'Cara termudah menghindarinya adalah menyusun keduanya dari satu daftar peserta. Ketika satu nama diperbaiki, semua dokumen mengikuti. Itu alasan nominatif di TARA dikelola oleh operator sebagai satu daftar yang dipakai ulang.',
            'Untuk pembaca yang masih bekerja manual, kebiasaan yang bisa langsung dicoba adalah membuat satu daftar induk peserta sebelum membuat dokumen apa pun, lalu memperlakukan daftar itu sebagai satu-satunya sumber kebenaran.',
        ],
    ],
    [
        'category' => 'Kebendaharaan',
        'title' => 'Bekerja dengan SAKTI sehari-hari: kebiasaan yang membantu bendahara',
        'date' => '2026-10-12',
        'paragraphs' => [
            'SAKTI, Sistem Aplikasi Keuangan Tingkat Instansi, menjadi tempat sebagian besar proses keuangan satuan kerja berlangsung. Untuk bendahara, ia berarti dokumen dan data yang dikerjakan di sistem harus sejalan dengan catatan sendiri.',
            'Kebiasaan pertama yang menolong adalah mencatat setiap transaksi di buku bantu sendiri pada hari yang sama. Ketika data sistem dan catatan tidak sama, buku bantu memberi titik awal untuk menelusuri.',
            'Kebiasaan kedua adalah menyimpan bukti dengan penamaan yang konsisten, misalnya berdasarkan tanggal dan jenis transaksi. Berkas yang mudah dicari mempercepat pemeriksaan, baik oleh verifikator maupun auditor.',
            'Kebiasaan ketiga, mengakhiri hari dengan memeriksa apa yang belum selesai. Daftar pendek tentang pekerjaan yang menggantung mencegah masalah kecil berubah menjadi masalah akhir bulan.',
        ],
    ],

    // ---------------------------------------------------------------- Data dan Analitik

    [
        'category' => 'Data dan Analitik',
        'title' => 'Mengubah data pelaporan menjadi bahan keputusan',
        'date' => '2026-06-18',
        'paragraphs' => [
            'Laporan yang baik bukan laporan yang paling tebal. Laporan yang baik membuat pembacanya tahu apa yang terjadi dan apa yang perlu dilakukan berikutnya.',
            'Saya mulai dengan satu pertanyaan: siapa yang akan membaca, dan keputusan apa yang ia ambil setelahnya? Pimpinan membutuhkan gambaran ringkas dan tren. Petugas lapangan membutuhkan daftar tindakan. Satu data bisa disajikan dalam dua bentuk yang sangat berbeda.',
            'Langkah berikutnya adalah memilih sedikit angka yang benar-benar menjawab pertanyaan itu. Setiap angka tambahan menurunkan perhatian pada angka lainnya, jadi saya lebih suka membuang daripada menambah.',
            'Terakhir, selalu sertakan arti angkanya. Angka 70 persen tidak berguna jika pembaca tidak tahu apakah itu bagus, buruk, naik, atau turun dibanding bulan lalu.',
        ],
    ],
    [
        'category' => 'Data dan Analitik',
        'title' => 'Lima kebiasaan merapikan data Excel sebelum dianalisis',
        'date' => '2026-07-09',
        'paragraphs' => [
            'Sebagian besar waktu analisis habis untuk merapikan data, bukan menganalisisnya. Beberapa kebiasaan sederhana mengurangi kerja ulang itu.',
            'Pertama, satu baris mewakili satu kejadian dan satu kolom mewakili satu jenis informasi. Hindari sel gabungan dan baris judul di tengah data. Kedua, seragamkan penulisan: tanggal dalam satu format, nama satuan kerja dengan satu ejaan, dan kategori dari daftar pilihan.',
            'Ketiga, pisahkan data mentah dari hasil olahan. Data mentah tidak boleh diubah, dan olahan ditulis di lembar lain. Keempat, beri nama kolom yang jelas, bukan singkatan yang hanya dipahami pembuatnya.',
            'Kelima, catat asal data dan tanggal pengambilannya. Enam bulan kemudian, catatan kecil itu sering menjadi satu-satunya cara untuk tahu mengapa dua angka berbeda.',
        ],
    ],
    [
        'category' => 'Data dan Analitik',
        'title' => 'Indikator apa yang layak tampil di dasbor monitoring',
        'date' => '2026-08-17',
        'paragraphs' => [
            'Dasbor yang penuh angka sering justru tidak dibaca. Sebelum memasang indikator, saya bertanya apakah angka itu mengubah tindakan seseorang.',
            'Indikator yang baik biasanya punya pembanding, entah target, periode sebelumnya, atau batas yang disepakati. Tanpa pembanding, angka hanya berupa fakta. Dengan pembanding, ia menjadi sinyal.',
            'Di Garuda Bersinar, tingkat dashboard dibedakan menurut peran dan cakupan. Petugas Satker melihat tindakan harian, seperti pemantauan yang terlambat. Pimpinan melihat gambaran agregat. Kebutuhan mereka berbeda, jadi tampilannya pun berbeda.',
            'Aturan praktis saya: bila sebuah indikator tidak pernah membuat siapa pun bertindak selama sebulan, kemungkinan besar ia bisa dihapus dari dasbor.',
        ],
    ],
    [
        'category' => 'Data dan Analitik',
        'title' => 'Membaca keterpulihan dari data tanpa mengorbankan privasi',
        'date' => '2026-09-28',
        'paragraphs' => [
            'Data pendampingan rehabilitasi menyangkut kehidupan orang. Karena itu pertanyaan pertama bukan apa yang bisa dianalisis, melainkan apa yang perlu dilihat oleh siapa.',
            'Di Garuda Bersinar, akses dibatasi menurut peran dan wilayah. Dashboard pimpinan hanya menampilkan data agregat tanpa identitas peserta. Admin Satker hanya bekerja pada data di Satkernya sendiri.',
            'Prinsip yang sama berlaku pada penghitungan. Peserta unik dan episode rehabilitasi dihitung terpisah agar angka tidak menyesatkan. Dalam laporan agregat, kelompok yang terlalu kecil juga sebaiknya digabung agar individunya tidak mudah dikenali.',
            'Menjaga privasi sering terasa menghambat analisis. Pengalaman saya sebaliknya: batasan yang jelas membuat semua pihak lebih percaya untuk berbagi data, dan data yang dipercaya adalah data yang paling berguna.',
        ],
    ],
    [
        'category' => 'Data dan Analitik',
        'title' => 'Mengapa pengguna kantor tetap meminta ekspor Excel',
        'date' => '2026-10-26',
        'paragraphs' => [
            'Setiap kali sebuah aplikasi dirilis, permintaan yang hampir pasti muncul adalah: bisa diekspor ke Excel? Awalnya saya menganggapnya kurang percaya pada sistem. Sekarang saya melihatnya berbeda.',
            'Excel adalah alat yang dikuasai hampir semua orang di kantor. Pengguna ingin mengurutkan dengan cara mereka, menambah kolom hitungan sendiri, atau menempelkan data ke laporan yang formatnya sudah baku. Aplikasi tidak mungkin mengantisipasi semuanya.',
            'Karena itu laporan di TARA bisa difilter dan dicari, lalu diekspor. Ekspor bukan tanda aplikasinya kurang lengkap, melainkan pengakuan bahwa pekerjaan pengguna tidak berhenti di aplikasi.',
            'Satu catatan penting: berkas ekspor lepas dari kontrol hak akses. Karena itu hanya peran yang berwenang yang boleh mengunduhnya, dan kolom sensitif sebaiknya tidak ikut diekspor kecuali memang diperlukan.',
        ],
    ],

    // ---------------------------------------------------------------- Catatan Kerja

    [
        'category' => 'Catatan Kerja',
        'title' => 'Bekerja di Tim Efektif: laporan pokja yang benar-benar dipakai',
        'date' => '2026-10-19',
        'paragraphs' => [
            'Setiap bulan kelompok kerja menyusun laporan. Laporan yang hanya disusun untuk memenuhi kewajiban cepat terlupakan, sedangkan laporan yang dipakai mengubah cara kerja bulan berikutnya.',
            'Perbedaannya biasanya ada pada tiga hal: apa yang sudah dicapai, apa yang masih tersendat, dan apa yang akan dikerjakan berikutnya. Jika ketiganya jelas, rapat berikutnya bisa dimulai dari tindak lanjut, bukan dari menjelaskan ulang keadaan.',
            'Sebagai orang yang terbiasa dengan data, saya cenderung menambahkan angka. Namun saya belajar bahwa angka perlu cerita pendek di sebelahnya. Angka menunjukkan seberapa besar, dan cerita menjelaskan mengapa.',
            'Laporan yang baik juga jujur tentang hambatan. Menulis apa yang belum berhasil bukan kelemahan, tetapi cara tercepat agar bantuan datang pada waktunya.',
        ],
    ],
    [
        'category' => 'Catatan Kerja',
        'title' => 'Sistem yang bagus belum tentu dipakai: pelajaran soal adopsi',
        'date' => '2026-11-09',
        'paragraphs' => [
            'Membangun sistem hanyalah separuh pekerjaan. Separuh lainnya adalah membuat orang mau dan mampu memakainya.',
            'Pengalaman saya dengan TARA dan Garuda Bersinar menunjukkan beberapa hal. Pengguna lebih mudah menerima sistem yang meniru alur yang sudah mereka kenal, lalu memperbaikinya sedikit demi sedikit. Pelatihan singkat dengan contoh nyata lebih berguna daripada panduan panjang.',
            'Uji coba bersama pengguna sungguhan juga mengubah banyak asumsi. Hal yang bagi saya jelas ternyata membingungkan, dan hal yang saya anggap remeh ternyata sangat dibutuhkan.',
            'Karena itu, sebelum merilis fitur baru, saya sekarang bertanya: siapa yang akan menjelaskannya kepada pengguna, dan apa yang akan mereka lakukan bila macet? Sistem tanpa jawaban atas dua pertanyaan itu biasanya berhenti dipakai dalam beberapa bulan.',
        ],
    ],
    [
        'category' => 'Catatan Kerja',
        'title' => 'Dari bendahara ke pengembang web: belajar sambil bekerja',
        'date' => '2026-11-23',
        'paragraphs' => [
            'Latar belakang saya adalah akuntansi dan keuangan publik, bukan pemrograman. Saya mulai belajar membuat aplikasi karena melihat langsung betapa banyak pekerjaan administrasi yang bisa dibuat lebih tertib.',
            'Keuntungan berangkat dari bidang keuangan adalah saya mengerti persoalannya dari dalam. Saya tahu dokumen apa yang diminta pemeriksa, tahu di tahap mana berkas biasanya tersangkut, dan tahu betapa pentingnya jejak yang bisa ditelusuri.',
            'Kekurangannya, saya harus belajar banyak hal dasar: merancang basis data, menjaga keamanan, menulis kode yang bisa dirawat. Cara yang paling berhasil bagi saya adalah belajar sambil membangun sesuatu yang benar-benar dipakai, karena pengguna nyata memberi umpan balik yang tidak bisa diberikan latihan soal.',
            'Sekarang saya menempuh studi Teknologi Informasi dan terus mengembangkan sistem yang sudah berjalan. Jika kamu berada di posisi serupa, mulailah dari satu masalah kerja yang kamu pahami betul, lalu bangun penyelesaiannya sekecil mungkin.',
        ],
    ],
];
