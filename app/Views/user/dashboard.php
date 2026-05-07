<?= $this->extend('layoutuser/index') ?>

<?= $this->section('title') ?>
Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-wrapper">
    <div class="page-body">
        <div class="row">
            <!-- Statistics Cards - Row 1 -->
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card mat-clr-stat-card text-white blue">
                    <div class="card-block">
                        <div class="row align-items-center">
                            <div class="col-3 text-center bg-c-blue">
                                <i class="fas fa-user-graduate mat-icon f-24"></i>
                            </div>
                            <div class="col-9 cst-cont">
                                <h5 class="mb-0"><?= $total_siswa ?? 0 ?></h5>
                                <p class="m-b-0 text-sm">Total Siswa</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card mat-clr-stat-card text-white green">
                    <div class="card-block">
                        <div class="row align-items-center">
                            <div class="col-3 text-center bg-c-green">
                                <i class="fas fa-users mat-icon f-24"></i>
                            </div>
                            <div class="col-9 cst-cont">
                                <h5 class="mb-0"><?= $total_stats['total_siswa_aktif'] ?? 0 ?></h5>
                                <p class="m-b-0 text-sm">Siswa Aktif</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card mat-clr-stat-card text-white yellow">
                    <div class="card-block">
                        <div class="row align-items-center">
                            <div class="col-3 text-center bg-c-yellow">
                                <i class="fas fa-clipboard-list mat-icon f-24"></i>
                            </div>
                            <div class="col-9 cst-cont">
                                <h5 class="mb-0"><?= $total_stats['total_entries'] ?? 0 ?></h5>
                                <p class="m-b-0 text-sm">Total Entri</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card mat-clr-stat-card text-white red">
                    <div class="card-block">
                        <div class="row align-items-center">
                            <div class="col-3 text-center bg-c-red">
                                <i class="fas fa-building mat-icon f-24"></i>
                            </div>
                            <div class="col-9 cst-cont">
                                <h5 class="mb-0"><?= $total_branch ?? 0 ?></h5>
                                <p class="m-b-0 text-sm">Total Branch</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Ramadhan Banner -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;">
                    <div class="card-block text-center py-4">
                        <i class="fas fa-moon fa-2x mb-3 opacity-75"></i>
                        <h5 class="mb-2">🌙 Ramadhan Mubarak 🌙</h5>
                        <p class="mb-0 opacity-90">
                            Selamat menjalankan ibadah puasa. Semoga membawa berkah untuk seluruh keluarga besar sekolah.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Top Students & Top Branches -->
        <div class="row">
            <!-- Top Students -->
            <div class="col-lg-6 mb-3">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(45deg, #4CAF50, #45a049);">
                        <h5 class="text-white mb-0">
                            <i class="fas fa-trophy me-2"></i>Siswa Paling Aktif
                        </h5>
                    </div>
                    <div class="card-block">
                        <?php if (!empty($top_students)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th width="50">#</th>
                                            <th>Nama Siswa</th>
                                            <th>Kelas</th>
                                            <th>Branch</th>
                                            <th class="text-center">Poin</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($top_students as $index => $student): ?>
                                            <tr>
                                                <td>
                                                    <?php if ($index === 0): ?>
                                                        <span class="badge bg-warning text-dark">
                                                            <i class="fas fa-crown"></i> 1
                                                        </span>
                                                    <?php elseif ($index === 1): ?>
                                                        <span class="badge bg-secondary">
                                                            <i class="fas fa-medal"></i> 2
                                                        </span>
                                                    <?php elseif ($index === 2): ?>
                                                        <span class="badge bg-danger">
                                                            <i class="fas fa-medal"></i> 3
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-light text-dark"><?= $index + 1 ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <strong><?= esc($student['name_student']) ?></strong>
                                                    <br><small class="text-muted">NIS: <?= esc($student['nis']) ?></small>
                                                </td>
                                                <td><?= esc($student['name_class']) ?></td>
                                                <td><span class="badge bg-primary"><?= esc($student['nama_branch']) ?></span></td>
                                                <td class="text-center">
                                                    <strong class="text-success"><?= number_format($student['total_score']) ?></strong>
                                                    <br><small class="text-muted"><?= $student['total_activities'] ?> hari</small>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                                <p>Belum ada data aktivitas siswa</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Top Branches -->
            <div class="col-lg-6 mb-3">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(45deg, #2196F3, #1976D2);">
                        <h5 class="text-white mb-0">
                            <i class="fas fa-building me-2"></i>Branch Paling Aktif
                        </h5>
                    </div>
                    <div class="card-block">
                        <?php if (!empty($top_branches)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th width="50">#</th>
                                            <th>Nama Branch</th>
                                            <th class="text-center">Siswa Aktif</th>
                                            <th class="text-center">Total Poin</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($top_branches as $index => $branch): ?>
                                            <tr>
                                                <td>
                                                    <?php if ($index === 0): ?>
                                                        <span class="badge bg-warning text-dark">
                                                            <i class="fas fa-crown"></i> 1
                                                        </span>
                                                    <?php elseif ($index === 1): ?>
                                                        <span class="badge bg-secondary">
                                                            <i class="fas fa-medal"></i> 2
                                                        </span>
                                                    <?php elseif ($index === 2): ?>
                                                        <span class="badge bg-danger">
                                                            <i class="fas fa-medal"></i> 3
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-light text-dark"><?= $index + 1 ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><strong><?= esc($branch['nama_branch']) ?></strong></td>
                                                <td class="text-center">
                                                    <span class="badge bg-info"><?= $branch['total_siswa_aktif'] ?> siswa</span>
                                                </td>
                                                <td class="text-center">
                                                    <strong class="text-success"><?= number_format($branch['total_score']) ?></strong>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                                <p>Belum ada data aktivitas branch</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Activity Statistics Cards -->
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card" style="border-left: 4px solid #9C27B0;">
                    <div class="card-block">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-praying-hands fa-2x" style="color: #9C27B0;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="mb-0"><?= number_format($total_stats['total_puasa'] ?? 0) ?></h4>
                                <p class="text-muted mb-0">Total Puasa</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card" style="border-left: 4px solid #00BCD4;">
                    <div class="card-block">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-book-quran fa-2x" style="color: #00BCD4;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="mb-0"><?= number_format($total_stats['total_baca_quran'] ?? 0) ?></h4>
                                <p class="text-muted mb-0">Baca Al-Quran</p>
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
                                <i class="fas fa-moon fa-2x" style="color: #FF9800;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="mb-0"><?= number_format($total_stats['total_tarawih'] ?? 0) ?></h4>
                                <p class="text-muted mb-0">Sholat Tarawih</p>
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
                                <i class="fas fa-hand-holding-heart fa-2x" style="color: #4CAF50;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="mb-0"><?= number_format($total_stats['total_infaq'] ?? 0) ?></h4>
                                <p class="text-muted mb-0">Infaq/Sedekah</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Activities -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(45deg, #673AB7, #512DA8);">
                        <h5 class="text-white mb-0">
                            <i class="fas fa-clock me-2"></i>Aktivitas Terbaru
                        </h5>
                    </div>
                    <div class="card-block">
                        <?php if (!empty($recent_activities)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Siswa</th>
                                            <th>Kelas</th>
                                            <th>Branch</th>
                                            <th class="text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_activities as $activity): ?>
                                            <tr>
                                                <td>
                                                    <small class="text-muted">
                                                        <i class="fas fa-calendar me-1"></i>
                                                        <?= date('d M Y', strtotime($activity['created_at'] ?? 'now')) ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <strong><?= esc($activity['name_student']) ?></strong>
                                                    <br><small class="text-muted">NIS: <?= esc($activity['nis']) ?></small>
                                                </td>
                                                <td><?= esc($activity['name_class']) ?></td>
                                                <td><span class="badge bg-primary"><?= esc($activity['nama_branch']) ?></span></td>
                                                <td class="text-center">
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check-circle"></i> Sudah Mengisi
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-4x mb-3 opacity-50"></i>
                                <p>Belum ada aktivitas terbaru</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>

<style>
.text-c-pink {
    color: #e91e63 !important;
}
.bg-c-pink {
    background-color: #e91e63 !important;
}
.mat-clr-stat-card.red {
    background: linear-gradient(45deg, #FF6B6B, #EE5A52);
}
.mat-clr-stat-card.yellow {
    background: linear-gradient(45deg, #f39c12, #f1c40f);
}
.mat-clr-stat-card {
    transition: all 0.3s ease;
}
.mat-clr-stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}
.card {
    transition: all 0.3s ease;
}
.card:hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.table tbody tr:hover {
    background-color: #f8f9fa;
}
.badge {
    font-size: 0.75rem;
    padding: 0.35em 0.65em;
}
.opacity-50 {
    opacity: 0.5;
}
.text-sm {
    font-size: 0.875rem;
}
</style>
<?= $this->endSection() ?>