# 📊 ANALISIS DATASET EXCEL

## Dataset_Kriteria (1).xlsx

---

## 📑 DAFTAR SHEETS (Total: 10)

### 1. **Data_Pasien**

- Kosong (placeholder)

### 2. **Skala** ⭐

- Kriteria penilaian untuk 9 kriteria SAW
- Range nilai untuk Usia, IMT, Gula Darah, Tekanan, dll

### 3. **Kriteria_Bobot** ⭐⭐⭐

- **9 Kriteria SAW dengan bobot:**
  - C1: Usia (Cost) - 0.05
  - C2: Berat Badan (Cost) - 0.15
  - C3: Tinggi Badan (Benefit) - 0.05
  - C4: Kadar Gula Darah (Cost) - 0.20
  - C5: Tekanan Sistolik (Cost) - 0.15
  - C6: Tekanan Diastolik (Cost) - 0.10
  - C7: Kegiatan Harian (Benefit) - 0.10
  - C8: Alergi (Cost) - 0.10
  - C9: Riwayat Penyakit (Cost) - 0.10
- **Total Bobot: 1.00** ✅

### 4. **Alternatif_Diet** ⭐⭐⭐

- **3 Alternatif Diet:**
  - A1: Diet Rendah Garam (Hipertensi)
  - A2: Diet DM (Diabetes Melitus)
  - A3: Diet Rendah Kalori (Obesitas)

### 5. **Rekomendasi_Makanan** ⭐⭐⭐

- Makanan boleh dikonsumsi vs makanan yang dihindari
- Untuk setiap jenis penyakit

### 6. **Jadwal_Makan** ⭐⭐

- Detail jadwal makan per jenis diet
- Waktu: Pagi, Snack Pagi, Siang, Snack Sore, Malam
- Contoh menu + estimasi kalori

### 7. **Rangkuman_Kalori** ⭐

- Total kalori per hari per jenis diet

### 8. **Alergi** ⭐⭐

- Jenis alergi: Seafood, Telur, Susu/Laktosa, Kacang, Gluten
- Makanan pemicu vs alternatif aman

### 9. **Riwayat_Penyakit** ⭐⭐

- 7 jenis riwayat: Kolesterol, Asam Urat, Maag, Anemia, Ginjal, Diabetes Turunan, Hipertensi Turunan
- Makanan yang dihindari vs makanan aman

### 10. **egiatan_harian** ⭐

- 3 tingkat aktivitas:
  - Rendah (1.800 kcal)
  - Sedang (2.200 kcal)
  - Tinggi (2.800 kcal)

---

## 🔄 YANG HARUS DISESUAIKAN

### 1. ✅ **Kriteria_Bobot** - SUDAH SESUAI

- Bobot kriteria sudah benar
- Sudah diimplementasikan di SAWService

### 2. ✅ **Alternatif_Diet** - SUDAH ADA

- 3 alternatif diet sudah ada di sistem

### 3. ⚠️ **Rekomendasi_Makanan** - PERLU DITAMBAHKAN

- Tambahkan detail makanan ke database
- Boleh dikonsumsi vs dihindari

### 4. ⚠️ **Jadwal_Makan** - PERLU DITAMBAHKAN

- Tambahkan jadwal makan per jenis diet
- Waktu makan + contoh menu + kalori

### 5. ⚠️ **Rangkuman_Kalori** - PERLU DITAMBAHKAN

- Update target kalori berdasarkan jenis diet dan aktivitas

### 6. ⚠️ **Alergi** - FORM INPUT PERLU UPDATE

- Alergi saat ini: number (0-4+)
- Sebaiknya: multiple choice (Seafood, Telur, dll)

### 7. ⚠️ **Riwayat_Penyakit** - FORM INPUT PERLU UPDATE

- Riwayat saat ini: number (0-4+)
- Sebaiknya: multiple choice (Kolesterol, Asam Urat, dll)

### 8. ⚠️ **egiatan_harian** - FORM INPUT PERLU UPDATE

- Kegiatan harian saat ini: 1-10
- Sebaiknya: pilihan (Rendah/Sedang/Tinggi)

---

## 🎯 LANGKAH SELANJUTNYA

1. **Update Form Input** (health-input.twig):

   - Kegiatan Harian: dropdown (Rendah/Sedang/Tinggi)
   - Alergi: checkbox multiple (Seafood, Telur, dll)
   - Riwayat Penyakit: checkbox multiple

2. **Update Database**:

   - Tambahkan tabel untuk menyimpan detail makanan
   - Tambahkan tabel untuk jadwal makan

3. **Update SAWService**:

   - Gunakan data dari Excel untuk rekomendasi makanan
   - Hitung target kalori berdasarkan aktivitas

4. **Update Output Rekomendasi**:
   - Tampilkan jadwal makan
   - Tampilkan makanan yang boleh/hindari
   - Tampilkan target kalori harian
