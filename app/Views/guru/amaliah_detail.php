<?= $this->extend('layoutguru/index'); ?>
<?= $this->section('title'); ?>
Detail Amaliah - <?= $student['name_student'] ?>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>

<div class="page-wrapper">
    <div class="page-body">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Detail Amaliah - <?= $student['name_student'] ?></h5>
                        <span>NIS: <?= $student['nis'] ?> | Kelas: <?= $student['name_class'] ?></span>
                        <div class="card-header-right">
                            <a href="<?= base_url('guru/laporan') ?>" class="btn btn-secondary btn-sm">
                                <i class="fa fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="card-block">
                        <!-- Summary Section -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h5>Total Poin</h5>
                                        <h2><?= $totalPoints ?></h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h5>Hari Aktif</h5>
                                        <h2><?= $activeDays ?></h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-<?= $performance['color'] ?> text-white">
                                    <div class="card-body text-center">
                                        <h5>Kategori</h5>
                                        <h2><?= $performance['category'] ?></h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h5>Rata-rata/Hari</h5>
                                        <h2><?= $activeDays > 0 ? round($totalPoints / $activeDays, 1) : 0 ?></h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php if(!empty($combinedData)): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <?php 
                                            // Get form elements to dynamically generate headers
                                            $db = \Config\Database::connect();
                                            $formElements = $db->table('amaliah_form_elements')->orderBy('order_position', 'ASC')->get()->getResultArray();
                                            foreach($formElements as $element):
                                                $fieldKey = strtolower(str_replace(' ', '_', $element['label']));
                                            ?>
                                            <th><?= $element['label'] ?></th>
                                            <?php endforeach; ?>
                                            <th>Poin Harian</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($combinedData as $item): ?>
                                            <tr>
                                                <td><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                                                <?php foreach($formElements as $element): 
                                                    $fieldKey = strtolower(str_replace(' ', '_', $element['label']));
                                                ?>
                                                <td class="text-center">
                                                    <?php if($item['amaliah_data']): ?>
                                                        <?php 
                                                        // Check if this field exists in the data
                                                        if(isset($item['amaliah_data'][$fieldKey])): 
                                                            $fieldValue = $item['amaliah_data'][$fieldKey];
                                                            
                                                            // Determine field type to display appropriately
                                                            if($element['element_type'] === 'radio' || $element['element_type'] === 'select') {
                                                                // For radio/select fields, get the option value
                                                                $options = json_decode($element['options'], true);
                                                                if($options && isset($options[$fieldValue])) {
                                                                    $displayValue = $options[$fieldValue];
                                                                    // Special handling for sholat fields
                                                                    if(strpos(strtolower($element['label']), 'sholat') !== false) {
                                                                        if($fieldValue === '0' || $fieldValue === 0) {
                                                                            echo '<span class="badge badge-secondary">✗</span>';
                                                                        } elseif($fieldValue === '1' || $fieldValue === 1) {
                                                                            echo '<span class="badge badge-info">Dirumah</span>';
                                                                        } elseif($fieldValue === '2' || $fieldValue === 2) {
                                                                            echo '<span class="badge badge-success">di Masjid</span>';
                                                                        } else {
                                                                            echo '<span class="badge badge-info">' . htmlspecialchars($displayValue) . '</span>';
                                                                        }
                                                                    } else {
                                                                        echo '<span class="badge badge-info">' . htmlspecialchars($displayValue) . '</span>';
                                                                    }
                                                                } else {
                                                                    echo '<span class="badge badge-secondary">-</span>';
                                                                }
                                                            } elseif(in_array($element['element_type'], ['checkbox', 'boolean'])) {
                                                                // For checkbox/boolean fields
                                                                if($fieldValue === '1' || $fieldValue === 1 || $fieldValue === 'true' || $fieldValue === true) {
                                                                    echo '<span class="badge badge-success">✓</span>';
                                                                } else {
                                                                    echo '<span class="badge badge-secondary">✗</span>';
                                                                }
                                                            } else {
                                                                // For text/number/textarea fields
                                                                if(!empty($fieldValue)) {
                                                                    echo '<span class="badge badge-info">Ada</span>';
                                                                } else {
                                                                    echo '<span class="badge badge-secondary">-</span>';
                                                                }
                                                            }
                                                        else: 
                                                            // Field doesn't exist in data
                                                            echo '<span class="badge badge-warning">-</span>';
                                                        endif; ?>
                                                    <?php else: ?>
                                                        <span class="badge badge-warning">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <?php endforeach; ?>
                                                <td class="text-center">
                                                    <span class="badge badge-primary"><?= $item['daily_points'] ?> pts</span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info text-center">
                                <h5><i class="fa fa-info-circle"></i> Belum Ada Data Amaliah</h5>
                                <p>Siswa ini belum memiliki catatan amaliah ramadhan.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-purple {
    background-color: #9c27b0 !important;
}
.bg-teal {
    background-color: #009688 !important;
}
.bg-orange {
    background-color: #ff9800 !important;
}
.bg-pink {
    background-color: #e91e63 !important;
}
.bg-indigo {
    background-color: #3f51b5 !important;
}
.bg-cyan {
    background-color: #00bcd4 !important;
}
.bg-lime {
    background-color: #cddc39 !important;
}
.bg-amber {
    background-color: #ffc107 !important;
}
</style>

<?= $this->endSection(); ?>