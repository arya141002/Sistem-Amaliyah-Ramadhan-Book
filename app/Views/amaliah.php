<div class="py-5" style="background-image: url('<?= BASEURLKU ?>bg01.png'); background-size: cover;  background-position: center; width: 100%; min-height: 800px;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <a href="<?= BASEURLKU; ?>ramadhan-activity" class="btn btn-secondary mb-3">
                    &larr; Kembali
                </a>
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Cari Siswa</h5>
                    </div>
                    <div class="card-body" style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%); position: relative; overflow: hidden;">
                        <!-- Animated background shapes -->
                        <div style="position: absolute; top: -40px; right: -40px; width: 120px; height: 120px; background: rgba(76,175,80,0.15); border-radius: 50%; z-index: 0; animation: float1 6s ease-in-out infinite;"></div>
                        <div style="position: absolute; bottom: -30px; left: -30px; width: 80px; height: 80px; background: rgba(33,150,243,0.13); border-radius: 50%; z-index: 0; animation: float2 7s ease-in-out infinite;"></div>
                        <form method="get" action="" style="position: relative; z-index: 1;">
                            <div class="row g-3 align-items-center">
                                <div class="col-12 col-md animate__animated animate__fadeInLeft">
                                    <label for="keyword" class="form-label fw-bold text-primary">
                                        <i class="bi bi-search"></i> Nama / NIS Siswa
                                    </label>
                                    <input type="text" class="form-control border-primary shadow-sm" id="keyword" name="keyword" placeholder="Masukkan Nama/NIS" value="<?= isset($keyword) ? esc($keyword) : '' ?>" style="background-color: #e3f2fd; transition: box-shadow 0.3s;" onfocus="this.style.boxShadow='0 0 10px #64b5f6';" onblur="this.style.boxShadow='none';">
                                </div>
                                <div class="col-12 col-md animate__animated animate__fadeInUp">
                                    <label for="kelas" class="form-label fw-bold text-primary">
                                        <i class="bi bi-people"></i> Pilih Kelas
                                    </label>
                                    <select class="form-control form-select border-primary shadow-sm" id="kelas" name="kelas" style="background-color: #e3f2fd; transition: box-shadow 0.3s;" onfocus="this.style.boxShadow='0 0 10px #64b5f6';" onblur="this.style.boxShadow='none';">
                                        <option value="">Pilih Kelas</option>
                                        <?php foreach ($kelas as $k): ?>
                                            <option value="<?= $k['id'] ?>" <?= (isset($selected_kelas) && $selected_kelas == $k['id']) ? 'selected' : '' ?>><?= $k['name_class'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-auto d-flex align-items-end animate__animated animate__fadeInRight mt-2">
                                    <button type="submit" class="btn btn-primary w-100 py-2 shadow" style="transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.07)';" onmouseout="this.style.transform='scale(1)';">
                                        <i class="bi bi-search-heart"></i> Cari Siswa
                                    </button>
                                </div>
                            </div>
                        </form>
                        <!-- Animations CSS -->
                        <style>
                            @keyframes float1 {
                                0%, 100% { transform: translateY(0) scale(1); }
                                50% { transform: translateY(-20px) scale(1.08); }
                            }
                            @keyframes float2 {
                                0%, 100% { transform: translateY(0) scale(1); }
                                50% { transform: translateY(15px) scale(0.95); }
                            }
                            .hover-card:hover {
                                transform: translateY(-3px);
                                box-shadow: 0 8px 25px rgba(0,123,255,0.15) !important;
                            }
                            .info-item {
                                display: flex;
                                align-items: center;
                            }
                            .avatar-circle {
                                text-shadow: 0 1px 2px rgba(0,0,0,0.2);
                            }
                        </style>
                        <!-- Animate.css CDN for fadeIn animations -->
                        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
                    </div>
                </div>
                <!-- Hasil pencarian -->  
                <?php if (isset($search_performed) && $search_performed): ?>
                    <div class="mt-4">
                        <div class="card shadow">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">
                                    <i class="bi bi-person-check"></i> Hasil Pencarian 
                                    <?php if (!empty($keyword)): ?>
                                        untuk "<?= esc($keyword) ?>"
                                    <?php endif; ?>
                                    <?php if (!empty($selected_kelas)): ?>
                                        <?php 
                                        $selectedKelasName = '';
                                        foreach($kelas as $k) {
                                            if($k['id'] == $selected_kelas) {
                                                $selectedKelasName = $k['name_class'];
                                                break;
                                            }
                                        }
                                        ?>
                                        di kelas <?= $selectedKelasName ?>
                                    <?php endif; ?>
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($siswa)): ?>
                                    <div class="row">
                                        <?php foreach ($siswa as $s): ?>
                                            <div class="col-12 mb-3">
                                                <div class="card border-primary shadow-sm hover-card clickable-card" 
                                                     style="transition: all 0.3s ease; cursor: pointer;" 
                                                     onclick="window.location.href='<?= base_url('siswa/detail/' . $s['id']) ?>'" 
                                                     onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 35px rgba(0,123,255,0.2)';" 
                                                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)';">
                                                    <div class="card-body py-3">
                                                        <div class="row align-items-center">
                                                            <div class="col-md-3">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar-circle me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 18px; margin-right: 20px;">
                                                                        <?= strtoupper(substr(esc($s['name_student']), 0, 1)) ?>
                                                                    </div>
                                                                    <div>
                                                                        <h6 class="mb-0 text-primary fw-bold"><?= esc($s['name_student']) ?></h6>
                                                                        <small class="text-muted"><i class="bi bi-card-text"></i> NIS: <?= esc($s['nis']) ?></small>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="info-item">
                                                                    <i class="bi bi-building text-info me-2"></i>
                                                                    <span class="fw-medium"><?= esc($s['name_class']) ?></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="info-item">
                                                                    <i class="bi bi-geo-alt text-success me-2"></i>
                                                                    <span class="fw-medium"><?= esc($s['nama_branch']) ?></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3 text-end">
                                                                <span class="badge bg-success-subtle text-success px-3 py-2">
                                                                    <i class="bi bi-check-circle me-1"></i>Aktif
                                                                </span>
                                                                <i class="bi bi-chevron-right ms-2 text-muted"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-warning">
                                        <i class="bi bi-exclamation-triangle"></i> Tidak ada siswa yang ditemukan dengan kriteria pencarian tersebut.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>