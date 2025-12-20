<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curriculum Vitae - <?= $cv['nama'] ?></title>
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #e9ecef;
            font-family: 'Segoe UI', sans-serif;
            padding: 40px 0;
        }

        .a4-paper {
            background: white;
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            padding: 50px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
        }

        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid #f8f9fa;
        }

        .section-title {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: #0d6efd;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .timeline-item {
            border-left: 2px solid #e9ecef;
            padding-left: 20px;
            padding-bottom: 20px;
            position: relative;
        }

        .timeline-item::before {
            content: '';
            width: 12px;
            height: 12px;
            background: #0d6efd;
            position: absolute;
            left: -7px;
            top: 5px;
            border-radius: 50%;
        }

        /* Pagination Style */
        .page-link {
            cursor: pointer;
            color: #0d6efd;
        }

        .page-item.active .page-link {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        /* ... CSS sebelumnya biarkan saja ... */

        /* UPDATE BAGIAN PRINT INI */
        @media print {
            @page {
                margin: 0mm;
                /* RAHASIANYA DISINI: Hapus margin browser biar header/footer ilang */
                size: auto;
            }

            body {
                background: white;
                padding: 0;
                margin: 1cm;
                /* Kita kasih jarak sendiri lewat body */
                -webkit-print-color-adjust: exact;
                /* Biar warna background tetep kecetak */
            }

            .a4-paper {
                box-shadow: none;
                margin: 0;
                width: 100%;
                max-width: 100%;
                padding: 0;
                border: none;
            }

            .no-print {
                display: none !important;
            }

            .activity-item {
                display: block !important;
            }

            .pagination-container {
                display: none !important;
            }

            /* Sembunyikan URL href di hasil print (opsional) */
            a[href]:after {
                content: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="d-flex justify-content-center gap-2 mb-4 no-print">

        <?php if (session()->get('is_logged_in')): ?>
            <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary rounded-pill shadow-sm">
                <i class="fas fa-tachometer-alt me-1"></i> Dashboard
            </a>
        <?php else: ?>
            <a href="<?= base_url('auth') ?>" class="btn btn-success rounded-pill shadow-sm px-4">
                <i class="fas fa-sign-in-alt me-1"></i> Login Siyama
            </a>
        <?php endif; ?>

        <button onclick="window.print()" class="btn btn-primary rounded-pill shadow-sm">
            <i class="fas fa-print"></i> Cetak PDF
        </button>

    </div>

    <div class="a4-paper">

        <div class="row align-items-center mb-5">
            <div class="col-md-8">
                <h1 class="fw-bold text-dark display-6"><?= $cv['nama'] ?></h1>
                <h5 class="text-muted mb-3">Mahasiswa Universitas Yatsi Madani</h5>
                <p class="mb-1"><i class="fas fa-envelope me-2 text-primary"></i> <?= $cv['email'] ?></p>
                <p class="mb-1"><i class="fas fa-phone me-2 text-primary"></i> <?= $cv['no_hp'] ?></p>
                <p class="mb-0"><i class="fas fa-map-marker-alt me-2 text-primary"></i> <?= $cv['alamat'] ?></p>
            </div>
            <div class="col-md-4 text-center">
                <img src="<?= $cv['foto'] ?? 'https://ui-avatars.com/api/?name=' . $cv['nama'] ?>" class="profile-img shadow-sm">
            </div>
        </div>

        <h5 class="section-title fw-bold"><i class="fas fa-user me-2"></i> Tentang Saya</h5>
        <p class="text-secondary mb-5 text-justify" style="line-height: 1.8;">
            <?= $cv['deskripsi'] ?? 'Belum ada deskripsi diri.' ?>
        </p>

        <h5 class="section-title fw-bold"><i class="fas fa-graduation-cap me-2"></i> Riwayat Pendidikan</h5>
        <div class="ms-2 mb-5">
            <?php if (empty($pendidikan)): ?>
                <p class="text-muted">Data pendidikan belum ditambahkan.</p>
            <?php else: ?>
                <?php foreach ($pendidikan as $p): ?>
                    <div class="timeline-item">
                        <h5 class="fw-bold mb-1"><?= $p['nama_sekolah'] ?></h5>
                        <div class="text-primary fw-bold small mb-1">
                            <?= $p['jenjang'] ?> <?= $p['jurusan'] ? ' - ' . $p['jurusan'] : '' ?>
                        </div>
                        <span class="badge bg-light text-dark border">
                            <i class="far fa-calendar-alt me-1"></i> <?= $p['tahun_masuk'] ?> - <?= $p['tahun_lulus'] ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <h5 class="section-title fw-bold"><i class="fas fa-camera-retro me-2"></i> Galeri Aktivitas</h5>

        <div class="card bg-light border-0 p-3 mb-4 no-print rounded-3">
            <div class="row g-2">
                <div class="col-md-5">
                    <input type="text" id="searchCv" class="form-control border-0 shadow-sm" placeholder="🔍 Cari nama aktivitas...">
                </div>
                <div class="col-md-3">
                    <select id="filterCv" class="form-select border-0 shadow-sm">
                        <option value="all">Semua Tipe</option>
                        <option value="with_photo">📷 Dengan Foto</option>
                        <option value="no_photo">📄 Tanpa Foto</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select id="sortCv" class="form-select border-0 shadow-sm">
                        <option value="newest">📅 Terbaru (Desc)</option>
                        <option value="oldest">📅 Terlama (Asc)</option>
                        <option value="az">🔤 Nama (A-Z)</option>
                    </select>
                </div>
            </div>
        </div>

        <?php if (empty($aktivitas)): ?>
            <p class="text-muted fst-italic">Belum ada aktivitas yang diunggah.</p>
        <?php else: ?>
            <div class="row g-3" id="galleryContainer">
                <?php foreach ($aktivitas as $a): ?>
                    <div class="col-md-6 activity-item"
                        data-title="<?= strtolower($a['nama_aktivitas']) ?>"
                        data-date="<?= strtotime($a['tanggal'] . ' ' . $a['jam']) ?>"
                        data-has-photo="<?= !empty($a['file_bukti']) ? 'yes' : 'no' ?>">

                        <div class="border rounded p-3 h-100 bg-white shadow-sm position-relative">
                            <span class="badge bg-primary mb-2">
                                <i class="far fa-clock me-1"></i> <?= date('d M Y', strtotime($a['tanggal'])) ?>
                            </span>
                            <h6 class="fw-bold text-dark mb-2"><?= $a['nama_aktivitas'] ?></h6>

                            <?php if (!empty($a['file_bukti'])): ?>
                                <div class="mt-2 text-center overflow-hidden rounded">
                                    <img src="<?= $a['file_bukti'] ?>" class="img-fluid" style="height: 180px; width: 100%; object-fit: cover; transition: 0.3s;">
                                </div>
                            <?php else: ?>
                                <div class="mt-2 text-center py-4 bg-light rounded border border-dashed text-muted small">
                                    <i class="fas fa-image fa-2x mb-2 text-secondary opacity-25"></i><br>Tidak ada foto
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 no-print pagination-container">
                <small class="text-muted">Menampilkan <span id="showCount">0</span> dari <span id="totalCount">0</span> aktivitas</small>
                <nav>
                    <ul class="pagination pagination-sm mb-0" id="paginationCv">
                    </ul>
                </nav>
            </div>
        <?php endif; ?>

    </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('galleryContainer');
            if (!container) return;

            let items = Array.from(container.getElementsByClassName('activity-item'));
            const searchInput = document.getElementById('searchCv');
            const filterSelect = document.getElementById('filterCv');
            const sortSelect = document.getElementById('sortCv');
            const paginationList = document.getElementById('paginationCv');

            const itemsPerPage = 6; // Dosen minta 10, tapi biar rapi di layout 2 kolom, 6 atau 10 oke. Ganti 10 kalo mau strik.
            let currentPage = 1;
            let filteredItems = [];

            function processData() {
                const keyword = searchInput.value.toLowerCase();
                const filter = filterSelect.value;
                const sort = sortSelect.value;

                // 1. FILTERING & SEARCHING
                filteredItems = items.filter(item => {
                    const title = item.dataset.title;
                    const hasPhoto = item.dataset.hasPhoto;

                    const matchSearch = title.includes(keyword);
                    const matchFilter = (filter === 'all') ||
                        (filter === 'with_photo' && hasPhoto === 'yes') ||
                        (filter === 'no_photo' && hasPhoto === 'no');

                    return matchSearch && matchFilter;
                });

                // 2. SORTING
                filteredItems.sort((a, b) => {
                    const dateA = parseInt(a.dataset.date);
                    const dateB = parseInt(b.dataset.date);
                    const titleA = a.dataset.title;
                    const titleB = b.dataset.title;

                    if (sort === 'newest') return dateB - dateA;
                    if (sort === 'oldest') return dateA - dateB;
                    if (sort === 'az') return titleA.localeCompare(titleB);
                });

                // 3. PAGINATION SETUP
                renderPagination();
            }

            function renderPagination() {
                const totalItems = filteredItems.length;
                const totalPages = Math.ceil(totalItems / itemsPerPage);

                // Validasi Halaman
                if (currentPage > totalPages) currentPage = 1;
                if (currentPage < 1) currentPage = 1;

                // Tampilkan Item sesuai halaman
                items.forEach(item => item.style.display = 'none'); // Sembunyikan semua dulu

                const start = (currentPage - 1) * itemsPerPage;
                const end = start + itemsPerPage;
                const pageItems = filteredItems.slice(start, end);

                pageItems.forEach(item => {
                    item.style.display = 'block'; // Munculkan yang terpilih
                    container.appendChild(item); // Re-order DOM biar urutannya bener visualnya
                });

                // Update Teks Info
                document.getElementById('showCount').innerText = pageItems.length;
                document.getElementById('totalCount').innerText = totalItems;

                // Buat Tombol Pagination
                paginationList.innerHTML = '';

                // Prev Button
                if (totalPages > 1) {
                    const prevLi = document.createElement('li');
                    prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
                    prevLi.innerHTML = `<a class="page-link" href="#">Prev</a>`;
                    prevLi.onclick = (e) => {
                        e.preventDefault();
                        if (currentPage > 1) {
                            currentPage--;
                            renderPagination();
                        }
                    };
                    paginationList.appendChild(prevLi);

                    // Numbers
                    for (let i = 1; i <= totalPages; i++) {
                        const li = document.createElement('li');
                        li.className = `page-item ${i === currentPage ? 'active' : ''}`;
                        li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
                        li.onclick = (e) => {
                            e.preventDefault();
                            currentPage = i;
                            renderPagination();
                        };
                        paginationList.appendChild(li);
                    }

                    // Next Button
                    const nextLi = document.createElement('li');
                    nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
                    nextLi.innerHTML = `<a class="page-link" href="#">Next</a>`;
                    nextLi.onclick = (e) => {
                        e.preventDefault();
                        if (currentPage < totalPages) {
                            currentPage++;
                            renderPagination();
                        }
                    };
                    paginationList.appendChild(nextLi);
                }
            }

            // Event Listeners
            searchInput.addEventListener('keyup', processData);
            filterSelect.addEventListener('change', processData);
            sortSelect.addEventListener('change', processData);

            // Init
            processData();
        });
    </script>

</body>

</html>