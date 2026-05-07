<?= $this->extend('layout/schooladmin'); ?>
<?= $this->section('content'); ?>

<div class="page-body">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>Manajemen Kelas</h5>
                    <span>Halaman untuk mengelola data kelas di cabang Anda</span>
                    <div class="card-header-right">
                        <button type="button" class="btn btn-primary btn-sm" onclick="showAddModal()">
                            <i class="fa fa-plus"></i> Tambah Kelas
                        </button>
                    </div>
                </div>
                <div class="card-block">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kelas</th>
                                    <th>Tingkat</th>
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

<!-- Modal Tambah Kelas -->
<div class="modal fade" id="kelasAddModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Kelas Baru</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="kelasAddForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Kelas *</label>
                                <input type="text" class="form-control" name="name_class" id="add_name_class" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tingkat *</label>
                                <select class="form-control" name="tingkat" id="add_tingkat" required>
                                    <option value="">-- Pilih Tingkat --</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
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

<!-- Modal Edit Kelas -->
<div class="modal fade" id="kelasEditModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Kelas</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="kelasEditForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Kelas *</label>
                                <input type="text" class="form-control" name="name_class" id="edit_name_class" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tingkat *</label>
                                <select class="form-control" name="tingkat" id="edit_tingkat" required>
                                    <option value="">-- Pilih Tingkat --</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Wali Kelas</label>
                                <select class="form-control" name="guru" id="edit_guru">
                                    <option value="">-- Pilih Wali Kelas --</option>
                                    <?php foreach($gurus as $guru): ?>
                                        <option value="<?= $guru['user_id'] ?>"><?= $guru['nama_lengkap'] ?></option>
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
        url: '<?= BASEURLKU ?>school-admin/kelas/data',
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
    $('#kelasAddForm')[0].reset();
    $('#kelasAddModal').modal('show');
}

function showEditModal(id) {
    $('#kelasEditForm')[0].reset();
    
    // Load data for editing
    $.ajax({
        url: '<?= BASEURLKU ?>school-admin/kelas/edit',
        type: 'POST',
        data: {id: id},
        dataType: 'json',
        success: function(response) {
            if (response.status === '001') {
                const data = response.data;
                $('#edit_id').val(data.id);
                $('#edit_name_class').val(data.name_class);
                $('#edit_tingkat').val(data.tingkat);

                
                $('#kelasEditModal').modal('show');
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
        text: "Data kelas akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= BASEURLKU ?>school-admin/kelas/hapus',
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
$('#kelasAddForm').submit(function(e) {
    e.preventDefault();
    
    // Serialize form data and exclude the guru field
    const formData = $(this).serialize();
    
    $.ajax({
        url: '<?= BASEURLKU ?>school-admin/kelas/save',
        type: 'POST',
        data: formData,
        dataType: 'json',
        beforeSend: function() {
            $('.btn[type="submit"]').prop('disabled', true).text('Menyimpan...');
        },
        success: function(response) {
            if (response.status === '001') {
                toastr.success(response.message);
                $('#kelasAddModal').modal('hide');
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
$('#kelasEditForm').submit(function(e) {
    e.preventDefault();
    
    // Serialize form data and exclude the guru field
    const formData = $(this).serialize();
    
    $.ajax({
        url: '<?= BASEURLKU ?>school-admin/kelas/update',
        type: 'POST',
        data: formData,
        dataType: 'json',
        beforeSend: function() {
            $('.btn[type="submit"]').prop('disabled', true).text('Memperbarui...');
        },
        success: function(response) {
            if (response.status === '001') {
                toastr.success(response.message);
                $('#kelasEditModal').modal('hide');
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
</style>

<?= $this->endSection(); ?>