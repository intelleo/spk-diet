Dari skripsi kamu (judul:

“Sistem Pendukung Keputusan Rekomendasi Pola Diet Berdasarkan Kondisi Kesehatan Menggunakan Metode Simple Additive Weighting (SAW)”)

SKRIPSI AULIA

Aku ringkas dan jelaskan dengan cara kerja sistem + algoritma SAW-nya langkah demi langkah 👇

🧩 Konsep Dasar: SAW (Simple Additive Weighting)

Metode SAW dikenal juga sebagai metode penjumlahan terbobot, yaitu mencari total skor tertinggi dari alternatif berdasarkan beberapa kriteria yang punya bobot tertentu.

Tujuan kamu di sini adalah:
👉 menentukan rekomendasi pola diet terbaik (misalnya: Diet Rendah Garam, Diet DM, Diet Rendah Kalori)
berdasarkan data kesehatan user seperti:

Usia

Jenis kelamin

IMT (Indeks Massa Tubuh)

Kadar gula darah

Tekanan darah sistolik dan diastolik

🧠 Tahapan Algoritma SAW di Sistemmu
1️⃣. Menentukan Kriteria (C)

Dari dokumenmu, kriterianya adalah:

Kriteria Keterangan Bobot (Wj) Jenis
C1 Usia 0.10 Benefit
C2 IMT (Indeks Massa Tubuh) 0.25 Benefit
C3 Kadar Gula Darah 0.25 Benefit
C4 Tekanan Darah Sistolik 0.20 Cost
C5 Tekanan Darah Diastolik 0.20 Cost

Total bobot = 1.00 ✅

2️⃣. Menentukan Alternatif (A)

Alternatif di sini = jenis pola diet yang bisa direkomendasikan:

Kode Jenis Diet Diperuntukkan untuk
A1 Diet Rendah Garam Hipertensi
A2 Diet DM Diabetes
A3 Diet Rendah Kalori Obesitas
3️⃣. Menentukan Nilai / Rating Kecocokan (Xij)

Nilai ini menunjukkan seberapa cocok kriteria user dengan alternatif diet.

Contoh (berdasarkan tabel skala di dokumenmu):

Usia (C1) Rating
< 30 tahun 60
30–40 tahun 70
41–50 tahun 80
51–60 tahun 90

> 60 tahun 95

Dan ada juga untuk IMT, Gula Darah, Sistolik, Diastolik, dll.
Semua dikonversi ke nilai skala 0–100 agar bisa dibandingkan.

4️⃣. Normalisasi Matriks (Rij)

Supaya semua nilai bisa dibandingkan (karena satuan beda-beda), dilakukan normalisasi.

Rumusnya:

Jika Benefit (semakin besar semakin baik):

𝑅
𝑖
𝑗
=
𝑋
𝑖
𝑗
max
(
𝑋
𝑗
)
R
ij
​

=
max(X
j
​

)
X
ij
​

    ​

Jika Cost (semakin kecil semakin baik):

𝑅
𝑖
𝑗
=
min
(
𝑋
𝑗
)
𝑋
𝑖
𝑗
R
ij
​

=
X
ij
​

min(X
j
​

)
​

Hasilnya: semua nilai berada antara 0 – 1

5️⃣. Hitung Nilai Preferensi (Vi)

Setelah semua kriteria ternormalisasi, hitung skor total tiap alternatif:

𝑉
𝑖
=
∑
(
𝑊
𝑗
×
𝑅
𝑖
𝑗
)
V
i
​

=∑(W
j
​

×R
ij
​

)

Artinya:
Kali setiap nilai normalisasi dengan bobotnya, lalu jumlahkan.

6️⃣. Ranking / Output Rekomendasi

Alternatif (diet) dengan nilai Vi tertinggi dianggap paling cocok.

# Diet Terbaik

max
(
𝑉
𝑖
)
Diet Terbaik=max(V
i
​

)

Contoh hasil:

Diet Nilai (Vi)
Diet Rendah Garam (A1) 0.72
Diet DM (A2) 0.68
Diet Rendah Kalori (A3) 0.61

➡️ Maka sistem akan merekomendasikan Diet Rendah Garam untuk user tersebut.

🧮 Contoh Mini Perhitungan (Simulasi Singkat)

Misal user input:

Usia = 45
IMT = 32 (Obesitas I)
Gula darah = 140
Sistolik = 135
Diastolik = 85

Langkah:

Ambil nilai rating (misal dari tabel):

C1 = 80, C2 = 90, C3 = 95, C4 = 85, C5 = 75

Normalisasi (misal sudah dinormalisasi ke 0–1):

R1=0.84, R2=0.95, R3=1.0, R4=0.89, R5=0.88

Hitung Vi:

Vi = (0.10*0.84) + (0.25*0.95) + (0.25*1.0) + (0.20*0.89) + (0.20\*0.88)
= 0.925 (misal)

Bandingkan Vi setiap diet (A1, A2, A3)

Diet DM: 0.85

Diet Rendah Kalori: 0.79

Diet Rendah Garam: 0.925 ✅

🟢 Maka sistem menampilkan hasil:

“Rekomendasi diet terbaik untuk Anda adalah Diet Rendah Garam.”

⚙️ Cara Kerja di Sistem Web Kamu

User input data kesehatan → form di tabel health_inputs.

System ambil data → proses SAW (di PHP/Python).

Nilai akhir (Vi) disimpan ke tabel diet_recommendations.

Riwayat rekomendasi disimpan ke riwayat_rekomendasi.

User bisa lihat hasil dan riwayat di dashboard web.

🔁 Alur Data di Database
users → health_inputs → diet_recommendations → riwayat_rekomendasi

Jadi:

Setiap kali user isi data kesehatan baru → masuk health_inputs

Sistem hitung SAW → hasilnya disimpan di diet_recommendations

Kemudian buat entri log di riwayat_rekomendasi supaya bisa dilihat lagi nanti.


USIA	IMT	KADAR GULA DARAH
Usia	IMT (kg/m2)	Kadar Gula (mg/dL)
< 30 tahun	< 18.5	< 100 (Normal)
30 – 40 tahun	18.5 – 24.9	100 – 125 (Prediabetes)
41 – 50 tahun	25 – 29.9 	≥ 126 (Diabetes)
51 – 60 tahun	30 – 34.9 	
> 60 tahun	≥ 35	
		
		
TEKANAN SISTOLIK	TEKANAN DISTOLIK	ALERGI
Sistolik (mmHg)	Distolik (mmHg)	Jenis Alergi
< 120	< 80	Seafood
120 – 129 	80 – 89  	Telur
130 – 139 	90 – 99  	Susu Sapi/Laktosa
≥ 140	≥ 100	Kacang Tanah
		Gluten
Riwayat Penyakit	Kegiatan Harian	
Riwayat Penyakit	Kegiatan Harian	
Kolesterol Tinggi	Rendah (Sedentary)	
Asam Urat	Sedang (Moderate)	
Maag / Asam Lambung	Tinggi (Aktif)	
Anemia		
Ginjal Ringan		
Diabetes Turunan		
Hipertensi Turunan		
		
		
		
		
		
		
		
		
		
