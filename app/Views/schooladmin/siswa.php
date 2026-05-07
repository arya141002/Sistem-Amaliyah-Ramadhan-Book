<?= $this->extend('layout/schooladmin'); ?>
<?= $this->section('content'); ?>

<div class="page-body">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5>Manajemen Guru</h5>
                            <span>Halaman untuk mengelola data siwa di cabang Anda</span>
                        </div>
                        <div class="card-header-right">
                            <button type="button" style="width: auto;" class="btn btn-primary btn-sm" onclick="showAddModal()">
                                <i class="fa fa-plus"></i> <span class="btn-text">Tambah Siswa</span>
                            </button>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="card-block">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>NIS</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Tanggal Lahir</th>
                                    <th>Alamat</th>
                                    <th>Kelas</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <!-- Data akan diisi dengan AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Siswa -->
<div class="modal fade" id="siswaAddModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Siswa Baru</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="siswaAddForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Siswa *</label>
                                <input type="text" class="form-control" name="name_student" id="add_name_student" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>NIS *</label>
                                <input type="text" class="form-control" name="nis" id="add_nis" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jenis Kelamin *</label>
                                <select class="form-control" name="gender" id="add_gender" required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Lahir *</label>
                                <input type="date" class="form-control" name="tanggal_lahir" id="add_tanggal_lahir" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Alamat *</label>
                                <textarea class="form-control" name="alamat" id="add_alamat" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kelas *</label>
                                <select class="form-control" name="id_class" id="add_id_class" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    <?php foreach($kelases as $kelas): ?>
                                        <option value="<?= $kelas['id'] ?>"><?= $kelas['name_class'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Siswa -->
<div class="modal fade" id="siswaEditModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Siswa</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="siswaEditForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Siswa *</label>
                                <input type="text" class="form-control" name="name_student" id="edit_name_student" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>NIS *</label>
                                <input type="text" class="form-control" name="nis" id="edit_nis" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jenis Kelamin *</label>
                                <select class="form-control" name="gender" id="edit_gender" required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Lahir *</label>
                                <input type="date" class="form-control" name="tanggal_lahir" id="edit_tanggal_lahir" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Alamat *</label>
                                <textarea class="form-control" name="alamat" id="edit_alamat" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kelas *</label>
                                <select class="form-control" name="id_class" id="edit_id_class" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    <?php foreach($kelases as $kelas): ?>
                                        <option value="<?= $kelas['id'] ?>"><?= $kelas['name_class'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning waves-effect waves-light">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>

$(document).ready(function() {
    loadData();
});

function loadData() {
    $.ajax({
        url: '<?= BASEURLKU ?>school-admin/siswa/data',
        type: 'GET',
        success: function(response) {
            $('#tableBody').html(response);
        },
        error: function() {
            toastr.error('Gagal memuat data');
        }
    });
}

function showAddModal() {
    $('#siswaAddForm')[0].reset();
    $('#siswaAddModal').modal('show');
}

function showEditModal(id) {
    $('#siswaEditForm')[0].reset();
    
    // Load data for editing
    $.ajax({
        url: '<?= BASEURLKU ?>school-admin/siswa/edit',
        type: 'POST',
        data: {id: id},
        dataType: 'json',
        success: function(response) {
            if (response.status === '001') {
                const data = response.data;
                $('#edit_id').val(id);
                $('#edit_name_student').val(data.name_student);
                $('#edit_nis').val(data.nis);
                $('#edit_gender').val(data.gender);
                $('#edit_tanggal_lahir').val(data.tanggal_lahir);
                $('#edit_alamat').val(data.alamat);
                $('#edit_id_class').val(data.id_class);
                
                $('#siswaEditModal').modal('show');
            } else {
                toastr.error(response.message);
            }
        },
        error: function() {
            toastr.error('Gagal mengambil data');
        }
    });
}



function hapus(id) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data siswa akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= BASEURLKU ?>school-admin/siswa/hapus',
                type: 'POST',
                data: {id: id},
                dataType: 'json',
                success: function(response) {
                    if (response.status === '001') {
                        toastr.success(response.message);
                        loadData();
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function() {
                    toastr.error('Gagal menghapus data');
                }
            });
        }
    });
}

