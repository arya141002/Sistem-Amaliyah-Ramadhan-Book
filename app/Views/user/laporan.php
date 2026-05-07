<?= $this->extend('layoutuser/index') ?>

<?= $this->section('title') ?>
Laporan Kegiatan
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-wrapper">
    <div class="page-body">
        <!-- Filter Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(45deg, #667eea, #764ba2);">
                        <h5 class="text-white mb-0">
                            <i class="fas fa-filter me-2"></i>Filter Laporan
                        </h5>
                    </div>
                    <div class="card-block">
                        <form action="<?= base_url('admin/laporan') ?>" method="GET" id="filterForm">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label for="branch" class="form-label">Branch</label>
                                    <select name="branch" id="branch" class="form-control">
                                        <option value="">-- Semua Branch --</option>
                                        <?php foreach ($branches as $branch): ?>
                                            <option value="<?= $branch['id'] ?>" <?= $filter['branch'] == $branch['id'] ? 'selected' : '' ?>>
                                                <?= esc($branch['nama_branch']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-3 mb-3">
                                    <label for="kelas" class="form-label">Kelas</label>
                                    <select name="kelas" id="kelas" class="form-control">
                                        <option value="">-- Semua Kelas --</option>
                                        <?php foreach ($all_kelas as $kelas): ?>
                                            <option value="<?= $kelas['id'] ?>" <?= $filter['kelas'] == $kelas['id'] ? 'selected' : '' ?>>
                                                <?= esc($kelas['name_class']) ?> - <?= esc($kelas['nama_branch']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fas fa-search"></i> Filter
                                        </button>
                                        <a href="<?= base_url('admin/laporan') ?>" class="btn btn-secondary">
                                            <i class="fas fa-redo"></i>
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
        <div class="row mb-3">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card" style="border-left: 4px solid #2196F3;">
                    <div class="card-block">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-users fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="mb-0"><?= number_format($statistics['total_siswa_aktif'] ?? 0) ?></h4>
                                <p class="text-muted mb-0">Siswa Aktif</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card" style="border-left: 4px solid #4CAF50;">
                    <div class="card-block">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clipboard-list fa-2x text-success"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="mb-0"><?= number_format($statistics['total_entries'] ?? 0) ?></h4>
                                <p class="text-muted mb-0">Total Entri</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card" style="border-left: 4px solid #9C27B0;">
                    <div class="card-block">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-praying-hands fa-2x" style="color: #9C27B0;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="mb-0"><?= number_format($statistics['total_puasa'] ?? 0) ?></h4>
                                <p class="text-muted mb-0">Total Puasa</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card" style="border-left: 4px solid #FF9800;">
                    <div class="card-block">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-book-quran fa-2x" style="color: #FF9800;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="mb-0"><?= number_format($statistics['total_baca_quran'] ?? 0) ?></h4>
                                <p class="text-muted mb-0">Baca Quran</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Laporan Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(45deg, #673AB7, #512DA8);">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="text-white mb-0">
                                <i class="fas fa-table me-2"></i>Data Laporan Kegiatan
                            </h5>
                            <a href="<?= base_url('admin/laporan/export?' . http_build_query($filter)) ?>" class="btn btn-success btn-sm">
                                <i class="fas fa-file-excel"></i> Export CSV
                            </a>
                        </div>
                    </div>
                    <div class="card-block">
                        <?php if (!empty($students)): ?>
                            <div class="table-responsive" style="max-height: 600px; overflow: auto;">
                                <table class="table table-bordered table-sm" id="laporanTable" style="font-size: 0.85rem;">
                                    <thead style="position: sticky; top: 0; z-index: 10; background: white;">
                                        <tr>
                                            <th rowspan="2" width="50" class="align-middle text-center" style="position: sticky; left: 0; background: white; z-index: 11;">#</th>
                                            <th rowspan="2" width="180" class="align-middle" style="position: sticky; left: 50px; background: white; z-index: 11;">Siswa</th>
                                            <th rowspan="2" width="150" class="align-middle" style="position: sticky; left: 230px; background: white; z-index: 11;">Kelas/Branch</th>
                                            <th rowspan="2" width="80" class="align-middle text-center" style="position: sticky; left: 380px; background: white; z-index: 11;">Total Poin</th>
                                            <?php if (!empty($dates)): ?>
                                                <?php foreach ($dates as $date): ?>
                                                    <th class="text-center" width="100" style="background: #f0f0f0;">
                                                        <div class="small"><?= date('d', strtotime($date['tanggal'])) ?></div>
                                                        <div class="small text-muted"><?= date('M', strtotime($date['tanggal'])) ?></div>
                                                        <div class="badge bg-info" style="font-size: 0.65rem;">R-<?= $date['hari_ke'] ?></div>
                                                    </th>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($students as $index => $student): ?>
                                            <tr>
                                                <td class="text-center" style="position: sticky; left: 0; background: white; z-index: 5;">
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
                                                <td style="position: sticky; left: 50px; background: white; z-index: 5;">
                                                    <strong><?= esc($student['name_student']) ?></strong>
                                                    <br><small class="text-muted">NIS: <?= esc($student['nis']) ?></small>
                                                </td>
                                                <td style="position: sticky; left: 230px; background: white; z-index: 5;">
                                                    <div><?= esc($student['name_class']) ?></div>
                                                    <small class="badge bg-primary"><?= esc($student['nama_branch']) ?></small>
                                                </td>
                                                <td class="text-center fw-bold text-success" style="position: sticky; left: 380px; background: white; z-index: 5;">
                                                    <?= number_format($student['total_score']) ?>
                                                </td>
                                                <?php if (!empty($dates)): ?>
                                                    <?php foreach ($dates as $date): ?>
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
                                                                
                                                                $bg_class = $sholat_count == 5 ? 'bg-success' : ($sholat_count >= 3 ? 'bg-warning' : 'bg-light');
                                                            }
                                                        ?>
                                                        <td class="text-center <?= $activity ? $bg_class : '' ?>" style="cursor: pointer; <?= $activity ? 'background-opacity: 0.3;' : '' ?>" 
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
                                                <?php endif; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-4x mb-3 opacity-50"></i>
                                <p class="h5">Tidak ada data</p>
                                <p>Silakan ubah filter atau belum ada siswa yang mengisi</p>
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
            <div class="modal-header" style="background: linear-gradient(45deg, #667eea, #764ba2);">
                <h5 class="modal-title text-white">Detail Kegiatan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="detailContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<style>
.opacity-50 {
    opacity: 0.5;
}
.table-responsive {
    max-height: 600px;
    overflow-y: auto;
}
.card {
    transition: all 0.3s ease;
}
.card:hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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
            sholatWaktuHtml += `<tr><td width="100">${displayName}</td><td>${sholatMap[value] || value || '-'}</td></tr>`;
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
                <h6 class="text-primary"><i class="fas fa-user me-2"></i>Informasi Siswa</h6>
                <table class="table table-sm">
                    <tr><td width="150">Nama</td><td><strong>${studentName || data.name_student || '-'}</strong></td></tr>
                    <tr><td>Tanggal</td><td>${tanggal || data.tgl_kalender || '-'}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="text-success"><i class="fas fa-mosque me-2"></i>Sholat 5 Waktu</h6>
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

// Filter by branch dynamically filters kelas options
document.getElementById('branch').addEventListener('change', function() {
    const branchId = this.value;
    const kelasSelect = document.getElementById('kelas');
    const allOptions = kelasSelect.querySelectorAll('option:not(:first-child)');
    
    allOptions.forEach(option => {
        if (!branchId || option.text.includes(this.options[this.selectedIndex].text)) {
            option.style.display = '';
        } else {
            option.style.display = 'none';
        }
    });
    
    kelasSelect.value = '';
});
</script>

<?= $this->endSection() ?>
