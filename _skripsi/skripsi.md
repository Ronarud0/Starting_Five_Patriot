# Sistem Pendukung Keputusan Pemilihan Starting Five Tim Basket UNIKA Patriot Menggunakan Metode Simple Additive Weighting

**Disusun Oleh:**  
Ronald Manela Putra Jaya (23.N1.0041)

**FAKULTAS ILMU KOMPUTER**  
**UNIVERSITAS KATOLIK SOEGIJAPRANATA**  
**SEMARANG**  
**2026**

---

## DAFTAR ISI

* **BAB 1 PENDAHULUAN**
  * 1.1 Latar Belakang
  * 1.2 Rumusan Masalah
  * 1.3 Tujuan Penelitian
  * 1.4 Batasan Masalah
  * 1.5 Manfaat Penelitian
* **BAB 2 TINJAUAN PUSTAKA**
  * 2.1 Sistem Informasi
  * 2.2 Sistem Pendukung Keputusan (SPK)
  * 2.3 Metode Simple Additive Weighting (SAW)
  * 2.4 Bola Basket dan Starting Five
  * 2.5 Rancang Bangun
  * 2.6 Metode Waterfall
  * 2.7 Penelitian Terdahulu
* **BAB 3 METODE PENELITIAN**
  * 3.1 Kerangka Berpikir
  * 3.2 Objek Penelitian
  * 3.3 Sumber Data
  * 3.4 Populasi dan Sampel
  * 3.5 Metode Pengumpulan Data
  * 3.6 Kriteria dan Bobot Penilaian
  * 3.7 Metode Pengembangan Sistem
  * 3.8 Rancangan Sistem (Gambaran Umum)
  * 3.9 Metode Pengujian Sistem
  * 3.10 Jadwal Penelitian
* **BAB 4 HASIL DAN PEMBAHASAN**
  * Analisis Kebutuhan
  * Penentuan Kriteria dan Bobot
* **DAFTAR PUSTAKA**

---

## BAB 1 PENDAHULUAN

### 1.1 Latar Belakang

Bola basket merupakan cabang olahraga tim yang sangat mengandalkan strategi, kerja sama, dan ketepatan pengambilan keputusan, khususnya dalam menentukan komposisi pemain yang diturunkan pada setiap pertandingan. Bola basket merupakan olahraga beregu yang dimainkan oleh dua tim, masing-masing lima pemain, dengan tujuan memasukkan bola sebanyak-banyaknya ke keranjang lawan sekaligus mencegah kemasukan di keranjang sendiri [1]. Olahraga ini terus berkembang di Indonesia, ditandai dengan bergesernya kompetisi nasional dari KOBATAMA menjadi IBL (*Indonesia Basketball League*) dan meningkatnya minat pelajar maupun mahasiswa untuk berprestasi di cabang ini [1].

Proses penentuan *Starting five* pada tim bola basket UNIKA Patriot selama ini dilakukan oleh pelatih berdasarkan pengalaman dan penilaian secara langsung (*feeling*), tanpa didukung oleh data statistik pemain yang terdokumentasi secara terstruktur. Kondisi serupa juga ditemukan pada cabang olahraga lain, pada tim inti bola voli suatu unit kegiatan mahasiswa, proses seleksi pemain masih dilakukan berdasarkan spekulasi dan perasaan pelatih tanpa alat bantu, sehingga menyulitkan pengambilan keputusan ketika kemampuan antar pemain relatif setara [2]. Hal serupa juga terjadi pada olahraga sepak bola, di mana pelatih kerap kesulitan menentukan susunan *starting eleven* karena banyaknya kriteria yang harus dipertimbangkan secara bersamaan, dan perubahan bobot tiap kriteria terbukti dapat memengaruhi hasil akhir susunan pemain secara signifikan [3]. Penentuan pemain utama di UNIKA Patriot juga turut mempertimbangkan karakteristik tim lawan yang akan dihadapi, sehingga komposisi *Starting five* yang dipilih pelatih dapat berubah-ubah dari satu pertandingan ke pertandingan lainnya.

Pendekatan berbasis *feeling* ini menimbulkan sejumlah persoalan. Pertama, keputusan yang bersifat subjektif berpotensi menimbulkan persepsi kurang objektif di antara pemain, sebagaimana ditemukan pada kasus seleksi pemain berbasis *feeling* yang menyulitkan proses penilaian secara adil ketika kriteria tidak didokumentasikan dengan jelas [2]. Kedua, dengan banyaknya variabel yang harus dipertimbangkan secara bersamaan statistik pertandingan (*poin, rebound, assist, turnover*), kondisi fisik, kedisiplinan, dan karakteristik lawan, pelatih memerlukan waktu dan usaha yang tidak sedikit untuk mengambil keputusan secara manual pada setiap pertandingan, mengingat perubahan bobot antar kriteria saja sudah dapat mengubah hasil akhir keputusan secara berarti [3]. Ketiga, tidak adanya pencatatan data pemain yang terstruktur menyulitkan evaluasi perkembangan performa pemain dari waktu ke waktu, baik oleh pelatih maupun pengelola tim.

Permasalahan tersebut dapat diatasi dengan memanfaatkan teknologi sistem informasi, khususnya melalui penerapan Sistem Pendukung Keputusan (SPK). SPK merupakan sistem berbasis komputer yang dirancang untuk membantu pengambil keputusan dalam memilih alternatif terbaik dari beberapa pilihan yang ada, berdasarkan kriteria dan bobot penilaian yang telah ditentukan [4]. Sistem ini dikembangkan dengan menggunakan metode *Simple Additive Weighting* (SAW), yaitu salah satu pendekatan dalam pengambilan keputusan yang didasarkan pada penjumlahan nilai kriteria dari setiap alternatif dengan mempertimbangkan bobotnya. Metode SAW dipilih karena memiliki keunggulan dalam mempermudah proses evaluasi, yakni dengan memberikan bobot pada setiap kriteria yang relevan sehingga penilaian menjadi lebih sederhana dan terstruktur [5].

