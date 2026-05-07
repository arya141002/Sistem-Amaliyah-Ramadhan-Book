<?= $this->extend('layoutuser/index') ?>

<?= $this->section('title') ?>
Laporan Kegiatan Ramadhan
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-wrapper">
    <div class="page-body">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-chart-bar fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="mb-0">Laporan Kegiatan Ramadhan</h4>
                                <p class="mb-0 text-muted">Laporan lengkap aktivitas amaliah siswa selama bulan Ramadhan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-filter me-2"></i>Filter Laporan
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('admin/laporan-baru') ?>" method="GET" id="filterForm">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label for="branch" class="form-label">Branch</label>
                                    <select name="branch" id="branch" class="form-select">
                                        <option value="">-- Semua Branch --</option>
                                        <?php if (!empty($branches)): ?>
                                            <?php foreach ($branches as $branch): ?>
                                                <option value="<?= $branch['id'] ?>" <?= (isset($filter['branch']) && $filter['branch'] == $branch['id']) ? 'selected' : '' ?>>
                                                    <?= esc($branch['nama_branch']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-3">
                                    <label for="kelas" class="form-label">Kelas</label>
                                    <select name="kelas" id="kelas" class="form-select">
                                        <option value="">-- Semua Kelas --</option>
                                        <?php if (!empty($all_kelas)): ?>
                                            <?php foreach ($all_kelas as $kelas): ?>
                                                <option value="<?= $kelas['id'] ?>" <?= (isset($filter['kelas']) && $filter['kelas'] == $kelas['id']) ? 'selected' : '' ?>>
                                                    <?= esc($kelas['name_class']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-3">
                                    <label for="start_date" class="form-label">Tanggal Mulai</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control" 
                                           value="<?= isset($filter['start_date']) ? esc($filter['start_date']) : '' ?>">
                                </div>
                                
                                <div class="col-md-3">
                                    <label for="end_date" class="form-label">Tanggal Akhir</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control" 
                                           value="<?= isset($filter['end_date']) ? esc($filter['end_date']) : '' ?>">
                                </div>
                                
                                <div class="col-12">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> Filter
                                        </button>
                                        <a href="<?= base_url('admin/laporan-baru') ?>" class="btn btn-secondary">
                                            <i class="fas fa-redo"></i> Reset
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Statistics Summary -->
        <div class="row mb-4">
            <div class="col-12">
                <h5 class="mb-3">
                    <i class="fas fa-chart-pie me-2"></i>Ringkasan Statistik
                </h5>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow-sm h-100">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Siswa Aktif
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= number_format($statistics['total_siswa_aktif'] ?? 0) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow-sm h-100">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Total Entri
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= number_format($statistics['total_entries'] ?? 0) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clipboard-list fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow-sm h-100">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Total Puasa
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= number_format($statistics['total_puasa'] ?? 0) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-praying-hands fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow-sm h-100">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Baca Quran
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= number_format($statistics['total_baca_quran'] ?? 0) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-book-quran fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-secondary shadow-sm h-100">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                    Sholat Subuh
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= number_format($statistics['total_sholat_subuh'] ?? 0) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-mosque fa-2x text-secondary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow-sm h-100">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                    Sholat Tarawih
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= number_format($statistics['total_tarawih'] ?? 0) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-star fa-2x text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow-sm h-100">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Total Infaq
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= number_format($statistics['total_infaq'] ?? 0) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-hand-holding-heart fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-dark shadow-sm h-100">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                    Dengar Ceramah
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= number_format($statistics['total_dengar_ceramah'] ?? 0) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-microphone fa-2x text-dark"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Laporan Table -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-table me-2"></i>Data Laporan Kegiatan
                        </h5>
                        <div>
                            <a href="<?= base_url('admin/laporan-baru/export?' . http_build_query($filter ?? [])) ?>" class="btn btn-light btn-sm me-2">
                                <i class="fas fa-file-excel"></i> Export CSV
                            </a>
                            <button class="btn btn-light btn-sm" onclick="printReport()">
                                <i class="fas fa-print"></i> Cetak
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error_message)): ?>
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i><?= esc($error_message) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($students)): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover" id="laporanTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center align-middle" width="50">#</th>
                                            <th class="align-middle" width="200">Siswa</th>
                                            <th class="align-middle" width="150">Kelas</th>
                                            <th class="text-center align-middle" width="100">Total Poin</th>
                                            <?php if (!empty($dates)): ?>
                                                <?php foreach (array_slice($dates, 0, 15) as $date): ?>
                                                    <th class="text-center" width="80">
                                                        <?= date('d/m', strtotime($date['tanggal'])) ?>
                                                        <div class="small text-muted">R-<?= $date['hari_ke'] ?></div>
                                                    </th>
                                                <?php endforeach; ?>
                                                <?php if (count($dates) > 15): ?>
                                                    <th class="text-center">...</th>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($students as $index => $student): ?>
                                            <tr>
                                                <td class="text-center">
                                                    <?php if ($index === 0): ?>
                                                        <span class="badge bg-warning text-dark"><i class="fas fa-crown"></i></span>
                                                    <?php elseif ($index === 1): ?>
                                                        <span class="badge bg-secondary"><i class="fas fa-medal"></i></span>
                                                    <?php elseif ($index === 2): ?>
                                                        <span class="badge bg-danger"><i class="fas fa-medal"></i></span>
                                                    <?php else: ?>
                                                        <?= $index + 1 ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <strong><?= esc($student['name_student']) ?></strong>
                                                    <div class="small text-muted">NIS: <?= esc($student['nis']) ?></div>
                                                </td>
                                                <td>
                                                    <?= esc($student['name_class']) ?>
                                                    <div class="small text-muted"><?= esc($student['nama_branch']) ?></div>
                                                </td>
                                                <td class="text-center fw-bold text-success">
                                                    <?= number_format($student['total_score']) ?>
                                                </td>
                                                <?php if (!empty($dates)): ?>
                                                    <?php foreach (array_slice($dates, 0, 15) as $date): ?>
                                                        <?php
                                                            $key = $student['id'] . '_' . $date['id'];
                                                            $activity = $activities_map[$key] ?? null;
                                                            
                                                            if ($activity) {
                                                                // Calculate scores
                                                                $sholat_count = 0;
                                                                if ($activity['sholat_subuh'] > 0) $sholat_count++;
                                                                if ($activity['sholat_dzuhur'] > 0) $sholat_count++;
                                                                if ($activity['sholat_ashar'] > 0) $sholat_count++;
                                                                if ($activity['sholat_maghrib'] > 0) $sholat_count++;
                                                                if ($activity['sholat_isya'] > 0) $sholat_count++;
                                                                
                                                                // Safely calculate sunnah count from raw form data if available
                                                                $sunnah_fields = ['qobliyah_shubuh', 'qobliyah_dzuhur', 'badiah_dzuhur', 'badiah_magrib', 'badiah_isya', 'dhuha', 'tarawih', 'tahajud', 'witir'];
                                                                $sunnah_count = 0;
                                                                if (isset($activity['raw_form_data'])) {
                                                                    foreach ($sunnah_fields as $field) {
                                                                        $sunnah_count += ($activity['raw_form_data'][$field] ?? 0);
                                                                    }
                                                                } else {
                                                                    // Fallback to old method for backward compatibility
                                                                    $sunnah_count = 
                                                                        ($activity['qobliyah_shubuh'] ?? 0) + ($activity['qobliyah_dzuhur'] ?? 0) + 
                                                                        ($activity['badiah_dzuhur'] ?? 0) + ($activity['badiah_magrib'] ?? 0) + 
                                                                        ($activity['badiah_isya'] ?? 0) + ($activity['dhuha'] ?? 0) + 
                                                                        ($activity['tarawih'] ?? 0) + ($activity['tahajud'] ?? 0) + ($activity['witir'] ?? 0);
                                                                }
                                                                
                                                                // Safely calculate kegiatan count from raw form data if available
                                                                $kegiatan_fields = ['baca_quran', 'sahur', 'puasa_sehari', 'salam_ortu', 'salam_guru', 'belajar_dirumah', 'bantu_ortu', 'infaq', 'dengar_ceramah'];
                                                                $kegiatan_count = 0;
                                                                if (isset($activity['raw_form_data'])) {
                                                                    foreach ($kegiatan_fields as $field) {
                                                                        $kegiatan_count += ($activity['raw_form_data'][$field] ?? 0);
                                                                    }
                                                                } else {
                                                                    // Fallback to old method for backward compatibility
                                                                    $kegiatan_count = 
                                                                        ($activity['baca_quran'] ?? 0) + ($activity['sahur'] ?? 0) + ($activity['puasa_sehari'] ?? 0) +
                                                                        ($activity['salam_ortu'] ?? 0) + ($activity['salam_guru'] ?? 0) + ($activity['belajar_dirumah'] ?? 0) +
                                                                        ($activity['bantu_ortu'] ?? 0) + ($activity['infaq'] ?? 0) + ($activity['dengar_ceramah'] ?? 0);
                                                                }
                                                                
                                                                $bg_class = $sholat_count == 5 ? 'table-success' : ($sholat_count >= 3 ? 'table-warning' : 'table-light');
                                                            }
                                                        ?>
                                                        <td class="text-center <?= $activity ? $bg_class : '' ?>" 
                                                            style="cursor: pointer; min-width: 80px;" 
                                                            <?= $activity ? "onclick='showDetail(" . htmlspecialchars(json_encode($activity), ENT_QUOTES, 'UTF-8') . ", \"" . esc($student['name_student']) . "\", \"" . $date['tanggal'] . "\")'" : '' ?>>
                                                            <?php if ($activity): ?>
                                                                <div class="d-flex flex-column gap-1">
                                                                    <span class="badge <?= $sholat_count == 5 ? 'bg-success' : ($sholat_count >= 3 ? 'bg-warning text-dark' : 'bg-secondary') ?>" style="font-size: 0.65rem;">
                                                                        <i class="fas fa-mosque"></i> <?= $sholat_count ?>/5
                                                                    </span>
                                                                    <?php if ($sunnah_count > 0): ?>
                                                                        <span class="badge bg-info" style="font-size: 0.65rem;">
                                                                            <i class="fas fa-star"></i> <?= $sunnah_count ?>
                                                                        </span>
                                                                    <?php endif; ?>
                                                                    <?php if ($kegiatan_count > 0): ?>
                                                                        <span class="badge bg-primary" style="font-size: 0.65rem;">
                                                                            <i class="fas fa-heart"></i> <?= $kegiatan_count ?>
                                                                        </span>
                                                                    <?php endif; ?>
                                                                </div>
                                                            <?php else: ?>
                                                                <span class="text-muted">-</span>
                                                            <?php endif; ?>
                                                        </td>
                                                    <?php endforeach; ?>
                                                    <?php if (count($dates) > 15): ?>
                                                        <td class="text-center">...</td>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <?php if (count($dates) > 15): ?>
                                <div class="alert alert-info mt-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Menampilkan 15 dari <?= count($dates) ?> hari. Gunakan filter tanggal untuk melihat hari lainnya.
                                </div>
                            <?php endif; ?>
                            
                            <div class="mt-3">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Klik pada sel aktivitas untuk melihat detail kegiatan
                                </small>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-inbox fa-4x mb-3 text-muted"></i>
                                <h5>Tidak ada data laporan</h5>
                                <p class="text-muted">
                                    <?php if (isset($error_message)): ?>
                                        <?= esc($error_message) ?>
                                    <?php else: ?>
                                        Data tidak ditemukan. Silakan ubah filter atau belum ada siswa yang mengisi aktivitas.
                                    <?php endif; ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Detail Kegiatan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="detailContent">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: all 0.3s ease;
}
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}
.table-responsive {
    max-height: 500px;
    overflow-y: auto;
}
.badge {
    margin: 1px;
}
.text-xs {
    font-size: .75rem;
}
</style>

