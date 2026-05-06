<?php
$stats = [
  ["value" => "1x", "label" => "Input data pasien"],
  ["value" => "24/7", "label" => "Akses riwayat medis"],
  ["value" => "API", "label" => "Integrasi antar faskes"],
  ["value" => "Multi", "label" => "Role pengguna"],
];

$features = [
  [
    "icon" => "👤",
    "title" => "Manajemen Data Pasien",
    "desc" => "Mencatat identitas pasien seperti NIK, nama, tanggal lahir, jenis kelamin, dan alamat secara rapi."
  ],
  [
    "icon" => "🩺",
    "title" => "Riwayat Medis Terpadu",
    "desc" => "Menyimpan diagnosis, tindakan medis, resep, dan riwayat kunjungan pasien dalam satu sistem."
  ],
  [
    "icon" => "🔐",
    "title" => "Multi-role Login",
    "desc" => "Hak akses berbeda untuk admin, dokter, perawat, dan fasilitas kesehatan agar data tetap aman."
  ],
  [
    "icon" => "📨",
    "title" => "Rujukan Digital",
    "desc" => "Memudahkan pengiriman data pasien secara digital ketika pasien dirujuk ke fasilitas lain."
  ],
  [
    "icon" => "🔗",
    "title" => "Integrasi API",
    "desc" => "Mendukung pertukaran data antar fasilitas kesehatan secara real-time dan interoperabel."
  ],
  [
    "icon" => "📊",
    "title" => "Audit API Logs",
    "desc" => "Mencatat aktivitas pertukaran data untuk meningkatkan keamanan dan transparansi sistem."
  ],
];

$tables = [
  ["Patients", "Identitas unik pasien seperti NIK, nama, tanggal lahir, gender, alamat."],
  ["Facilities", "Data fasilitas kesehatan yang terhubung, seperti klinik, RS, dan puskesmas."],
  ["Users", "Manajemen akun tenaga kesehatan: dokter, perawat, dan admin."],
  ["Visits", "Mencatat setiap kunjungan pasien ke fasilitas kesehatan tertentu."],
  ["Medical Records", "Riwayat diagnosis, tindakan medis, dan resep."],
  ["Referrals", "Data rujukan internal antar fasilitas dalam ekosistem Mini HIE."],
  ["API Logs", "Pencatatan transaksi data untuk keamanan dan audit interoperabilitas."],
];

