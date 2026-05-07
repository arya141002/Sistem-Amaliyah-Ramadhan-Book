<?= $this->extend('layout/schooladmin'); ?>
<?= $this->section('content'); ?>

<div class="page-body">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5>Manajemen Guru</h5>
                            <span>Halaman untuk mengelola data guru di cabang Anda</span>
                        </div>
                        <div class="card-header-right">
                            <button type="button" style="width: auto;" class="btn btn-primary btn-sm" onclick="showAddModal()">
                                <i class="fa fa-plus"></i> <span class="btn-text">Tambah Guru</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-block">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Username</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th>No HP</th>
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

<!-- Modal Tambah Guru -->
<div class="modal fade" id="addGuruModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Guru Baru</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addGuruForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Username *</label>
                                <input type="text" class="form-control" name="username" id="add_username" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Password *</label>
                                <input type="password" class="form-control" name="password" id="add_password" required>
                                <small class="form-text text-muted">Minimal 6 karakter</small>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Lengkap *</label>
                                <input type="text" class="form-control" name="nama_lengkap" id="add_nama_lengkap" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email *</label>
                                <input type="email" class="form-control" name="email" id="add_email" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>No HP *</label>
                                <input type="text" class="form-control" name="no_hp" id="add_no_hp" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kelas *</label>
                                <select class="form-control" name="kelas" id="add_kelas" required>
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

<!-- Modal Edit Guru -->
<div class="modal fade" id="editGuruModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Guru</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editGuruForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Username *</label>
                                <input type="text" class="form-control" name="username" id="edit_username" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" class="form-control" name="password" id="edit_password">
                                <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password</small>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Lengkap *</label>
                                <input type="text" class="form-control" name="nama_lengkap" id="edit_nama_lengkap" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email *</label>
                                <input type="email" class="form-control" name="email" id="edit_email" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>No HP *</label>
                                <input type="text" class="form-control" name="no_hp" id="edit_no_hp" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kelas *</label>
                                <select class="form-control" name="kelas" id="edit_kelas" required>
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
                    <button type="submit" class="btn btn-primary waves-effect waves-light">Update</button>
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
        url: '<?= BASEURLKU ?>school-admin/guru/data',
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
    $('#addGuruForm')[0].reset();
    $('#addGuruModal').modal('show');
}

function showEditModal(id) {
    $.ajax({
        url: '<?= BASEURLKU ?>school-admin/guru/edit',
        type: 'POST',
        data: {id: id},
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                const data = response.data;
                $('#edit_id').val(id);
                $('#edit_username').val(data.username);
                $('#edit_nama_lengkap').val(data.nama_lengkap);
                $('#edit_email').val(data.email);
                $('#edit_no_hp').val(data.user_no_hp || data.no_hp);
                $('#edit_kelas').val(data.kelas);
                
                $('#editGuruModal').modal('show');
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
        text: "Data guru akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= BASEURLKU ?>school-admin/guru/hapus',
                type: 'POST',
                data: {id: id},
                dataType: 'json',
                success: function(response) {
                    // Log response for debugging
                    console.log('Delete response:', response);
                    
                    // Handle success status (001 is success code)
                    if (response.status === '001') {
                        toastr.success(response.message || 'Guru berhasil dihapus');
                        loadData();
                    } else {
                        toastr.error(response.message || 'Gagal menghapus guru');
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
$('#addGuruForm').submit(function(e) {
    e.preventDefault();
    
    const formData = $(this).serialize();
    
    $.ajax({
        url: '<?= BASEURLKU ?>school-admin/guru/save',
        type: 'POST',
        data: formData,
        dataType: 'json',
        beforeSend: function() {
            $('#addGuruForm .btn[type="submit"]').prop('disabled', true).text('Menyimpan...');
        },
        success: function(response) {
            if (response.status === 'success') {
                toastr.success(response.message);
                $('#addGuruModal').modal('hide');
                loadData();
            } else {
                toastr.error(response.message);
            }
        },
        error: function() {
            toastr.error('Terjadi kesalahan saat menyimpan data');
        },
        complete: function() {
            $('#addGuruForm .btn[type="submit"]').prop('disabled', false).text('Simpan');
        }
    });
});

// Handle Edit Form Submission
$('#editGuruForm').submit(function(e) {
    e.preventDefault();
    
    // Create FormData object to handle conditional password field
    const formData = new FormData(this);
    let id = $('#edit_id').val();
    
    // Remove password field if it's empty
    if ($('#edit_password').val() === '') {
        formData.delete('password');
    }
    
    $.ajax({
        url: '<?= BASEURLKU ?>school-admin/guru/update',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        beforeSend: function() {
            $('#editGuruForm .btn[type="submit"]').prop('disabled', true).text('Updating...');
        },
        success: function(response) {
            if (response.status === 'success') {
                toastr.success(response.message);
                $('#editGuruModal').modal('hide');
                loadData();
            } else {
                toastr.error(response.message);
            }
        },
        error: function() {
            toastr.error('Terjadi kesalahan saat menyimpan data');
        },
        complete: function() {
            $('#editGuruForm .btn[type="submit"]').prop('disabled', false).text('Update');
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