Berdasarkan uraian permasalahan di atas, penelitian ini merancang dan membangun sebuah Sistem Pendukung Keputusan berbasis web untuk membantu pelatih dalam menentukan *Starting five* tim bola basket UNIKA Patriot menggunakan metode *Simple Additive Weighting* (SAW). Sistem ini menyajikan data pemain secara terstruktur dan memberikan rekomendasi *Starting five* berdasarkan perhitungan yang objektif dan terukur, dengan tetap memberikan ruang bagi pelatih untuk mempertimbangkan faktor strategi terhadap lawan sebagai keputusan akhir. Dengan demikian, proses pemilihan pemain utama menjadi lebih transparan, efisien, dan dapat dipertanggungjawabkan secara data, tanpa menghilangkan peran penting pengalaman dan intuisi pelatih dalam pengambilan keputusan akhir.

### 1.2 Rumusan Masalah

Berdasarkan latar belakang di atas, maka permasalahan yang dapat dirumuskan sebagai berikut:

1. Bagaimana merancang dan membangun Sistem Pendukung Keputusan pemilihan *Starting five* tim bola basket UNIKA Patriot menggunakan metode *Simple Additive Weighting* (SAW)?
2. Bagaimana menentukan kriteria dan bobot penilaian pemain yang sesuai dengan kebutuhan pelatih dalam menentukan *starting five*?
3. Bagaimana cara menguji Sistem Pendukung Keputusan yang dibangun agar hasil rekomendasi *Starting five* sesuai dengan kebutuhan pelatih dan tim?

### 1.3 Tujuan Penelitian

Berdasarkan rumusan masalah di atas, maka tujuan penelitian yang ingin dicapai adalah sebagai berikut:

1. Merancang dan membangun Sistem Pendukung Keputusan berbasis web untuk pemilihan *Starting five* tim bola basket UNIKA Patriot menggunakan metode *Simple Additive Weighting* (SAW).
2. Menentukan kriteria dan bobot penilaian pemain yang relevan berdasarkan hasil diskusi dengan pelatih, sehingga dapat digunakan sebagai dasar perhitungan dalam sistem.
3. Melakukan pengujian terhadap sistem yang dibangun untuk memastikan sistem dapat berjalan sesuai kebutuhan dan menghasilkan rekomendasi *Starting five* yang tepat.

Dengan adanya sistem ini, diharapkan pelatih memiliki alat bantu pengambilan keputusan yang objektif dan efisien dalam menentukan *starting five*, serta tersedia pencatatan data pemain yang terstruktur sebagai dasar evaluasi performa dari waktu ke waktu.

### 1.4 Batasan Masalah

Agar pembahasan tetap terarah, penelitian ini dibatasi pada hal-hal berikut:

1. Objek penelitian adalah tim bola basket UNIKA Patriot dengan 17 pemain aktif.
2. Pemilihan *Starting Five* menggunakan metode SAW dengan enam kriteria, yaitu rata-rata poin, *rebound*, *assist*, *turnover*, kondisi fisik, dan kedisiplinan.
3. Nilai C1 sampai C4 dihitung dari data statistik pertandingan, baik resmi maupun *sparring*, pada periode 19 Mei sampai 26 September 2026. Nilai C5 dan C6 berasal dari penilaian pelatih dengan skala $1\text{–}5$ yang diinput per periode bulanan.
4. Sistem berbasis web dan digunakan oleh dua pengguna, yaitu *manager* dan pelatih. Pemain tidak diberi akses ke sistem.
5. Keluaran sistem berupa rekomendasi lima pemain dengan skor tertinggi. Keputusan akhir susunan pemain tetap berada di tangan pelatih, dan sistem belum mempertimbangkan komposisi posisi pemain.
6. Pengembangan sistem dibatasi sampai tahap pengujian dengan *Black Box Testing*, sedangkan pemeliharaan sistem tidak termasuk dalam cakupan penelitian.

### 1.5 Manfaat Penelitian

Secara teoretis, penelitian ini memperkaya kajian penerapan SAW pada olahraga bola basket, khususnya untuk pemilihan *Starting Five* yang memadukan statistik pertandingan dengan penilaian pelatih. Secara praktis, bagi pelatih tersedia alat bantu yang menghitung peringkat pemain berdasarkan data dan bobot yang sesuai karakter lawan. Bagi *manager* dan tim, pencatatan statistik, penilaian, dan riwayat hasil perhitungan tersimpan rapi dan dapat ditinjau kembali. Bagi peneliti selanjutnya, rancangan sistem dan temuan penanganan kriteria *turnover* dapat dikembangkan, misalnya dengan pertimbangan komposisi posisi.

---

## BAB 2 TINJAUAN PUSTAKA

### 2.1 Sistem Informasi

Sistem informasi dapat diartikan sebagai kombinasi antara aktivitas manusia dan teknologi yang digunakan untuk mendukung kegiatan operasional serta proses pengambilan keputusan dalam suatu organisasi. Dalam konteks tim olahraga, sistem informasi dapat berperan penting untuk mendokumentasikan data atlet secara terstruktur, sehingga proses pengambilan keputusan yang sebelumnya bersifat manual dapat dilakukan secara lebih cepat, akurat, dan berbasis data [6].

Sistem dapat dipahami sebagai kumpulan elemen yang saling berkaitan dan bekerja sama untuk mencapai suatu tujuan tertentu. Beberapa ahli mendefinisikan sistem sebagai kumpulan objek seperti manusia, sumber daya, konsep, dan prosedur yang saling berhubungan untuk menjalankan suatu fungsi tertentu [4].

### 2.2 Sistem Pendukung Keputusan (SPK)

Definisi awal *Decision Support System* (DSS) menjelaskan bahwa sistem ini dirancang untuk membantu para manajer dalam mengambil keputusan pada situasi yang bersifat semi-terstruktur, yaitu kondisi yang memerlukan kombinasi analisis sistematis dan pertimbangan manusia. DSS tidak dimaksudkan untuk menggantikan peran pengambil keputusan, melainkan sebagai alat pendukung yang dapat meningkatkan kemampuan mereka dalam menganalisis dan memilih alternatif terbaik [4].

