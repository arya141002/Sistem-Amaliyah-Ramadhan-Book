<?= $this->extend('layoutguru/index'); ?>

<?= $this->section('content'); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Manajemen Siswa</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('guru/dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Siswa</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(45deg, #673AB7, #512DA8);">
                    <h5 class="text-white mb-0">
                        <i class="fas fa-users me-2"></i>Daftar Siswa
                    </h5>
                    <button type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#addStudentModal" id="openAddStudentModal">
                        <i class="fas fa-plus me-1"></i> Tambah Siswa
                    </button>
                </div>
                
                <div class="card-body">
                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('success'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('error'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if(!empty($students)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th width="50">#</th>
                                        <th>Nama Siswa</th>
                                        <th>NIS</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Tanggal Lahir</th>
                                        <th>Alamat</th>
                                        <th>Kelas</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($students as $index => $student): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= esc($student['name_student']) ?></td>
                                            <td><?= esc($student['nis']) ?></td>
                                            <td><?= esc($student['gender']) ?></td>
                                            <td><?= esc($student['tanggal_lahir']) ?></td>
                                            <td><?= esc($student['alamat']) ?></td>
                                            <td>
                                                <?php 
                                                $kelas = null;
                                                foreach($kelases as $cls) {
                                                    if($cls['id'] == $student['id_class']) {
                                                        $kelas = $cls;
                                                        break;
                                                    }
                                                }
                                                echo $kelas ? esc($kelas['name_class']) : '-';
                                                ?>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-warning me-1 edit-btn" data-id="<?php echo $student['id'] ?>" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="<?php echo $student['id'] ?>" data-name="<?php echo esc($student['name_student']) ?>" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada data siswa</h5>
                            <p class="text-muted">Tidak ada siswa dalam kelas Anda saat ini</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form for Adding Student -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(45deg, #673AB7, #512DA8);">
                <h5 class="modal-title text-white" id="addStudentModalLabel">
                    <i class="fas fa-user-plus me-2"></i>Tambah Siswa Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="studentForm" method="post">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name_student" class="form-label">Nama Siswa <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name_student" name="name_student" 
                                       placeholder="Masukkan nama lengkap siswa" required>
                                <div class="invalid-feedback" id="error-name_student"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nis" class="form-label">NIS <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nis" name="nis" 
                                       placeholder="Masukkan Nomor Induk Siswa" required>
                                <div class="invalid-feedback" id="error-nis"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="class_display" class="form-label">Kelas <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="class_display" name="class_display" 
                                       value="<?php if (!empty($kelases)) echo esc($kelases[0]['name_class']); ?>" 
                                       readonly>
                                <input type="hidden" id="class_id" name="class_id" 
                                       value="<?php if (!empty($kelases)) echo esc($kelases[0]['id']); ?>">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="gender" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select form-control" id="gender" name="gender" required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                                <div class="invalid-feedback" id="error-gender"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="birth_date" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="birth_date" name="birth_date">
                                <div class="invalid-feedback" id="error-birth_date"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="alamat" name="alamat" 
                                          placeholder="Masukkan alamat lengkap siswa" required></textarea>
                                <div class="invalid-feedback" id="error-alamat"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Form for Editing Student -->
<div class="modal fade" id="editStudentModal" tabindex="-1" aria-labelledby="editStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(45deg, #673AB7, #512DA8);">
                <h5 class="modal-title text-white" id="editStudentModalLabel">
                    <i class="fas fa-user-edit me-2"></i>Edit Siswa
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editStudentForm" method="post">
                <div class="modal-body">
                    <input type="hidden" id="edit_student_id" name="student_id">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_name_student" class="form-label">Nama Siswa <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_name_student" name="name_student" 
                                       placeholder="Masukkan nama lengkap siswa" required>
                                <div class="invalid-feedback" id="error-edit-name_student"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_nis" class="form-label">NIS <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_nis" name="nis" 
                                       placeholder="Masukkan Nomor Induk Siswa" required>
                                <div class="invalid-feedback" id="error-edit-nis"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_class_display" class="form-label">Kelas <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_class_display" 
                                       value="<?php if (!empty($kelases)) echo esc($kelases[0]['name_class']); ?>" 
                                       readonly>
                                <input type="hidden" id="edit_class_id" name="class_id" 
                                       value="<?php if (!empty($kelases)) echo esc($kelases[0]['id']); ?>">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_gender" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select form-control" id="edit_gender" name="gender" required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                                <div class="invalid-feedback" id="error-edit-gender"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_birth_date" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="edit_birth_date" name="birth_date">
                                <div class="invalid-feedback" id="error-edit-birth_date"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="edit_alamat" name="alamat" 
                                          placeholder="Masukkan alamat lengkap siswa" required></textarea>
                                <div class="invalid-feedback" id="error-edit-alamat"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-success" id="updateBtn">
                        <i class="fas fa-sync-alt me-1"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Initialize modal manually to ensure compatibility
    var addStudentModal = new bootstrap.Modal(document.getElementById('addStudentModal'));
    
    // Handle modal open via button click
    $('#openAddStudentModal').on('click', function() {
        addStudentModal.show();
    });
    $('#studentForm').on('submit', function(e) {
        e.preventDefault();
        
        // Disable submit button and show loading state
        $('#saveBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...');
        
        // Clear previous error messages
        $('.invalid-feedback').text('');
        $('.form-control, .form-select').removeClass('is-invalid');
        
        // Get form data
        var formData = {
            name_student: $('#name_student').val(),
            nis: $('#nis').val(),
            class_id: $('#class_id').val(),
            gender: $('#gender').val(),
            birth_date: $('#birth_date').val(),
            alamat: $('#alamat').val()
        };
        
        $.ajax({
            url: '<?= base_url("guru/siswa/store") ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                // Re-enable submit button
                $('#saveBtn').prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan');
                
                if (response.status === 'success') {
                    // Show success message
                    $('.alert-success').remove();
                    $('#studentForm').prepend('<div class="alert alert-success alert-dismissible fade show" role="alert">' + 
                                              response.message + 
                                              '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    
                    // Reset form
                    $('#studentForm')[0].reset();
                    
                    // Close modal
                    addStudentModal.hide();
                    
                    // Refresh the page to show the new student
                    location.reload();
                } else if (response.status === 'error') {
                    if (response.errors) {
                        // Display validation errors
                        $.each(response.errors, function(key, value) {
                            $('#error-' + key).text(value);
                            $('#' + key).addClass('is-invalid');
                        });
                    } else {
                        // Show general error message
                        $('.alert-danger').remove();
                        $('#studentForm').prepend('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + 
                                                  response.message + 
                                                  '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    }
                }
            },
            error: function(xhr, status, error) {
                // Re-enable submit button
                $('#saveBtn').prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan');
                
                // Show error message
                $('.alert-danger').remove();
                $('#studentForm').prepend('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + 
                                          'Terjadi kesalahan saat menyimpan data' + 
                                          '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            }
        });
    });
    
    // Clear form when modal is closed
    // Ensure proper modal close functionality
    $('.btn-close, [data-bs-dismiss="modal"]').on('click', function() {
        addStudentModal.hide();
    });
    
    $('#addStudentModal').on('hidden.bs.modal', function () {
        // Clear error messages
        $('.invalid-feedback').text('');
        $('.form-control, .form-select').removeClass('is-invalid');
        
        // Reset form
        $('#studentForm')[0].reset();
    });
    
    // Initialize edit modal
    var editStudentModal = new bootstrap.Modal(document.getElementById('editStudentModal'));
    
    // Handle edit button click
    $(document).on('click', '.edit-btn', function() {
        var studentId = $(this).data('id');
        
        $.ajax({
            url: '<?= base_url("guru/siswa/edit/") ?>' + studentId,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    var student = response.data;
                    
                    $('#edit_student_id').val(student.id);
                    $('#edit_name_student').val(student.name_student);
                    $('#edit_nis').val(student.nis);
                    $('#edit_gender').val(student.gender);
                    $('#edit_birth_date').val(student.tanggal_lahir);
                    $('#edit_alamat').val(student.alamat);
                    
                    editStudentModal.show();
                } else {
                    toastr.error(response.message, 'Error');
                }
            },
            error: function(xhr, status, error) {
                toastr.error('Terjadi kesalahan saat mengambil data siswa', 'Error');
            }
        });
    });
    
    // Handle edit form submission
    $('#editStudentForm').on('submit', function(e) {
        e.preventDefault();
        
        // Disable submit button and show loading state
        $('#updateBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Memperbarui...');
        
        // Clear previous error messages
        $('.invalid-feedback').text('');
        $('.form-control, .form-select').removeClass('is-invalid');
        
        var formData = {
            name_student: $('#edit_name_student').val(),
            nis: $('#edit_nis').val(),
            class_id: $('#edit_class_id').val(),
            gender: $('#edit_gender').val(),
            birth_date: $('#edit_birth_date').val(),
            alamat: $('#edit_alamat').val()
        };
        
        var studentId = $('#edit_student_id').val();
        
        $.ajax({
            url: '<?= base_url("guru/siswa/update/") ?>' + studentId,
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                // Re-enable submit button
                $('#updateBtn').prop('disabled', false).html('<i class="fas fa-sync-alt me-1"></i> Update');
                
                if (response.status === 'success') {
                    // Show success message
                    $('.alert-success').remove();
                    $(document.body).prepend('<div class="alert alert-success alert-dismissible fade show" role="alert">' + 
                                              response.message + 
                                              '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    
                    // Close modal
                    editStudentModal.hide();
                    
                    // Refresh the page to show updated student
                    location.reload();
                } else if (response.status === 'error') {
                    if (response.errors) {
                        // Display validation errors
                        $.each(response.errors, function(key, value) {
                            $('#error-edit-' + key).text(value);
                            $('#edit_' + key).addClass('is-invalid');
                        });
                    } else {
                        // Show general error message
                        toastr.error(response.message, 'Error');
                    }
                }
            },
            error: function(xhr, status, error) {
                // Re-enable submit button
                $('#updateBtn').prop('disabled', false).html('<i class="fas fa-sync-alt me-1"></i> Update');
                
                // Show error message
                toastr.error('Terjadi kesalahan saat memperbarui data', 'Error');
            }
        });
    });
    
    // Handle delete button click
    $(document).on('click', '.delete-btn', function() {
        var studentId = $(this).data('id');
        var studentName = $(this).data('name');
        
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Anda akan menghapus siswa: " + studentName,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= base_url("guru/siswa/delete/") ?>' + studentId,
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire(
                                'Dihapus!',
                                response.message,
                                'success'
                            ).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire(
                                'Gagal!',
                                response.message,
                                'error'
                            );
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire(
                            'Error!',
                            'Terjadi kesalahan saat menghapus data',
                            'error'
                        );
                    }
                });
            }
        });
    });
});
</script>

<?= $this->endSection(); ?>