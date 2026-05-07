<?= $this->extend('layout/schooladmin'); ?>
<?= $this->section('content'); ?>

<div class="page-body">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Profil School Admin</h5>
                </div>
                <div class="card-block">
                    <form id="profileForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" class="form-control" value="<?= $user['username'] ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Lengkap *</label>
                                    <input type="text" class="form-control" name="nama_lengkap" value="<?= $user['nama_lengkap'] ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email *</label>
                                    <input type="email" class="form-control" name="email" value="<?= $user['email'] ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>No HP *</label>
                                    <input type="text" class="form-control" name="no_hp" value="<?= $user['no_hp'] ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Cabang</label>
                                    <input type="text" class="form-control" value="<?= $user['branch_name'] ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Role</label>
                                    <input type="text" class="form-control" value="School Admin" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$('#profileForm').submit(function(e) {
    e.preventDefault();
    
    const formData = $(this).serialize();
    
    $.ajax({
        url: '<?= BASEURLKU ?>school-admin/profile/update',
        type: 'POST',
        data: formData,
        dataType: 'json',
        beforeSend: function() {
            $('button[type="submit"]').prop('disabled', true).text('Menyimpan...');
        },
        success: function(response) {
            if (response.status === '001') {
                toastr.success(response.message);
            } else {
                toastr.error(response.message);
            }
        },
        error: function() {
            toastr.error('Terjadi kesalahan saat menyimpan data');
        },
        complete: function() {
            $('button[type="submit"]').prop('disabled', false).text('Simpan Perubahan');
        }
    });
});
</script>

<?= $this->endSection(); ?>