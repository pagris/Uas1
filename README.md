# SeiunStore (Android, Java + SQLite, Gradle Kotlin DSL)

Cara buka: Android Studio > File > Open > pilih folder `SeiunStore` > tunggu Gradle sync > Run.
Butuh JDK 17 (bawaan Android Studio) dan Gradle 8.7 (diunduh otomatis lewat wrapper).

## Fitur (1 aktor: User)
Registrasi, Login, Logout, Tambah/Ubah/Hapus Game (produk), Kelola Kategori (tambah/ubah/hapus),
Cari Game (judul atau kategori), Buka Link game (itch.io / GitHub) di browser.

## Database SQLite (seiunstore.db)
- users(id, nama, email UNIQUE, password_hash, salt)
- kategori(id, nama UNIQUE)
- game(id, judul, deskripsi, link, cover_path, os, prosesor, gpu, memori, penyimpanan, created_at)
- game_kategori(game_id, kategori_id)  -- relasi many-to-many
Kategori awal: Action, Adventure, Horror, Puzzle.

## Struktur
- data/  DatabaseHelper (semua query), Game, Kategori, User
- util/  SessionManager (SharedPreferences), PasswordUtil (SHA-256 + salt), ImageUtil (cover)
- ui/    LoginActivity, RegisterActivity, MainActivity (bottom nav),
         DashboardFragment, GameListFragment, KategoriFragment,
         GameFormActivity (tambah/ubah), GameDetailActivity (buka link)
