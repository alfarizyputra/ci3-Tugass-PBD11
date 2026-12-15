# Panduan Tugas Pertemuan 9: Integrasi Bootstrap 5.3 ke CodeIgniter 3

Panduan ini mengerjakan **8 poin tugas** dari slide PBD Pertemuan 9 langkah demi langkah di **Visual Studio Code**. Setiap file ditulis lengkap, tinggal salin.

## Daftar tugas dan letak pengerjaannya

| No | Tugas | Dikerjakan di |
|----|-------|---------------|
| 1 | Integrasi Bootstrap via CDN atau asset lokal | Langkah 3 dan 5 (`header.php`, `scripts.php`) |
| 2 | Navbar responsive | Langkah 6 (`navbar.php`) |
| 3 | Sidebar dengan status menu aktif | Langkah 7 (`sidebar.php`) |
| 4 | Minimal tiga card statistik | Langkah 10 (`dashboard/index.php`) |
| 5 | Tabel mahasiswa dengan badge status | Langkah 11 (`mahasiswa/index.php`) |
| 6 | Pecah template jadi minimal lima partial | Langkah 5 sampai 8 (header, navbar, sidebar, footer, scripts) |
| 7 | Form mahasiswa dengan state validasi | Langkah 12 (`form/index.php`, `Form.php`) |
| 8 | Uji layout 375px, 768px, 1280px | Langkah 14 |

> Tips dosen: **selesaikan pembagian partial sebelum styling.** Karena itu urutannya: kerangka partial dulu (langkah 5-9), isi halaman (10-12), baru CSS kustom (13).

---

## Langkah 0. Yang harus terpasang

1. **XAMPP** (atau Laragon) dengan PHP 7.4 atau lebih baru. Jalankan **Apache** dari XAMPP Control Panel.
2. **Visual Studio Code**.
3. Ekstensi VS Code (menu `Ctrl+Shift+X`, cari lalu Install):
   - **PHP Intelephense** (autocomplete PHP)
   - **Bootstrap 5 Quick Snippets** (opsional, ketik `b5-` untuk snippet)
   - **Live Server tidak dipakai**, karena PHP harus lewat Apache.
4. Browser Chrome atau Firefox.

## Langkah 1. Siapkan CodeIgniter 3

