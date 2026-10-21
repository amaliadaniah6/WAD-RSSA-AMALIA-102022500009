# Sistem Pengelolaan Event & Workshop

## Pembagian Modul
| Modul | Folder | Anggota |
|---|---|---|
| A: Master Event | ModulA_Event | Aull |
| B: Pembicara | ModulB_Speaker | Dian |
| C: Tiket & Kategori | ModulC_Tiket | Amalia |
| D: Peserta & Biodata | ModulD_Peserta | Jihan |

## Cara Setup (sekali saja)
1. Install XAMPP, lalu Start **Apache** dan **MySQL**.
2. Clone repo ini ke `C:\xampp\htdocs\` (nama folder harus `Event_Workshop`).
3. Buka `http://localhost/phpmyadmin`, buat database kosong bernama `event_workshop`
   (collation `utf8mb4_general_ci`).
4. Import file `.sql` dari modul lain jika ada (tab Import).
5. Buka `http://localhost/Event_Workshop/`.

## Aturan Kerja
- Kerjakan **hanya folder modul sendiri** dan tabel sendiri.
- Jangan ubah `koneksi.php`, `style.css`, dan `index.php` tanpa memberi tahu grup.
- Di file modul, pakai `require '../koneksi.php';` dan `href="../style.css"`.
- Export tabel sendiri ke file `modul_x_nama.sql` di folder modulmu.
- Sebelum mulai kerja: **Fetch/Pull origin**. Setelah selesai: Commit, lalu Push.