<x-layouts.app title="AnemiaCare: Kenali Anemia, Cegah Sejak Dini" description="Platform edukasi anemia untuk memahami penyebab, gejala, risiko, pencegahan, dan pemeriksaan berdasarkan sumber tepercaya.">
    <section class="hero">
        <div class="hero-curve"></div>
        <div class="container hero-grid">
            <div class="hero-copy reveal">
                <div class="institution-logo">
                    <img src="{{ asset('images/logo-ufdk-horizontal.png') }}" alt="Logo Universitas Fort De Kock Bukittinggi" width="500" height="500">
                </div>
                <span class="eyebrow"><i></i> EDUKASI KESEHATAN <b>•</b> ANEMIA AWARENESS</span>
                <p class="hero-welcome">Selamat Datang di AnemiaCare!</p>
                <h1><span>Kenali Anemia,</span><br>Cegah Sejak Dini</h1>
                <p>Pernah merasa tubuh mudah lelah, pusing, atau sulit berkonsentrasi saat belajar dan beraktivitas? Keluhan tersebut dapat disebabkan oleh berbagai kondisi kesehatan, salah satunya anemia.</p>
                <div class="button-row"><a class="button button-primary" href="{{ route('mengenal') }}">Mulai Mengenal Anemia <span>→</span></a><a class="button button-ghost" href="{{ route('pencegahan') }}">Pelajari Pencegahan</a></div>
                <div class="trust-row"><div class="mini-avatars"><span>WHO</span><span>RI</span><span>Hb</span></div><p><b>Berbasis sumber tepercaya</b><br>Disusun untuk pembelajaran kesehatan</p></div>
            </div>
            <div class="reveal reveal-delay"><x-blood-visual /></div>
        </div>
    </section>

    <section class="intro-section section">
        <div class="container intro-grid reveal">
            <div><span class="section-kicker">KENALI DASARNYA</span><h2>Apa yang terjadi<br>ketika tubuh <em>mengalami anemia?</em></h2></div>
            <div><p>Anemia adalah kondisi ketika kadar hemoglobin dalam darah berada di bawah batas normal. Hemoglobin merupakan protein dalam sel darah merah yang berfungsi membawa oksigen ke seluruh tubuh. Ketika kadar hemoglobin rendah, pasokan oksigen ke jaringan tubuh dapat terganggu.</p><p>Anemia dapat dialami oleh siapa saja, termasuk anak-anak, remaja, orang dewasa, dan ibu hamil. Salah satu penyebab yang umum adalah kekurangan zat besi. Namun, anemia juga dapat berkaitan dengan kekurangan vitamin, perdarahan, infeksi, penyakit tertentu, atau kelainan bawaan.</p></div>
        </div>
        <div class="container audience-strip reveal"><span>Dapat dialami oleh</span><div><b>Anak-anak</b><b>Remaja</b><b>Orang dewasa</b><b>Ibu hamil</b></div></div>
    </section>

    <section class="section why-home-section">
        <div class="container why-home-grid">
            <div class="why-visual reveal" aria-hidden="true"><span class="why-ring"></span><b>O₂</b><div><strong>Hb</strong><small>Hemoglobin</small></div></div>
            <div class="reveal"><span class="section-kicker">MENGAPA PERLU MENGENAL ANEMIA?</span><h2>Keluhan yang tampak ringan dapat memengaruhi keseharian.</h2><p>Anemia yang tidak ditangani dapat memengaruhi energi, konsentrasi, produktivitas, serta kesehatan secara keseluruhan. Oleh karena itu, penting untuk mengenali gejalanya, memahami faktor risikonya, dan mengetahui kapan perlu melakukan pemeriksaan.</p><div class="why-points"><span><i>✓</i> Kenali gejalanya</span><span><i>✓</i> Pahami faktor risikonya</span><span><i>✓</i> Ketahui waktu pemeriksaan</span></div></div>
        </div>
    </section>

    <section class="section topics-section">
        <div class="container">
            <div class="section-heading reveal"><div><span class="section-kicker">APA YANG AKAN KAMU PELAJARI?</span><h2>Lima langkah memahami<br>anemia dengan lebih baik</h2></div><p>Materi disusun bertahap agar kamu dapat mengenali anemia dan mengambil keputusan kesehatan secara lebih tepat.</p></div>
            <div class="topic-grid">
                @foreach ([
                    ['01','Mengenal Anemia','Mengenal pengertian, hemoglobin, sel darah merah, dan jenis anemia.','mengenal','drop'],
                    ['02','Penyebab & Risiko','Memahami penyebab anemia dan faktor yang dapat meningkatkan risikonya.','penyebab','branch'],
                    ['03','Gejala & Dampak','Mengenali gejala, dampak anemia, serta tanda bahaya yang perlu diperhatikan.','gejala','pulse'],
                    ['04','Pencegahan','Mengetahui cara mencegah anemia melalui pola makan bergizi dan kebiasaan sehat.','pencegahan','leaf'],
                    ['05','Pemeriksaan & Penanganan','Memahami pemeriksaan dan penanganan anemia yang tepat berdasarkan penyebabnya.','pemeriksaan','test'],
                ] as [$number,$title,$text,$route,$icon])
                    <a class="topic-card reveal" href="{{ route($route) }}"><div class="topic-top"><span class="topic-icon">@include('partials.icon', ['name' => $icon])</span><small>{{ $number }}</small></div><h3>{{ $title }}</h3><p>{{ $text }}</p><span class="card-link">Pelajari topik <b>→</b></span></a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section cta-section"><div class="container healthy-cta reveal"><div class="healthy-copy"><span class="section-kicker light">MARI MULAI LANGKAH KECIL UNTUK HIDUP LEBIH SEHAT!</span><h2>Peduli pada tubuh dimulai dari kebiasaan sehari-hari.</h2><p>Pilih makanan bergizi seimbang, perhatikan kondisi tubuh, dan jangan mengabaikan keluhan yang berlangsung terus-menerus. Jika mengalami gejala yang mengarah pada anemia, konsultasikan dengan tenaga kesehatan.</p><a class="button button-white" href="{{ route('mengenal') }}">Mulai mengenal anemia <span>→</span></a></div><div class="healthy-steps"><div><span>01</span><p><b>Pilih makanan bergizi</b>Bangun pola makan yang seimbang dan beragam.</p></div><div><span>02</span><p><b>Perhatikan kondisi tubuh</b>Kenali perubahan energi, fokus, dan kemampuan beraktivitas.</p></div><div><span>03</span><p><b>Konsultasikan keluhan</b>Temui tenaga kesehatan bila keluhan berlangsung terus-menerus.</p></div></div></div></section>
</x-layouts.app>
