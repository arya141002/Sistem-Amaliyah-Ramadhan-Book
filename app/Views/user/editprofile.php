<?= $this->extend('layoutuser/index') ?>

<?= $this->section('title') ?>
Profile
<?= $this->endSection() ?>
<?= $this->section('content') ?>
    <div class="card">
        <div class="card-block">
            <form>
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?= $user['nama_lengkap']?>" required>
                    <div class="invalid-feedback">Nama lengkap wajib diisi!</div>
                </div>

                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="Laki-laki" <?= (isset($user['jenis_kelamin']) && $user['jenis_kelamin'] === 'Laki-laki') ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="Perempuan" <?= (isset($user['jenis_kelamin']) && $user['jenis_kelamin'] === 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3"><?= $user['alamat']?></textarea>
                </div>

                <div class="form-group">
                    <label for="no_hp">No HP</label>
                    <input type="text" class="form-control" value="<?= $user['no_hp'] ?>" id="no_hp" name="no_hp" required>
                    <div class="invalid-feedback">Nomor HP wajib diisi!</div>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?= $user['deskripsi'] ?></textarea>
                </div>

                <div class="form-group">
                    <label for="foto">Foto</label>
                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*">

                    <?php if (!empty($user['foto'])): ?>
                        <div class="mt-2">
                            <p class="mb-1"><small>Foto saat ini:</small></p>
                            <img src="<?= base_url('uploads/'.$user['foto']) ?>" 
                                alt="Foto <?= htmlspecialchars($user['nama_lengkap']) ?>" 
                                class="img-thumbnail rounded" 
                                style="max-width: 120px; height: auto;">
                        </div>
                    <?php endif; ?>
                </div>


                <button type="button" onclick="save()" class="btn btn-primary">Simpan Perubahan</button>
            </form>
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
                url: '<?= BASEURLKU; ?>admin/profile/update',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    toastr.success(res.message);
                    window.location.href = '<?= BASEURLKU?>admin/profile';
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                }
            });
        }
    </script>
<?= $this->endSection() ?>