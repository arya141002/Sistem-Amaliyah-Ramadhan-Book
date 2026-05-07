<?= $this->extend('layoutguru/index') ?>

<?= $this->section('title') ?>
Dashboard Guru
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-wrapper">
    <div class="page-body">
        <!-- Welcome Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body text-white">
                        <h4 class="mb-2">
                            <i class="fas fa-moon me-2"></i>Selamat Datang, <?= esc($user['nama'] ?? 'Guru') ?>!
                        </h4>
                        <p class="mb-0">
                            <i class="fas fa-calendar-alt me-1"></i>
                            <?= date('l, d F Y') ?>
                            <?php if ($active_year): ?>
                                <span class="ms-3">
                                    <i class="fas fa-star me-1"></i>Tahun Hijriah: <?= esc($active_year['name_year']) ?> H
                                </span>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card" style="border-left: 4px solid #4CAF50;">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-users fa-3x" style="color: #4CAF50;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-0"><?= number_format($total_siswa) ?></h3>
                                <p class="text-muted mb-0">Total Siswa</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card" style="border-left: 4px solid #2196F3;">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-school fa-3x" style="color: #2196F3;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-0"><?= number_format($total_kelas) ?></h3>
                                <p class="text-muted mb-0">Total Kelas</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card" style="border-left: 4px solid #FF9800;">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-building fa-3x" style="color: #FF9800;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-0"><?= number_format($total_branch) ?></h3>
                                <p class="text-muted mb-0">Total Branch</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card" style="border-left: 4px solid #9C27B0;">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clipboard-check fa-3x" style="color: #9C27B0;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-0"><?= number_format($total_stats['total_entries'] ?? 0) ?></h3>
                                <p class="text-muted mb-0">Total Aktivitas</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Top Students -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100">
                    <div class="card-header" style="background: linear-gradient(45deg, #4CAF50, #45a049); color: white;">
                        <h5 class="mb-0">
                            <i class="fas fa-trophy me-2"></i>Top 5 Siswa Terbaik
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($top_students)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($top_students as $index => $student): ?>
                                    <div class="list-group-item px-0 py-3 border-0 mb-2" style="background-color: #f8f9fa; border-radius: 8px;">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <?php if ($index === 0): ?>
                                                    <span class="badge bg-warning text-dark" style="font-size: 1.5rem;">
                                                        <i class="fas fa-crown"></i>
                                                    </span>
                                                <?php elseif ($index === 1): ?>
                                                    <span class="badge bg-secondary" style="font-size: 1.5rem;">
                                                        <i class="fas fa-medal"></i>
                                                    </span>
                                                <?php elseif ($index === 2): ?>
                                                    <span class="badge bg-danger" style="font-size: 1.5rem;">
                                                        <i class="fas fa-medal"></i>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-light text-dark" style="font-size: 1.2rem;"><?= $index + 1 ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-0 fw-bold" style="color: #333;"><?= esc($student['name_student']) ?></h6>
                                                <small class="text-muted d-block">
                                                    <?= esc($student['name_class']) ?> - <?= esc($student['nama_branch']) ?>
                                                </small>
                                            </div>
                                            <div class="text-end">
                                                <h5 class="mb-0 text-success fw-bold"><?= number_format($student['total_score']) ?></h5>
                                                <small class="text-muted">poin</small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-user-clock fa-2x text-muted mb-2"></i>
                                <p class="text-muted mb-0">Belum ada data aktivitas siswa</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i>Aktivitas Terbaru
                        </h5>
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        <?php if (!empty($recent_activities)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recent_activities as $activity): ?>
                                    <div class="list-group-item px-0 py-2">
                                        <div class="d-flex align-items-start">
                                            <div class="me-2">
                                                <i class="fas fa-user-circle fa-2x text-primary"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-0"><?= esc($activity['name_student']) ?></h6>
                                                <small class="text-muted">
                                                    <?= esc($activity['name_class']) ?> - <?= esc($activity['nama_branch']) ?>
                                                </small>
                                                <div class="mt-1">
                                                    <small>
                                                        <?php if (isset($activity['sholat_subuh']) && $activity['sholat_subuh']): ?>
                                                            <span class="badge bg-success me-1">Subuh</span>
                                                        <?php endif; ?>
                                                        <?php if (isset($activity['puasa_sehari']) && $activity['puasa_sehari']): ?>
                                                            <span class="badge bg-info me-1">Puasa</span>
                                                        <?php endif; ?>
                                                        <?php if (isset($activity['baca_quran']) && $activity['baca_quran']): ?>
                                                            <span class="badge bg-primary me-1">Quran</span>
                                                        <?php endif; ?>
                                                        <?php if (isset($activity['tarawih']) && $activity['tarawih']): ?>
                                                            <span class="badge bg-warning text-dark me-1">Tarawih</span>
                                                        <?php endif; ?>
                                                    </small>
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <small class="text-muted">
                                                    <?= date('d/m/Y', strtotime($activity['created_at'])) ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center py-4">Belum ada aktivitas terbaru</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
