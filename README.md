# Sistem Pendaftaran Siswa Baru & Rekomendasi Jurusan SMK (PPDB-SAW)

Aplikasi berbasis **Native PHP (OOP)** dengan arsitektur **MVC (Model-View-Controller)** murni yang menggunakan metode **Simple Additive Weighting (SAW)** untuk memberikan rekomendasi jurusan otomatis kepada calon siswa baru berdasarkan minat dan bakat mereka. 

Sistem ini didesain menggunakan **Tailwind CSS** dengan dukungan penuh **Light & Dark Mode** yang sinkron secara global, tabel data responsif untuk perangkat mobile, visualisasi grafik interaktif **Chart.js**, serta parser spreadsheet (CSV) yang toleran.

---

## 1. Alur Sistem (Flowcharts)

### A. Alur Kerja Sistem Global
Flowchart di bawah ini menjelaskan perjalanan user dari autentikasi awal hingga penentuan dashboard dan pengisian kuesioner.

```mermaid
flowchart TD
    Start([Mulai]) --> RouteCheck{Sudah Login?}
    RouteCheck -- Tidak --> LoginPage[Halaman Login / Register]
    LoginPage --> AuthProcess[Verifikasi Kredensial / Buat Akun] --> RouteCheck
    RouteCheck -- Ya --> RoleGuard{Role Pengguna?}
    
    RoleGuard -- Siswa (student) --> HasProfile{Memiliki Profil?}
    HasProfile -- Tidak --> StudentWizard[Form Wizard Minat Mandiri]
    HasProfile -- Ya --> StudentDash[Dashboard Siswa: Lihat Hasil Rekomendasi]
    
    StudentWizard --> SubmitWizard[Submit Kuesioner] --> SAWEngine[Kalkulasi Engine SAW]
    SAWEngine --> SaveDb[Simpan Data & Skor ke DB] --> StudentDash
    
    RoleGuard -- Admin (admin) --> AdminDash[Dashboard Admin: Rekap & Statistik]
    AdminDash --> AddWizard[Wizard Entri Data Calon Siswa] --> SubmitWizard
    AdminDash --> CSVImport[Import Spreadsheet / CSV] --> ParserCSV[Parser CSV Cerdas & Toleran] --> SAWEngine
```

### B. Alur Kalkulasi Engine SAW (Simple Additive Weighting)
Flowchart ini merinci bagaimana data nilai siswa (dari kuesioner atau CSV) diolah untuk menghasilkan rekomendasi jurusan tunggal.

```mermaid
flowchart TD
    StartSAW([Mulai Perhitungan SAW]) --> FetchScores[Dapatkan Nilai Mentah Siswa C1-C8]
    FetchScores --> Normalization[Normalisasi Matriks Benefit]
    
    subgraph Normalisasi
        direction TB
        NormFormula["R_ik = X_ik / 100"]
        note["Karena nilai maks kriteria adalah 100"]
    end
    
    Normalization --> LoadWeights[Ambil Bobot Ideal Jurusan dari DB]
    LoadWeights --> CalculatePreference[Perkalian & Penjumlahan Nilai Preferensi]
    
    subgraph Evaluasi Preferensi
        direction TB
        PrefFormula["V_ij = Σ (R_ik * W_jk)"]
        RPL["V_RPL = Σ (R_ik * W_RPL_k)"]
        TKJ["V_TKJ = Σ (R_ik * W_TKJ_k)"]
        DKV["V_DKV = Σ (R_ik * W_DKV_k)"]
        MM["V_MM = Σ (R_ik * W_MM_k)"]
    end
    
    CalculatePreference --> RankList[Urutkan Preferensi Terbesar ke Terkecil]
    RankList --> Selection[Ambil Jurusan dengan Preferensi Tertinggi]
    Selection --> SaveResult[Simpan ID Jurusan Terpilih ke Database]
    SaveResult --> EndSAW([Selesai])
```

---

## 2. Struktur & Alur Database (Database ERD)

Database menggunakan relational constraints (`FOREIGN KEY`) dengan operasi cascades untuk integritas data.