Sistem ini digunakan terutama dalam pengambilan keputusan yang tidak dapat sepenuhnya diselesaikan dengan algoritma atau model matematis, sehingga tetap membutuhkan intuisi, pengalaman, dan penilaian subjektif manusia [4]. DSS membantu dengan menyediakan informasi yang relevan, mengolah data, serta menyajikan berbagai alternatif solusi untuk dipertimbangkan sebelum keputusan akhir diambil oleh pengguna.

Walaupun tidak selalu disebutkan secara langsung dalam definisi awal, DSS umumnya diasumsikan sebagai sistem berbasis komputer yang beroperasi secara interaktif dan online, serta mampu menampilkan output dalam bentuk visual seperti grafik. Namun, karena definisi awalnya cukup luas, muncul berbagai interpretasi dan definisi baru yang menimbulkan perbedaan pendapat mengenai konsep DSS, yang kemudian menjadi bahan pembahasan lebih lanjut [4].

### 2.3 Metode Simple Additive Weighting (SAW)

Metode *Simple Additive Weighting* (SAW) merupakan salah satu teknik pengambilan keputusan yang dikenal sederhana dan mudah diterapkan dalam berbagai kondisi, terutama dalam menentukan alternatif terbaik. Metode ini bekerja berdasarkan prinsip penjumlahan terbobot, di mana setiap alternatif dinilai dari sejumlah kriteria atau atribut yang telah ditentukan. Setiap nilai kinerja pada atribut tersebut akan dikombinasikan dengan bobot tertentu, sehingga mencerminkan tingkat kepentingan masing-masing kriteria dalam proses pengambilan keputusan [5].

Dalam penerapannya, bobot yang telah ditentukan akan dikalikan dengan nilai kinerja setiap alternatif pada masing-masing kriteria, kemudian hasilnya dijumlahkan untuk memperoleh skor akhir. Skor ini selanjutnya digunakan sebagai dasar evaluasi untuk membandingkan seluruh alternatif yang tersedia [5]. Alternatif dengan nilai tertinggi dianggap sebagai pilihan terbaik, karena menunjukkan tingkat kinerja paling optimal secara keseluruhan berdasarkan kriteria yang telah ditetapkan.

Dengan pendekatan penjumlahan terbobot, metode ini dinilai efektif dalam mengolah data menjadi informasi yang dapat dijadikan dasar pertimbangan. Sebagai contoh, penelitian yang dilakukan oleh Hamidah dan rekan-rekannya menyimpulkan bahwa metode SAW dapat menghasilkan keputusan yang optimal melalui perhitungan nilai preferensi pada setiap alternatif. Alternatif yang memiliki nilai preferensi tertinggi akan dipilih sebagai solusi terbaik, karena dianggap paling memenuhi kriteria yang telah ditetapkan. Hal ini menunjukkan bahwa metode SAW tidak hanya mudah diterapkan, tetapi juga mampu memberikan hasil yang akurat dan relevan dalam mendukung proses pengambilan keputusan [7]. Penerapan SAW pada bidang olahraga, termasuk untuk memilih *Starting Five* pada bola basket yang menjadi topik penelitian ini, dibahas pada subbab 2.7.

Dalam praktiknya, perhitungan SAW berjalan lewat beberapa langkah. Nilai tiap alternatif pada setiap kriteria lebih dulu disusun dalam matriks keputusan, sementara bobot kriteria ditentukan dengan total sama dengan $1$ [8]. Karena satuan antar kriteria biasanya tidak sama, nilai-nilai itu dinormalisasi supaya bisa dibandingkan secara adil [8]. Kriteria *benefit*, yaitu kriteria yang makin besar makin baik, dinormalisasi dengan membagi nilai alternatif dengan nilai terbesar pada kriteria tersebut. Kriteria *cost*, yaitu kriteria yang makin kecil makin baik, dinormalisasi dengan membagi nilai terkecil pada kriteria tersebut dengan nilai alternatif [9], [8].

$$
r_{ij} = \frac{x_{ij}}{\max(x_j)} \quad \text{untuk kriteria benefit} \quad (2.1)
$$

$$
r_{ij} = \frac{\min(x_j)}{x_{ij}} \quad \text{untuk kriteria cost} \quad (2.2)
$$

Di sini $r_{ij}$ adalah nilai normalisasi alternatif ke-$i$ pada kriteria ke-$j$, dan $x_{ij}$ adalah nilai aslinya. Setelah semua nilai ternormalisasi, skor akhir tiap alternatif didapat dengan mengalikan nilai normalisasi dengan bobot kriterianya, lalu menjumlahkan hasilnya [9], [8].

$$
V_i = \sum_{j=1}^{n} w_j \times r_{ij} \quad (2.3)
$$

$V_i$ adalah skor akhir alternatif ke-$i$, $w_j$ bobot kriteria ke-$j$, dan $n$ jumlah kriteria. Alternatif dengan $V_i$ terbesar menempati peringkat teratas [8].

### 2.4 Bola Basket dan Starting Five

Bola basket adalah permainan yang dimainkan oleh dua regu berlawanan, di mana masing-masing regu terdiri atas lima pemain di lapangan, dengan jumlah pemain pengganti maksimal tujuh orang sehingga total pemain dalam satu regu paling banyak dua belas orang [10]. Kelima pemain yang bermain sejak awal pertandingan disebut sebagai *starting five*, setara dengan konsep sebelas pemain inti pada olahraga sepak bola yang diturunkan di awal laga [10].

Penentuan *Starting five* berkaitan erat dengan strategi permainan yang akan diterapkan tim. Beberapa strategi umum dalam bola basket meliputi *Set Play Offense* (pola serangan yang telah direncanakan sebelumnya, dengan parameter penilaian seperti *dribble, passing, shooting,* dan *stand*), *Fast Break Offense* (strategi serangan cepat yang mengandalkan kecepatan, *passing, shooting*, stamina, dan *jumping*), serta strategi pertahanan seperti *Man to Man Defense* dan *Zone Defense* [10]. Pemilihan *Starting five* yang sesuai dengan strategi yang akan diterapkan menjadi krusial karena tiap strategi membutuhkan kombinasi kemampuan pemain yang berbeda-beda, sehingga pelatih perlu mempertimbangkan berbagai kriteria penilaian pemain secara bersamaan sebelum memutuskan komposisi pemain yang diturunkan [10].

