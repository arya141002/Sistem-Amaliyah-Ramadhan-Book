<?= $this->extend('layout/schooladmin'); ?>
<?= $this->section('content'); ?>

<div class="page-body">
    <div class="row">
        <!-- Welcome Card -->
        <div class="col-md-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h3 class="card-title">Selamat Datang, <?= $user_name ?>!</h3>
                    <p class="card-text">Anda login sebagai School Admin untuk cabang: <strong><?= $user_branch ?></strong></p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Stats Cards -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-c-yellow update-card">
                <div class="card-block">
                    <div class="row align-items-end">
                        <div class="col-8">
                            <h4 class="text-white">Guru</h4>
                            <h3 class="text-white" id="guruCount">0</h3>
                        </div>
                        <div class="col-4 text-right">
                            <i class="fa fa-id-badge f-50 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card bg-c-green update-card">
                <div class="card-block">
                    <div class="row align-items-end">
                        <div class="col-8">
                            <h4 class="text-white">Siswa</h4>
                            <h3 class="text-white" id="siswaCount">0</h3>
                        </div>
                        <div class="col-4 text-right">
                            <i class="fa fa-users f-50 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger update-card">
                <div class="card-block">
                    <div class="row align-items-end">
                        <div class="col-8">
                            <h4 class="text-white">Kelas</h4>
                            <h3 class="text-white" id="kelasCount">0</h3>
                        </div>
                        <div class="col-4 text-right">
                            <i class="fa fa-bar-chart f-50 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card bg-c-blue update-card">
                <div class="card-block">
                    <div class="row align-items-end">
                        <div class="col-8">
                            <h4 class="text-white">Cabang</h4>
                            <h3 class="text-white"><?= $user_branch ?></h3>
                        </div>
                        <div class="col-4 text-right">
                            <i class="fa fa-university f-50 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Amaliah Stats Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-info update-card">
                <div class="card-block">
                    <div class="row align-items-end">
                        <div class="col-8">
                            <h4 class="text-white">Siswa Aktif</h4>
                            <h3 class="text-white"><?= $amaliah_stats['total_siswa_aktif'] ?? 0 ?></h3>
                        </div>
                        <div class="col-4 text-right">
                            <i class="fa fa-user-check f-50 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning update-card">
                <div class="card-block">
                    <div class="row align-items-end">
                        <div class="col-8">
                            <h4 class="text-white">Total Entri</h4>
                            <h3 class="text-white"><?= $amaliah_stats['total_entries'] ?? 0 ?></h3>
                        </div>
                        <div class="col-4 text-right">
                            <i class="fa fa-clipboard-list f-50 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success update-card">
                <div class="card-block">
                    <div class="row align-items-end">
                        <div class="col-8">
                            <h4 class="text-white">Total Puasa</h4>
                            <h3 class="text-white"><?= $amaliah_stats['total_puasa'] ?? 0 ?></h3>
                        </div>
                        <div class="col-4 text-right">
                            <i class="fa fa-moon f-50 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card bg-purple update-card">
                <div class="card-block">
                    <div class="row align-items-end">
                        <div class="col-8">
                            <h4 class="text-white">Baca Quran</h4>
                            <h3 class="text-white"><?= $amaliah_stats['total_baca_quran'] ?? 0 ?></h3>
                        </div>
                        <div class="col-4 text-right">
                            <i class="fa fa-book f-50 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Quick Actions -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Aksi Cepat</h5>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-4">
                            <a href="<?= BASEURLKU ?>school-admin/guru" class="btn btn-primary btn-block">
                                <i class="fa fa-id-badge"></i> Kelola Guru
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="<?= BASEURLKU ?>school-admin/siswa" class="btn btn-success btn-block">
                                <i class="fa fa-users"></i> Kelola Siswa
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="<?= BASEURLKU ?>school-admin/kelas" class="btn btn-warning btn-block">
                                <i class="fa fa-bar-chart"></i> Kelola Kelas
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Recent Activity -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Aktivitas Terbaru</h5>
                </div>
                <div class="card-block">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Aktivitas</th>
                                    <th>User</th>
                                </tr>
                            </thead>
                            <tbody id="activityTable">
                                <tr>
                                    <td colspan="3" class="text-center">Tidak ada aktivitas terbaru</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    loadStats();
});

function loadStats() {
    // Load guru count
    $.ajax({
        url: '<?= BASEURLKU ?>school-admin/guru/count',
        type: 'GET',
        success: function(response) {
            $('#guruCount').text(response.count || 0);
        },
        error: function() {
            $('#guruCount').text('0');
        }
    });
    
    // Load siswa count
    $.ajax({
        url: '<?= BASEURLKU ?>school-admin/siswa/count',
        type: 'GET',
        success: function(response) {
            $('#siswaCount').text(response.count || 0);
        },
        error: function() {
            $('#siswaCount').text('0');
        }
    });
    
    // Load kelas count
    $.ajax({
        url: '<?= BASEURLKU ?>school-admin/kelas/count',
        type: 'GET',
        success: function(response) {
            $('#kelasCount').text(response.count || 0);
        },
        error: function() {
            $('#kelasCount').text('0');
        }
    });
}
</script>

<style>
.bg-purple {
    background-color: #9c27b0 !important;
}
</style>

<!-- Top Students Section -->
<div class="row mt-3">
    <div class="col-md-6">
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
                                        </td>
                                        <td><?= esc($student['name_class']) ?></td>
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
    
    <!-- Recent Activities -->
    <div class="col-md-6">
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
                                        </td>
                                        <td><?= esc($activity['name_class']) ?></td>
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

<?= $this->endSection(); ?>