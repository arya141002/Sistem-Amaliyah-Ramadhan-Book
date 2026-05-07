<div class="py-3 py-md-5" style="background-image: url('<?= BASEURLKU ?>bg01.png'); background-size: cover; background-position: center; width: 100%; min-height: 100vh;">
    <div class="container py-2 py-md-5">
        <div class="row justify-content-center">
            <div class="col-12">
                <a href="javascript:history.back()" class="btn btn-secondary mb-3">
                    &larr; Kembali
                </a>
                
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert" id="successAlert">
                        <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" id="errorAlert">
                        <i class="bi bi-exclamation-triangle me-2"></i><?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($siswa): ?>
                <div class="alert alert-info mb-3">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Informasi:</strong> Form kegiatan Ramadhan dapat diisi setelah tarawih (jam 9 malam). 
                    Tanggal yang belum bisa diisi akan ditandai dengan ikon <i class="bi bi-clock"></i>.
                </div>
                
                <div class="card shadow-lg border-0">
                    <div class="card-header text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="student-header-wrapper">
                            <div class="d-flex align-items-center mb-3 mb-md-0">
                                <div class="avatar-circle me-3" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border: 2px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 20px;">
                                    <?= strtoupper(substr(esc($siswa['name_student']), 0, 1)) ?>
                                </div>
                                <div>
                                    <h5 class="mb-1"><?= esc($siswa['name_student']) ?></h5>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                                        <small class="opacity-75">
                                            <i class="bi bi-card-text me-1"></i><?= esc($siswa['nis']) ?>
                                        </small>
                                        <small class="opacity-75">
                                            <span class="badge <?= $siswa['gender'] == 'L' ? 'bg-light bg-opacity-25' : 'bg-pink bg-opacity-25' ?>" style="font-size: 0.7rem;">
                                                <i class="bi <?= $siswa['gender'] == 'L' ? 'bi-gender-male' : 'bi-gender-female' ?> me-1"></i>
                                                <?= $siswa['gender'] == 'L' ? 'L' : 'P' ?>
                                            </span>
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="student-info-right mt-2 mt-md-0">
                                <div class="mb-1">
                                    <i class="bi bi-building me-1 opacity-75"></i>
                                    <span class="fw-medium" style="font-size: 0.9rem;"><?= esc($siswa['name_class']) ?></span>
                                </div>
                                <div>
                                    <i class="bi bi-geo-alt me-1 opacity-75"></i>
                                    <span class="fw-medium" style="font-size: 0.9rem;"><?= esc($siswa['nama_branch']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body p-3 p-md-4">
                        <div class="row justify-content-center">
                            <div class="col-12">
                                <div class="ramadhan-grid">
                                    <?php foreach ($tanggal as $tgl): ?>
                                        <?php 
                                            $isFilled = in_array($tgl['id'], $filled_dates ?? []);
                                            $canAccess = canAccessAmaliahForm($tgl['tanggal']);
                                        ?>
                                        <?php if ($isFilled): ?>
                                            <div class="date-card filled"
                                                 data-tanggal="<?= $tgl['id'] ?>">
                                                <div class="badge bg-success mb-1" style="font-size: 0.65rem;">R-<?= isset($tgl['hari_ke']) ? (int)$tgl['hari_ke'] : '' ?></div> 
                                                <div class="date-number"><?= date('d', strtotime($tgl['tanggal'])) ?></div>
                                                <div class="date-month"><?= date('M', strtotime($tgl['tanggal'])) ?></div>
                                                <div class="date-status filled-status"><i class="bi bi-check-circle-fill"></i></div>
                                            </div>
                                        <?php elseif ($canAccess): ?>
                                            <a href="<?= base_url('siswa/amaliah/form/' . $siswa['nis'] . '/' . $tgl['id'])?>"
                                               class="date-card empty"
                                               data-tanggal="<?= $tgl['id'] ?>">
                                                <div class="badge bg-dark mb-1" style="font-size: 0.65rem;">R-<?= isset($tgl['hari_ke']) ? (int)$tgl['hari_ke'] : '' ?></div> 
                                                <div class="date-number"><?= date('d', strtotime($tgl['tanggal'])) ?></div>
                                                <div class="date-month"><?= date('M', strtotime($tgl['tanggal'])) ?></div>
                                                <div class="date-status empty-status"><i class="bi bi-moon-stars"></i></div>
                                            </a>
                                        <?php else: ?>
                                            <div class="date-card disabled"
                                                 data-tanggal="<?= $tgl['id'] ?>"
                                                 title="Form dapat diisi setelah tarawih (jam 9 malam)">
                                                <div class="badge bg-secondary mb-1" style="font-size: 0.65rem;">R-<?= isset($tgl['hari_ke']) ? (int)$tgl['hari_ke'] : '' ?></div> 
                                                <div class="date-number"><?= date('d', strtotime($tgl['tanggal'])) ?></div>
                                                <div class="date-month"><?= date('M', strtotime($tgl['tanggal'])) ?></div>
                                                <div class="date-status disabled-status"><i class="bi bi-clock"></i></div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer bg-light">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6 mb-2 mb-md-0">
                                <small class="text-muted d-block">
                                    <i class="bi bi-info-circle me-1"></i>
                                    <span class="d-none d-md-inline">Data terakhir diperbarui: <?= date('d M Y, H:i') ?></span>
                                    <span class="d-md-none"><?= date('d M Y') ?></span>
                                </small>
                            </div>
                            <div class="col-12 col-md-6 text-md-end">
                                <button class="btn btn-outline-primary btn-sm w-100 w-md-auto" onclick="window.print()">
                                    <i class="bi bi-printer me-1"></i>Cetak
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Data siswa tidak ditemukan.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php
function canAccessAmaliahForm($formDate) {
    $currentDate = date('Y-m-d');
    $currentTime = date('H:i:s');
    
    // If it's a future date, don't allow access
    if ($formDate > $currentDate) {
        return false;
    }
    
    // If it's today's date, check if it's after 9 PM (21:00)
    if ($formDate === $currentDate) {
        return $currentTime >= '21:00:00'; // After 9 PM
    }
    
    // If it's a past date, allow access
    return true;
}
?>

</div>

<!-- Custom CSS for better styling -->
<style>
    .bg-pink {
        background-color: #e91e63 !important;
    }
    
    .card {
        border-radius: 15px;
        overflow: hidden;
    }
    
    .card-header {
        border: none;
        padding: 1rem;
    }
    
    /* Student Header Responsive */
    .student-header-wrapper {
        display: flex;
        flex-direction: column;
    }
    
    .student-info-right {
        font-size: 0.85rem;
    }
    
    /* Ramadhan Grid - Responsive */
    .ramadhan-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr); /* 3 columns on mobile */
        gap: 8px;
    }
    
    /* Date Card Styling */
    .date-card {
        border-radius: 10px;
        padding: 10px 6px;
        display: block;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s ease;
        min-height: 95px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    
    .date-card.filled {
        background: linear-gradient(135deg, #d4edda, #c3e6cb);
        border: 1px solid #28a745;
        box-shadow: 0 2px 4px rgba(40, 167, 69, 0.15);
        cursor: not-allowed;
        opacity: 0.85;
    }
    
    .date-card.empty {
        background: linear-gradient(135deg, #f9fbff, #eef5ff);
        border: 1px solid #cfe2ff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.06);
    }
    
    .date-card.empty:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(102, 126, 234, 0.25);
        background: linear-gradient(135deg, #e3f2fd, #e1e8ff);
        border-color: #667eea;
    }
    
    .date-card.disabled {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border: 1px solid #dee2e6;
        box-shadow: none;
        cursor: not-allowed;
        opacity: 0.6;
    }
    
    .date-card.disabled:hover {
        transform: none;
        box-shadow: none;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border-color: #dee2e6;
    }
    
    .date-number {
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 1.2;
        margin: 4px 0;
    }
    
    .date-card.filled .date-number {
        color: #155724;
    }
    
    .date-card.empty .date-number {
        color: #0d47a1;
    }
    
    .date-month {
        font-size: 0.7rem;
        text-transform: uppercase;
        font-weight: 600;
        opacity: 0.8;
        margin-bottom: 4px;
    }
    
    .date-card.filled .date-month {
        color: #155724;
    }
    
    .date-card.empty .date-month {
        color: #495057;
    }
    
    .date-status {
        font-size: 0.7rem;
        margin-top: 2px;
    }
    
    .filled-status {
        color: #28a745;
    }
    
    .empty-status {
        color: #6c757d;
    }
    
    .disabled-status {
        color: #6c757d;
    }
    
    /* Tablet breakpoint */
    @media (min-width: 576px) {
        .ramadhan-grid {
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        
        .date-card {
            padding: 12px 8px;
            min-height: 105px;
        }
        
        .date-number {
            font-size: 1.75rem;
        }
        
        .date-month {
            font-size: 0.75rem;
        }
        
        .card-header {
            padding: 1.25rem;
        }
    }
    
    /* Desktop breakpoint */
    @media (min-width: 768px) {
        .ramadhan-grid {
            grid-template-columns: repeat(6, 1fr);
        }
        
        .student-header-wrapper {
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
        }
        
        .date-card {
            padding: 14px 10px;
            min-height: 115px;
        }
        
        .date-number {
            font-size: 2rem;
        }
        
        .date-month {
            font-size: 0.8rem;
        }
        
        .date-status {
            font-size: 0.75rem;
        }
    }
    
    @media print {
        .btn, .card-footer {
            display: none !important;
        }
    }
</style>

<script>
    // Auto-dismiss alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const successAlert = document.getElementById('successAlert');
        const errorAlert = document.getElementById('errorAlert');
        
        if (successAlert) {
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(successAlert);
                bsAlert.close();
            }, 5000); // 5 seconds
        }
        
        if (errorAlert) {
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(errorAlert);
                bsAlert.close();
            }, 5000); // 5 seconds
        }
    });
</script>