### 2.5 Rancang Bangun

Rancang bangun merupakan suatu tahapan yang mencakup proses penerjemahan hasil analisis sistem ke dalam bentuk pemrograman, sehingga mampu memberikan gambaran yang jelas dan terperinci mengenai bagaimana setiap bagian sistem akan dibangun dan dioperasikan. Proses ini tidak hanya berfokus pada implementasi teknis, tetapi juga memastikan bahwa seluruh komponen sistem dapat saling terintegrasi dengan baik sesuai dengan kebutuhan yang telah dianalisis sebelumnya. Dalam hal ini, desain diartikan sebagai aktivitas merancang sistem baru yang ditujukan untuk mengatasi berbagai permasalahan yang dihadapi organisasi, dengan cara menentukan dan memilih alternatif solusi terbaik agar sistem yang dihasilkan efektif, efisien, dan sesuai dengan tujuan yang diharapkan [11].

### 2.6 Metode Waterfall

Model *Waterfall* adalah metode pengembangan perangkat lunak yang menerapkan alur kerja linear dan berurutan, di mana setiap tahap dilaksanakan secara sistematis sebelum berlanjut ke tahap berikutnya, layaknya aliran air yang mengalir dari atas ke bawah. Pendekatan ini menekankan keteraturan proses sehingga setiap fase memiliki tujuan dan hasil yang jelas sebelum masuk ke fase selanjutnya. Adapun tahapan dalam model ini meliputi analisis kebutuhan untuk memahami sistem yang akan dibangun, perancangan sistem sebagai gambaran solusi, proses pengkodean untuk merealisasikan desain ke dalam program, tahap pengujian guna memastikan sistem berjalan dengan baik, serta pemeliharaan untuk menjaga dan meningkatkan kinerja sistem setelah digunakan. Dengan struktur yang jelas dan terarah, model *Waterfall* membantu menghasilkan perangkat lunak yang lebih terkontrol dan sesuai dengan kebutuhan pengguna [12].

### 2.7 Penelitian Terdahulu

Penerapan SAW untuk memilih pemain olahraga sudah beberapa kali dilakukan. Bayuni dan Hadinata [10] membangun sistem pendukung keputusan berbasis web untuk menentukan *Starting Five* pemain basket Club Koba Utama. Kriteria yang mereka pakai berupa kemampuan teknis pemain, seperti *dribble, passing,* dan *shooting*, yang dikelompokkan menurut strategi permainan, dengan nilai tiap pemain diinput oleh pelatih. Sistem tersebut diuji dengan *Black Box Testing* dan digunakan oleh pelatih sebagai satu-satunya pengguna. Pada olahraga futsal, Yansyah dan Yudhistira [13] menerapkan SAW untuk menyeleksi 28 pemain Club Bondpeace dengan enam kriteria kemampuan (kecepatan, *passing, defense, offensive, shooting,* dan daya tahan), yang nilai dan bobotnya diberikan langsung oleh pelatih atau pakar, dengan perhitungan memakai Microsoft Excel. Pada bagian saran, mereka menyarankan agar penelitian lanjutan mengintegrasikan data statistik pemain.

Kedua penelitian itu menilai pemain dari penilaian kemampuan yang nilai dan bobotnya diberikan langsung oleh pelatih atau pakar. Penelitian ini melengkapinya dengan data statistik pertandingan (poin, *rebound, assist,* dan *turnover*) yang dihitung otomatis sebagai rata-rata pada rentang tanggal yang dipilih, lalu dikombinasikan dengan penilaian pelatih untuk kondisi fisik dan kedisiplinan. Sistem juga memisahkan peran *manager* dan pelatih, menyediakan profil bobot yang dapat dipilih sesuai karakteristik lawan, serta menyimpan riwayat hasil perhitungan sehingga rekomendasi dari berbagai periode dapat ditinjau kembali.

**Tabel 2.1 Penelitian Terdahulu**

| No | Peneliti | Objek dan Metode | Kriteria dan Data | Perbedaan dengan Penelitian Ini |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Bayuni & Hadinata (2023) [10] | Club Koba Utama, SAW, RUP, Black Box | Kemampuan teknis per strategi, dinilai pelatih | Penelitian ini memakai statistik pertandingan otomatis, dua peran, dan riwayat hasil |
| 2 | Yansyah & Yudhistira (2025) [13] | Club Futsal Bondpeace, SAW, dihitung di Excel | Kecepatan, *passing, defense, offensive, shooting*, daya tahan; nilai dan bobot dari pelatih | Penelitian ini memakai data statistik otomatis, dua peran, dan riwayat hasil |
| 3 | Penelitian ini | UNIKA Patriot, SAW, *Waterfall*, Black Box | Rata-rata poin, *rebound, assist, turnover*, plus fisik dan kedisiplinan dari pelatih | - |

---

## BAB 3 METODE PENELITIAN

### 3.1 Kerangka Berpikir

```text
+-------------------------------------------------------+
|                 Identifikasi Masalah                  |
|         Pemilihan starting five masih subjektif       |
+-------------------------------------------------------+
                            |
                            v
+-------------------------------------------------------+
|                   Analisis Kebutuhan                  |
|           Kriteria dan bobot penilaian pemain         |
+-------------------------------------------------------+
                            |
                            v
+-------------------------------------------------------+
|                   Perancangan Sistem                  |
|      Desain database, ERD, alur perhitungan SAW       |
+-------------------------------------------------------+
                            |
                            v
+-------------------------------------------------------+
|                      Implementasi                     |
|            Pembangunan sistem berbasis web            |
+-------------------------------------------------------+
                            |
                            v
+-------------------------------------------------------+
|                    Pengujian Sistem                   |
|              Black box testing tiap modul             |
+-------------------------------------------------------+
                            |
                            v
+-------------------------------------------------------+
|                         Hasil                         |
|         Rekomendasi starting five yang objektif       |
+-------------------------------------------------------+
```

