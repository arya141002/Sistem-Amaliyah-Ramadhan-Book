<?= $this->extend('layoutguru/index') ?>

<?= $this->section('title') ?>
Monitoring Laporan Kegiatan
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-wrapper">
    <div class="page-body">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Monitoring Laporan Kegiatan</h5>
                        <span>Halaman untuk memonitor aktivitas amaliah siswa di kelas Anda</span>
                    </div>
                    <div class="card-block">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="filter_kelas">Filter Kelas</label>
                                <select class="form-control" id="filter_kelas">
                                    <option value="">-- Semua Kelas --</option>
                                    <?php foreach($all_kelas as $kelas): ?>
                                        <option value="<?= $kelas['id'] ?>"><?= $kelas['name_class'] ?> (Tingkat <?= $kelas['tingkat'] ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="dataTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Siswa</th>
                                        <th>NIS</th>
                                        <th>Kelas</th>
                                        <th>Total Amaliah</th>
                                        <th>Total Poin</th>
                                        <th>Aktivitas Terakhir</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody">
                                    <!-- Data will be populated with AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Load initial data
    loadData();
    
    // Filter by class
    $('#filter_kelas').change(function() {
        loadData();
    });
});

function loadData() {
    var classId = $('#filter_kelas').val();
    
    $.ajax({
        url: '<?= base_url("guru/laporan/data") ?>',
        type: 'GET',
        data: {class_id: classId},
        success: function(response) {
            $('#tableBody').html(response);
        },
        error: function() {
            toastr.error('Gagal memuat data');
        }
    });
}
</script>

<style>
.table th {
    background-color: #f8f9fa;
    font-weight: 600;
}
</style>

<?= $this->endSection() ?>