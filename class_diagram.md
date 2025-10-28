# 📊 Class Diagram - Sistem SPK Diet Recommendation

## Overview

Class diagram untuk sistem SPK (Sistem Pendukung Keputusan) Diet Recommendation menggunakan algoritma SAW (Simple Additive Weighting) dengan arsitektur Clean Architecture dan Service Layer Pattern.

## Class Diagram

```mermaid
classDiagram
    %% Controllers Layer
    class BaseController {
        <<abstract>>
        +render(template, data)
        +validateRequest()
    }

    class DashboardController {
        -authService: AuthService
        -healthInputService: HealthInputService
        -riwayatService: RiwayatService
        +index()
        +getRecentActivities()
    }

    class AuthController {
        +login()
        +register()
        +logout()
        +validateLogin()
    }

    class ProfileController {
        +index()
        +updateProfile()
        +changePassword()
    }

    %% Services Layer
    class SAWService {
        -criteria: array
        -alternatives: array
        -alternativesMatrix: array
        +calculateRecommendation(healthData): array
        +generateTargetCalories(healthData, dietType): int
        +generateRecommendationNotes(analysis, dietType): string
        -calculateBMI(beratBadan, tinggiBadan): float
        -convertToRatings(data): array
        -calculatePreferences(ratings): array
        -rankAlternatives(preferences): array
        -getAgeRating(usia): int
        -getWeightRating(beratBadan): int
        -getHeightRating(tinggiBadan): int
        -getBloodSugarRating(gulaDarah): int
        -getSystolicRating(sistolik): int
        -getDiastolicRating(diastolik): int
        -getActivityRating(kegiatanHarian): int
        -getAllergyRating(alergi): int
        -getMedicalHistoryRating(riwayatPenyakit): int
        -analyzeHealthData(healthData, bmi): array
        -identifyRiskFactors(healthData, bmi): array
    }

    class HealthInputService {
        +getLatestHealthDataByUserId(userId): array
        +getLatestDietRecommendationByUserId(userId): array
        +getRecommendationStats(userId): array
        +createHealthInput(data): bool
        +createDietRecommendation(data): bool
    }

    class AuthService {
        +isLoggedIn(): bool
        +getCurrentUser(): array
        +validateUser(credentials): bool
        +loginUser(userData): bool
        +logoutUser(): bool
    }

    class RiwayatService {
        +getRecommendationHistory(userId): array
        +updateRecommendationStatus(id, status): bool
    }

    %% Models Layer
    class User {
        +id_user: int
        +username: string
        +nama_lengkap: string
        +email: string
        +foto: string
        +created_at: datetime
    }

    class HealthInput {
        +id_input: int
        +id_user: int
        +usia: int
        +jenis_kelamin: string
        +berat_badan: float
        +tinggi_badan: float
        +kadar_gula_darah: int
        +td_sistolik: int
        +td_diastolik: int
        +kegiatan_harian: string
        +alergi: string
        +riwayat_penyakit: string
        +tanggal_input: datetime
        +getByUserId(userId): array
        +getLatestByUserId(userId): array
    }

    class DietRecommendation {
        +id_rekomendasi: int
        +id_input: int
        +jenis_diet: string
        +target_kalori: int
        +catatan: string
        +status: string
        +tanggal_rekomendasi: datetime
        +saw_result: json
        +getByUserId(userId): array
        +getLatestByUserId(userId): array
        +updateStatus(id, status): bool
    }

    class DietFoodRecommendation {
        +id_food: int
        +jenis_diet: string
        +kategori: string
        +makanan: string
        +getByDietType(jenisDiet): array
        +getAllowedFoods(jenisDiet): array
        +getRestrictedFoods(jenisDiet): array
    }

    class DietFoodSchedule {
        +id_schedule: int
        +jenis_diet: string
        +waktu_makan: string
        +menu: string
        +kalori: int
        +getByDietType(jenisDiet): array
    }

    class RiwayatRekomendasi {
        +id_riwayat: int
        +id_rekomendasi: int
        +id_user: int
        +tanggal_riwayat: datetime
        +getByUserId(userId): array
    }

    %% Data Transfer Objects
    class HealthData {
        +usia: int
        +jenis_kelamin: string
        +berat_badan: float
        +tinggi_badan: float
        +kadar_gula_darah: int
        +td_sistolik: int
        +td_diastolik: int
        +kegiatan_harian: string
        +alergi: string
        +riwayat_penyakit: string
    }

    class SAWResult {
        +recommendation: array
        +ranking: array
        +ratings: array
        +bmi: float
        +bmi_category: string
        +analysis: array
    }

    class DietRecommendationResult {
        +jenis_diet: string
        +target_kalori: int
        +catatan: string
        +saw_result: SAWResult
        +food_recommendations: array
        +schedules: array
    }

    %% Relationships
    User ||--o{ HealthInput : "has many"
    User ||--o{ DietRecommendation : "has many"
    HealthInput ||--o{ DietRecommendation : "generates"
    DietRecommendation ||--o{ DietFoodRecommendation : "references"
    DietRecommendation ||--o{ DietFoodSchedule : "references"
    DietRecommendation ||--o{ RiwayatRekomendasi : "has many"

    DashboardController --> SAWService : "uses"
    DashboardController --> HealthInputService : "uses"
    DashboardController --> AuthService : "uses"
    DashboardController --> RiwayatService : "uses"

    HealthInputService --> HealthInput : "manages"
    HealthInputService --> DietRecommendation : "manages"
    HealthInputService --> SAWService : "uses"

    AuthService --> User : "manages"
    RiwayatService --> RiwayatRekomendasi : "manages"

    SAWService --> HealthData : "processes"
    SAWService --> SAWResult : "generates"
    SAWService --> DietRecommendationResult : "creates"
```