*Gambar 3.1 Kerangka Berpikir*

Penelitian ini diawali dari permasalahan nyata yang ditemukan pada tim bola basket UNIKA Patriot, yaitu proses penentuan *Starting five* yang masih dilakukan oleh pelatih berdasarkan pengalaman dan penilaian langsung (*feeling*), tanpa didukung oleh data statistik pemain yang terstruktur. Permasalahan ini kemudian dianalisis untuk menentukan kebutuhan sistem, kriteria penilaian, serta metode yang tepat untuk menyelesaikannya. Metode *Simple Additive Weighting* (SAW) dipilih sebagai metode perhitungan karena kesederhanaan dan keterukurannya, sementara model *Waterfall* digunakan sebagai metode pengembangan sistem karena kebutuhan sistem yang relatif sudah jelas sejak tahap awal.

### 3.2 Objek Penelitian

Objek penelitian ini adalah tim bola basket UNIKA Patriot, Universitas Katolik Soegijapranata Semarang, khususnya dalam proses penentuan *Starting five* yang dilakukan oleh pelatih tim.

### 3.3 Sumber Data

1. **Data Primer**  
   Data primer diperoleh secara langsung dari objek penelitian, meliputi:
   * Hasil wawancara dengan pelatih tim bola basket UNIKA Patriot mengenai kriteria penilaian pemain, bobot kepentingan tiap kriteria, dan kebutuhan sistem.
   * Data statistik pemain (*box score*) dari setiap pertandingan resmi maupun *sparring* yang telah dilaksanakan, mencakup poin, *rebound, assist, turnover,* dan menit bermain, yang diambil dari dokumen *box score* resmi FIBA, dengan hanya data tim UNIKA Patriot yang disimpan di sistem.
   * Hasil penilaian pelatih terhadap kondisi fisik dan kedisiplinan pemain per periode.

2. **Data Sekunder**  
   Data sekunder diperoleh dari studi pustaka, meliputi jurnal ilmiah, buku, dan penelitian terdahulu yang berkaitan dengan Sistem Pendukung Keputusan, metode SAW, dan pengembangan sistem berbasis web.

### 3.4 Populasi dan Sampel

Populasi dalam penelitian ini adalah seluruh pemain tim bola basket UNIKA Patriot, yaitu 17 pemain aktif. Karena jumlahnya kecil dan seluruh pemain merupakan kandidat yang dipertimbangkan pelatih dalam menentukan *Starting Five*, penelitian ini menggunakan seluruh anggota populasi sebagai sampel (*total sampling*), sehingga ke-17 pemain menjadi alternatif dalam perhitungan SAW.

Data statistik yang dipakai adalah data pertandingan tim UNIKA Patriot pada periode 19 Mei 2026 sampai 26 September 2026, yaitu 7 pertandingan yang terdiri dari 4 pertandingan resmi dan 3 pertandingan *sparring*, dengan total 89 catatan statistik pemain. Seluruh pertandingan tersebut diimpor dari dokumen *box score* FIBA. Seluruh 17 pemain memiliki sedikitnya satu catatan statistik, dengan jumlah pertandingan 2 sampai 7 per pemain, sehingga ke-17 pemain masuk dalam perhitungan SAW. Penilaian kondisi fisik dan kedisiplinan diinput pelatih untuk seluruh 17 pemain pada periode September sampai November 2026 dengan skala $1\text{–}5$. Adapun pelatih dipilih sebagai narasumber wawancara secara *purposive* karena pelatih yang menentukan *Starting Five* dan menilai kondisi fisik serta kedisiplinan pemain.

### 3.5 Metode Pengumpulan Data

Metode pengumpulan data yang digunakan dalam penelitian ini adalah sebagai berikut:

1. **Observasi**  
   Pengamatan langsung terhadap proses latihan dan pertandingan tim bola basket UNIKA Patriot untuk memahami kondisi nyata proses penentuan *Starting five* yang berjalan saat ini.
2. **Wawancara**  
   Kepada pelatih tim bola basket UNIKA Patriot untuk menggali kriteria penilaian pemain, bobot kepentingan tiap kriteria, serta kebutuhan fungsional sistem yang akan dibangun.
3. **Studi Dokumentasi**  
   Pengumpulan data statistik pertandingan dan catatan penilaian pelatih terhadap kondisi fisik dan kedisiplinan pemain.
4. **Studi Pustaka**  
   Mempelajari jurnal, buku, dan referensi ilmiah terkait SPK, metode SAW, dan pengembangan sistem.

### 3.6 Kriteria dan Bobot Penilaian

Kriteria yang dipakai dalam perhitungan SAW ditetapkan berdasarkan wawancara dengan pelatih tim dan dirangkum pada Tabel 3.1.

**Tabel 3.1 Kriteria Penilaian**

| Kode | Kriteria | Jenis Atribut | Keterangan |
| :--- | :--- | :--- | :--- |
| C1 | Rata-rata Poin per Pertandingan | *Benefit* | Semakin tinggi semakin baik |
| C2 | Rata-rata *Rebound* | *Benefit* | Semakin tinggi semakin baik |
| C3 | Rata-rata *Assist* | *Benefit* | Semakin tinggi semakin baik |
| C4 | Rata-rata *Turnover* | *Cost* | Semakin rendah semakin baik |
| C5 | Kondisi Fisik/Kebugaran | *Benefit* | Skor penilaian pelatih (1-5) |
| C6 | Kedisiplinan | *Benefit* | Skor penilaian pelatih (1-5) |

Karena pelatih biasanya menyesuaikan susunan pemain dengan karakter lawan dan kebutuhan tim, sistem menyediakan lima profil bobot kriteria, seperti terlihat pada Tabel 3.2. Empat profil (*Seimbang, Offense, Defense,* dan *Fisik*) telah memiliki bobot awal, sedangkan *Profil Bebas* bobotnya diisi sendiri oleh pelatih. Pelatih mengaktifkan satu profil melalui halaman pengaturan bobot, dan perhitungan SAW selalu memakai profil yang sedang aktif.

