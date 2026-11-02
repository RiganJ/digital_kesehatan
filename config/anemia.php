<?php

return [
    'pages' => [
        'mengenal-anemia' => [
            'route' => 'mengenal', 'step' => '01', 'eyebrow' => 'DASAR ANEMIA', 'title' => 'Mengenal anemia lebih dekat',
            'description' => 'Pahami pengertian anemia, fungsi sel darah merah dan hemoglobin, jenis anemia, kelompok berisiko, serta cara mengetahuinya.',
            'intro' => 'Anemia berkaitan dengan kadar hemoglobin dan kemampuan darah membawa oksigen. Memahami dasarnya membantu kita mengenali risiko dan memilih langkah pemeriksaan yang tepat.',
            'highlights' => [
                ['icon' => 'droplet', 'title' => 'Sel darah merah', 'text' => 'Sel berbentuk cakram lentur yang beredar melalui pembuluh darah dan membawa hemoglobin.'],
                ['icon' => 'activity', 'title' => 'Hemoglobin', 'text' => 'Protein mengandung besi yang mengikat oksigen di paru-paru dan melepaskannya ke jaringan.'],
                ['icon' => 'wind', 'title' => 'Perjalanan oksigen', 'text' => 'Oksigen masuk lewat paru, terikat hemoglobin, lalu dihantarkan untuk mendukung kerja sel tubuh.'],
            ],
            'sections' => [
                ['title' => 'Apa itu anemia?', 'body' => 'Anemia adalah kondisi ketika kadar hemoglobin dalam darah lebih rendah daripada batas yang sesuai dengan usia, jenis kelamin, dan kondisi fisiologis seseorang. Hemoglobin terdapat di dalam sel darah merah dan berfungsi membawa oksigen dari paru-paru ke seluruh tubuh. Ketika kadar hemoglobin rendah, tubuh dapat mengalami kekurangan pasokan oksigen yang memadai. Akibatnya, seseorang mungkin merasa lelah, lemas, pusing, atau mengalami penurunan kemampuan beraktivitas.', 'aside' => 'Anemia bukan hanya disebabkan oleh kurang makan atau kurang istirahat. Kondisi ini memiliki beragam penyebab sehingga perlu diketahui melalui pemeriksaan yang sesuai.'],
                ['title' => 'Apa fungsi sel darah merah dan hemoglobin?', 'body' => 'Sel darah merah membawa hemoglobin, sedangkan hemoglobin mengikat oksigen untuk diedarkan ke jaringan tubuh. Oksigen dibutuhkan oleh sel untuk menghasilkan energi dan menjalankan fungsinya. Karena itu, kesehatan darah sangat penting untuk mendukung aktivitas belajar, bekerja, berolahraga, dan menjalani kegiatan sehari-hari.', 'aside' => 'Sel darah merah dan hemoglobin bekerja bersama sebagai sistem pengangkut oksigen ke seluruh jaringan tubuh.'],
            ],
            'anemia_types' => [
                ['a', 'Anemia defisiensi besi', 'Terjadi ketika tubuh kekurangan zat besi untuk membentuk hemoglobin. Penyebabnya dapat berupa asupan zat besi yang tidak mencukupi, penyerapan yang terganggu, atau kehilangan darah.'],
                ['b', 'Anemia akibat kekurangan vitamin', 'Kekurangan vitamin B12 atau folat dapat mengganggu pembentukan sel darah merah yang sehat.'],
                ['c', 'Anemia akibat penyakit kronis atau peradangan', 'Penyakit tertentu dapat mengganggu produksi sel darah merah atau pemanfaatan zat besi oleh tubuh.'],
                ['d', 'Anemia akibat kehilangan darah', 'Kehilangan darah karena menstruasi yang berlebihan, perdarahan saluran pencernaan, atau kondisi lainnya dapat menyebabkan anemia.'],
                ['e', 'Anemia akibat kelainan bawaan', 'Beberapa kelainan genetik, seperti talasemia dan penyakit sel sabit, dapat memengaruhi pembentukan atau fungsi sel darah merah.'],
            ],
            'closing_sections' => [
                ['title' => 'Siapa yang berisiko mengalami anemia?', 'body' => 'Kelompok yang perlu mendapatkan perhatian antara lain anak-anak yang sedang tumbuh, remaja putri yang mengalami menstruasi, perempuan usia reproduktif, ibu hamil, orang dengan pola makan yang kurang beragam, serta orang yang mengalami penyakit tertentu atau perdarahan.', 'aside' => 'Memiliki faktor risiko tidak berarti seseorang pasti mengalami anemia. Pemeriksaan membantu memastikan kondisi yang sebenarnya.'],
                ['title' => 'Bagaimana anemia diketahui?', 'body' => 'Anemia tidak dapat dipastikan hanya berdasarkan wajah pucat atau rasa lelah. Pemeriksaan hemoglobin melalui tes darah membantu menentukan apakah seseorang mengalami anemia. Tenaga kesehatan dapat menyarankan pemeriksaan tambahan untuk mengetahui penyebabnya.', 'aside' => 'Anemia dapat dicegah dan ditangani, tetapi penanganannya perlu disesuaikan dengan penyebab yang mendasarinya.'],
            ],
            'glossary' => [['Hemoglobin', 'Protein pembawa oksigen dalam sel darah merah.'], ['Ferritin', 'Protein penyimpan besi; nilainya ditafsirkan bersama kondisi klinis.'], ['Hematokrit', 'Proporsi volume darah yang ditempati sel darah merah.'], ['Eritrosit', 'Istilah medis untuk sel darah merah.']],
            'faq' => [['Apakah anemia selalu karena kurang makan?', 'Tidak. Pola makan dapat berperan, tetapi perdarahan, kebutuhan meningkat, gangguan penyerapan, penyakit kronis, dan kondisi bawaan juga dapat menjadi penyebab.'], ['Bisakah wajah pucat memastikan anemia?', 'Tidak. Pucat dapat menimbulkan kecurigaan, tetapi diagnosis memerlukan pemeriksaan laboratorium dan penilaian klinis.'], ['Apakah anemia dapat terjadi tanpa gejala?', 'Ya. Anemia ringan atau yang berkembang perlahan dapat tidak disadari. Pemeriksaan dilakukan sesuai risiko dan anjuran tenaga kesehatan.']],
            'next' => ['route' => 'penyebab', 'label' => 'Pelajari penyebab & faktor risiko'],
        ],
        'penyebab-faktor-risiko' => [
            'route' => 'penyebab', 'step' => '02', 'eyebrow' => 'MENGENALI AKAR MASALAH', 'title' => 'Penyebab dan faktor risiko',
            'description' => 'Penyebab adalah mekanisme yang menimbulkan anemia; faktor risiko adalah keadaan yang meningkatkan kemungkinan seseorang mengalaminya.',
            'intro' => 'Anemia bukan satu penyakit dengan satu penyebab. Secara umum, anemia muncul ketika produksi sel darah merah berkurang, sel darah merah hilang melalui perdarahan, atau sel tersebut dihancurkan terlalu cepat.',
            'highlights' => [
                ['icon' => 'wheat', 'title' => 'Kekurangan zat gizi', 'text' => 'Besi, vitamin B12, dan folat diperlukan dalam proses pembentukan sel darah merah.'],
                ['icon' => 'bandage', 'title' => 'Kehilangan darah', 'text' => 'Menstruasi berat, perdarahan saluran cerna, operasi, atau cedera dapat mengurangi sel darah merah.'],
                ['icon' => 'heart-pulse', 'title' => 'Kondisi kesehatan', 'text' => 'Peradangan kronis, gangguan ginjal, infeksi tertentu, dan kelainan darah dapat berperan.'],
            ],
            'sections' => [
                ['title' => 'Penyebab yang telah dikenal secara medis', 'body' => 'Asupan besi yang tidak mencukupi, kebutuhan yang meningkat, atau penyerapan yang terganggu dapat menyebabkan defisiensi besi. Kekurangan vitamin B12 atau folat mengganggu pematangan sel darah. Penyakit ginjal dapat mengurangi produksi eritropoietin. Kondisi peradangan dapat mengubah ketersediaan besi. Perdarahan dan penghancuran sel darah merah yang berlebihan juga dapat menyebabkan anemia.', 'aside' => 'Kehamilan meningkatkan kebutuhan zat besi dan folat, tetapi anemia pada kehamilan tetap perlu dinilai—bukan dianggap normal begitu saja.'],
                ['title' => 'Siapa yang lebih berisiko?', 'body' => 'Bayi dan anak dalam masa pertumbuhan, remaja putri, orang yang menstruasinya banyak, ibu hamil, lansia, orang dengan pola makan sangat terbatas, gangguan penyerapan, penyakit kronis, atau riwayat keluarga kelainan darah dapat memiliki risiko lebih tinggi. Risiko bukan diagnosis; seseorang tetap perlu dinilai sesuai situasinya.', 'aside' => 'Perdarahan yang tidak diketahui penyebabnya perlu dicari sumbernya. Jangan hanya menutupinya dengan suplemen tanpa evaluasi.'],
            ],
            'glossary' => [['Penyebab', 'Proses atau kondisi yang secara langsung menghasilkan anemia.'], ['Faktor risiko', 'Karakteristik yang meningkatkan peluang, tetapi tidak memastikan anemia.'], ['Malabsorpsi', 'Gangguan penyerapan zat gizi di saluran cerna.'], ['Hemolisis', 'Penghancuran sel darah merah lebih cepat dari seharusnya.']],
            'faq' => [['Apakah vegetarian pasti anemia?', 'Tidak. Pola makan nabati yang terencana dapat memenuhi kebutuhan, tetapi besi non-heme diserap berbeda dan perlu perhatian pada variasi pangan.'], ['Mengapa menstruasi berat penting?', 'Kehilangan darah berulang dapat menguras cadangan besi. Konsultasikan bila menstruasi sangat banyak, panjang, atau mengganggu aktivitas.']],
            'next' => ['route' => 'gejala', 'label' => 'Kenali gejala & dampaknya'],
        ],
        'gejala-dampak-anemia' => [
            'route' => 'gejala', 'step' => '03', 'eyebrow' => 'SINYAL DARI TUBUH', 'title' => 'Gejala dan dampak anemia',
            'description' => 'Gejala dapat memberi petunjuk, tetapi tidak spesifik. Pemeriksaan diperlukan untuk memastikan anemia dan penyebabnya.',
            'intro' => 'Keluhan anemia dipengaruhi tingkat keparahan, kecepatan terjadinya, usia, dan kondisi kesehatan. Anemia yang berkembang perlahan kadang baru terasa saat aktivitas meningkat.',
            'highlights' => [
                ['icon' => 'battery-low', 'title' => 'Lelah & lemah', 'text' => 'Energi terasa cepat habis atau aktivitas biasa terasa lebih berat.'],
                ['icon' => 'brain', 'title' => 'Sulit konsentrasi', 'text' => 'Sebagian orang merasa sulit fokus, sakit kepala, atau mudah mengantuk.'],
                ['icon' => 'wind', 'title' => 'Sesak & berdebar', 'text' => 'Tubuh dapat meningkatkan kerja napas dan jantung untuk memenuhi kebutuhan oksigen.'],
            ],
            'sections' => [
                ['title' => 'Jelajahi kelompok gejala', 'body' => 'Pilih kartu gejala di bawah untuk melihat konteksnya. Kelelahan, lemah, pusing, sakit kepala, kulit atau konjungtiva tampak pucat, napas pendek saat aktivitas, jantung berdebar, tangan dan kaki dingin, serta konsentrasi menurun dapat muncul. Keluhan ini juga dapat disebabkan kondisi lain.', 'aside' => 'Gejala saja tidak dapat mendiagnosis anemia. Jangan menilai kadar hemoglobin berdasarkan tampilan fisik.'],
                ['title' => 'Dampak fisik dan kognitif', 'body' => 'Anemia yang tidak tertangani dapat menurunkan toleransi aktivitas dan produktivitas. Pada anak dan remaja, kekurangan zat besi dapat berkaitan dengan gangguan perhatian dan pembelajaran. Dampak bergantung pada penyebab, berat, serta lamanya kondisi dan harus ditafsirkan secara hati-hati.', 'aside' => 'Segera cari pertolongan darurat bila ada sesak berat saat istirahat, nyeri dada, pingsan, kebingungan, jantung berdebar hebat, atau perdarahan aktif.'],
            ],
            'explorer' => true,
            'glossary' => [['Fatigue', 'Kelelahan menetap yang tidak sebanding dengan aktivitas.'], ['Dispnea', 'Rasa sesak atau sulit bernapas.'], ['Palpitasi', 'Sensasi jantung berdetak cepat, kuat, atau tidak teratur.']],
            'faq' => [['Saya sering lelah, apakah pasti anemia?', 'Tidak. Kurang tidur, stres, infeksi, gangguan tiroid, dan banyak kondisi lain dapat menyebabkan lelah. Pemeriksaan membantu membedakannya.'], ['Kapan harus segera mencari bantuan?', 'Cari bantuan segera untuk nyeri dada, sesak berat, pingsan, kebingungan, perdarahan banyak, atau kondisi yang memburuk cepat.']],
            'next' => ['route' => 'pencegahan', 'label' => 'Pelajari langkah pencegahan'],
        ],
        'pencegahan-anemia' => [
            'route' => 'pencegahan', 'step' => '04', 'eyebrow' => 'LANGKAH SEHARI-HARI', 'title' => 'Pencegahan anemia',
            'description' => 'Pencegahan perlu disesuaikan dengan penyebab, kebutuhan, tahap kehidupan, dan kondisi kesehatan setiap orang.',
            'intro' => 'Pola makan beragam membantu memenuhi bahan pembentuk darah. Namun, anemia akibat perdarahan, penyakit kronis, atau kondisi bawaan tidak dapat dicegah hanya dengan menambah makanan kaya besi.',
            'highlights' => [
                ['icon' => 'beef', 'title' => 'Besi heme', 'text' => 'Ditemukan pada daging, unggas, dan hasil laut; umumnya lebih mudah diserap tubuh.'],
                ['icon' => 'sprout', 'title' => 'Besi non-heme', 'text' => 'Terdapat pada tempe, tahu, kacang-kacangan, sayuran hijau, dan pangan fortifikasi.'],
                ['icon' => 'citrus', 'title' => 'Padukan vitamin C', 'text' => 'Jambu biji, jeruk, tomat, dan paprika dapat membantu penyerapan besi non-heme.'],
            ],
            'sections' => [
                ['title' => 'Susun piring yang mendukung pembentukan darah', 'body' => 'Padukan sumber protein, pangan kaya besi, sayur, buah sumber vitamin C, serta sumber vitamin B12 dan folat sesuai kebutuhan. Teh dan kopi yang diminum bersamaan dengan makanan dapat menghambat penyerapan besi non-heme; beri jeda bila Anda berisiko kekurangan besi.', 'aside' => 'Contoh sehari: nasi, ikan atau tempe, tumis sayuran hijau, dan buah jambu. Variasikan menu sesuai budaya, ketersediaan, alergi, dan kondisi kesehatan.'],
                ['title' => 'Skrining dan suplemen secara tepat', 'body' => 'Pemeriksaan dapat dianjurkan pada kelompok atau situasi tertentu berdasarkan kebijakan kesehatan dan penilaian tenaga kesehatan. Suplemen zat besi bermanfaat bila memang diperlukan, tetapi dosis, durasi, efek samping, dan penyebab anemia perlu diperhatikan.', 'aside' => 'Jangan memulai atau membagikan suplemen dosis tinggi sebagai solusi universal. Kelebihan zat besi dapat berbahaya pada kondisi tertentu.'],
            ],
            'checklist' => true,
            'glossary' => [['Besi heme', 'Besi dari sumber hewani yang relatif lebih mudah diserap.'], ['Besi non-heme', 'Besi dari pangan nabati dan fortifikasi dengan penyerapan yang dipengaruhi komposisi makanan.'], ['Fortifikasi', 'Penambahan zat gizi pada pangan dalam proses produksi.']],
            'faq' => [['Apakah bayam saja cukup mencegah anemia?', 'Tidak selalu. Bayam mengandung besi non-heme dan folat, tetapi pencegahan memerlukan pola makan beragam serta penanganan faktor penyebab lain.'], ['Haruskah semua remaja minum tablet tambah darah?', 'Ikuti program dan rekomendasi resmi setempat serta arahan tenaga kesehatan. Kebutuhan individu dapat berbeda, terutama bila ada kondisi medis.']],
            'next' => ['route' => 'pemeriksaan', 'label' => 'Pahami pemeriksaan & penanganan'],
        ],
        'pemeriksaan-penanganan' => [
            'route' => 'pemeriksaan', 'step' => '05', 'eyebrow' => 'DARI KONSULTASI KE EVALUASI', 'title' => 'Pemeriksaan dan penanganan',
            'description' => 'Penanganan anemia yang baik dimulai dengan memastikan kondisi, menilai keparahan, dan mencari penyebab dasarnya.',
            'intro' => 'Tenaga kesehatan akan mempertimbangkan keluhan, riwayat makan dan menstruasi, obat, penyakit penyerta, riwayat keluarga, pemeriksaan fisik, dan hasil laboratorium. Tidak semua orang memerlukan rangkaian tes yang sama.',
            'highlights' => [
                ['icon' => 'messages', 'title' => 'Konsultasi', 'text' => 'Riwayat dan pemeriksaan membantu menentukan tes yang relevan.'],
                ['icon' => 'test-tube', 'title' => 'Darah lengkap', 'text' => 'Hemoglobin, hematokrit, jumlah dan indeks eritrosit memberi gambaran awal.'],
                ['icon' => 'search', 'title' => 'Cari penyebab', 'text' => 'Ferritin atau tes lain dipilih sesuai pola hasil dan dugaan klinis.'],
            ],
            'sections' => [
                ['title' => 'Apa yang dapat diperiksa?', 'body' => 'Hitung darah lengkap mencakup kadar hemoglobin dan indeks sel darah merah seperti MCV. Ferritin membantu menilai cadangan besi, tetapi dapat meningkat saat peradangan sehingga tidak ditafsirkan sendirian. Sesuai kebutuhan, tenaga kesehatan dapat menilai retikulosit, vitamin B12, folat, fungsi ginjal, penanda peradangan, atau sumber perdarahan.', 'aside' => 'Nilai rujukan dapat berbeda menurut usia, jenis kelamin, kehamilan, ketinggian tempat, metode laboratorium, dan pedoman yang digunakan.'],
                ['title' => 'Penanganan mengikuti penyebab', 'body' => 'Defisiensi besi dapat ditangani dengan perbaikan asupan dan preparat besi yang dipantau. Kekurangan B12 atau folat memerlukan penggantian zat yang tepat. Perdarahan perlu dicari dan ditangani. Anemia terkait penyakit kronis atau kelainan darah membutuhkan tata laksana kondisi dasarnya; kasus berat tertentu memerlukan penanganan khusus.', 'aside' => 'Tidak semua anemia membaik dengan zat besi. Mengonsumsi besi tanpa indikasi dapat menunda diagnosis penyebab yang penting.'],
            ],
            'timeline' => true,
            'glossary' => [['Darah lengkap', 'Panel laboratorium yang menilai sel darah merah, putih, dan trombosit.'], ['MCV', 'Ukuran rata-rata sel darah merah yang membantu mengelompokkan pola anemia.'], ['Retikulosit', 'Sel darah merah muda; memberi petunjuk respons sumsum tulang.']],
            'faq' => [['Apakah pemeriksaan hemoglobin saja cukup?', 'Hemoglobin memastikan ada tidaknya anemia menurut batas yang sesuai, tetapi biasanya belum menjelaskan penyebabnya.'], ['Berapa dosis zat besi yang harus diminum?', 'Dosis tidak boleh ditentukan dari situs ini. Tenaga kesehatan menyesuaikannya dengan usia, hasil pemeriksaan, penyebab, toleransi, dan kondisi lain.']],
            'next' => ['route' => 'referensi', 'label' => 'Lihat sumber & referensi'],
        ],
        'referensi' => [
            'route' => 'referensi', 'step' => '06', 'eyebrow' => 'SUMBER TEPERCAYA', 'title' => 'Referensi dan kredit akademik',
            'description' => 'Materi AnemiaCare dirangkum dari sumber kesehatan publik dan literatur ilmiah yang dapat ditelusuri.',
            'intro' => 'Halaman ini mencantumkan sumber utama yang digunakan sebagai landasan informasi. Tautan mengarah ke penerbit atau indeks resmi agar pembaca dapat memeriksa konteks dan pembaruan.',
            'highlights' => [
                ['icon' => 'badge-check', 'title' => 'Sumber terverifikasi', 'text' => 'Prioritas pada WHO, Kementerian Kesehatan RI, dan artikel tinjauan ilmiah.'],
                ['icon' => 'book-open', 'title' => 'Untuk pembelajaran', 'text' => 'Informasi disederhanakan tanpa menggantikan penilaian klinis individual.'],
                ['icon' => 'refresh-cw', 'title' => 'Perlu diperbarui', 'text' => 'Pedoman kesehatan berkembang; selalu periksa tanggal dan versi sumber.'],
            ],
            'references' => [
                ['World Health Organization', 'Anaemia', 'Fact sheet, 1 Mei 2023', 'https://www.who.int/news-room/fact-sheets/detail/anaemia'],
                ['World Health Organization', 'Guideline on haemoglobin cutoffs to define anaemia in individuals and populations', 'Geneva: WHO; 2024', 'https://www.who.int/publications/i/item/9789240088542'],
                ['Kementerian Kesehatan Republik Indonesia', 'Pedoman Pencegahan dan Penanggulangan Anemia pada Remaja Putri dan Wanita Usia Subur (WUS)', 'Jakarta: Kemenkes RI; 2018', 'https://ayosehat.kemkes.go.id/buku-pedoman-pencegahan-dan-penanggulangan-anemia-pada-remaja-putri-dan-wanita-usia-subur'],
                ['Camaschella C.', 'Iron-Deficiency Anemia', 'New England Journal of Medicine. 2015;372:1832–1843', 'https://doi.org/10.1056/NEJMra1401038'],
                ['Means RT Jr.', 'Iron Deficiency and Iron Deficiency Anemia: Implications and Impact in Pregnancy, Fetal Development, and Early Childhood Parameters', 'Nutrients. 2020;12(2):447', 'https://doi.org/10.3390/nu12020447'],
                ['Merck Manual Professional Edition', 'Overview of Anemia', 'Reviewed/revised May 2024', 'https://www.merckmanuals.com/professional/hematology-and-oncology/approach-to-the-patient-with-anemia/overview-of-anemia'],
            ],
            'sections' => [], 'glossary' => [], 'faq' => [],
            'next' => ['route' => 'home', 'label' => 'Kembali ke beranda'],
        ],
    ],
];