1. Unduh CodeIgniter 3.1.x dari https://codeigniter.com/userguide3/installation/downloads.html (tombol *Download*).
2. Ekstrak zip-nya, lalu ganti nama foldernya menjadi `ci3-bootstrap`.
3. Pindahkan folder itu ke `C:\xampp\htdocs\` sehingga hasilnya `C:\xampp\htdocs\ci3-bootstrap\`.
4. Buka di VS Code: **File > Open Folder...** lalu pilih `C:\xampp\htdocs\ci3-bootstrap`. Klik *Yes, I trust the authors* bila ditanya.

Isi folder sekarang: `application`, `system`, `user_guide`, `index.php`. Folder `user_guide` boleh dihapus.

## Langkah 2. Buat folder `assets` dan struktur view

Di panel Explorer VS Code, klik kanan lalu **New Folder** / **New File**. Buat struktur ini (sama dengan slide 9):

```
ci3-bootstrap/
├── application/
│   ├── controllers/
│   ├── models/
│   └── views/
│       ├── templates/     <- buat folder baru
│       ├── dashboard/     <- buat folder baru
│       ├── mahasiswa/     <- buat folder baru
│       ├── form/          <- buat folder baru
│       └── profil/        <- buat folder baru
├── assets/                <- buat folder baru
│   ├── bootstrap/
│   │   ├── css/
│   │   └── js/
│   ├── css/
│   └── js/
├── system/
└── index.php
```

Hapus file bawaan yang tidak dipakai: `application/controllers/Welcome.php` dan `application/views/welcome_message.php`.

## Langkah 3. Pasang Bootstrap (Tugas 1)

Pilih **salah satu** metode. Proyek ini memakai **file lokal** (metode B) dan menyimpan CDN sebagai komentar.

**Metode B: file lokal (dipakai di panduan ini)**

1. Buka https://getbootstrap.com/docs/5.3/getting-started/download/ lalu klik **Download** (Compiled CSS and JS).
2. Ekstrak zip-nya. Salin dua file ini:
   - `css/bootstrap.min.css` ke `assets/bootstrap/css/`
   - `js/bootstrap.bundle.min.js` ke `assets/bootstrap/js/`

**Metode A: CDN** (tanpa download, butuh internet). Tidak perlu menyalin file; pakai dua baris ini di `header.php` dan `scripts.php`:

```html
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
```

## Langkah 4. Konfigurasi CodeIgniter (`base_url`, autoload, route)

Ada 4 file konfigurasi yang diubah. Gunakan `Ctrl+F` di VS Code untuk mencari barisnya.

**a. `application/config/config.php`**

```php
$config['base_url'] = 'http://localhost/ci3-bootstrap/';
$config['index_page'] = '';
```

**b. `application/config/autoload.php`**: muat helper dan library otomatis.

```php
$autoload['libraries'] = array('form_validation');
$autoload['helper'] = array('url', 'form');
```

**c. `application/config/routes.php`**: halaman awal jadi dashboard.

```php
$route['default_controller'] = 'dashboard';
```

> Awas: file ini punya baris `default_controller` di dalam komentar. Ubah baris yang **tidak diawali tanda `|`**, yaitu yang tepat di atas `$route['404_override']`.

**d. Buat file `.htaccess`** di folder `ci3-bootstrap/` (sejajar `index.php`) agar URL bersih tanpa `index.php`:

```apache
RewriteEngine On
RewriteBase /ci3-bootstrap/
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php/$1 [L]
```

**e. (Hanya bila memakai PHP 8.1 ke atas)** CodeIgniter 3 memunculkan peringatan *Deprecated* di layar. Buka `index.php`, cari `case 'development':` lalu ganti `error_reporting(-1);` menjadi:

```php
error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
```

## Langkah 5. Partial `header.php` (Tugas 1 dan 6)

Klik kanan `application/views/templates` > New File > `header.php`.

File: `application/views/templates/header.php`

```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? $title . ' | ' : ''; ?>Manajemen Mahasiswa</title>

    <!-- Bootstrap CSS (file lokal) -->
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css'); ?>">

    <!-- Alternatif CDN (aktifkan ini dan nonaktifkan baris lokal di atas) -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"> -->

    <!-- CSS kustom -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>
<body>
```

Catatan: `base_url('assets/...')` menghasilkan alamat absolut, jadi CSS tetap termuat dari route mana pun. Variabel `$title` dikirim controller.

## Langkah 6. Partial `navbar.php` (Tugas 2 dan 6)

File: `application/views/templates/navbar.php`

```php
<?php $seg = $this->uri->segment(1) ?: 'dashboard'; ?>
<nav class="navbar navbar-expand-md navbar-dark bg-primary sticky-top">
    <div class="container-fluid">
        <button class="navbar-toggler d-md-none me-2 ms-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#sidebarMenu"
                aria-controls="sidebarMenu" aria-expanded="false" aria-label="Buka menu samping">
            <span class="navbar-toggler-icon"></span>
        </button>

        <a class="navbar-brand fw-semibold" href="<?= base_url('dashboard'); ?>">Manajemen Mahasiswa</a>

        <!-- Di layar < md, link atas disembunyikan; semua menu ada di sidebar (tombol di kiri). -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $seg == 'dashboard' ? 'active' : ''; ?>" href="<?= base_url('dashboard'); ?>">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $seg == 'mahasiswa' ? 'active' : ''; ?>" href="<?= base_url('mahasiswa'); ?>">Data</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $seg == 'profil' ? 'active' : ''; ?>" href="<?= base_url('profil'); ?>">Profil</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
```

Kelas yang membuatnya responsive: `navbar-expand-md` (menu atas tampil di layar 768px ke atas; di bawahnya tombol hamburger membuka sidebar). Link yang cocok dengan segmen URL aktif diberi kelas `active`.

## Langkah 7. Partial `sidebar.php` dengan menu aktif (Tugas 3 dan 6)

File: `application/views/templates/sidebar.php`

```php
<?php
$seg   = $this->uri->segment(1) ?: 'dashboard';
$menus = [
    'dashboard' => 'Dashboard',
    'mahasiswa' => 'Mahasiswa',
    'form'      => 'Form',
    'profil'    => 'Profil',
];
?>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar: tampil permanen di layar md ke atas, collapse di mobile -->
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
            <div class="position-sticky pt-3">
                <h6 class="sidebar-heading px-3 mb-2 text-muted text-uppercase">Menu</h6>
                <ul class="nav flex-column">
                    <?php foreach ($menus as $slug => $label): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $seg == $slug ? 'active' : ''; ?>"
                               <?= $seg == $slug ? 'aria-current="page"' : ''; ?>
                               href="<?= base_url($slug); ?>"><?= $label; ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </nav>