$team = [
  "Nadira Aulivia Azzahra",
  "Nahdatul Azizah Putri",
  "Muhammad Rafi Adh Dhuha",
  "Claudya Ronauli Lumbantoruan",
  "Suci Nurul Fadhilah"
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mini HIE - Sistem Integrasi Riwayat Kesehatan Pasien</title>
  <meta name="description" content="Website perencanaan Mini Health Information Exchange untuk integrasi riwayat kesehatan pasien antar fasilitas kesehatan." />
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
  <header class="site-header" id="top">
    <nav class="navbar">
      <a href="#top" class="brand">
        <span class="brand-mark">+</span>
        <span>Mini HIE</span>
      </a>

      <button class="menu-toggle" id="menuToggle" aria-label="Buka menu navigasi">
        <span></span><span></span><span></span>
      </button>

      <div class="nav-links" id="navLinks">
        <a href="#masalah">Masalah</a>
        <a href="#solusi">Solusi</a>
        <a href="#fitur">Fitur</a>
        <a href="#arsitektur">Arsitektur</a>
        <a href="#database">Database</a>
        <a href="#kontak" class="btn btn-small">Demo Sistem</a>
      </div>
    </nav>

    <section class="hero">
      <div class="hero-content reveal">
        <p class="eyebrow">Mini Health Information Exchange</p>
        <h1>Sistem Integrasi Riwayat Kesehatan Pasien Antar Fasilitas</h1>
        <p class="hero-text">
          Solusi berbasis web untuk menghubungkan data pasien dari klinik, puskesmas,
          dan rumah sakit agar riwayat medis lebih mudah diakses, aman, dan efisien.
        </p>
        <div class="hero-actions">
          <a href="#solusi" class="btn">Lihat Solusi</a>
          <a href="#arsitektur" class="btn btn-outline">Arsitektur Sistem</a>
        </div>
      </div>

      <div class="hero-card reveal">
        <div class="pulse"></div>
        <div class="mini-dashboard">
          <div class="dashboard-top">
            <div>
              <span class="muted">Status Integrasi</span>
              <strong>Aktif</strong>
            </div>
            <span class="badge">Real-time API</span>
          </div>

          <div class="patient-card">
            <span class="avatar">👩‍⚕️</span>
            <div>
              <strong>Data pasien terhubung</strong>
              <p>Kunjungan, diagnosis, tindakan, obat, dan rujukan.</p>
            </div>
          </div>

          <div class="flow">
            <span>Faskes A</span>
            <b>→</b>
            <span>Mini HIE</span>
            <b>→</b>
            <span>Faskes B</span>
          </div>
        </div>
      </div>
    </section>

    <div class="stats">
      <?php foreach ($stats as $item): ?>
        <div class="stat reveal">
          <strong><?= htmlspecialchars($item["value"]) ?></strong>
          <span><?= htmlspecialchars($item["label"]) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </header>

  <main>
    <section class="section intro" id="masalah">
      <div class="section-heading reveal">
        <p class="eyebrow">Latar Belakang</p>
        <h2>Permasalahan Integrasi Data Kesehatan</h2>
        <p>
          Transformasi digital kesehatan mendorong kebutuhan sistem yang terintegrasi.
          Namun, data kesehatan masih sering tersebar di banyak aplikasi sehingga pelayanan
          kurang efisien dan pasien harus mengulang penjelasan riwayat penyakitnya.
        </p>
      </div>

      <div class="problem-grid">
        <article class="problem-card reveal">
          <span>01</span>
          <h3>Interoperabilitas</h3>
          <p>Server integrasi bermasalah, mapping data sulit, dan profil data sering error.</p>
        </article>
        <article class="problem-card reveal">
          <span>02</span>
          <h3>Fragmentasi Sistem</h3>
          <p>Data masih silo, tidak real-time, dan belum menggunakan standar yang seragam.</p>
        </article>
        <article class="problem-card reveal">
          <span>03</span>
          <h3>Integrasi Kompleks</h3>
          <p>Butuh sinkronisasi khusus dan integrasi dengan sistem lama atau legacy system.</p>
        </article>
      </div>
    </section>

    <section class="section impact">
      <div class="split">
        <div class="reveal">
          <p class="eyebrow">Dampak</p>
          <h2>Ketika Data Tidak Terhubung</h2>
          <p>
            Integrasi yang belum optimal dapat meningkatkan beban administrasi,
            memperlambat pelayanan, dan menambah risiko kesalahan pencatatan medis.
          </p>
        </div>

        <div class="impact-list">
          <div class="impact-item reveal">
            <span>👨‍⚕️</span>
            <div>
              <h3>Tenaga Kesehatan</h3>
              <p>Duplikasi input data dan administrasi berulang membuat waktu pelayanan tersita.</p>
            </div>
          </div>
          <div class="impact-item reveal">
            <span>🧑</span>
            <div>
              <h3>Pasien</h3>
              <p>Informasi medis tidak selalu tersampaikan lengkap sehingga pelayanan kurang optimal.</p>
            </div>
          </div>
          <div class="impact-item reveal">
            <span>🏥</span>
            <div>
              <h3>Sistem Kesehatan</h3>
              <p>Operasional tidak efisien dan berpotensi terjadi pemborosan waktu serta sumber daya.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section solution" id="solusi">
      <div class="section-heading reveal">
        <p class="eyebrow">Solusi yang Diusulkan</p>
        <h2>Mini HIE sebagai Pusat Pertukaran Data Pasien</h2>
        <p>
          Data pasien cukup diinput sekali, lalu dapat diakses lintas fasilitas secara digital
          melalui API dengan kontrol hak akses yang sesuai.
        </p>
      </div>

      <div class="solution-flow reveal">
        <div>Faskes A</div>
        <span>↓</span>
        <div class="center-flow">Sistem Mini HIE</div>
        <span>↓</span>
        <div>Faskes B</div>
      </div>
    </section>

    <section class="section" id="fitur">
      <div class="section-heading reveal">
        <p class="eyebrow">Fitur Utama</p>
        <h2>Fitur yang Mendukung Interoperabilitas</h2>
      </div>

      <div class="feature-grid">
        <?php foreach ($features as $feature): ?>
          <article class="feature-card reveal">
            <span class="feature-icon"><?= $feature["icon"] ?></span>
            <h3><?= htmlspecialchars($feature["title"]) ?></h3>
            <p><?= htmlspecialchars($feature["desc"]) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="section architecture" id="arsitektur">
      <div class="section-heading reveal">
        <p class="eyebrow">Arsitektur Sistem</p>
        <h2>Web Application, Backend, Database, dan API Integrasi</h2>
        <p>Alur kerja sistem dirancang sederhana: User → Frontend → Backend → Database → API Integrasi → Fasilitas Kesehatan Lain.</p>
      </div>

      <div class="architecture-grid">
        <div class="arch-card reveal">
          <span>🖥️</span>
          <h3>Frontend</h3>
          <p>Tampilan web interaktif dan mudah digunakan oleh admin maupun tenaga kesehatan.</p>
        </div>
        <div class="arch-card reveal">
          <span>⚙️</span>
          <h3>Backend</h3>
          <p>Mengelola logika sistem, proses bisnis, request frontend, dan layanan API.</p>
        </div>
        <div class="arch-card reveal">
          <span>🗄️</span>
          <h3>Database</h3>
          <p>Menyimpan data pasien, rekam medis, kunjungan, rujukan, dan audit logs.</p>
        </div>
        <div class="arch-card reveal">
          <span>🔌</span>
          <h3>API Integrasi</h3>
          <p>Menghubungkan sistem antar fasilitas kesehatan secara digital dan real-time.</p>
        </div>
      </div>
    </section>

    <section class="section database" id="database">
      <div class="section-heading reveal">
        <p class="eyebrow">Desain Database</p>
        <h2>Tabel Utama Mini HIE</h2>
      </div>

      <div class="table-wrap reveal">
        <table>
          <thead>
            <tr>
              <th>Tabel</th>
              <th>Fungsi Utama</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($tables as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row[0]) ?></td>
                <td><?= htmlspecialchars($row[1]) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section class="section team">
      <div class="section-heading reveal">
        <p class="eyebrow">Kelompok 1 - SIKE</p>
        <h2>Tim Pengembang Konsep</h2>
      </div>

      <div class="team-grid">
        <?php foreach ($team as $member): ?>
          <div class="team-card reveal">
            <span><?= strtoupper(substr($member, 0, 1)) ?></span>
            <strong><?= htmlspecialchars($member) ?></strong>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="cta" id="kontak">
      <div class="reveal">
        <p class="eyebrow">Siap Dipresentasikan</p>
        <h2>Mini HIE membantu data kesehatan menjadi lebih terhubung.</h2>
        <p>Gunakan website ini sebagai landing page perencanaan sistem, demo konsep, atau bahan presentasi proyek.</p>
        <a href="#top" class="btn">Kembali ke Atas</a>
      </div>
    </section>
  </main>

  <footer>
    <p>© <?= date("Y") ?> Mini HIE - Sistem Integrasi Riwayat Kesehatan Pasien.</p>
  </footer>

  <script src="assets/script.js"></script>
</body>
</html>
