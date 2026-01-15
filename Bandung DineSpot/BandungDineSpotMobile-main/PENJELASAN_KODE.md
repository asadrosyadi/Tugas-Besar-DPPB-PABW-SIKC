# 📚 PENJELASAN KODE - BANDUNG DINESPOT

## 📖 Panduan untuk Mahasiswa

Dokumen ini menjelaskan struktur dan konsep kode aplikasi BandungDinespot dengan bahasa yang mudah dipahami untuk tingkat kuliah.

---

## 🏗️ ARSITEKTUR APLIKASI: MVC

### Apa itu MVC?
MVC adalah pola desain (design pattern) yang memisahkan aplikasi menjadi 3 bagian:

```
┌─────────────────────────────────────────┐
│           MVC ARCHITECTURE              │
├─────────────────────────────────────────┤
│                                         │
│  MODEL (Data)                           │
│  ├─ user_model.dart                     │
│  └─ restaurant_model.dart               │
│                                         │
│  VIEW (Tampilan UI)                     │
│  ├─ login_screen.dart                   │
│  ├─ home_screen.dart                    │
│  ├─ profile_screen.dart                 │
│  └─ dll...                              │
│                                         │
│  CONTROLLER (Logika Bisnis)             │
│  ├─ user_controller.dart                │
│  └─ restaurant_controller.dart          │
│                                         │
└─────────────────────────────────────────┘
```

### 1. **MODEL** (lib/models/)
- **Fungsi**: Merepresentasikan struktur data
- **Contoh**: Class `User` dan `Restaurant`
- **Analogi**: Seperti blueprint/template untuk objek

```dart
class User {
  final String name;
  final String email;
  // ... properties lainnya
}
```

### 2. **VIEW** (lib/views/)
- **Fungsi**: Menampilkan UI ke user
- **Contoh**: LoginScreen, HomeScreen, ProfileScreen
- **Analogi**: Seperti halaman web yang dilihat user

```dart
class LoginScreen extends StatefulWidget {
  // ... kode untuk tampilan login
}
```

### 3. **CONTROLLER** (lib/controllers/)
- **Fungsi**: Mengelola logika bisnis dan state
- **Contoh**: UserController, RestaurantController
- **Analogi**: Seperti otak yang mengatur data dan aksi

```dart
class UserController extends ChangeNotifier {
  // ... logika login, register, update profile
}
```

---

## 🔑 KONSEP PENTING

### 1. State Management dengan Provider

**Apa itu State?**
- State = kondisi/data aplikasi saat ini
- Contoh: user sudah login atau belum, daftar restoran, dll

**Kenapa pakai Provider?**
- Agar data bisa diakses dari berbagai screen
- Otomatis update UI saat data berubah

**Cara pakai:**
```dart
// Di main.dart - Daftarkan Provider
MultiProvider(
  providers: [
    ChangeNotifierProvider(create: (_) => UserController()),
  ],
  child: MyApp(),
)

// Di screen - Akses data
final userController = Provider.of<UserController>(context);
final user = userController.currentUser;
```

### 2. Future & Async/Await

**Apa itu Future?**
- Future = operasi yang berjalan di masa depan (asynchronous)
- Contoh: request API, baca file, dll

**Apa itu async/await?**
- `async` = menandai function yang berjalan asynchronous
- `await` = tunggu sampai Future selesai

```dart
Future<bool> login(String email, String password) async {
  // await = tunggu 1 detik
  await Future.delayed(Duration(seconds: 1));

  // Proses login
  return true; // Sukses
}
```

### 3. StatefulWidget vs StatelessWidget

**StatelessWidget:**
- Widget yang tidak berubah
- Tidak punya state internal
- Contoh: WelcomeScreen

```dart
class WelcomeScreen extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return Scaffold(/* ... */);
  }
}
```

**StatefulWidget:**
- Widget yang bisa berubah
- Punya state internal (data yang bisa diubah)
- Contoh: LoginScreen (untuk form input)