```

Cara kerja menu aktif: `$this->uri->segment(1)` mengambil bagian URL pertama (misalnya `mahasiswa` dari `/mahasiswa`). Menu yang slug-nya sama diberi kelas `active` dan `aria-current="page"`. Partial ini ditulis **sekali**, dan dipakai semua halaman.

Partial ini juga membuka `<div class="container-fluid"><div class="row">`. Penutupnya ada di `footer.php`.

## Langkah 8. Partial `footer.php` dan `scripts.php` (Tugas 6)

**`templates/footer.php`**

File: `application/views/templates/footer.php`

```php
    </main><!-- penutup <main> dari view konten -->
    </div><!-- /.row -->

    <footer class="border-top py-3 mt-4 text-center text-muted small">
        &copy; <?= date('Y'); ?> Lab Informatika &middot; Universitas PGRI Yogyakarta
    </footer>
</div><!-- /.container-fluid -->
```

**`templates/scripts.php`** (JS dimuat paling akhir, sebelum `</body>`)

File: `application/views/templates/scripts.php`

```php
<!-- Bootstrap JS bundle (file lokal), dimuat paling akhir -->
<script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>

<!-- Alternatif CDN -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script> -->

<!-- JS kustom -->
<script src="<?= base_url('assets/js/app.js'); ?>"></script>
</body>
</html>
```

Total partial = **5**: `header`, `navbar`, `sidebar`, `footer`, `scripts`.

## Langkah 9. Model data contoh

Supaya langsung jalan tanpa MySQL, data memakai array di model. Buat `application/models/Mahasiswa_model.php`:

File: `application/models/Mahasiswa_model.php`

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
    // Data contoh (tanpa database) agar proyek langsung jalan.
    private $data = [
        ['nim' => '23001', 'nama' => 'Andi',   'prodi' => 'Informatika',      'status' => 'Aktif'],
        ['nim' => '23002', 'nama' => 'Budi',   'prodi' => 'Sistem Informasi', 'status' => 'Aktif'],
        ['nim' => '23003', 'nama' => 'Citra',  'prodi' => 'Informatika',      'status' => 'Aktif'],
        ['nim' => '23004', 'nama' => 'Dewi',   'prodi' => 'Teknik Elektro',   'status' => 'Cuti'],
        ['nim' => '23005', 'nama' => 'Eko',    'prodi' => 'Teknik Sipil',     'status' => 'Aktif'],
        ['nim' => '23006', 'nama' => 'Fitri',  'prodi' => 'Informatika',      'status' => 'Cuti'],
    ];

    public function all()
    {
        return $this->data;
    }

    public function total()
    {
        return count($this->data);
    }

    public function total_prodi()
    {
        return count(array_unique(array_column($this->data, 'prodi')));
    }
}
```

## Langkah 10. Controller dan halaman Dashboard (Tugas 4)

Buat `application/controllers/Dashboard.php`. Perhatikan urutan `load->view`: header, navbar, sidebar, konten, footer, scripts.