**Tabel 3.2 Profil Bobot**

| Profil Bobot | Prioritas | C1 | C2 | C3 | C4 | C5 | C6 | Total |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| Seimbang | Bobot merata pada semua kriteria | 0,1667 | 0,1667 | 0,1667 | 0,1667 | 0,1667 | 0,1665 | 1,0000 |
| *Offense* | Poin, *assist*, dan *rebound* | 0,30 | 0,20 | 0,25 | 0,10 | 0,10 | 0,05 | 1,00 |
| *Defense* | *Rebound* dan *turnover* minimal | 0,10 | 0,30 | 0,10 | 0,30 | 0,10 | 0,10 | 1,00 |
| Fisik | Kondisi fisik dan kedisiplinan | 0,10 | 0,10 | 0,10 | 0,10 | 0,30 | 0,30 | 1,00 |
| Bebas | Bobot diisi pelatih | - | - | - | - | - | - | - |

Bobot awal keempat profil ditetapkan oleh peneliti berdasarkan wawancara dengan pelatih dan dapat diubah pelatih kapan saja, dengan total bobot tiap profil tetap sama dengan $1$ ($100\%$) sesuai ketentuan perhitungan SAW [8].

Nilai kriteria pada sistem diperoleh dengan dua cara:

* **C1 sampai C4** dihitung otomatis dari data statistik pertandingan: sistem mengambil rata-rata poin, *rebound, assist,* dan *turnover* tiap pemain pada rentang tanggal yang dipilih pelatih.
* **C5 (kondisi fisik) dan C6 (kedisiplinan)** berasal dari penilaian pelatih dengan skala $1\text{–}5$ yang diinput per periode bulanan. Saat perhitungan dijalankan, sistem memakai penilaian periode terbaru yang tidak melewati tanggal akhir rentang.

Pemain yang tidak punya data statistik pada rentang tanggal yang dipilih tidak diikutkan dalam perhitungan, sehingga peringkat hanya disusun dari pemain yang memang bermain pada periode tersebut.

Normalisasi kriteria *benefit* (C1, C2, C3, C5, dan C6) mengikuti Persamaan (2.1) pada Bab 2.3, sedangkan C4 (*turnover*) diperlakukan sebagai *cost* karena *turnover* yang makin sedikit justru makin baik. Khusus C4, rata-rata *turnover* seorang pemain bisa bernilai nol, yang menandakan kondisi terbaik, sementara rumus *cost* pada Persamaan (2.2) tidak dapat dihitung pada pembagi nol. Karena itu, sistem menambahkan $1$ pada nilai terkecil dan pada nilai tiap pemain:

$$
r_{ij} = \frac{\min(x_j) + 1}{x_{ij} + 1} \quad \text{untuk kriteria cost (C4)} \quad (3.1)
$$

Dengan cara ini, pemain tanpa *turnover* memperoleh nilai normalisasi $1$, dan urutan antar pemain tetap terjaga. Skor akhir kemudian diurutkan dari yang terbesar, dan lima pemain teratas menjadi rekomendasi *Starting Five*.

### 3.7 Metode Pengembangan Sistem

Penelitian ini menggunakan model *Waterfall* dalam pengembangan sistem, dengan tahapan sebagai berikut [14]:

1. **Analisis Kebutuhan**  
   Mengumpulkan dan menganalisis kebutuhan sistem melalui wawancara dan observasi terhadap pelatih dan tim bola basket UNIKA Patriot, meliputi kebutuhan fungsional (input data pemain, perhitungan SAW, output rekomendasi) dan non-fungsional (kemudahan penggunaan, keamanan data).
2. **Desain Sistem**  
   Merancang arsitektur sistem meliputi *Use Case Diagram*, *Activity Diagram*, *Entity Relationship Diagram* (ERD), serta rancangan antarmuka (*mockup*) sistem.
3. **Penulisan Kode Program (*Coding*)**  
   Mengimplementasikan hasil desain ke dalam kode program menggunakan framework Laravel (PHP) dengan basis data SQLite, yang dipilih karena tidak memerlukan server terpisah dan seluruh data tersimpan dalam satu berkas sehingga mudah dipindahkan.
4. **Pengujian (*Testing*)**  
   Menguji sistem menggunakan metode *Black Box Testing* untuk memastikan seluruh fungsi berjalan sesuai kebutuhan.
5. **Pemeliharaan (*Maintenance*)**  
   Tahap ini berada di luar ruang lingkup penelitian karena keterbatasan waktu penelitian, namun disebutkan sebagai bagian dari siklus pengembangan sistem secara umum.

### 3.8 Rancangan Sistem (Gambaran Umum)

Rancangan sistem akan dijelaskan lebih rinci pada Bab IV, namun secara umum sistem mencakup:

* **Modul Data Pemain:** Mengelola data pribadi dan statistik pemain.
* **Modul Kriteria dan Bobot:** Mengelola kriteria penilaian dan profil bobot (termasuk fitur profil berdasarkan karakteristik lawan).
* **Modul Perhitungan SAW:** Melakukan normalisasi data dan perhitungan skor akhir tiap pemain.
* **Modul Hasil Rekomendasi:** Menampilkan peringkat pemain dan rekomendasi *starting five*.
* **Modul Impor Box Score FIBA:** Membaca dokumen PDF *box score*, mencocokkan pemain berdasarkan nomor punggung, menampilkan pratinjau, dan menyimpan statistik tim UNIKA Patriot setelah dikonfirmasi *manager*.
* **Modul Pemantauan Performa:** Menampilkan *dashboard* ringkasan dan grafik tren performa pemain per pertandingan sebagai informasi pendukung di luar perhitungan SAW.

Sistem digunakan oleh dua jenis pengguna dengan hak akses berbeda. *Manager* mengelola data pemain, data pertandingan, dan statistik pertandingan. Pelatih menginput penilaian kondisi fisik dan kedisiplinan, mengatur bobot kriteria, menjalankan perhitungan SAW, lalu melihat hasil beserta riwayatnya. Setiap perhitungan yang dijalankan tersimpan, sehingga hasilnya bisa dibuka lagi kapan saja. Pemain tidak diberi akses ke sistem, supaya mereka tidak mengetahui lebih dulu apakah masuk *Starting Five* sebelum pertandingan.