## Penjelasan Arsitektur

### 🏗️ **Clean Architecture Pattern**

#### **1. Controllers Layer (Presentation)**

- **BaseController**: Abstract base class untuk semua controller
- **DashboardController**: Mengelola halaman dashboard dan rekomendasi diet
- **AuthController**: Mengelola autentikasi user (login, register, logout)
- **ProfileController**: Mengelola profil dan pengaturan user

#### **2. Services Layer (Business Logic)**

- **SAWService**: Core service untuk algoritma SAW
  - Kriteria dan bobot (9 kriteria)
  - Alternatif diet (3 jenis diet)
  - Matriks evaluasi alternatif
  - Perhitungan skor dan ranking
- **HealthInputService**: Mengelola data kesehatan dan rekomendasi
- **AuthService**: Mengelola autentikasi dan session user
- **RiwayatService**: Mengelola riwayat rekomendasi

#### **3. Models Layer (Data Access)**

- **User**: Model untuk data user
- **HealthInput**: Model untuk data kesehatan input
- **DietRecommendation**: Model untuk rekomendasi diet
- **DietFoodRecommendation**: Model untuk rekomendasi makanan
- **DietFoodSchedule**: Model untuk jadwal makan
- **RiwayatRekomendasi**: Model untuk riwayat rekomendasi

#### **4. Data Transfer Objects (DTOs)**

- **HealthData**: DTO untuk data kesehatan user
- **SAWResult**: DTO untuk hasil perhitungan SAW
- **DietRecommendationResult**: DTO untuk hasil rekomendasi lengkap

## 🔄 **Alur Kerja Sistem**

### **1. Input Data Kesehatan**

```
User → HealthInput → HealthInputService → SAWService
```

### **2. Perhitungan SAW**

```
HealthData → SAWService → SAWResult → DietRecommendationResult
```

### **3. Penyimpanan Rekomendasi**

```
DietRecommendationResult → DietRecommendation → Database
```

### **4. Tampilan Hasil**

```
Database → DashboardController → Twig Template → User
```

## 📋 **Kriteria SAW (9 Kriteria)**

| Kode | Kriteria          | Bobot | Tipe    |
| ---- | ----------------- | ----- | ------- |
| C1   | Usia              | 5%    | Cost    |
| C2   | Berat Badan       | 15%   | Cost    |
| C3   | Tinggi Badan      | 5%    | Benefit |
| C4   | Kadar Gula Darah  | 20%   | Cost    |
| C5   | Tekanan Sistolik  | 15%   | Cost    |
| C6   | Tekanan Diastolik | 10%   | Cost    |
| C7   | Kegiatan Harian   | 10%   | Benefit |
| C8   | Alergi            | 10%   | Cost    |
| C9   | Riwayat Penyakit  | 10%   | Cost    |

## 🍽️ **Alternatif Diet (3 Jenis)**

| Kode | Nama Diet          | Target     |
| ---- | ------------------ | ---------- |
| A1   | Diet Rendah Garam  | Hipertensi |
| A2   | Diet DM            | Diabetes   |
| A3   | Diet Rendah Kalori | Obesitas   |

## 🛠️ **Teknologi yang Digunakan**

- **Framework**: CodeIgniter 4 (CI4)
- **Template Engine**: Twig
- **Database**: MySQL
- **Architecture**: Clean Architecture + Service Layer Pattern
- **Algorithm**: SAW (Simple Additive Weighting)

## 📝 **Catatan Penting**

1. **Separation of Concerns**: Setiap layer memiliki tanggung jawab yang jelas
2. **Dependency Injection**: Services di-inject melalui CI4 service container
3. **Data Validation**: Validasi dilakukan di level model dan service
4. **Error Handling**: Error handling terpusat di base controller
5. **Scalability**: Arsitektur mendukung penambahan fitur baru dengan mudah

---

_Class diagram ini dibuat untuk dokumentasi sistem SPK Diet Recommendation menggunakan algoritma SAW._