File: `application/controllers/Dashboard.php`

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model', 'mhs');
    }

    public function index()
    {
        $data['title']       = 'Dashboard';
        $data['total_mhs']   = $this->mhs->total();
        $data['total_prodi'] = $this->mhs->total_prodi();
        $data['total_kelas'] = 8;
        $data['mahasiswa']   = array_slice($this->mhs->all(), 0, 3);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar');
        $this->load->view('templates/sidebar');
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
        $this->load->view('templates/scripts');
    }
}
```

Buat `application/views/dashboard/index.php` berisi **3 card statistik** (`col-lg-4 col-md-6 col-12`) dan tabel ringkas:

File: `application/views/dashboard/index.php`

```php
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
    <h1 class="h3 mb-4">Dashboard</h1>

    <!-- 3 card statistik -->
    <div class="row g-3 mb-4">
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card stat-card border-primary h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Total Mahasiswa</div>
                    <div class="display-5 fw-bold text-primary"><?= $total_mhs; ?></div>
                    <div class="text-muted">Mahasiswa</div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card stat-card border-success h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Program Studi</div>
                    <div class="display-5 fw-bold text-success"><?= $total_prodi; ?></div>
                    <div class="text-muted">Prodi</div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card stat-card border-warning h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Kelas</div>
                    <div class="display-5 fw-bold text-warning"><?= $total_kelas; ?></div>
                    <div class="text-muted">Kelas</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel ringkas -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Mahasiswa Terbaru</span>
            <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-sm btn-outline-primary">Lihat semua</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr><th>NIM</th><th>Nama</th><th>Status</th></tr>
                </thead>
                <tbody>
                <?php foreach ($mahasiswa as $m): ?>
                    <tr>
                        <td><?= html_escape($m['nim']); ?></td>
                        <td><?= html_escape($m['nama']); ?></td>
                        <td>
                            <span class="badge <?= $m['status'] == 'Aktif' ? 'bg-primary' : 'bg-secondary'; ?>">
                                <?= html_escape($m['status']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
```

## Langkah 11. Halaman Data Mahasiswa dengan badge (Tugas 5)

`application/controllers/Mahasiswa.php`:

File: `application/controllers/Mahasiswa.php`

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model', 'mhs');
    }

    public function index()
    {
        $data['title']     = 'Data Mahasiswa';
        $data['mahasiswa'] = $this->mhs->all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar');
        $this->load->view('templates/sidebar');
        $this->load->view('mahasiswa/index', $data);
        $this->load->view('templates/footer');
        $this->load->view('templates/scripts');
    }
}
```

`application/views/mahasiswa/index.php`: tabel `table table-striped table-hover`, badge `bg-primary` untuk Aktif dan `bg-secondary` untuk Cuti.

File: `application/views/mahasiswa/index.php`

```php
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h1 class="h3 mb-0">Data Mahasiswa</h1>
        <a href="<?= base_url('form'); ?>" class="btn btn-primary">+ Tambah Mahasiswa</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr><th>#</th><th>NIM</th><th>Nama</th><th>Prodi</th><th>Status</th></tr>
                </thead>
                <tbody>
                <?php foreach ($mahasiswa as $i => $m): ?>
                    <tr>
                        <td><?= $i + 1; ?></td>
                        <td><?= html_escape($m['nim']); ?></td>
                        <td><?= html_escape($m['nama']); ?></td>
                        <td><?= html_escape($m['prodi']); ?></td>
                        <td>
                            <span class="badge <?= $m['status'] == 'Aktif' ? 'bg-primary' : 'bg-secondary'; ?>">
                                <?= html_escape($m['status']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
```

## Langkah 12. Form dengan state validasi (Tugas 7)

`application/controllers/Form.php` memakai `form_validation`. Aturan tiap field dan pesan error berbahasa Indonesia:

File: `application/controllers/Form.php`

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Form extends CI_Controller
{
    public function index()
    {
        $this->form_validation->set_rules('nim', 'NIM', 'required|numeric|min_length[5]|max_length[10]',
            ['required' => '{field} wajib diisi.', 'numeric' => '{field} harus berupa angka.',
             'min_length' => '{field} minimal {param} digit.', 'max_length' => '{field} maksimal {param} digit.']);
        $this->form_validation->set_rules('nama', 'Nama', 'required|min_length[3]',
            ['required' => '{field} wajib diisi.', 'min_length' => '{field} minimal {param} karakter.']);
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email',
            ['required' => '{field} wajib diisi.', 'valid_email' => 'Format {field} tidak valid.']);
        $this->form_validation->set_rules('prodi', 'Program Studi', 'required',
            ['required' => '{field} wajib dipilih.']);
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[Aktif,Cuti]',
            ['required' => '{field} wajib dipilih.', 'in_list' => '{field} tidak valid.']);
        $this->form_validation->set_error_delimiters('', '');

        $data['title']   = 'Form Mahasiswa';
        $data['success'] = FALSE;

        if ($this->input->method() === 'post' && $this->form_validation->run() === TRUE) {
            // Di sini normalnya data disimpan lewat model ke database.
            $data['success'] = TRUE;
            $_POST = [];
            $this->form_validation->reset_validation();
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar');
        $this->load->view('templates/sidebar');
        $this->load->view('form/index', $data);
        $this->load->view('templates/footer');
        $this->load->view('templates/scripts');
    }
}
```

`application/views/form/index.php`: kelas `is-invalid` / `is-valid` ditentukan fungsi `state()`, pesan error tampil di `invalid-feedback`.

File: `application/views/form/index.php`

```php
<?php
// Helper kecil: kembalikan class state validasi Bootstrap per field.
function state($field) {
    if (! isset($_POST[$field])) return '';
    return form_error($field) ? 'is-invalid' : 'is-valid';
}
$prodi_list = ['Informatika', 'Sistem Informasi', 'Teknik Elektro', 'Teknik Sipil'];
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
    <h1 class="h3 mb-4">Form Mahasiswa</h1>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Data mahasiswa berhasil divalidasi dan disimpan.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <?= form_open('form', ['novalidate' => 'novalidate']); ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" id="nim" name="nim" class="form-control <?= state('nim'); ?>"
                           value="<?= set_value('nim'); ?>" placeholder="contoh: 23007">
                    <div class="invalid-feedback"><?= form_error('nim'); ?></div>
                </div>
                <div class="col-md-8">
                    <label for="nama" class="form-label">Nama mahasiswa</label>
                    <input type="text" id="nama" name="nama" class="form-control <?= state('nama'); ?>"
                           value="<?= set_value('nama'); ?>" placeholder="Nama lengkap">
                    <div class="invalid-feedback"><?= form_error('nama'); ?></div>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" id="email" name="email" class="form-control <?= state('email'); ?>"
                           value="<?= set_value('email'); ?>" placeholder="nama@email.com">
                    <div class="invalid-feedback"><?= form_error('email'); ?></div>
                </div>
                <div class="col-md-6">
                    <label for="prodi" class="form-label">Program studi</label>
                    <select id="prodi" name="prodi" class="form-select <?= state('prodi'); ?>">
                        <option value="">-- Pilih prodi --</option>
                        <?php foreach ($prodi_list as $p): ?>
                            <option value="<?= $p; ?>" <?= set_select('prodi', $p); ?>><?= $p; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= form_error('prodi'); ?></div>
                </div>
                <div class="col-12">
                    <label class="form-label d-block">Status</label>
                    <?php foreach (['Aktif', 'Cuti'] as $s): ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input <?= state('status'); ?>" type="radio" name="status"
                                   id="status<?= $s; ?>" value="<?= $s; ?>" <?= set_radio('status', $s); ?>>
                            <label class="form-check-label" for="status<?= $s; ?>"><?= $s; ?></label>
                        </div>
                    <?php endforeach; ?>
                    <?php if (form_error('status')): ?>
                        <div class="text-danger small mt-1"><?= form_error('status'); ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
            <?= form_close(); ?>
        </div>
    </div>