Hasil perhitungan disajikan sebagai rekomendasi. Keputusan akhir susunan pemain tetap berada di tangan pelatih, yang bisa mempertimbangkan strategi dan karakteristik lawan.

### 3.9 Metode Pengujian Sistem

Penggunaan metode *black-box testing* dalam pengujian aplikasi web sangat penting karena berfokus pada fungsi sistem dari sisi pengguna tanpa melihat kode internal. Pendekatan ini memastikan setiap fitur berjalan sesuai kebutuhan serta membantu meningkatkan kualitas, keandalan, dan pengalaman pengguna di berbagai kondisi penggunaan. Pengujian dilakukan terhadap setiap modul sistem (input data pemain, perhitungan SAW, dan output rekomendasi *starting five*) untuk memastikan seluruh fungsi berjalan sesuai dengan yang diharapkan [15].

### 3.10 Jadwal Penelitian

Penelitian ini direncanakan berlangsung selama 4 bulan, dimulai dari tahap analisis kebutuhan hingga penyusunan laporan akhir. Rincian jadwal pelaksanaan penelitian disajikan pada Tabel 3.3 berikut:

**Tabel 3.3 Jadwal Penelitian**

| Kegiatan | Bulan 1 | Bulan 2 | Bulan 3 | Bulan 4 |
| :--- | :---: | :---: | :---: | :---: |
| Analisis Kebutuhan (wawancara & observasi) | ✔ | | | |
| Desain Sistem | ✔ | ✔ | | |
| Pengumpulan Data Pemain | | ✔ | | |
| *Coding*/Implementasi | | ✔ | ✔ | |
| Pengujian Sistem | | | ✔ | |
| Penyusunan Laporan | | | ✔ | ✔ |

Berdasarkan tabel di atas, tahap analisis kebutuhan dan desain sistem dilakukan pada bulan pertama dan kedua secara beririsan, mengingat hasil wawancara dengan pelatih dapat memengaruhi keputusan desain sistem yang sedang berjalan. Tahap implementasi (*coding*) dan pengujian sistem dijadwalkan pada bulan kedua hingga ketiga, sementara penyusunan laporan dilakukan secara bertahap mulai bulan ketiga hingga akhir penelitian pada bulan keempat.

---

## BAB 4 HASIL DAN PEMBAHASAN

Bab ini memaparkan hasil perancangan dan pembangunan Sistem Pendukung Keputusan pemilihan *Starting Five* tim bola basket UNIKA Patriot. Pemaparan mengikuti tahapan model *Waterfall* yang telah dijelaskan pada Bab 3, mulai dari analisis kebutuhan, penentuan kriteria dan bobot, perancangan, implementasi, hingga pengujian sistem.

### Analisis Kebutuhan

#### Kondisi Proses yang Berjalan

Berdasarkan observasi dan wawancara dengan pelatih, penentuan *Starting Five* pada tim UNIKA Patriot selama ini bertumpu pada pengalaman dan penilaian langsung pelatih. Data statistik pemain belum terdokumentasi secara terstruktur, sehingga pelatih harus mengingat performa tiap pemain sambil mempertimbangkan karakteristik lawan yang akan dihadapi. Kondisi inilah yang melatarbelakangi kebutuhan akan sistem yang mampu mencatat data pemain dan memberikan rekomendasi berdasarkan perhitungan yang terukur. `[ISI: tambahkan satu-dua kalimat temuan spesifik dari wawancara, misalnya kapan wawancara dilakukan dan hal apa yang paling dikeluhkan pelatih.]`

#### Pengguna Sistem

Sistem ini digunakan oleh dua jenis pengguna dengan tugas yang berbeda. *Manager* bertugas mengelola data pemain, data pertandingan, dan statistik pertandingan. Pelatih bertugas menginput penilaian kondisi fisik dan kedisiplinan, mengatur bobot kriteria, menjalankan perhitungan SAW, serta melihat hasil rekomendasi dan riwayatnya. Pemain tidak diberi akses ke sistem, supaya mereka tidak mengetahui lebih dulu apakah masuk *Starting Five* sebelum pertandingan dimulai.

#### Kebutuhan Fungsional

Kebutuhan fungsional disusun dari hasil wawancara dan dirangkum pada Tabel 4.1.

**Tabel 4.1 Kebutuhan Fungsional**

| Kode | Pengguna | Kebutuhan |
| :--- | :--- | :--- |
| KF-01 | *Manager*, Pelatih | Masuk dan keluar dari sistem menggunakan *username* dan *password* |
| KF-02 | *Manager* | Menambah, mengubah, menghapus, dan melihat data pemain (nama, posisi, nomor punggung, status) |
| KF-03 | *Manager* | Menambah, mengubah, menghapus, dan melihat data pertandingan (tanggal, lawan, jenis pertandingan) |
| KF-04 | *Manager* | Menginput, memperbarui, dan menghapus statistik pemain pada tiap pertandingan (poin, *rebound, assist, turnover,* menit bermain) |
| KF-05 | Pelatih | Menginput penilaian kondisi fisik dan kedisiplinan tiap pemain per periode bulanan dengan skala 1 sampai 5 |
| KF-06 | Pelatih | Mengatur bobot setiap kriteria pada tiap profil bobot |
| KF-07 | Pelatih | Menjalankan perhitungan SAW dengan memilih rentang tanggal dan profil bobot |
| KF-08 | Pelatih | Melihat peringkat seluruh pemain dan rekomendasi *Starting Five* |
| KF-09 | Pelatih | Melihat riwayat hasil perhitungan SAW yang pernah dijalankan |

#### Kebutuhan Non-Fungsional

**Tabel 4.2 Kebutuhan Non-Fungsional**