```dart
class LoginScreen extends StatefulWidget {
  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _emailController = TextEditingController();
  // ... state lainnya
}
```

---

## 📁 STRUKTUR FOLDER

```
lib/
├── main.dart                    # Entry point aplikasi
├── config/
│   └── api_config.dart          # Konfigurasi API
├── models/                      # Data models
│   ├── user_model.dart
│   └── restaurant_model.dart
├── controllers/                 # Business logic
│   ├── user_controller.dart
│   └── restaurant_controller.dart
└── views/                       # UI Screens
    ├── welcome_screen.dart
    ├── login_screen.dart
    ├── register_screen.dart
    ├── home_screen.dart
    ├── detail_screen.dart
    ├── profile_screen.dart
    └── edit_profile_screen.dart
```

---

## 🔄 ALUR KERJA APLIKASI

### Flow Login:
```
1. User buka LoginScreen
2. User input email & password
3. User klik tombol "Masuk"
4. LoginScreen panggil UserController.login()
5. UserController validasi & proses login
6. Jika sukses: navigate ke HomeScreen
7. Jika gagal: tampilkan error message
```

### Flow Update Profile:
```
1. User buka ProfileScreen
2. User klik "Edit Profil"
3. Buka EditProfileScreen
4. User ubah data & pilih foto
5. User klik "Simpan Perubahan"
6. EditProfileScreen panggil UserController.updateProfile()
7. Controller update data user
8. notifyListeners() → Provider update UI
9. Kembali ke ProfileScreen (data sudah berubah)
```

---

## 💡 TIPS BELAJAR

### 1. Mulai dari yang Sederhana
- Pahami dulu Model (paling mudah)
- Lalu View (tampilan UI)
- Terakhir Controller (logika bisnis)

### 2. Baca Komentar di Kode
- Setiap file sudah diberi komentar detail
- Komentar menjelaskan fungsi setiap baris

### 3. Eksperimen
- Coba ubah-ubah nilai
- Lihat efeknya di UI
- Jangan takut error (itu bagian dari belajar!)

### 4. Debug dengan Print
```dart
void login() {
  print('Email: $email'); // Debug
  print('Proses login...'); // Debug
  // ... kode login
}
```

---

## 🎓 KONSEP YANG DIPELAJARI

### Dasar:
- ✅ Class & Object
- ✅ Constructor
- ✅ Properties & Methods
- ✅ Inheritance (extends)

### Intermediate:
- ✅ State Management (Provider)
- ✅ Async/Await
- ✅ Navigation & Routing
- ✅ Form Validation

### Advanced:
- ✅ MVC Architecture
- ✅ Image Picker
- ✅ HTTP Request (untuk API)

---

## 📞 PERTANYAAN UMUM

**Q: Kenapa pakai Provider?**
A: Agar data bisa di-share antar screen tanpa passing parameter manual.

**Q: Apa bedanya final dan const?**
A:
- `final` = nilai ditentukan saat runtime (bisa dari variable)
- `const` = nilai harus ditentukan saat compile time (hardcoded)

**Q: Kenapa pakai _underscore (_) di variable?**
A: Underscore membuat variable private (hanya bisa diakses di file itu saja).

**Q: Apa itu notifyListeners()?**
A: Method dari ChangeNotifier yang memberitahu Provider untuk update UI.

---

## 🚀 NEXT STEPS

1. **Pahami flow aplikasi** - Jalankan & lihat bagaimana data mengalir
2. **Baca komentar di kode** - Setiap file punya penjelasan detail
3. **Coba modifikasi** - Tambah fitur sederhana (misal: validasi password 8 karakter)
4. **Integrasikan dengan API** - Hubungkan dengan Laravel backend

---

**Happy Coding! 💻**

*Jika ada yang tidak dipahami, baca ulang komentar di file terkait atau tanya dosen/teman!*
