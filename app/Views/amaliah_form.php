    <div class="py-5" style="background-image: url('<?= BASEURLKU ?>bg01.png'); background-size: cover; background-position: center; width: 100%; min-height: 800px;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <a href="<?= base_url('siswa/detail/' . $siswa['id']) ?>" class="btn btn-secondary mb-3">
                    &larr; Kembali
                </a>
                
                <div class="card shadow-lg border-0">
                    <div class="card-header text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="d-flex align-items-center">
                            <div class="avatar-circle me-3" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border: 2px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 20px;">
                                <?= strtoupper(substr(esc($siswa['name_student']), 0, 1)) ?>
                            </div>
                            <div>
                                <h5 class="mb-0"><?= esc($siswa['name_student']) ?></h5>
                                <small class="opacity-75">
                                    <i class="bi bi-card-text me-1"></i><?= esc($siswa['nis']) ?> | 
                                    <i class="bi bi-building me-1 ms-2"></i><?= esc($siswa['name_class']) ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body p-4">
                        <div class="mb-4 p-3 rounded" style="background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%); border-left: 4px solid #667eea;">
                            <h6 class="mb-2 fw-bold" style="color: #667eea;">
                                <i class="bi bi-calendar-check me-2"></i>Isi Kegiatan Ramadhan
                            </h6>
                            <p class="mb-0 small">
                                <i class="bi bi-calendar3 me-1"  style="color:rgb(0, 0, 0);"></i><?= date('l, d F Y', strtotime($tanggal)) ?> 
                                <span class="badge bg-dark ms-2" style="color:rgb(255, 255, 255);">Ramadhan Ke-<?= $hari_ke ?></span>
                            </p>
                        </div>

                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle me-2"></i><?= session()->getFlashdata('error') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($formElements)): ?>
                            <!-- Dynamic Form Elements -->
                            <form action="<?= base_url('siswa/amaliah/save') ?>" method="POST" id="amaliahForm">
                            <?= csrf_field() ?>
                            <input type="hidden" name="nis_siswa" value="<?= $siswa['nis'] ?>">
                            <input type="hidden" name="tanggal" value="<?= $id_tanggal ?>">
                            
                            <?php 
                            // Group elements by category
                            $groupedElements = [];
                            foreach($formElements as $element) {
                                $category = $element['category'] ?? 'other';
                                $groupedElements[$category][] = $element;
                            }
                            
                            // Define category labels
                            $categoryLabels = [
                                'sholat_5_waktu' => 'Sholat 5 Waktu',
                                'sholat_sunnah' => 'Sholat Sunnah',
                                'kegiatan_lainnya' => 'Kegiatan Lainnya',
                                'catatan' => 'Catatan',
                                'other' => 'Lainnya'
                            ];
                            
                            // Define category icons
                            $categoryIcons = [
                                'sholat_5_waktu' => 'bi-moon-stars',
                                'sholat_sunnah' => 'bi-star',
                                'kegiatan_lainnya' => 'bi-heart',
                                'catatan' => 'bi-journal-text',
                                'other' => 'bi-list-task'
                            ];
                            ?>
                            
                            <div class="row">
                                <?php foreach($groupedElements as $category => $elements): ?>
                                <div class="col-md-6 mb-4">
                                    <h6 class="mb-3 fw-bold" style="color: #667eea; border-bottom: 2px solid #667eea; padding-bottom: 8px;">
                                        <i class="bi <?= $categoryIcons[$category] ?? 'bi-list-task' ?> me-2"></i><?= $categoryLabels[$category] ?? ucfirst($category) ?>
                                    </h6>
                                    
                                    <?php foreach($elements as $element): ?>
                                    
                                    <?php if($element['element_type'] === 'checkbox'): ?>
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" id="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" value="1" 
                                            <?php if(isset($amaliah_data[strtolower(str_replace(' ', '_', $element['label']))]) && $amaliah_data[strtolower(str_replace(' ', '_', $element['label']))] == '1'): ?>checked<?php endif; ?>
                                        <label class="form-check-label fw-semibold" style="margin-left: -30px;" for="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>">
                                            <?= esc($element['label']) ?>
                                        </label>
                                    </div>
                                    
                                    <?php elseif($element['element_type'] === 'radio'): ?>
                                    <div class="mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <label class="form-label fw-bold mb-2"><?= esc($element['label']) ?></label>
                                        <div class="d-flex gap-4">
                                            <?php $options = $element['options'] ? json_decode($element['options'], true) : []; ?>
                                            <?php foreach($options as $index => $option): ?>
                                            <div class="form-check mr-3">
                                                <input class="form-check-input" type="radio" name="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" id="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>_<?= $index ?>" value="<?= $index ?>" 
                                                    <?php if(isset($amaliah_data[strtolower(str_replace(' ', '_', $element['label']))]) && $amaliah_data[strtolower(str_replace(' ', '_', $element['label']))] == (string)$index): ?>checked<?php endif; ?>>
                                                <label class="form-check-label ms-2" for="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>_<?= $index ?>"><?= esc($option) ?></label>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    
                                    <?php elseif($element['element_type'] === 'select'): ?>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            <i class="bi bi-chevron-down me-2"></i><?= esc($element['label']) ?>
                                        </label>
                                        <select class="form-select" name="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" id="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" <?php if($element['required']): ?>required<?php endif; ?>>
                                            <option value="">Pilih <?= esc($element['label']) ?>...</option>
                                            <?php $options = $element['options'] ? json_decode($element['options'], true) : []; ?>
                                            <?php foreach($options as $index => $option): ?>
                                            <option value="<?= $index ?>" <?php if(isset($amaliah_data[strtolower(str_replace(' ', '_', $element['label']))]) && $amaliah_data[strtolower(str_replace(' ', '_', $element['label']))] == (string)$index): ?>selected<?php endif; ?>>
                                                <?= esc($option) ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <?php elseif($element['element_type'] === 'number'): ?>
                                    <div class="mb-3">
                                        <label for="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" class="form-label fw-semibold">
                                            <i class="bi bi-123 me-2"></i><?= esc($element['label']) ?>
                                        </label>
                                        <input type="number" class="form-control" id="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" name="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" 
                                            value="<?php if(isset($amaliah_data[strtolower(str_replace(' ', '_', $element['label']))])): ?><?= $amaliah_data[strtolower(str_replace(' ', '_', $element['label']))] ?><?php else: ?>0<?php endif; ?>" 
                                            <?php if($element['required']): ?>required<?php endif; ?>
                                            placeholder="<?php if(!empty($element['placeholder'])): ?><?= esc($element['placeholder']) ?><?php else: ?>Masukkan jumlah <?= esc(strtolower($element['label'])) ?>...<?php endif; ?>">
                                    </div>
                                    
                                    <?php elseif($element['element_type'] === 'date'): ?>
                                    <div class="mb-3">
                                        <label for="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" class="form-label fw-semibold">
                                            <i class="bi bi-calendar me-2"></i><?= esc($element['label']) ?>
                                        </label>
                                        <input type="date" class="form-control" id="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" name="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" 
                                            value="<?php if(isset($amaliah_data[strtolower(str_replace(' ', '_', $element['label']))])): ?><?= $amaliah_data[strtolower(str_replace(' ', '_', $element['label']))] ?><?php endif; ?>" 
                                            <?php if($element['required']): ?>required<?php endif; ?>>
                                    </div>
                                    
                                    <?php elseif($element['element_type'] === 'textarea'): ?>
                                    <div class="mb-3">
                                        <label for="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" class="form-label fw-semibold">
                                            <i class="bi bi-journal-text me-2"></i><?= esc($element['label']) ?>
                                        </label>
                                        <textarea class="form-control" id="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" name="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" rows="3" 
                                            <?php if($element['required']): ?>required<?php endif; ?>
                                            placeholder="<?php if(!empty($element['placeholder'])): ?><?= esc($element['placeholder']) ?><?php else: ?><?= esc($element['label']) ?>...<?php endif; ?>"><?php if(isset($amaliah_data[strtolower(str_replace(' ', '_', $element['label']))])): ?><?= esc($amaliah_data[strtolower(str_replace(' ', '_', $element['label']))]) ?><?php endif; ?></textarea>
                                    </div>
                                    
                                    <?php else: // text input ?>
                                    <div class="mb-3">
                                        <label for="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" class="form-label fw-semibold">
                                            <i class="bi bi-fonts me-2"></i><?= esc($element['label']) ?>
                                        </label>
                                        <input type="text" class="form-control" id="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" name="<?= strtolower(str_replace(' ', '_', $element['label'])) ?>" 
                                            value="<?php if(isset($amaliah_data[strtolower(str_replace(' ', '_', $element['label']))])): ?><?= esc($amaliah_data[strtolower(str_replace(' ', '_', $element['label']))]) ?><?php endif; ?>" 
                                            <?php if($element['required']): ?>required<?php endif; ?>
                                            placeholder="<?php if(!empty($element['placeholder'])): ?><?= esc($element['placeholder']) ?><?php else: ?>Masukkan <?= esc(strtolower($element['label'])) ?>...<?php endif; ?>">
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if($element['required']): ?>
                                    <div class="text-danger small">* Wajib diisi</div>
                                    <?php endif; ?>
                                    
                                    <?php endforeach; // elements ?>
                                </div>
                                <?php endforeach; // categories ?>
                            </div>
                            <?php else: ?>
                            <!-- Legacy Form (for backward compatibility) -->
                            <form action="<?= base_url('siswa/amaliah/save') ?>" method="POST" id="amaliahForm">
                            <?= csrf_field() ?>
                            <input type="hidden" name="nis_siswa" value="<?= $siswa['nis'] ?>">
                            <input type="hidden" name="tanggal" value="<?= $id_tanggal ?>">
                            
                            <!-- Continue with legacy form content -->
                                <!-- Sholat Section -->
                                <div class="col-md-6 mb-4">
                                    <h6 class="mb-3 fw-bold" style="color: #667eea; border-bottom: 2px solid #667eea; padding-bottom: 8px;">
                                        <i class="bi bi-moon-stars me-2"></i>Sholat 5 Waktu
                                    </h6>
                                    
                                    <!-- Subuh -->
                                    <div class="mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-sunrise text-warning me-2"></i>Subuh
                                        </label>
                                        <div class="d-flex gap-4">
                                            <div class="form-check mr-3">
                                                <input class="form-check-input" type="radio" name="sholat_subuh" id="subuh_0" value="0">
                                                <label class="form-check-label ms-2" for="subuh_0">Tidak Sholat</label>
                                            </div>
                                            <div class="form-check mr-3">
                                                <input class="form-check-input" type="radio" name="sholat_subuh" id="subuh_1" value="1">
                                                <label class="form-check-label ms-2" for="subuh_1">Sholat Dirumah</label>
                                            </div>
                                            <div class="form-check mr-3">
                                                <input class="form-check-input" type="radio" name="sholat_subuh" id="subuh_2" value="2">
                                                <label class="form-check-label ms-2" for="subuh_2">Sholat di Masjid</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Dzuhur -->
                                    <div class="mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-sun text-warning me-2"></i>Dzuhur
                                        </label>
                                        <div class="d-flex gap-4">
                                            <div class="form-check mr-3">
                                                <input class="form-check-input" type="radio" name="sholat_dzuhur" id="dzuhur_0" value="0">
                                                <label class="form-check-label ms-2" for="dzuhur_0">Tidak Sholat</label>
                                            </div>
                                            <div class="form-check mr-3">
                                                <input class="form-check-input" type="radio" name="sholat_dzuhur" id="dzuhur_1" value="1">
                                                <label class="form-check-label ms-2" for="dzuhur_1">Sholat Dirumah</label>
                                            </div>
                                            <div class="form-check mr-3">
                                                <input class="form-check-input" type="radio" name="sholat_dzuhur" id="dzuhur_2" value="2">
                                                <label class="form-check-label ms-2" for="dzuhur_2">Sholat di Masjid</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Ashar -->
                                    <div class="mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-cloud-sun text-warning me-2"></i>Ashar
                                        </label>
                                        <div class="d-flex gap-4">
                                            <div class="form-check mr-3">
                                                <input class="form-check-input" type="radio" name="sholat_ashar" id="ashar_0" value="0">
                                                <label class="form-check-label ms-2" for="ashar_0">Tidak Sholat</label>
                                            </div>
                                            <div class="form-check mr-3">
                                                <input class="form-check-input" type="radio" name="sholat_ashar" id="ashar_1" value="1">
                                                <label class="form-check-label ms-2" for="ashar_1">Sholat Dirumah</label>
                                            </div>
                                            <div class="form-check mr-3">
                                                <input class="form-check-input" type="radio" name="sholat_ashar" id="ashar_2" value="2">
                                                <label class="form-check-label ms-2" for="ashar_2">Sholat di Masjid</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Maghrib -->
                                    <div class="mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-sunset text-warning me-2"></i>Maghrib
                                        </label>
                                        <div class="d-flex gap-4">
                                            <div class="form-check mr-3">
                                                <input class="form-check-input" type="radio" name="sholat_maghrib" id="maghrib_0" value="0">
                                                <label class="form-check-label ms-2" for="maghrib_0">Tidak Sholat</label>
                                            </div>
                                            <div class="form-check mr-3">
                                                <input class="form-check-input" type="radio" name="sholat_maghrib" id="maghrib_1" value="1">
                                                <label class="form-check-label ms-2" for="maghrib_1">Sholat Dirumah</label>
                                            </div>
                                            <div class="form-check mr-3">
                                                <input class="form-check-input" type="radio" name="sholat_maghrib" id="maghrib_2" value="2">
                                                <label class="form-check-label ms-2" for="maghrib_2">Sholat di Masjid</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Isya -->
                                    <div class="mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-moon text-primary me-2"></i>Isya
                                        </label>
                                        <div class="d-flex gap-4">
                                            <div class="form-check mr-3">
                                                <input class="form-check-input" type="radio" name="sholat_isya" id="isya_0" value="0">
                                                <label class="form-check-label ms-2" for="isya_0">Tidak Sholat</label>
                                            </div>
                                            <div class="form-check mr-3">
                                                <input class="form-check-input" type="radio" name="sholat_isya" id="isya_1" value="1">
                                                <label class="form-check-label ms-2" for="isya_1">Sholat Dirumah</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="sholat_isya" id="isya_2" value="2">
                                                <label class="form-check-label ms-2" for="isya_2">Sholat di Masjid</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sholat Sunnah -->
                                <div class="col-md-6 mb-4">
                                    <h6 class="mb-3 fw-bold" style="color: #667eea; border-bottom: 2px solid #667eea; padding-bottom: 8px;">
                                        <i class="bi bi-star me-2"></i>Sholat Sunnah
                                    </h6>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="qobliyah_shubuh" id="qobliyah_shubuh" value="1">
                                        <label class="form-check-label fw-semibold" for="qobliyah_shubuh">
                                            <i class="bi bi-circle text-info me-2"></i>Qobliyah Subuh
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="qobliyah_dzuhur" id="qobliyah_dzuhur" value="1">
                                        <label class="form-check-label fw-semibold" for="qobliyah_dzuhur">
                                            <i class="bi bi-circle text-info me-2"></i>Qobliyah Dzuhur
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="badiah_dzuhur" id="badiah_dzuhur" value="1">
                                        <label class="form-check-label fw-semibold" for="badiah_dzuhur">
                                            <i class="bi bi-circle text-info me-2"></i>Ba'diyah Dzuhur
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="badiah_magrib" id="badiah_magrib" value="1">
                                        <label class="form-check-label fw-semibold" for="badiah_magrib">
                                            <i class="bi bi-circle text-info me-2"></i>Ba'diyah Maghrib
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="badiah_isya" id="badiah_isya" value="1">
                                        <label class="form-check-label fw-semibold" for="badiah_isya">
                                            <i class="bi bi-circle text-info me-2"></i>Ba'diyah Isya
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="dhuha" id="dhuha" value="1">
                                        <label class="form-check-label fw-semibold" for="dhuha">
                                            <i class="bi bi-brightness-high text-warning me-2"></i>Dhuha
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="tarawih" id="tarawih" value="1">
                                        <label class="form-check-label fw-semibold" for="tarawih">
                                            <i class="bi bi-moon-stars text-primary me-2"></i>Tarawih
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="tahajud" id="tahajud" value="1">
                                        <label class="form-check-label fw-semibold" for="tahajud">
                                            <i class="bi bi-moon text-primary me-2"></i>Tahajud
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="witir" id="witir" value="1">
                                        <label class="form-check-label fw-semibold" for="witir">
                                            <i class="bi bi-stars text-warning me-2"></i>Witir
                                        </label>
                                    </div>
                                </div>

                                <!-- Other Activities -->
                                <div class="col-md-6 mb-4">
                                    <h6 class="mb-3 fw-bold" style="color: #667eea; border-bottom: 2px solid #667eea; padding-bottom: 8px;">
                                        <i class="bi bi-heart me-2"></i>Kegiatan Lainnya
                                    </h6>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="sahur" id="sahur" value="1">
                                        <label class="form-check-label fw-semibold" for="sahur">
                                            <i class="bi bi-cup-hot text-warning me-2"></i>Sahur
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="puasa_sehari" id="puasa_sehari" value="1">
                                        <label class="form-check-label fw-semibold" for="puasa_sehari">
                                            <i class="bi bi-circle text-info me-2"></i>Puasa Sehari
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="baca_quran" id="baca_quran" value="1">
                                        <label class="form-check-label fw-semibold" for="baca_quran">
                                            <i class="bi bi-book text-success me-2"></i>Baca Al-Quran
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="salam_ortu" id="salam_ortu" value="1">
                                        <label class="form-check-label fw-semibold" for="salam_ortu">
                                            <i class="bi bi-people text-primary me-2"></i>Salam Orang Tua
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="salam_guru" id="salam_guru" value="1">
                                        <label class="form-check-label fw-semibold" for="salam_guru">
                                            <i class="bi bi-person-badge text-primary me-2"></i>Salam Guru
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="belajar_dirumah" id="belajar_dirumah" value="1">
                                        <label class="form-check-label fw-semibold" for="belajar_dirumah">
                                            <i class="bi bi-house-heart text-success me-2"></i>Belajar di Rumah
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="bantu_ortu" id="bantu_ortu" value="1">
                                        <label class="form-check-label fw-semibold" for="bantu_ortu">
                                            <i class="bi bi-hand-thumbs-up text-warning me-2"></i>Bantu Orang Tua
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="infaq" id="infaq" value="1">
                                        <label class="form-check-label fw-semibold" for="infaq">
                                            <i class="bi bi-heart text-danger me-2"></i>Infaq/Sedekah
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3 p-3 rounded" style="background: #f8f9fa;">
                                        <input class="form-check-input" type="checkbox" name="dengar_ceramah" id="dengar_ceramah" value="1">
                                        <label class="form-check-label fw-semibold" for="dengar_ceramah">
                                            <i class="bi bi-headphones text-info me-2"></i>Dengar Ceramah
                                        </label>
                                    </div>
                                </div>

                                <!-- Notes Section -->
                                <div class="col-md-6 mb-4">
                                    <h6 class="mb-3 fw-bold" style="color: #667eea; border-bottom: 2px solid #667eea; padding-bottom: 8px;">
                                        <i class="bi bi-journal-text me-2"></i>Catatan
                                    </h6>
                                    
                                    <div class="mb-3">
                                        <label for="isi_ceramah" class="form-label fw-semibold">
                                            <i class="bi bi-mic me-2"></i>Isi Ceramah (Opsional)
                                        </label>
                                        <textarea class="form-control" id="isi_ceramah" name="isi_ceramah" rows="3" placeholder="Tulis ringkasan ceramah yang didengar..."></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="catatan" class="form-label fw-semibold">
                                            <i class="bi bi-pencil-square me-2"></i>Catatan Umum (Opsional)
                                        </label>
                                        <textarea class="form-control" id="catatan" name="catatan" rows="4" placeholder="Tulis catatan atau refleksi hari ini..."></textarea>
                                    </div>
                                </div>
                            </div>
                            <?php endif; // End of conditional form rendering ?>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-lg text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    Simpan Kegiatan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }
    
    .form-check-input {
        width: 1.5em;
        height: 1.5em;
        margin-top: 0.1em;
    }
    
    .form-check-label {
        margin-left: 0.5em;
        cursor: pointer;
    }
    
    .form-check {
        transition: all 0.3s ease;
    }
    
    .form-check:hover {
        background: #e9ecef !important;
        transform: translateY(-2px);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .avatar-circle {
        transition: transform 0.3s ease;
    }
    
    .avatar-circle:hover {
        transform: scale(1.1);
    }
</style>
