<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body>
    <div class="container mt-5">
        <h1 class="mb-4"><i class="bi bi-search"></i> Sistem Pencarian Buku</h1>
        <?php
        session_start();

        // Data buku
        $buku_list = [
            [
                "kode"      => "BK-001",
                "judul"     => "Pemrograman PHP untuk Pemula",
                "kategori"  => "Programming",
                "pengarang" => "Budi Raharjo",
                "penerbit"  => "Informatika",
                "tahun"     => 2023,
                "harga"     => 75000,
                "stok"      => 10
            ],
            [
                "kode"      => "BK-002",
                "judul"     => "Mastering MySQL Database",
                "kategori"  => "Database",
                "pengarang" => "Andi Nugroho",
                "penerbit"  => "Graha Ilmu",
                "tahun"     => 2022,
                "harga"     => 95000,
                "stok"      => 5
            ],
            [
                "kode"      => "BK-003",
                "judul"     => "Laravel Framework Advanced",
                "kategori"  => "Programming",
                "pengarang" => "Siti Aminah",
                "penerbit"  => "Informatika",
                "tahun"     => 2024,
                "harga"     => 125000,
                "stok"      => 8
            ],
            [
                "kode"      => "BK-004",
                "judul"     => "Web Design Principles",
                "kategori"  => "Web Design",
                "pengarang" => "Meiffio Hasanain Mayzaldin",
                "penerbit"  => "Andi",
                "tahun"     => 2023,
                "harga"     => 85000,
                "stok"      => 15
            ],
            [
                "kode"      => "BK-005",
                "judul"     => "Network Security Fundamentals",
                "kategori"  => "Networking",
                "pengarang" => "Rina Wijaya",
                "penerbit"  => "Erlangga",
                "tahun"     => 2023,
                "harga"     => 110000,
                "stok"      => 3
            ],
            [
                "kode"      => "BK-006",
                "judul"     => "PHP Web Services",
                "kategori"  => "Programming",
                "pengarang" => "Budi Raharjo",
                "penerbit"  => "Informatika",
                "tahun"     => 2024,
                "harga"     => 90000,
                "stok"      => 12
            ],
            [
                "kode"      => "BK-007",
                "judul"     => "PostgreSQL Advanced",
                "kategori"  => "Database",
                "pengarang" => "Ahmad Yani",
                "penerbit"  => "Graha Ilmu",
                "tahun"     => 2024,
                "harga"     => 115000,
                "stok"      => 7
            ],
            [
                "kode"      => "BK-008",
                "judul"     => "JavaScript Modern",
                "kategori"  => "Programming",
                "pengarang" => "Siti Aminah",
                "penerbit"  => "Informatika",
                "tahun"     => 2023,
                "harga"     => 80000,
                "stok"      => 0
            ],
            [
                "kode"      => "BK-009",
                "judul"     => "Bootstrap 5 Lengkap",
                "kategori"  => "Web Design",
                "pengarang" => "Ahmad Fauzi",
                "penerbit"  => "Informatika",
                "tahun"     => 2022,
                "harga"     => 88000,
                "stok"      => 20
            ],
            [
                "kode"      => "BK-010",
                "judul"     => "MongoDB untuk Developer",
                "kategori"  => "Database",
                "pengarang" => "Siti Rahayu",
                "penerbit"  => "Elex Media",
                "tahun"     => 2022,
                "harga"     => 105000,
                "stok"      => 6
            ],
        ];

        // Ambil parameter GET
        $keyword   = $_GET['keyword'] ?? '';
        $kategori  = $_GET['kategori'] ?? '';
        $min_harga = $_GET['min_harga'] ?? '';
        $max_harga = $_GET['max_harga'] ?? '';
        $tahun     = $_GET['tahun'] ?? '';
        $status    = $_GET['status'] ?? 'semua';
        $sort      = $_GET['sort'] ?? 'judul';
        $page      = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $per_page  = 10;

        // Validasi
        $errors = [];

        if (!empty($min_harga) && !empty($max_harga)) {
            if ($min_harga > $max_harga) {
                $errors[] = "Harga minimum tidak boleh lebih besar dari harga maksimum";
            }
        }

        if (!empty($tahun)) {
            if ($tahun < 1900 || $tahun > date('Y')) {
                $errors[] = "Tahun harus antara 1900 sampai " . date('Y');
            }
        }

        // Simpan recent searches ke session
        if (!empty($keyword) && empty($errors)) {
            if (!isset($_SESSION['recent_searches'])) {
                $_SESSION['recent_searches'] = [];
            }
            if (!in_array($keyword, $_SESSION['recent_searches'])) {
                array_unshift($_SESSION['recent_searches'], $keyword);
                $_SESSION['recent_searches'] = array_slice($_SESSION['recent_searches'], 0, 5);
            }
        }

        // Filter
        $hasil = [];
        if (empty($errors)) {
            foreach ($buku_list as $buku) {

                // Filter keyword
                if (!empty($keyword)) {
                    $keyword_lower = strtolower($keyword);
                    $judul_lower   = strtolower($buku['judul']);
                    $pengarang_lower = strtolower($buku['pengarang']);
                    if (strpos($judul_lower, $keyword_lower) === false && strpos($pengarang_lower, $keyword_lower) === false) {
                        continue;
                    }
                }

                // Filter kategori
                if (!empty($kategori) && $buku['kategori'] != $kategori) {
                    continue;
                }

                // Filter min harga
                if (!empty($min_harga) && $buku['harga'] < $min_harga) {
                    continue;
                }

                // Filter max harga
                if (!empty($max_harga) && $buku['harga'] > $max_harga) {
                    continue;
                }

                // Filter tahun
                if (!empty($tahun) && $buku['tahun'] != $tahun) {
                    continue;
                }

                // Filter status
                if ($status == 'tersedia' && $buku['stok'] == 0) {
                    continue;
                }
                if ($status == 'habis' && $buku['stok'] > 0) {
                    continue;
                }

                $hasil[] = $buku;
            }

            // Sorting
            usort($hasil, function ($a, $b) use ($sort) {
                if ($sort == 'harga') {
                    return $a['harga'] - $b['harga'];
                } elseif ($sort == 'tahun') {
                    return $b['tahun'] - $a['tahun'];
                } else {
                    return strcasecmp($a['judul'], $b['judul']);
                }
            });
        }

        // Pagination
        $total_hasil  = count($hasil);
        $total_page   = max(1, ceil($total_hasil / $per_page));
        $page         = max(1, min($page, $total_page));
        $offset       = ($page - 1) * $per_page;
        $hasil_page   = array_slice($hasil, $offset, $per_page);

        // Function highlight keyword
        function highlight($text, $keyword)
        {
            if (empty($keyword)) return $text;
            return preg_replace('/(' . preg_quote($keyword, '/') . ')/i', '<mark>$1</mark>', $text);
        }

        // Export CSV
        if (isset($_GET['export']) && $_GET['export'] == 'csv' && !empty($hasil)) {
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="hasil_pencarian.csv"');
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Kode', 'Judul', 'Kategori', 'Pengarang', 'Penerbit', 'Tahun', 'Harga', 'Stok']);
            foreach ($hasil as $buku) {
                fputcsv($output, $buku);
            }
            fclose($output);
            exit;
        }

        // Query string untuk pagination
        $query_params = $_GET;
        unset($query_params['page']);
        unset($query_params['export']);
        $query_string = http_build_query($query_params);
        ?>
        
        <!-- Recent Searches -->
        <?php if (!empty($_SESSION['recent_searches'])): ?>
            <div class="mb-3">
                <small class="text-muted">
                    <i class="bi bi-clock-history"></i> Pencarian terakhir:
                    <?php foreach ($_SESSION['recent_searches'] as $recent): ?>
                        <a href="?keyword=<?= urlencode($recent) ?>" class="badge bg-secondary text-decoration-none me-1">
                            <?= htmlspecialchars($recent) ?>
                        </a>
                    <?php endforeach; ?>
                </small>
            </div>
        <?php endif; ?>

        <!-- Form Pencarian -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-funnel"></i> Filter Pencarian</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="">

                    <!-- Keyword -->
                    <div class="mb-3">
                        <label for="keyword" class="form-label">Keyword (Judul / Pengarang)</label>
                        <input type="text"
                            class="form-control"
                            id="keyword"
                            name="keyword"
                            value="<?= htmlspecialchars($keyword) ?>"
                            placeholder="Cari judul atau pengarang...">
                    </div>

                    <div class="row">
                        <!-- Kategori -->
                        <div class="col-md-4 mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select class="form-select" id="kategori" name="kategori">
                                <option value="">-- Semua Kategori --</option>
                                <option value="Programming" <?= ($kategori == 'Programming') ? 'selected' : '' ?>>Programming</option>
                                <option value="Database" <?= ($kategori == 'Database') ? 'selected' : '' ?>>Database</option>
                                <option value="Web Design" <?= ($kategori == 'Web Design') ? 'selected' : '' ?>>Web Design</option>
                            </select>
                        </div>

                        <!-- Tahun -->
                        <div class="col-md-4 mb-3">
                            <label for="tahun" class="form-label">Tahun Terbit</label>
                            <input type="number"
                                class="form-control"
                                id="tahun"
                                name="tahun"
                                value="<?= htmlspecialchars($tahun) ?>"
                                min="1900"
                                max="<?= date('Y') ?>"
                                placeholder="contoh: 2023">
                        </div>

                        <!-- Sort -->
                        <div class="col-md-4 mb-3">
                            <label for="sort" class="form-label">Urutkan</label>
                            <select class="form-select" id="sort" name="sort">
                                <option value="judul" <?= ($sort == 'judul') ? 'selected' : '' ?>>Judul (A-Z)</option>
                                <option value="harga" <?= ($sort == 'harga') ? 'selected' : '' ?>>Harga (Termurah)</option>
                                <option value="tahun" <?= ($sort == 'tahun') ? 'selected' : '' ?>>Tahun (Terbaru)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Min Harga -->
                        <div class="col-md-4 mb-3">
                            <label for="min_harga" class="form-label">Harga Minimum (Rp)</label>
                            <input type="number"
                                class="form-control"
                                id="min_harga"
                                name="min_harga"
                                value="<?= htmlspecialchars($min_harga) ?>"
                                min="0"
                                placeholder="contoh: 50000">
                        </div>

                        <!-- Max Harga -->
                        <div class="col-md-4 mb-3">
                            <label for="max_harga" class="form-label">Harga Maksimum (Rp)</label>
                            <input type="number"
                                class="form-control"
                                id="max_harga"
                                name="max_harga"
                                value="<?= htmlspecialchars($max_harga) ?>"
                                min="0"
                                placeholder="contoh: 150000">
                        </div>

                        <!-- Status -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status Ketersediaan</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="semua" value="semua" <?= ($status == 'semua') ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="semua">Semua</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="tersedia" value="tersedia" <?= ($status == 'tersedia') ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="tersedia">Tersedia</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="habis" value="habis" <?= ($status == 'habis') ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="habis">Habis</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Cari Buku
                        </button>
                        <a href="?" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Reset
                        </a>
                    </div>

                </form>
            </div>
        </div>

        <!-- Error -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><i class="bi bi-exclamation-triangle"></i> <?= $error ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Hasil -->
        <?php if (empty($errors)): ?>
            <div class="card">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-book"></i>
                        Hasil Pencarian:
                        <span class="badge bg-white text-success"><?= $total_hasil ?> buku ditemukan</span>
                    </h5>
                    <?php if ($total_hasil > 0): ?>
                        <a href="?<?= $query_string ?>&export=csv" class="btn btn-light btn-sm">
                            <i class="bi bi-download"></i> Export CSV
                        </a>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <?php if ($total_hasil == 0): ?>
                        <div class="alert alert-warning text-center">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Tidak ada buku yang sesuai dengan filter pencarian.
                        </div>
                    <?php else: ?>
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Pengarang</th>
                                    <th>Tahun</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = $offset + 1;
                                foreach ($hasil_page as $buku):
                                    $row_class = ($buku['stok'] == 0) ? 'table-danger' : '';
                                ?>
                                    <tr class="<?= $row_class ?>">
                                        <td><?= $no++ ?></td>
                                        <td><?= $buku['kode'] ?></td>
                                        <td><?= highlight($buku['judul'], $keyword) ?></td>
                                        <td>
                                            <?php
                                            $badge = match ($buku['kategori']) {
                                                'Programming' => 'bg-primary',
                                                'Database'    => 'bg-success',
                                                'Web Design'  => 'bg-warning text-dark',
                                                default       => 'bg-secondary'
                                            };
                                            ?>
                                            <span class="badge <?= $badge ?>"><?= $buku['kategori'] ?></span>
                                        </td>
                                        <td><?= highlight($buku['pengarang'], $keyword) ?></td>
                                        <td><?= $buku['tahun'] ?></td>
                                        <td>Rp <?= number_format($buku['harga'], 0, ',', '.') ?></td>
                                        <td><?= $buku['stok'] ?></td>
                                        <td>
                                            <?php if ($buku['stok'] > 0): ?>
                                                <span class="badge bg-success">Tersedia</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Habis</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <!-- Pagination -->
                        <?php if ($total_page > 1): ?>
                            <nav>
                                <ul class="pagination justify-content-center">
                                    <li class="page-item <?= ($page == 1) ? 'disabled' : '' ?>">
                                        <a class="page-link" href="?<?= $query_string ?>&page=<?= $page - 1 ?>">
                                            <i class="bi bi-chevron-left"></i> Prev
                                        </a>
                                    </li>
                                    <?php for ($p = 1; $p <= $total_page; $p++): ?>
                                        <li class="page-item <?= ($p == $page) ? 'active' : '' ?>">
                                            <a class="page-link" href="?<?= $query_string ?>&page=<?= $p ?>"><?= $p ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    <li class="page-item <?= ($page == $total_page) ? 'disabled' : '' ?>">
                                        <a class="page-link" href="?<?= $query_string ?>&page=<?= $page + 1 ?>">
                                            Next <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                            <p class="text-center text-muted small">
                                Halaman <?= $page ?> dari <?= $total_page ?>
                                (Menampilkan <?= count($hasil_page) ?> dari <?= $total_hasil ?> buku)
                            </p>
                        <?php endif; ?>

                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>