### A. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users {
        int id PK
        varchar username UK
        varchar password
        enum role
        timestamp created_at
    }
    majors {
        int id PK
        varchar code UK
        varchar name
        text description
        int quota
        decimal c1_weight
        decimal c2_weight
        decimal c3_weight
        decimal c4_weight
        decimal c5_weight
        decimal c6_weight
        decimal c7_weight
        decimal c8_weight
    }
    students {
        int id PK
        int user_id FK
        varchar registration_number UK
        varchar name
        enum gender
        date birth_date
        int recommended_major_id FK
        timestamp created_at
    }
    saw_scores {
        int student_id PK, FK
        decimal c1_score
        decimal c2_score
        decimal c3_score
        decimal c4_score
        decimal c5_score
        decimal c6_score
        decimal c7_score
        decimal c8_score
        decimal rpl_preference
        decimal tkj_preference
        decimal dkv_preference
        decimal mm_preference
    }

    users ||--o| students : "memiliki profil siswa (1:0..1)"
    majors ||--o{ students : "direkomendasikan ke (1:N)"
    students ||--|| saw_scores : "memiliki skor kriteria & preferensi (1:1)"
```

### B. Deskripsi Tabel & Kolom
1. **`users`**: Mengelola akun login. Menampung password terenkripsi bcrypt (`PASSWORD_DEFAULT`). Kolom `role` menentukan hak akses (`admin` atau `student`).
2. **`majors`**: Menyimpan referensi jurusan (RPL, TKJ, DKV, MM), daya tampung kuota, dan bobot preferensi ideal untuk kriteria C1-C8.
3. **`students`**: Data biodata pokok calon siswa termasuk atribut baru `gender` dan `birth_date`. Memiliki relasi ke `users` (jika mendaftar mandiri) dan `majors` (menyimpan rekomendasi akhir).
4. **`saw_scores`**: Menyimpan nilai mentah (0-100) hasil evaluasi C1-C8, serta nilai preferensi akhir ($V_i$) dari masing-masing jurusan hasil perhitungan SAW.

---

## 3. Autentikasi Pengguna & Pembagian Peran (User Auth Flow)

Keamanan sesi dan batasan hak akses (Access Control Guard) diimplementasikan secara global pada Front Controller (`index.php`):

```
                       [ REQUEST ]
                            │
                    Session Started?
                            │
                 ┌──────────┴──────────┐
                 ▼                     ▼
            [ GUEST / LOGOUT ]     [ LOGGED IN ]
                 │                     │
      Page is 'login' or API?       Role Check
                 │                     │
         ┌───────┴───────┐      ┌──────┴────────┐
         ▼               ▼      ▼               ▼
      [ ALLOW ]     [ REDIRECT [ STUDENT ]   [ ADMIN ]
                     to Login ] │               │
                                │ Allowed:      │ Allowed:
                                │ - dashboard   │ - dashboard
                                │ - wizard      │ - wizard
                                │ - logout      │ - majors
                                │               │ - import
                                │               │ - logout
                                ▼               ▼
                            [ ALLOW ]       [ ALLOW ]
```

- **Sandi Terenkripsi**: Password diverifikasi menggunakan `password_verify()` PHP, menghalangi serangan kebocoran database.
- **Batasan Halaman Siswa**: Siswa yang mencoba membuka `page=majors` atau `page=import` akan langsung diredireksi paksa ke halaman dashboard siswa.
- **Autofill Demo**: Halaman login menyediakan tombol demo instan untuk mengisi kredensial admin dan siswa secara otomatis agar presentasi demo berjalan lancar.

---

## 4. Implementasi Matematika Metode SAW

Metode SAW didasarkan pada pencarian penjumlahan terbobot dari rating kinerja pada setiap alternatif dari semua kriteria.

### A. Kriteria Evaluasi
- **C1**: Matematika & Logika (Benefit)
- **C2**: Sains & IPA (Benefit)
- **C3**: Kesenian & Estetika (Benefit)
- **C4**: Bahasa Inggris (Benefit)
- **C5**: Logika Pemrograman / Coding (Benefit)
- **C6**: Perangkat Keras / Hardware (Benefit)
- **C7**: Desain Grafis (Benefit)
- **C8**: Produksi Media & Video (Benefit)

### B. Langkah 1: Normalisasi Matriks ($R$)
Karena semua kriteria bersifat **Benefit** (semakin besar semakin baik) dan rentang nilai kuesioner/input adalah $0 \leq X_{ik} \leq 100$, rumusnya disederhanakan dengan membagi skor perolehan siswa dengan nilai maksimal ($X_{max} = 100$):

$$R_{ik} = \frac{X_{ik}}{100}$$

### C. Langkah 2: Perhitungan Nilai Preferensi Alternatif ($V$)
Untuk setiap pilihan jurusan $j$, hitung nilai preferensi total dengan menjumlahkan hasil kali nilai kriteria yang dinormalisasi dengan bobot ideal kriteria jurusan tersebut:

$$V_{ij} = \sum_{k=1}^{8} (R_{ik} \times W_{jk})$$

Di mana:
- $V_{ij}$ = Nilai preferensi siswa $i$ untuk jurusan $j$.
- $R_{ik}$ = Hasil normalisasi kriteria $k$ untuk siswa $i$.
- $W_{jk}$ = Bobot ideal kriteria $k$ untuk jurusan $j$.

### D. Bobot Ideal Matriks Jurusan ($W$)
Bobot ideal masing-masing jurusan yang tersimpan di database:

| Jurusan | C1 (MTK) | C2 (IPA) | C3 (Seni) | C4 (Ing) | C5 (Code) | C6 (Hwd) | C7 (Dsn) | C8 (Med) | Total |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **RPL** | 0.15 | 0.05 | 0.05 | 0.15 | 0.35 | 0.10 | 0.10 | 0.05 | **1.00** |
| **TKJ** | 0.15 | 0.05 | 0.05 | 0.15 | 0.10 | 0.35 | 0.05 | 0.10 | **1.00** |
| **DKV** | 0.05 | 0.05 | 0.20 | 0.10 | 0.05 | 0.05 | 0.35 | 0.15 | **1.00** |
| **MM** | 0.05 | 0.05 | 0.15 | 0.10 | 0.05 | 0.10 | 0.15 | 0.35 | **1.00** |

---

## 5. Panduan Instalasi Lokal

### Prasyarat:
- PHP >= 8.0 (Direkomendasikan PHP 8.1 / 8.2 / 8.3)
- MySQL / MariaDB Server

### Cara Pemasangan:
1. Clone repositori ini atau salin seluruh file ke folder server lokal Anda (misal `htdocs/saw_smk`).
2. Masuk ke MySQL CLI atau phpMyAdmin, buat database bernama `saw_smk`, lalu eksekusi/import skrip `database.sql`.
3. Jalankan server lokal:
   ```bash
   php -S localhost:8080
   ```
4. Buka browser dan arahkan ke: `http://localhost:8080`
5. Gunakan tombol **Autofill Admin** atau **Autofill Siswa** untuk login demo instan.