```

## Langkah 13. Halaman Profil dan CSS/JS kustom

`application/controllers/Profil.php`:

File: `application/controllers/Profil.php`

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends CI_Controller
{
    public function index()
    {
        $data['title'] = 'Profil';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar');
        $this->load->view('templates/sidebar');
        $this->load->view('profil/index');
        $this->load->view('templates/footer');
        $this->load->view('templates/scripts');
    }
}
```

`application/views/profil/index.php` (ganti nama dan NIM dengan data kamu):

File: `application/views/profil/index.php`

```php
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
    <h1 class="h3 mb-4">Profil</h1>
    <div class="card">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Nama</dt><dd class="col-sm-9">Isi nama lengkap kamu</dd>
                <dt class="col-sm-3">NIM</dt><dd class="col-sm-9">Isi NIM kamu</dd>
                <dt class="col-sm-3">Program Studi</dt><dd class="col-sm-9">Teknik Informatika</dd>
                <dt class="col-sm-3">Kampus</dt><dd class="col-sm-9">Universitas PGRI Yogyakarta</dd>
            </dl>
        </div>
    </div>
```

`assets/css/style.css`:

File: `assets/css/style.css`

```css
/* Override kustom di atas class Bootstrap */
body { background-color: #f5f7fa; }

.sidebar {
    min-height: calc(100vh - 56px);
    border-right: 1px solid #dee2e6;
}
.sidebar .nav-link {
    color: #333;
    border-radius: .375rem;
    margin: 0 .5rem .25rem;
}
.sidebar .nav-link:hover { background-color: #e9ecef; }
.sidebar .nav-link.active {
    background-color: #0d6efd;
    color: #fff;
    font-weight: 600;
}

.stat-card { border-width: 0 0 0 4px; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
```

