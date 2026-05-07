<?= $this->extend('layoutuser/index'); ?>
<?= $this->section('content'); ?>

<div class="page-body">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>Manajemen Admin</h5>
                    <span>Halaman untuk mengelola data admin sistem</span>
                    <div class="card-header-right">
                        <button type="button" class="btn btn-primary btn-sm" onclick="showModal()">
                            <i class="fa fa-plus"></i> Tambah Admin
                        </button>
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
                                    <th>Role</th>
                                    <th>Tanggal Dibuat</th>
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

<!-- Modal Tambah/Edit Admin -->
<div class="modal fade" id="adminModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modalTitle">Tambah Admin Baru</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="adminForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="id">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Username *</label>
                                <input type="text" class="form-control" name="username" id="username" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Password *</label>
                                <input type="password" class="form-control" name="password" id="password" required>
                                <small class="form-text text-muted">Minimal 6 karakter</small>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Lengkap *</label>
                                <input type="text" class="form-control" name="nama_lengkap" id="nama_lengkap" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email *</label>
                                <input type="email" class="form-control" name="email" id="email" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>No HP *</label>
                                <input type="text" class="form-control" name="no_hp" id="no_hp" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Role *</label>
                                <input type="text" class="form-control" name="role" id="role" value="admin" readonly required>
                                <small class="form-text text-muted">Role otomatis diset sebagai admin</small>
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

<!-- Modal Change Password -->
<div class="modal fade" id="passwordModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Ubah Password Admin</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="passwordForm">
                <div class="modal-body">
                    <input type="hidden" name="admin_id" id="admin_id">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" class="form-control" id="username_show" readonly>
                    </div>
                    <div class="form-group">
                        <label>Password Baru *</label>
                        <input type="password" class="form-control" name="new_password" id="new_password" required minlength="6">
                        <small class="form-text text-muted">Minimal 6 karakter</small>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password *</label>
                        <input type="password" class="form-control" name="confirm_password" id="confirm_password" required minlength="6">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning waves-effect waves-light">Ubah Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let isEdit = false;

$(document).ready(function() {
    loadData();
});

function loadData() {
    $.ajax({
        url: '<?= BASEURLKU ?>admin/admin/data',
        type: 'GET',
        success: function(response) {
            $('#tableBody').html(response);
        },
        error: function() {
            toastr.error('Gagal memuat data');
        }
    });
}

function showModal(id = null) {
    $('#adminForm')[0].reset();
    $('#id').val('');
    $('#password').attr('required', true);
    $('#password').closest('.form-group').show();
    $('#modalTitle').text('Tambah Admin Baru');
    isEdit = false;
    
    if (id) {
        isEdit = true;
        edit(id);
    } else {
        $('#adminModal').modal('show');
    }
}

function edit(id) {
    $.ajax({
        url: '<?= BASEURLKU ?>admin/admin/edit',
        type: 'POST',
        data: {id: id},
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                const data = response.data;
                $('#id').val(data.id_user);
                $('#username').val(data.username);
                $('#password').attr('required', false);
                $('#password').closest('.form-group').hide();
                $('#nama_lengkap').val(data.nama_lengkap);
                $('#email').val(data.email);
                $('#no_hp').val(data.no_hp);
                $('#role').val(data.role);
                
                $('#modalTitle').text('Edit Admin');
                $('#adminModal').modal('show');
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
        text: "Data admin akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= BASEURLKU ?>admin/admin/hapus',
                type: 'POST',
                data: {id: id},
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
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

function changePassword(id, username) {
    $('#passwordForm')[0].reset();
    $('#admin_id').val(id);
    $('#username_show').val(username);
    $('#passwordModal').modal('show');
}

$('#adminForm').submit(function(e) {
    e.preventDefault();
    
    const formData = $(this).serialize();
    // Determine if updating based on whether ID field has a value
    const idValue = $('#id').val();
    const url = idValue ? '<?= BASEURLKU ?>admin/admin/update' : '<?= BASEURLKU ?>admin/admin/save';
    
    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        dataType: 'json',
        beforeSend: function() {
            $('.btn[type="submit"]').prop('disabled', true).text('Menyimpan...');
        },
        success: function(response) {
            if (response.status === 'success') {
                toastr.success(response.message);
                $('#adminModal').modal('hide');
                isEdit = false; // Reset edit mode after successful save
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

$('#passwordForm').submit(function(e) {
    e.preventDefault();
    
    const newPassword = $('#new_password').val();
    const confirmPassword = $('#confirm_password').val();
    
    if (newPassword !== confirmPassword) {
        toastr.error('Password konfirmasi tidak cocok');
        return;
    }
    
    const formData = $(this).serialize();
    
    $.ajax({
        url: '<?= BASEURLKU ?>admin/admin/changepassword',
        type: 'POST',
        data: formData,
        dataType: 'json',
        beforeSend: function() {
            $('.btn[type="submit"]').prop('disabled', true).text('Mengubah...');
        },
        success: function(response) {
            if (response.status === 'success') {
                toastr.success(response.message);
                $('#passwordModal').modal('hide');
            } else {
                toastr.error(response.message);
            }
        },
        error: function() {
            toastr.error('Terjadi kesalahan saat mengubah password');
        },
        complete: function() {
            $('.btn[type="submit"]').prop('disabled', false).text('Ubah Password');
        }
    });
});

// Show password change button in action column
$(document).on('click', '.btnChangePassword', function() {
    const id = $(this).data('id');
    const username = $(this).data('username');
    changePassword(id, username);
});
</script>

<script>
// Reset isEdit when modal is closed
$('#adminModal').on('hidden.bs.modal', function () {
    isEdit = false;
    // Reset the form and title when modal is closed
    $('#modalTitle').text('Tambah Admin Baru');
    $('#password').attr('required', true);
    $('#password').closest('.form-group').show();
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