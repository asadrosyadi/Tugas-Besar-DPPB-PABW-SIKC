# BandungDinespot

Aplikasi Flutter untuk menemukan restoran terbaik di Bandung.

---

## Arsitektur Aplikasi

Aplikasi ini menggunakan arsitektur **MVC (Model-View-Controller)**:

```
lib/
├── main.dart                 # Entry point aplikasi
├── models/                   # Model (data struktur)
│   ├── restaurant_model.dart # Model restoran
│   └── user_model.dart       # Model pengguna
├── views/                    # View (tampilan UI)
│   ├── login_screen.dart     # Halaman login
│   ├── register_screen.dart  # Halaman registrasi
│   ├── home_screen.dart      # Halaman utama
│   ├── detail_screen.dart    # Halaman detail restoran
│   └── profile_screen.dart   # Halaman profil
└── controllers/              # Controller (logika bisnis)
    ├── restaurant_controller.dart  # Kontrol data restoran
    └── user_controller.dart        # Kontrol autentikasi
```

---

## UML Use Case Diagram

```
+--------------------------------------------------+
|                  BandungDinespot                 |
+--------------------------------------------------+
|                                                  |
|    +--------+                                    |
|    | User   |                                    |
|    +--------+                                    |
|        |                                         |
|        |----> (Register)                         |
|        |                                         |
|        |----> (Login)                            |
|        |                                         |
|        |----> (Melihat Daftar Restoran)          |
|        |                                         |
|        |----> (Mencari Restoran)                 |
|        |                                         |
|        |----> (Melihat Detail Restoran)          |
|        |                                         |
|        |----> (Melihat Profil)                   |
|        |                                         |
|        |----> (Logout)                           |
|                                                  |
+--------------------------------------------------+
```

### Deskripsi Use Case

| No | Use Case | Deskripsi |
|----|----------|-----------|
| 1 | Register | Pengguna membuat akun baru dengan nama, email, dan password |
| 2 | Login | Pengguna masuk ke aplikasi dengan email dan password |
| 3 | Melihat Daftar Restoran | Pengguna melihat daftar restoran dari API |
| 4 | Mencari Restoran | Pengguna mencari restoran berdasarkan nama atau kota |
| 5 | Melihat Detail Restoran | Pengguna melihat informasi lengkap restoran |
| 6 | Melihat Profil | Pengguna melihat data profil pribadi |
| 7 | Logout | Pengguna keluar dari aplikasi |

---

## UML Class Diagram

```
+------------------+       +----------------------+
|   Restaurant     |       |   User               |
+------------------+       +----------------------+
| - id: String     |       | - name: String       |
| - name: String   |       | - email: String      |
| - description    |       | - role: String       |
| - pictureId      |       +----------------------+
| - city: String   |
| - rating: double |
+------------------+
        ^
        |
+---------------------------+     +------------------------+
| RestaurantController      |     | UserController         |
+---------------------------+     +------------------------+
| - _allRestaurants: List   |     | - _currentUser: User?  |
| - _displayRestaurants     |     | - _isLoading: bool     |
| - _isLoading: bool        |     | - _errorMessage: String|
| - _errorMessage: String   |     +------------------------+
+---------------------------+     | + login()              |
| + fetchRestaurants()      |     | + register()           |
| + search()                |     | + logout()             |
+---------------------------+     +------------------------+
```

---

## State Management

Aplikasi menggunakan **ChangeNotifier + Provider** untuk state management:

- `RestaurantController`: Mengelola data restoran dari API
- `UserController`: Mengelola autentikasi pengguna

---

## Network & API

Data restoran diambil dari RESTful API:
- **Endpoint**: `https://restaurant-api.dicoding.dev/list`
- **Method**: GET
- **Package**: `http`

Contoh request:
```dart
final response = await http.get(
  Uri.parse('https://restaurant-api.dicoding.dev/list'),
);
```

---

## Navigasi

Menggunakan **Named Routes**:

| Route | Screen |
|-------|--------|
| `/login` | LoginScreen |
| `/register` | RegisterScreen |
| `/home` | HomeScreen |
| `/detail` | DetailScreen |
| `/profile` | ProfileScreen |

---

## Desain UI

- Warna utama: Hijau (#22C55E)
- Background gelap header: (#1A1A1A)
- Desain minimalis dan konsisten dengan website Laravel

---

## Cara Menjalankan

```bash
flutter pub get
flutter run
```
