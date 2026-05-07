<?= $this->extend('layoutuser/index') ?>

<?= $this->section('title') ?>
Profile
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-wrapper">
    <div class="page-body">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-block">
                    <?php if(empty($user) || empty($user['id'])): ?>
                        <!-- Form pengisian data diri -->
                        <form>
                            <div class="form-group">
                                <label for="nama_lengkap">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                                <div class="invalid-feedback">Nama lengkap wajib diisi!</div>
                            </div>

                            <div class="form-group">
                                <label for="jenis_kelamin">Jenis Kelamin</label>
                                <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="no_hp">No HP</label>
                                <input type="text" class="form-control" id="no_hp" name="no_hp" required>
                                <div class="invalid-feedback">Nomor HP wajib diisi!</div>
                            </div>

                            <div class="form-group">
                                <label for="deskripsi">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="foto">Foto</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                            </div>

                            <button type="button" onclick="save()" class="btn btn-primary">Simpan Data Diri</button>
                        </form>
                    </div>
                </div>
                <?php else: ?>
                    <div class="card shadow-lg border-0 rounded-4 overflow-hidden" style="max-width: 600px; margin:auto;">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-0"><?= htmlspecialchars($user['nama_lengkap']) ?></h4>
                                <small class="text-light"><?= htmlspecialchars($user['deskripsi'] ?? '-') ?></small>
                            </div>
                            <!-- Tombol Edit -->
                            <a href="<?= base_url('admin/profile/edit') ?>" class="btn btn-light btn-sm shadow-sm">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                        </div>
                        <div class="card-body text-center">
                            <?php if (!empty($user['foto'])): ?>
                                <img src="<?= base_url('uploads/'.$user['foto']) ?>"
                                    alt="Foto <?= htmlspecialchars($user['nama_lengkap']) ?>"
                                    class="rounded-circle shadow-sm mb-3"
                                    style="width: 130px; height: 130px; object-fit: cover; border: 4px solid #fff;">
                            <?php else: ?>
                                <div class="d-flex align-items-center justify-content-center rounded-circle bg-light shadow-sm mb-3"
                                    style="width: 130px; height: 130px;">
                                    <i class="bi bi-person-fill text-secondary" style="font-size: 60px;"></i>
                                </div>
                            <?php endif; ?>

                            <div class="text-start mt-4">
                                <p class="mb-2"><i class="bi bi-gender-ambiguous me-2 text-primary"></i> 
                                    <strong>Jenis Kelamin:</strong> <?= htmlspecialchars($user['jenis_kelamin'] ?? '-') ?>
                                </p>
                                <p class="mb-2"><i class="bi bi-geo-alt-fill me-2 text-danger"></i> 
                                    <strong>Alamat:</strong> <?= nl2br(htmlspecialchars($user['alamat'] ?? '-')) ?>
                                </p>
                                <p class="mb-2"><i class="bi bi-telephone-fill me-2 text-success"></i> 
                                    <strong>No HP:</strong> <?= htmlspecialchars($user['no_hp'] ?? '-') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script>
    function save() {
        let valid = true;
        $('#nama_lengkap, #no_hp, #kelas').removeClass('is-invalid');

        let nama = $('#nama_lengkap').val().trim();
        let no_hp = $('#no_hp').val().trim();
        let kelas = $('#kelas').val();

        if (nama === '') {
            $('#nama_lengkap').addClass('is-invalid');
            valid = false;
        }
        if (no_hp === '') {
            $('#no_hp').addClass('is-invalid');
            valid = false;
        }

        if (!valid) {
            return; // hentikan submit
        }
        
        let formData = new FormData();
        formData.append('nama_lengkap', nama);
        formData.append('jenis_kelamin', $('#jenis_kelamin').val());
        formData.append('alamat', $('#alamat').val());
        formData.append('no_hp', no_hp);
        formData.append('deskripsi', $('#deskripsi').val());

        let foto = $('#foto')[0].files[0];
        if (foto) {
            formData.append('foto', foto);
        }

        $('#kelas option:selected').each(function () {
            formData.append('kelas[]', $(this).val());
        });

        $.ajax({
            url: '<?= BASEURLKU; ?>admin/profile/save',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                if(res.status == 001){
                    toastr.success(res.message);
                    window.location.href = '<?= BASEURLKU?>admin/profile';
                }else{
                    toastr.error(res.message);
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
            }
        });
    }
</script>
<?= $this->endSection() ?>