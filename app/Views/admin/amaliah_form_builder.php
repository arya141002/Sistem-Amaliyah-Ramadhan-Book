<?= $this->extend('layoutuser/index'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Form Builder - Amaliah Ramadhan</h4>
                    <h6 class="card-subtitle">Buat dan kelola form amaliah ramadhan sesuai kebutuhan</h6>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Tambah Elemen Form</h5>
                                </div>
                                <div class="card-body">
                                    <form id="addElementForm">
                                        <div class="form-group">
                                            <label>Jenis Elemen</label>
                                            <select class="form-control" name="element_type" id="element_type" required>
                                                <option value="">Pilih Jenis Elemen</option>
                                                <option value="text">Input Teks</option>
                                                <option value="textarea">Area Teks</option>
                                                <option value="checkbox">Kotak Centang</option>
                                                <option value="radio">Pilihan Tunggal</option>
                                                <option value="select">Pilihan Ganda</option>
                                                <option value="number">Input Angka</option>
                                                <option value="date">Tanggal</option>
                                                <option value="boolean">Ya/Tidak</option>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Kategori</label>
                                            <select class="form-control" name="category" id="element_category" required>
                                                <option value="">Pilih Kategori</option>
                                                <option value="sholat_5_waktu">Sholat 5 Waktu</option>
                                                <option value="sholat_sunnah">Sholat Sunnah</option>
                                                <option value="kegiatan_lainnya">Kegiatan Lainnya</option>
                                                <option value="catatan">Catatan</option>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Label Elemen</label>
                                            <input type="text" class="form-control" name="label" placeholder="Masukkan label elemen" required>
                                        </div>
                                        
                                        <div class="form-group" id="placeholderContainer" style="display: none;">
                                            <label>Placeholder</label>
                                            <input type="text" class="form-control" name="placeholder" placeholder="Masukkan placeholder untuk input">
                                            <small class="form-text text-muted">Placeholder akan muncul sebagai teks petunjuk di dalam input field</small>
                                        </div>
                                        
                                        <div class="form-group" id="optionsContainer" style="display: none;">
                                            <label>Opsi (pisahkan dengan enter)</label>
                                            <textarea class="form-control" name="options" rows="4" placeholder="Opsi 1&#10;Opsi 2&#10;Opsi 3"></textarea>
                                            <small class="form-text text-muted">Gunakan enter untuk memisahkan opsi</small>
                                        </div>
                                        
                                        <div class="form-group form-check">
                                            <input type="checkbox" class="form-check-input" id="requiredCheck" name="required" value="1">
                                            <label class="form-check-label" for="requiredCheck">Wajib Diisi</label>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary">Tambahkan Elemen</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Elemen Form Saat Ini</h5>
                                    <small>Drag & drop untuk mengatur urutan</small>
                                </div>
                                <div class="card-body">
                                    <div id="formElementsList">
                                        <!-- Elements will be loaded here -->
                                        <?php if (!empty($formElements)): ?>
                                            <?php foreach ($formElements as $element): ?>
                                                <div class="form-element-item" data-id="<?= $element['id'] ?>">
                                                    <div class="card mb-2">
                                                        <div class="card-body">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <div>
                                                                    <strong><?= htmlspecialchars($element['label']) ?></strong>
                                                                    <br>
                                                                    <small class="text-muted"><?= ucfirst(str_replace('_', ' ', $element['element_type'])) ?>
                                                                        <?php if ($element['required']): ?>
                                                                            <span class="badge badge-danger">Wajib</span>
                                                                        <?php endif; ?>
                                                                        <?php if (in_array($element['element_type'], ['text', 'textarea', 'number']) && !empty($element['placeholder'])): ?>
                                                                            <br><span class="badge badge-info">Placeholder: <?= htmlspecialchars($element['placeholder']) ?></span>
                                                                        <?php endif; ?>
                                                                    </small>
                                                                </div>
                                                                <div>
                                                                    <button class="btn btn-sm btn-danger delete-element" data-id="<?= $element['id'] ?>">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            
                                                            <?php if ($element['options']): ?>
                                                                <div class="mt-2">
                                                                    <small class="text-muted">
                                                                        <?php 
                                                                            $categories = [
                                                                                'sholat_5_waktu' => 'Sholat 5 Waktu',
                                                                                'sholat_sunnah' => 'Sholat Sunnah',
                                                                                'kegiatan_lainnya' => 'Kegiatan Lainnya',
                                                                                'catatan' => 'Catatan'
                                                                            ];
                                                                            echo isset($element['category']) && isset($categories[$element['category']]) ? $categories[$element['category']] . ' • ' : '';
                                                                        ?>
                                                                        Opsi: <?= implode(', ', json_decode($element['options'], true)) ?>
                                                                    </small>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <div class="text-center py-4 text-muted">
                                                <i class="fa fa-inbox fa-2x mb-2"></i>
                                                <p>Belum ada elemen form. Tambahkan elemen menggunakan panel di sebelah kiri.</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <button id="saveOrderBtn" class="btn btn-success">
                                            <i class="fa fa-save"></i> Simpan Urutan
                                        </button>
                                        <button id="previewFormBtn" class="btn btn-info">
                                            <i class="fa fa-eye"></i> Pratinjau Form
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pratinjau Form Amaliah</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="previewForm">
                    <div id="previewFormContent">
                        <!-- Preview form will be loaded here -->
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Show options container when certain element types are selected
    $('#element_type').change(function() {
        var elementType = $(this).val();
        if ($.inArray(elementType, ['radio', 'select', 'checkbox']) !== -1) {
            $('#optionsContainer').show();
        } else {
            $('#optionsContainer').hide();
        }
        
        // Show placeholder container only for text, textarea, and number elements
        if ($.inArray(elementType, ['text', 'textarea', 'number']) !== -1) {
            $('#placeholderContainer').show();
        } else {
            $('#placeholderContainer').hide();
        }
    });
    
    // Add element form submission
    $('#addElementForm').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '<?= site_url("amaliah-form-builder/save-element") ?>',
            type: 'POST',
            data: $(this).serialize() + '&category=' + $('#element_category').val(),
            dataType: 'json',
            beforeSend: function() {
                $('button[type="submit"]').prop('disabled', true).text('Menyimpan...');
            },
            success: function(response) {
                if (response.status === 'success') {
                    toastr.success(response.message);
                    $('#addElementForm')[0].reset();
                    loadFormElements(); // Reload elements
                } else {
                    toastr.error(response.message);
                }
            },
            error: function() {
                toastr.error('Terjadi kesalahan saat menyimpan elemen');
            },
            complete: function() {
                $('button[type="submit"]').prop('disabled', false).text('Tambahkan Elemen');
            }
        });
    });
    
    // Load form elements
    function loadFormElements() {
        $.get('<?= site_url("amaliah-form-builder/get-elements") ?>', function(elements) {
            var html = '';
            if (elements.length > 0) {
                $.each(elements, function(index, element) {
                    html += '<div class="form-element-item" data-id="' + element.id + '">';
                    html += '<div class="card mb-2">';
                    html += '<div class="card-body">';
                    html += '<div class="d-flex justify-content-between align-items-center">';
                    html += '<div>';
                    html += '<strong>' + element.label + '</strong>';
                    html += '<br>';
                    html += '<small class="text-muted">';
                    
                    // Add category if exists
                    var categories = {
                        'sholat_5_waktu': 'Sholat 5 Waktu',
                        'sholat_sunnah': 'Sholat Sunnah',
                        'kegiatan_lainnya': 'Kegiatan Lainnya',
                        'catatan': 'Catatan'
                    };
                    
                    if (element.category && categories[element.category]) {
                        html += categories[element.category] + ' • ';
                    }
                    
                    html += element.element_type.replace('_', ' ') + ' ';
                    if (element.required == 1) {
                        html += '<span class="badge badge-danger">Wajib</span>';
                    }
                    if ($.inArray(element.element_type, ['text', 'textarea', 'number']) !== -1 && element.placeholder) {
                        html += '<br><span class="badge badge-info">Placeholder: ' + element.placeholder + '</span>';
                    }
                    html += '</small>';
                    html += '</div>';
                    html += '<div>';
                    html += '<button class="btn btn-sm btn-danger delete-element" data-id="' + element.id + '">';
                    html += '<i class="fa fa-trash"></i>';
                    html += '</button>';
                    html += '</div>';
                    html += '</div>';
                    
                    if (element.options) {
                        var options = JSON.parse(element.options);
                        html += '<div class="mt-2">';
                        html += '<small class="text-muted">Opsi: ' + options.join(', ') + '</small>';
                        html += '</div>';
                    }
                    
                    html += '</div>';
                    html += '</div>';
                    html += '</div>';
                });
            } else {
                html = '<div class="text-center py-4 text-muted">';
                html += '<i class="fa fa-inbox fa-2x mb-2"></i>';
                html += '<p>Belum ada elemen form. Tambahkan elemen menggunakan panel di sebelah kiri.</p>';
                html += '</div>';
            }
            
            $('#formElementsList').html(html);
        });
    }
    
    // Delete element
    $(document).on('click', '.delete-element', function() {
        var id = $(this).data('id');
        
        if (confirm('Apakah Anda yakin ingin menghapus elemen ini?')) {
            $.ajax({
                url: '<?= site_url("amaliah-form-builder/delete-element/") ?>' + id,
                type: 'POST', // Using POST to work with CI routes
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        toastr.success(response.message);
                        loadFormElements(); // Reload elements
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function() {
                    toastr.error('Terjadi kesalahan saat menghapus elemen');
                }
            });
        }
    });
    
    // Make elements sortable
    $('#formElementsList').sortable({
        animation: 150,
        ghostClass: 'bg-light',
        dragClass: 'shadow',
        onEnd: function(evt) {
            // Element was dropped, update order
            updateOrder();
        }
    });
    
    // Update order function
    function updateOrder() {
        var elements = [];
        $('.form-element-item').each(function(index) {
            elements.push($(this).data('id'));
        });
        
        if (elements.length > 0) {
            $.ajax({
                url: '<?= site_url("amaliah-form-builder/update-order") ?>',
                type: 'POST',
                data: {elements: elements},
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function() {
                    toastr.error('Terjadi kesalahan saat memperbarui urutan');
                }
            });
        }
    }
    
    // Save order button
    $('#saveOrderBtn').click(function() {
        updateOrder();
    });
    
    // Preview form
    $('#previewFormBtn').click(function() {
        $.get('<?= site_url("amaliah-form-builder/get-elements") ?>', function(elements) {
            var html = '';
            if (elements.length > 0) {
                $.each(elements, function(index, element) {
                    html += '<div class="form-group mb-4">';
                    html += '<label>' + element.label + (element.required == 1 ? ' <span class="text-danger">*</span>' : '') + '</label>';
                    
                    switch(element.element_type) {
                        case 'text':
                            var placeholder = element.placeholder || 'Masukkan ' + element.label;
                            html += '<input type="text" class="form-control" placeholder="' + placeholder + '">';
                            break;
                        case 'textarea':
                            var placeholder = element.placeholder || 'Masukkan ' + element.label;
                            html += '<textarea class="form-control" rows="3" placeholder="' + placeholder + '"></textarea>';
                            break;
                        case 'number':
                            var placeholder = element.placeholder || 'Masukkan ' + element.label;
                            html += '<input type="number" class="form-control" placeholder="' + placeholder + '">';
                            break;
                        case 'date':
                            html += '<input type="date" class="form-control">';
                            break;
                        case 'boolean':
                            html += '<div class="form-check">';
                            html += '<input class="form-check-input" type="radio" name="elem_' + element.id + '" id="elem_' + element.id + '_ya" value="ya">';
                            html += '<label class="form-check-label" for="elem_' + element.id + '_ya">Ya</label>';
                            html += '</div>';
                            html += '<div class="form-check">';
                            html += '<input class="form-check-input" type="radio" name="elem_' + element.id + '" id="elem_' + element.id + '_tidak" value="tidak">';
                            html += '<label class="form-check-label" for="elem_' + element.id + '_tidak">Tidak</label>';
                            html += '</div>';
                            break;
                        case 'select':
                            html += '<select class="form-control">';
                            html += '<option value="">Pilih ' + element.label + '</option>';
                            if (element.options) {
                                var options = JSON.parse(element.options);
                                $.each(options, function(optIndex, optValue) {
                                    html += '<option value="' + optValue.toLowerCase().replace(/\s+/g, '_') + '">' + optValue + '</option>';
                                });
                            }
                            html += '</select>';
                            break;
                        case 'radio':
                            if (element.options) {
                                var options = JSON.parse(element.options);
                                $.each(options, function(optIndex, optValue) {
                                    html += '<div class="form-check">';
                                    html += '<input class="form-check-input" type="radio" name="elem_' + element.id + '" id="elem_' + element.id + '_' + optIndex + '" value="' + optValue.toLowerCase().replace(/\s+/g, '_') + '">';
                                    html += '<label class="form-check-label" for="elem_' + element.id + '_' + optIndex + '">' + optValue + '</label>';
                                    html += '</div>';
                                });
                            }
                            break;
                        case 'checkbox':
                            if (element.options) {
                                var options = JSON.parse(element.options);
                                $.each(options, function(optIndex, optValue) {
                                    html += '<div class="form-check">';
                                    html += '<input class="form-check-input" type="checkbox" value="' + optValue.toLowerCase().replace(/\s+/g, '_') + '" id="elem_' + element.id + '_' + optIndex + '">';
                                    html += '<label class="form-check-label" for="elem_' + element.id + '_' + optIndex + '">' + optValue + '</label>';
                                    html += '</div>';
                                });
                            }
                            break;
                    }
                    
                    html += '</div>';
                });
                
                html += '<div class="form-group">';
                html += '<button type="button" class="btn btn-success">Simpan Data</button>';
                html += '<button type="button" class="btn btn-secondary ml-2" data-dismiss="modal">Batal</button>';
                html += '</div>';
            } else {
                html = '<div class="text-center py-4 text-muted">';
                html += '<i class="fa fa-inbox fa-2x mb-2"></i>';
                html += '<p>Belum ada elemen form untuk ditampilkan.</p>';
                html += '</div>';
            }
            
            $('#previewFormContent').html(html);
            $('#previewModal').modal('show');
        });
    });
});
</script>

<?= $this->endSection(); ?>