// Handle Add Form Submission
$('#siswaAddForm').submit(function(e) {
    e.preventDefault();
    
    const formData = $(this).serialize();
    
    $.ajax({
        url: '<?= BASEURLKU ?>school-admin/siswa/save',
        type: 'POST',
        data: formData,
        dataType: 'json',
        beforeSend: function() {
            $('.btn[type="submit"]').prop('disabled', true).text('Menyimpan...');
        },
        success: function(response) {
            if (response.status === '001') {
                toastr.success(response.message);
                $('#siswaAddModal').modal('hide');
                loadData();
            } else {
                toastr.error(response.message);
            }
        },
        error: function() {
            toastr.error('Terjadi kesalahan saat menyimpan data');
        },
        complete: function() {
            $('.btn[type="submit"]').prop('disabled', false).text('Simpan');
        }
    });
});

// Handle Edit Form Submission
$('#siswaEditForm').submit(function(e) {
    e.preventDefault();
    
    const formData = $(this).serialize();
    
    $.ajax({
        url: '<?= BASEURLKU ?>school-admin/siswa/update',
        type: 'POST',
        data: formData,
        dataType: 'json',
        beforeSend: function() {
            $('.btn[type="submit"]').prop('disabled', true).text('Memperbarui...');
        },
        success: function(response) {
            if (response.status === '001') {
                toastr.success(response.message);
                $('#siswaEditModal').modal('hide');
                loadData();
            } else {
                toastr.error(response.message);
            }
        },
        error: function() {
            toastr.error('Terjadi kesalahan saat memperbarui data');
        },
        complete: function() {
            $('.btn[type="submit"]').prop('disabled', false).text('Update');
        }
    });
});
</script>

<style>
.table th {
    background-color: #f8f9fa;
    font-weight: 600;
}
.btn-action {
    margin: 2px;
}
/* Ensure header buttons remain visible on mobile */
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}
.card-header h5, .card-header span {
    flex-grow: 1;
}
.card-header-right {
    flex-shrink: 0;
    margin-left: auto;
    /* Override any template hiding */
    display: block !important;
}
@media (max-width: 576px) {
    .card-header {
        flex-direction: column;
        align-items: flex-start;
    }
    .card-header-right {
        width: 100%;
        margin-top: 10px;
        text-align: right;
        padding-bottom: 10px;
    }
    .card-header-right .btn {
        width: 100%;
        max-width: 200px; /* Reasonable size for mobile */
    }
}
/* Additional specificity to override template CSS */
.card .card-header .card-header-right {
    float: none !important;
    display: block !important;
    clear: both;
}
/* Make sure button is visible on all screen sizes */
.btn.btn-primary.btn-sm {
    display: inline-block !important;
    visibility: visible !important;
}
/* Hide button text on mobile, show only icon - higher specificity */
@media (max-width: 768px) {
    .card-header .btn-text {
        display: none !important;
    }
    .card-header .btn.btn-primary.btn-sm {
        padding: 4px 8px !important;
        font-size: 0.8rem;
        min-width: auto;
    }
}
/* Additional media query for smaller mobile devices */
@media (max-width: 576px) {
    .card-header .btn-text {
        display: none !important;
    }
    .card-header .btn.btn-primary.btn-sm {
        padding: 3px 6px !important;
        font-size: 0.75rem;
        min-width: auto;
    }
}
/* Style for the description text */
.card-header small.text-muted {
    font-size: 0.85rem;
    display: block;
    margin-top: 2px;
    margin-bottom: 0;
    line-height: 1.3;
}
</style>

<?= $this->endSection(); ?>