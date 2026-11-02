<x-layouts.app :title="$page['title'].' | AnemiaCare'" :description="$page['description']">
    <article @class(['mengenal-page' => $page['route'] === 'mengenal'])>
        <header @class(['article-hero', 'mengenal-hero' => $page['route'] === 'mengenal'])>
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Beranda</a><span>/</span><span aria-current="page">{{ $page['title'] }}</span></nav>
                <div class="article-hero-grid">
                    <div class="reveal"><span class="eyebrow"><i></i> {{ $page['eyebrow'] }}</span><h1>{{ $page['title'] }}</h1><p>{{ $page['description'] }}</p></div>
                    @if ($page['route'] === 'mengenal')
                        <div class="oxygen-cycle reveal reveal-delay" aria-label="Ilustrasi alur oksigen dari paru-paru ke jaringan tubuh" role="img">
                            <span class="cycle-orbit orbit-outer"></span><span class="cycle-orbit orbit-inner"></span>
                            <div class="cycle-center"><span>Hb</span><small>Hemoglobin</small></div>
                            <div class="cycle-node node-lung"><b>01</b><span>Paru-paru</span></div>
                            <div class="cycle-node node-blood"><b>02</b><span>Sel darah merah</span></div>
                            <div class="cycle-node node-tissue"><b>03</b><span>Jaringan tubuh</span></div>
                            <i class="oxygen-dot dot-one">O₂</i><i class="oxygen-dot dot-two">O₂</i>
                        </div>
                    @else
                        <div class="chapter-stamp reveal reveal-delay"><span>Bab</span><b>{{ $page['step'] }}</b><small>AnemiaCare<br>Learning Series</small></div>
                    @endif
                </div>
            </div>
        </header>

        @if ($page['route'] === 'mengenal')
            <nav class="article-toc" aria-label="Daftar isi halaman"><div class="container"><span>Di halaman ini</span><a href="#pengertian">01 Pengertian</a><a href="#fungsi">02 Fungsi darah</a><a href="#jenis">03 Jenis anemia</a><a href="#risiko">04 Kelompok risiko</a><a href="#pemeriksaan">05 Pemeriksaan</a></div></nav>
        @endif

        <section class="article-intro section"><div class="container narrow"><span class="intro-label">Gambaran singkat</span><p class="lead reveal">{{ $page['intro'] }}</p></div></section>

        <section class="container highlight-grid">
            @foreach ($page['highlights'] as $highlight)
                <div class="highlight-card reveal"><span>@include('partials.icon', ['name' => match($highlight['icon']) {'droplet','activity','wind' => 'drop', 'wheat','bandage','heart-pulse' => 'branch', 'battery-low','brain' => 'pulse', 'beef','sprout','citrus' => 'leaf', 'messages','test-tube','search' => 'test', default => 'book'}])</span><h2>{{ $highlight['title'] }}</h2><p>{{ $highlight['text'] }}</p></div>
            @endforeach
        </section>

        @foreach ($page['sections'] as $index => $section)
            <section id="{{ $page['route'] === 'mengenal' ? ($index === 0 ? 'pengertian' : 'fungsi') : '' }}" @class(['content-section', 'tinted' => $index % 2 === 1])><div class="container content-grid reveal"><div><span class="section-number">0{{ $index + 1 }}</span><h2>{{ $section['title'] }}</h2></div><div class="prose"><p>{{ $section['body'] }}</p><aside><span>i</span><p>{{ $section['aside'] }}</p></aside></div></div></section>
        @endforeach

        @isset($page['anemia_types'])
            <section id="jenis" class="anemia-types-section section"><div class="container"><div class="section-heading reveal"><div><span class="section-number">03</span><span class="section-kicker">JENIS ANEMIA</span><h2>Apa saja jenis anemia?</h2></div><p>Anemia dapat dikelompokkan berdasarkan penyebab dan proses yang mendasarinya.</p></div><div class="anemia-types-grid">@foreach ($page['anemia_types'] as [$letter,$title,$text])<div class="anemia-type-card reveal"><span>{{ $letter }}</span><div><small>Jenis {{ strtoupper($letter) }}</small><h3>{{ $title }}</h3><p>{{ $text }}</p></div></div>@endforeach</div></div></section>
        @endisset

        @isset($page['closing_sections'])
            @foreach ($page['closing_sections'] as $index => $section)
                <section id="{{ $index === 0 ? 'risiko' : 'pemeriksaan' }}" @class(['content-section', 'tinted' => $index % 2 === 0])><div class="container content-grid reveal"><div><span class="section-number">0{{ $index + 4 }}</span><h2>{{ $section['title'] }}</h2></div><div class="prose"><p>{{ $section['body'] }}</p><aside @class(['important-aside' => $loop->last])><span>{{ $loop->last ? '!' : 'i' }}</span><p>@if ($loop->last)<strong>Pesan penting:</strong> @endif{{ $section['aside'] }}</p></aside></div></div></section>
            @endforeach
        @endisset

        @isset($page['explorer'])
            <section class="interactive-section section"><div class="container"><div class="section-heading"><div><span class="section-kicker">EKSPLORER GEJALA</span><h2>Pilih keluhan untuk memahami konteksnya</h2></div><p>Gunakan sebagai materi belajar, bukan alat diagnosis.</p></div><div class="symptom-explorer" data-symptom-explorer><div class="symptom-buttons">@foreach ([['Lelah','Keluhan umum dan tidak spesifik. Perhatikan durasi, pola, serta pengaruhnya pada aktivitas.'],['Pusing','Dapat muncul terutama saat berdiri, tetapi memiliki banyak kemungkinan penyebab lain.'],['Pucat','Dapat terlihat pada kulit atau bagian dalam kelopak mata, tetapi penilaian visual tidak cukup akurat.'],['Sesak','Dapat terasa ketika beraktivitas; sesak berat saat istirahat adalah tanda untuk mencari bantuan segera.'],['Sulit fokus','Pasokan oksigen dan status besi dapat memengaruhi fungsi kognitif, namun tidur dan stres juga berperan.']] as [$label,$detail])<button type="button" data-symptom data-detail="{{ $detail }}">{{ $label }}</button>@endforeach</div><div class="symptom-result"><span>Catatan edukasi</span><p data-symptom-result>Pilih salah satu gejala di samping untuk membaca penjelasan singkat.</p></div></div></div></section>
        @endisset

        @isset($page['checklist'])
            <section class="interactive-section section"><div class="container checklist-wrap"><div><span class="section-kicker">CHECKLIST HARIAN</span><h2>Bangun kebiasaan makan yang beragam</h2><p>Daftar ini membantu refleksi pola makan, bukan menilai kecukupan gizi secara klinis.</p></div><div class="checklist" data-checklist>@foreach (['Ada sumber protein di menu hari ini','Memilih pangan kaya besi','Menambahkan buah atau sayur sumber vitamin C','Memberi jeda teh/kopi dari waktu makan utama','Mencari bantuan bila ada keluhan menetap'] as $item)<label><input type="checkbox"><span></span>{{ $item }}</label>@endforeach<p><b data-check-count>0</b> dari 5 kebiasaan dicentang</p></div></div></section>
        @endisset

        @isset($page['timeline'])
            <section class="interactive-section section"><div class="container"><div class="section-heading"><div><span class="section-kicker">ALUR EVALUASI</span><h2>Dari cerita hingga tindak lanjut</h2></div></div><ol class="timeline">@foreach ([['01','Konsultasi','Keluhan, pola makan, menstruasi, obat, dan riwayat kesehatan.'],['02','Pemeriksaan awal','Pemeriksaan fisik dan hitung darah lengkap sesuai indikasi.'],['03','Telusuri penyebab','Tes lanjutan dipilih berdasarkan temuan, bukan dilakukan seragam.'],['04','Rencana penanganan','Terapi ditujukan pada penyebab dan dipantau responsnya.'],['05','Evaluasi ulang','Periksa perbaikan gejala, hasil laboratorium, dan toleransi terapi.']] as [$n,$title,$text])<li><span>{{ $n }}</span><div><h3>{{ $title }}</h3><p>{{ $text }}</p></div></li>@endforeach</ol></div></section>
        @endisset

        @isset($page['references'])
            <section class="references-section section"><div class="container"><div class="reference-list">@foreach ($page['references'] as [$publisher,$title,$detail,$url])<a href="{{ $url }}" target="_blank" rel="noopener noreferrer"><span>{{ sprintf('%02d', $loop->iteration) }}</span><div><small>{{ $publisher }}</small><h2>{{ $title }}</h2><p>{{ $detail }}</p></div><b aria-hidden="true">↗</b></a>@endforeach</div><div class="academic-card"><div><span class="section-kicker light">KREDIT AKADEMIK</span><h2>Disusun untuk tujuan pembelajaran</h2><p>Materi ini merupakan media edukasi kesehatan. Informasi tidak dimaksudkan untuk mendiagnosis, meresepkan, atau menggantikan konsultasi dengan tenaga kesehatan yang berkualifikasi.</p></div><dl><div><dt>Penyusun</dt><dd>Rayya Syakira</dd></div><div><dt>NIM</dt><dd>2413201029</dd></div><div><dt>Dosen Pengampu</dt><dd>Dr. Eka Budi Satria, SKM., MPH.</dd></div></dl></div></div></section>
        @endisset

        @if (count($page['glossary']))
            <section class="glossary-section section"><div class="container"><div class="section-heading"><div><span class="section-kicker">GLOSARIUM RINGKAS</span><h2>Istilah penting untuk diingat</h2></div></div><dl class="glossary-grid">@foreach ($page['glossary'] as [$term,$definition])<div class="reveal"><dt>{{ $term }}</dt><dd>{{ $definition }}</dd></div>@endforeach</dl></div></section>
        @endif

        @if (count($page['faq']))
            <section class="faq-section section"><div class="container faq-grid"><div><span class="section-kicker">PERTANYAAN UMUM</span><h2>Jawaban singkat,<br>tanpa menyederhanakan.</h2></div><div class="accordion">@foreach ($page['faq'] as [$question,$answer])<div class="accordion-item"><h3><button type="button" aria-expanded="false"><span>{{ $question }}</span><b>+</b></button></h3><div class="accordion-panel" hidden><p>{{ $answer }}</p></div></div>@endforeach</div></div></section>
        @endif

        <section class="next-section"><div class="container next-card"><div><span>Topik selanjutnya</span><h2>{{ $page['next']['label'] }}</h2></div><a href="{{ route($page['next']['route']) }}" aria-label="{{ $page['next']['label'] }}">→</a></div></section>
    </article>
</x-layouts.app>
