<x-layouts.homepage title="Sejarah Sekolah">

    <style>
        .history-card, .visi-misi-card {
            border-radius: 16px;
            padding: 25px;
            background: white;
            transition: all 0.3s ease;
        }

        .history-card:hover,
        .visi-misi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .history-title, .visi-misi-title {
            font-weight: 700;
            font-size: 1.7rem;
        }

        .history-text, .visi-misi-text {
            text-align: justify;
            line-height: 1.7;
            font-size: 1.05rem;
        }

        ul.misi-list li {
            margin-bottom: 8px;
            line-height: 1.7;
        }
    </style>

    <div class="container py-5">
        {{-- Card Sejarah --}}
        <div class="row justify-content-center mb-3">
            <div class="col-lg-10">
                <div class="card shadow history-card">

                    <h2 class="history-title mb-4 text-center">
                        Profile SMAS Cahaya Sakti
                    </h2>

                    <p class="history-text">
                        <strong>SMA CAHAYA SAKTI merupakan sekolah Nasional dan Pluralis berstandar 
                        Nasional dan berpotensi sekolah bertaraf internasional.</strong> 
                        SMA Cahaya Sakti berdiri pada tahun 1981 di bawah naungan Yayasan Cahaya Sakti. 
                        Dan SMA Cahaya Sakti telah terakreditasi dengan predikat <strong> "A" (baik sekali)</strong>, 
                        karena SMA Cahaya Sakti didukung oleh tenaga-tenaga pendidik yang 
                        profesional serta menerapkan Kurikulum Tingkat Satuan Pendidikan (KTSP) yang dirancang 
                        sedemikian rupa antara kurikulum keilmuan (IPTEK), dengan penambahan bahasa Inggris 
                        dan Mandarin yang selalu menghadirkan guru bantu (Native Speaker dari China).
                    </p>

                    <!-- <p class="history-text mt-3">
                        Dengan kegigihan <strong>Ibu Dra. RR. Siti Sofinah dan Kawan-kawan</strong> kemudian mengalami perkembangan berdasarkan <strong>SK Menteri Pendidikan
                        dan Kebudayaan Republik Indonesia No. 022/0/1981 tentang Penunggalan Sekolah</strong> dari <strong>SMEA 12 Filial</strong> terhitung mulai tanggal 1 Juli 1981
                        menjadi sekolah Negeri dengan nama <strong>SMEA Negeri 25 Jakarta</strong>.

                        Berdasarkan Keputusan <strong>Menteri Pendidikan Dan Kebudayaan Republik Indonesia No. 036/0/1997 tentang Perubahan Nomenklatur SMKTA Menjadi SMK Serta Organisasi Dan Tata Kerja SMK,
                        SMEA Negeri 25 Jakarta, Jalan Cipulir 1 Kecamatan Kebayoran Lama Kotamadya Jakarta Selatan Keputusan Kelembagaan 0220/0/1981 14-07-81 Sekolah</strong> Hasil Perubahan Menjadi 
                        <strong>SMK Negeri 43 Jakarta Kantor 212472 Kecamatan Kebayoran Lama Kota Administrasi Jakarta Selatan</strong>.
                    </p> -->

                </div>
            </div>
        </div>

        {{-- Card Visi & Misi --}}
        <div class="row justify-content-center g-4">

            {{-- Card Visi --}}
            <div class="col-lg-5">
                <div class="card shadow visi-misi-card h-100">
                    <h2 class="visi-misi-title mb-3 text-center">Visi SMAS Cahaya Sakti</h2>

                    <p class="visi-misi-text">
                        Terciptanya sekolah berprestasi berdasarkan iman dan taqwa, ilmu pengetahuan, dan teknologi, sosial budaya.
                    </p>
                </div>
            </div>

            {{-- Card Misi --}}
            <div class="col-lg-5">
                <div class="card shadow visi-misi-card h-100">
                    <h2 class="visi-misi-title mb-3 text-center">Misi SMAS Cahaya Sakti</h2>

                    <ul class="misi-list">
                        <li>Melaksanakan kegiatan belajar mengajar secara efektif..</li>
                        <li>Menerapkan metode dan media pengajaran secara multi dimensional.</li>
                        <li>Mengembangkan potensi peserta didik secara optimal untuk menjadi wirausahawan yang kreatif dan inovatif.</li>
                        <li>Menumbuhkan dan meningkatkan potensi siswa melalui kegiatan intrakulikuler dan  ekstrakulikuler.</li>
                        <li>Melatih dan menerapakan tentang IPTEK.</li>
                        <li>Menumbuhkan penghayatan dan penerapan kehidupan beragama.</li>
                        <li>Melestarikan dan mengembangkan budaya bangsa melalui berbagai kegiatan.</li>
                    </ul>
                </div>
            </div>

        </div>

    </div>

</x-layouts.homepage>