`assets/js/app.js`:

File: `assets/js/app.js`

```javascript
// JS kustom. Tutup sidebar mobile setelah menu diklik.
document.addEventListener('DOMContentLoaded', function () {
    var sidebar = document.getElementById('sidebarMenu');
    if (!sidebar) return;
    sidebar.querySelectorAll('.nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
            var c = bootstrap.Collapse.getInstance(sidebar);
            if (c) c.hide();
        });
    });
});
```

## Langkah 14. Jalankan dan uji (Tugas 8)

1. Pastikan **Apache** di XAMPP berstatus hijau (Running).
2. Buka http://localhost/ci3-bootstrap/ , yang harus menampilkan dashboard.
3. Cek tiap menu: `/dashboard`, `/mahasiswa`, `/form`, `/profil`. Menu yang sedang dibuka berwarna biru.
4. Uji form: klik **Simpan** dalam keadaan kosong, semua kolom harus merah dengan pesan error. Isi dengan benar, hasilnya notifikasi hijau.
5. **Uji 3 ukuran layar** di browser:
   1. Tekan `F12` untuk membuka DevTools.
   2. Tekan `Ctrl+Shift+M` (mode responsive).
   3. Pilih *Dimensions: Responsive*, lalu ketik lebar **375**, kemudian **768**, kemudian **1280**.
   4. Yang diharapkan:

| Lebar | Navbar | Sidebar | Card statistik |
|-------|--------|---------|----------------|
| 375px | hanya tombol hamburger | tersembunyi, muncul saat hamburger diklik | 1 kolom, bertumpuk |
| 768px | link Dashboard/Data/Profil tampil | tampil di kiri | 2 kolom, card ketiga turun |
| 1280px | link tampil | tampil di kiri | 3 kolom dalam satu baris |

6. Ambil **screenshot** ketiga ukuran untuk laporan: DevTools > `Ctrl+Shift+P` > ketik *Capture full size screenshot*.

## Troubleshooting (dari slide 19)

| Gejala | Penyebab | Perbaikan |
|--------|----------|-----------|
| CSS tidak termuat | `base_url` salah atau path asset salah | F12 > Network, lihat file merah (404) |
| Tombol hamburger/dropdown tidak jalan | `bootstrap.bundle.min.js` tidak termuat | Pastikan `scripts.php` dipanggil terakhir |
| 404 Page Not Found | Nama controller/route tidak cocok | Nama file `Mahasiswa.php`, class `Mahasiswa`, URL `/mahasiswa` |
| `Unable to load the requested file` | Nama file/folder view salah | Perhatikan huruf besar-kecil dan path `application/views` |
| Semua halaman 404 kecuali root | `.htaccess` belum ada atau `mod_rewrite` mati | Pastikan `.htaccess` ada. Alternatif: isi `index_page` dengan `'index.php'` |
| Muncul banyak tulisan *Deprecated* | PHP 8.1+ dengan CI 3 | Lakukan langkah 4e |
| Layout rusak | `row` tanpa `container`, atau kolom lebih dari 12 | Cek penutup tag dan jumlah kolom |

## Checklist pengumpulan

- [ ] Bootstrap termuat (cek F12 > Network, tidak ada 404)
- [ ] Navbar responsive
- [ ] Sidebar dengan menu aktif
- [ ] Minimal 3 card statistik
- [ ] Tabel mahasiswa + badge status
- [ ] 5 partial di `views/templates/`
- [ ] Form dengan validasi (`is-invalid` / `is-valid`)
- [ ] Screenshot 375px, 768px, 1280px