| Kode | Aspek / Kategori | Kebutuhan |
| :--- | :--- | :--- |
| KN-01 | Keamanan akses | Setiap halaman hanya bisa dibuka setelah *login*, dan hak akses dibatasi sesuai peran pengguna |
| KN-02 | Kemudahan penggunaan | Sistem berbasis web dengan tampilan sederhana sehingga mudah dipakai pelatih dan *manager* |
| KN-03 | Integritas data | Input divalidasi, data yang masih terkait tidak dapat dihapus, dan total bobot kriteria harus sama dengan $1$ |
| KN-04 | Keterlacakan | Hasil setiap perhitungan SAW tersimpan sehingga dapat ditinjau kembali |

### Penentuan Kriteria dan Bobot

Kriteria penilaian ditetapkan bersama pelatih dan terdiri atas enam kriteria. Empat kriteria pertama berasal dari statistik pertandingan, yang dicatat secara objektif pada setiap laga. Dua kriteria terakhir, yaitu kondisi fisik dan kedisiplinan, berasal dari penilaian pelatih karena aspek tersebut tidak tercermin dalam *box score*. `[ISI: sesuaikan alasan pemilihan kriteria dengan hasil wawancaramu.]`

**Tabel 4.3 Kriteria Penilaian**

| Kode | Kriteria | Jenis | Sumber Data |
| :--- | :--- | :--- | :--- |
| C1 | Rata-rata Poin | *Benefit* | Statistik pertandingan |
| C2 | Rata-rata *Rebound* | *Benefit* | Statistik pertandingan |
| C3 | Rata-rata *Assist* | *Benefit* | Statistik pertandingan |
| C4 | Rata-rata *Turnover* | *Cost* | Statistik pertandingan |
| C5 | Kondisi Fisik | *Benefit* | Penilaian pelatih (skala 1-5) |
| C6 | Kedisiplinan | *Benefit* | Penilaian pelatih (skala 1-5) |

Pelatih dapat memilih salah satu dari empat profil bobot sebelum perhitungan dijalankan, tergantung karakteristik lawan. Nilai bobot tiap profil ditunjukkan pada Tabel 4.4, dengan total bobot setiap profil sama dengan $1$.

---

## DAFTAR PUSTAKA

* **[1]** I. Dias, A. Rismayadi, and B. Erawan, “Profil kondisi fisik atlet bola basket putri tingkat SMA se-Jawa Barat,” 2016.
* **[2]** A. N. Rahmawati, A. Y. Astuti, and E. Kumalasari, “Sistem pendukung keputusan pemilihan pemain inti bola voli UKM BVAD menggunakan metode AHP,” 2023. [Online]. Available: http://studentjournal.umpo.ac.id/index.php/komputek
* **[3]** A. Asrianda, R. K. Dinata, and R. Hidayat, “Sistem pendukung keputusan seleksi pemain bola menggunakan metode Analytical Hierarchy Process (AHP),” *TECHSI - Jurnal Teknik Informatika*, vol. 11, no. 2, pp. 280–288, Jul. 2019, doi: 10.29103/techsi.v11i2.1522.
* **[4]** E. Turban, J. E. Aronson, and T.-P. Liang, *Decision Support Systems and Intelligent Systems* 7th ed. New Delhi: Prentice-Hall of India, 2005.
* **[5]** I. Zakaria, G. I. Marthasari, and I. Nuryasin, “Penerapan metode Simple Additive Weighting (SAW) pada sistem pendukung keputusan pemilihan bidang minat oleh mahasiswa (studi kasus: Prodi Informatika UMM),” 2025.
* **[6]** F. Soufitri, “Konsep sistem informasi,” 2023.
* **[7]** H. Hamidah, O. Rizan, D. Wahyuningsih, and L. Laurentinus, “Sistem pendukung keputusan pemilihan kepala biro menggunakan metode Simple Additive Weighting (SAW),” *Jurnal Sisfokom (Sistem Informasi dan Komputer)*, vol. 10, no. 3, pp. 413–418, Dec. 2021, doi: 10.32736/sisfokom.v10i3.1297.
* **[8]** H. Taherdoost, “Analysis of simple additive weighting method (SAW) as a multi-attribute decision-making technique: A step-by-step guide,” *Journal of Management Science & Engineering Research*, vol. 6, no. 1, pp. 21–24, Feb. 2023, doi: 10.30564/jmser.v6i1.5400.
* **[9]** Terttiaavini, Y. Hartono, Ermatita, and D. P. Rini, “Comparison of simple additive weighting method and weighted performance indicator method for lecturer performance assessment,” *International Journal of Modern Education and Computer Science*, vol. 15, no. 2, pp. 1–11, Apr. 2023, doi: 10.5815/ijmecs.2023.02.01.
* **[10]** A. Bayuni and N. Hadinata, “Sistem pendukung keputusan penentuan Starting Five pemain basket Club Koba Utama menggunakan metode Simple Additive Weighting (SAW),” 2023.
* **[11]** H. Nalatissifa et al., “Rancang Bangun Sistem Informasi Penggajian Karyawan Berbasis Hybrid (Web dan Mobile) Pada PT. Indonesia Libolon Fiber System,” 2023.
* **[12]** R. S. Pressman, *Software Engineering: A Practitioner’s Approach*. New York: McGraw-Hill, 2010.
* **[13]** D. Yansyah and A. Yudhistira, “Penerapan Metode Simple Additive Weighting dalam Pengembangan Sistem Pendukung Keputusan Seleksi Pemain Futsal pada Liga Nusantara Futsal Bondpeace di Provinsi Lampung,” *Jurnal Pendidikan dan Teknologi Indonesia*, vol. 5, no. 9, pp. 2741–2752, Sep. 2025, doi: 10.52436/1.jpti.1027.
* **[14]** O. Fitria, N. Hasanah, and R. S. Untari, *Rekayasa Perangkat Lunak*. Sidoarjo: UMSIDA Press, 2020.
* **[15]** Y. D. Cahyono, L. W. Widianti, and S. I. Pramuningsih, “Pengujian black box pada website sistem informasi pengolahan data teritorial menggunakan metode use case testing untuk operasi militer,” 2025.