<script>
function showDetail(data, studentName, tanggal) {
    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    const content = document.getElementById('detailContent');
    
    const sholatMap = {
        '0': 'Tidak Sholat',
        '1': 'Sholat Dirumah',
        '2': 'Sholat di Masjid'
    };
    
    // Get the raw form data
    const formData = data.raw_form_data || {};
    
    // Categorize form fields
    const sholatWaktu = ['sholat_subuh', 'sholat_dzuhur', 'sholat_ashar', 'sholat_maghrib', 'sholat_isya'];
    const sholatSunnah = ['qobliyah_shubuh', 'qobliyah_dzuhur', 'badiah_dzuhur', 'badiah_magrib', 'badiah_isya', 'dhuha', 'tarawih', 'tahajud', 'witir'];
    const kegiatanLain = ['baca_quran', 'sahur', 'puasa_sehari', 'salam_ortu', 'salam_guru', 'belajar_dirumah', 'bantu_ortu', 'infaq', 'dengar_ceramah'];
    const textFields = ['isi_ceramah', 'catatan'];
    
    // Build Sholat 5 Waktu section
    let sholatWaktuHtml = '';
    sholatWaktu.forEach(field => {
        const value = formData[field];
        if (value !== undefined && value !== '') {
            const displayName = field.replace('sholat_', '').replace('_', ' ').toUpperCase();
            sholatWaktuHtml += `<tr><td width="120">${displayName}</td><td>${sholatMap[value.toString()] || value || '-'}</td></tr>`;
        }
    });
    
    // Build Sholat Sunnah section
    let sholatSunnahHtml = '';
    sholatSunnah.forEach(field => {
        const value = formData[field];
        if (value !== undefined && value !== '' && value !== '0') {
            const displayName = field.replace('_', ' ').toUpperCase();
            sholatSunnahHtml += `<span class="badge bg-success me-1 mb-1">${displayName}</span>`;
        }
    });
    if (!sholatSunnahHtml) {
        sholatSunnahHtml = '<span class="text-muted">Tidak ada</span>';
    }
    
    // Build Kegiatan Lainnya section
    let kegiatanLainHtml = '';
    kegiatanLain.forEach(field => {
        const value = formData[field];
        if (value !== undefined && value !== '' && value !== '0') {
            const displayName = field.replace('_', ' ').toUpperCase();
            kegiatanLainHtml += `<span class="badge bg-primary me-1 mb-1">${displayName}</span>`;
        }
    });
    if (!kegiatanLainHtml) {
        kegiatanLainHtml = '<span class="text-muted">Tidak ada</span>';
    }
    
    // Build text fields section
    let textFieldsHtml = '';
    textFields.forEach(field => {
        const value = formData[field];
        if (value !== undefined && value !== '') {
            const displayName = field.replace('_', ' ').toUpperCase();
            textFieldsHtml += `
            <div class="col-12 mb-3">
                <h6 class="text-secondary"><i class="fas fa-${field === 'isi_ceramah' ? 'microphone' : 'sticky-note'} me-2"></i>${displayName}</h6>
                <p class="border p-3 rounded">${value}</p>
            </div>`;
        }
    });
    
    content.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <h6 class="text-primary border-bottom pb-2"><i class="fas fa-user me-2"></i>Informasi Siswa</h6>
                <table class="table table-sm">
                    <tr><td width="150"><strong>Nama</strong></td><td>${studentName || data.name_student || '-'}</td></tr>
                    <tr><td><strong>Tanggal</strong></td><td>${tanggal || data.tgl_kalender || '-'}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="text-success border-bottom pb-2"><i class="fas fa-mosque me-2"></i>Sholat 5 Waktu</h6>
                <table class="table table-sm">
                    ${sholatWaktuHtml || '<tr><td colspan="2" class="text-muted">Tidak ada data</td></tr>'}
                </table>
            </div>
        </div>
        
        <hr>
        
        <div class="row">
            <div class="col-md-6">
                <h6 class="text-info"><i class="fas fa-star me-2"></i>Sholat Sunnah</h6>
                <div class="d-flex flex-wrap gap-1">
                    ${sholatSunnahHtml}
                </div>
            </div>
            <div class="col-md-6">
                <h6 class="text-warning"><i class="fas fa-heart me-2"></i>Kegiatan Lainnya</h6>
                <div class="d-flex flex-wrap gap-1">
                    ${kegiatanLainHtml}
                </div>
            </div>
        </div>
        
        ${textFieldsHtml ? `
        <hr>
        <div class="row">
            ${textFieldsHtml}
        </div>
        ` : ''}
        
        <hr>
        <div class="row">
            <div class="col-12">
                <h6 class="text-secondary"><i class="fas fa-list me-2"></i>Semua Data yang Diisi</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Kegiatan</th>
                                <th>Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${Object.entries(formData)
                              .filter(([key, value]) => value !== undefined && value !== '' && value !== '0')
                              .map(([key, value]) => {
                                  const displayName = key.replace(/_/g, ' ').toUpperCase();
                                  const isSholatField = key.startsWith('sholat_');
                                  const displayValue = isSholatField ? (sholatMap[value.toString()] || value) : (value === '1' ? 'Ya' : value);
                                  return `<tr><td>${displayName}</td><td>${displayValue}</td></tr>`;
                              })
                              .join('')
                            }
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    `;
    
    modal.show();
}

function printReport() {
    window.print();
}

// Filter by branch dynamically filters kelas options
document.getElementById('branch').addEventListener('change', function() {
    const branchId = this.value;
    const kelasSelect = document.getElementById('kelas');
    const allOptions = kelasSelect.querySelectorAll('option:not(:first-child)');
    
    if (!branchId) {
        // Show all options if no branch selected
        allOptions.forEach(option => {
            option.style.display = '';
        });
        return;
    }
    
    // Get selected branch name
    const selectedBranchName = this.options[this.selectedIndex].text;
    
    // Filter kelas options based on branch
    allOptions.forEach(option => {
        if (option.text.includes(selectedBranchName)) {
            option.style.display = '';
        } else {
            option.style.display = 'none';
        }
    });
    
    // Reset kelas selection
    kelasSelect.value = '';
});
</script>

<?= $this->endSection() ?>