## Tambahan v1.1: Filter material dan menu katalog

Variabel baru di semua view:

| Variabel | Tipe | Isi |
|---|---|---|
| `$material` | Collection<Material> | Material yang dipakai minimal satu produk, urut `urutan`. Atribut: `nama`, `slug` |
| `$materialAktif` | string atau null | Slug material yang sedang menyaring; `null` = tidak menyaring |
| `$tampilkanMaterial` | bool | `true` jika menu Material dipilih; FE menampilkan baris pilihan material hanya saat `true` |

Parameter URL (digabung dengan AND, dan keduanya bisa kosong):

| Parameter | Nilai | Arti |
|---|---|---|
| `kategori` | slug kategori | Menyaring kategori. `custom-made` = Custom Project |
| `material` | `semua` | Menampilkan baris material tanpa menyaring |
| `material` | slug material | Menampilkan baris material dan menyaring produknya |

Menu: Collection = `/#catalog`, Custom Project = `/?kategori=custom-made#catalog`, Material = `/?material=semua#catalog`.

> Catatan UI (v1.1): `$kategori` tetap dikirim, tetapi chip katalog sekarang hanya
> Custom Project / Collection / Material. Slug `custom-made` dipakai oleh chip dan menu
> Custom Project, jadi jangan diubah atau dihapus dari dashboard.