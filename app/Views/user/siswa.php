<?= $this->extend('layoutuser/index') ?>

<?= $this->section('title') ?>
Student
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <div class="page-wrapper">
        <div class="page-body">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><?= $title ?></h5>
                    <div class="card-header-right d-flex align-items-center">
                        <!-- Tombol Tambah -->
                        <button type="button" class="btn btn-sm btn-primary mr-2" 
                                data-toggle="modal" data-target="#modalTambah">
                            <i class="fa fa-plus"></i> Tambah
                        </button>

                        <!-- Form Pencarian -->
                        <form class="d-flex me-2" onsubmit="return false;">
                            <input type="text" id="searchInput" class="form-control form-control-sm" 
                                placeholder="Cari..." style="width: 180px;">
                        </form>

                        <!-- Card Option -->
                        <ul class="list-unstyled card-option mb-0">
                            <li><i class="fa fa-wrench open-card-option"></i></li>
                            <li><i class="fa fa-window-maximize full-card"></i></li>
                            <li><i class="fa fa-minus minimize-card"></i></li>
                            <li><i class="fa fa-refresh reload-card"></i></li>
                            <li><i class="fa fa-trash close-card"></i></li>
                        </ul>
                    </div>
                </div>
                <div class="card-block table-border-style">
                    <div class="table-responsive">
                        <table class="table" id="myTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>NIS</th>
                                    <th>Student Name</th>
                                    <th>Alamat</th>
                                    <th>Branch</th>
                                    <th>Class</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr id="data-loader">
                                    <td colspan="3" class="text-center">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="pagination" class="d-flex justify-content-center mt-3"></div>
                    <div id="data-info" class="text-center mt-2 text-muted"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahLabel">Tambah Data</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="student_name" class="form-label">Student Name</label>
                                <input type="text" class="form-control" id="student_name" name="student_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="branch" class="form-label">Branch</label>
                                <select name="branch" id="branch" class="form-control">
                                    <option value="">--Choose One--</option>
                                    <?php foreach($branch as $k) :?>
                                        <option value="<?= $k['id']?>"><?=  $k['nama_branch'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                             <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea name="address" id="address" class="form-control"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="tgl_lahir" class="form-label">Date Of Birth</label>
                                <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nis" class="form-label">NIS</label>
                                <input type="text" class="form-control" id="nis" name="nis" required>
                            </div>
                            <div class="mb-3">
                                <label for="class" class="form-label">Class</label>
                                <select name="class" id="class" class="form-control">
                                    <option value="">--Choose One--</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="gender" class="form-label">Gender</label>
                                <select name="gender" id="gender" class="form-control">
                                    <option value="">--Choose One--</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="button" onclick="save()" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-labelledby="modalEditLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditLabel">Edit Data</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="id">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="student_namee" class="form-label">Student Name</label>
                                <input type="text" class="form-control" id="student_namee" name="student_namee" required>
                            </div>
                            <div class="mb-3">
                                <label for="branche" class="form-label">Branch</label>
                                <select name="branche" id="branche" class="form-control">
                                    <option value="">--Choose One--</option>
                                    <?php foreach($branch as $k) :?>
                                        <option value="<?= $k['id']?>"><?=  $k['nama_branch'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                             <div class="mb-3">
                                <label for="addresse" class="form-label">Address</label>
                                <textarea name="addresse" id="addresse" class="form-control"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="tgl_lahire" class="form-label">Date Of Birth</label>
                                <input type="date" class="form-control" id="tgl_lahire" name="tgl_lahire" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nise" class="form-label">NIS</label>
                                <input type="text" class="form-control" id="nise" name="nise" required>
                            </div>
                            <div class="mb-3">
                                <label for="classe" class="form-label">Class</label>
                                <select name="classe" id="classe" class="form-control">
                                    <option value="">--Choose One--</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="gendere" class="form-label">Gender</label>
                                <select name="gendere" id="gendere" class="form-control">
                                    <option value="">--Choose One--</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="button" onclick="update()" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            data();
            $("#branch").change(function(){
                var branchId = $(this).val();
                if(branchId != ""){
                    $.ajax({
                        url: "<?= BASEURLKU ?>admin/kelas/bybranch", // Controller tujuan
                        type: "POST",
                        data: {id: branchId},
                        dataType: "json",
                        success: function(res){
                            let response = res.data;
                            $("#class").empty(); // kosongkan dulu
                            $("#class").append('<option value="">--Choose One--</option>');
                            $.each(response, function(index, item){
                                $("#class").append('<option value="'+item.id+'">'+item.name_class+'</option>');
                            });
                        }
                    });
                }else{
                    $("#class").empty();
                    $("#class").append('<option value="">--Choose One--</option>');
                }
            });
        });
        let rowsPerPage = 5;
        function data(){
            $.ajax({
                url: "<?= BASEURLKU ?>admin/siswa/data",
                method: "GET",
                dataType: "html", // karena server kirim HTML
                success: function(response) {
                    $('#data-loader').remove();
                    $('#myTable tbody').html(response);
                    renderPagination();
                },
                error: function() {
                    $('#data-loader').html('<td colspan="4" class="text-center text-danger">Gagal memuat data</td>');
                }
            });
        }
        function renderPagination() {
            let rows = $("#myTable tbody tr:visible"); // hanya hitung yg masih tampil
            let totalRows = rows.length;
            let totalPages = Math.ceil(totalRows / rowsPerPage);

            // buat tombol pagination
            let pagination = `<ul class="pagination">`;
            for (let i = 1; i <= totalPages; i++) {
                pagination += `
                    <li class="page-item" id="page-${i}">
                        <a href="javascript:void(0)" class="page-link" onclick="showPage(${i})">${i}</a>
                    </li>`;
            }
            pagination += `</ul>`;

            $("#pagination").html(pagination);

            // tampilkan halaman pertama
            showPage(1);

            // tampilkan jumlah data
            $("#data-info").text("Total data: " + totalRows);
        }

        function showPage(page) {
            let rows = $("#myTable tbody tr");
            let start = (page - 1) * rowsPerPage;
            let end = start + rowsPerPage;

            rows.hide(); // sembunyikan semua baris
            rows.slice(start, end).show(); // tampilkan sesuai halaman

            // aktifkan pagination
            $(".page-item").removeClass("active");
            $(`#page-${page}`).addClass("active");
        }

        $(document).ready(function () {
            $("#searchInput").on("keyup", function () {
                var value = $(this).val().toLowerCase();
                $("#myTable tbody tr").filter(function () {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
        });

        function save(){
            let nama = $('#student_name').val();
            let kelas = $('#class').val();
            let address = $('#address').val();
            let tgl_lahir = $('#tgl_lahir').val();
            let nis = $('#nis').val();
            let gender = $('#gender').val();

            if(!nama || !kelas || !address || !tgl_lahir || !nis || !gender){
                toastr.info('Input ada yang kosong');
                return;
            }

            $.ajax({
                url: '<?= BASEURLKU ?>admin/siswa/save',
                type: 'POST',
                data: {
                    nama: nama,
                    kelas: kelas,
                    address: address,
                    tgl_lahir: tgl_lahir,
                    nis: nis,
                    gender: gender
                },
                success: function(res){
                    if(res.status == 001){
                        toastr.success(res.message);
                        data();
                        reset()
                        $('#modalTambah').modal('hide');
                    } else{
                        toastr.error(res.message);
                        reset()
                        $('#modalTambah').modal('hide');
                    }
                }, error: function (xhr) {
                    console.error(xhr.responseText);
                }
            })
        }

        function edit(id){
            $.ajax({
                url: "<?= BASEURLKU ?>admin/siswa/edit",
                type: 'POST',
                data: {
                    id: id,
                },
                success: function(res){
                    let data = res.data;
                    // console.log(data);
                    if(res.status == 001){
                        loadSiswa(data.id_class);
                        $('#id').val(id);
                        $('#student_namee').val(data.name_student);
                        $('#addresse').val(data.alamat);
                        $('#tgl_lahire').val(data.tanggal_lahir);
                        $('#nise').val(data.nis);
                        $('#gendere').val(data.gender).change();
                        $('#modalEdit').modal('show');
                        return;
                    } else{
                        toastr.error(res.message);
                        return;
                    }
                }, error: function (xhr) {
                    console.error(xhr.responseText);
                }
            })
        }

        function loadSiswa(id_class) {
            $.ajax({
                url: '<?= BASEURLKU ?>admin/siswa/getbranch',
                type: 'POST',
                data: { id: id_class },
                dataType: 'json',
                success: function (res) {
                    let kelas = res.data;
                    if (kelas) {
                        // Pasang event dulu
                        $("#branche").off('change').on('change', function(){
                            var branchId = $(this).val();
                            if(branchId != ""){
                                $.ajax({
                                    url: "<?= BASEURLKU ?>admin/kelas/bybranch",
                                    type: "POST",
                                    data: {id: branchId},
                                    dataType: "json",
                                    success: function(res){
                                        let response = res.data;
                                        $("#classe").empty();
                                        $("#classe").append('<option value="">--Choose One--</option>');
                                        $.each(response, function(index, item){
                                            $("#classe").append('<option value="'+item.id+'">'+item.name_class+'</option>');
                                        });
                                        // pilih kelas siswa
                                        $('#classe').val(id_class);
                                    }
                                });
                            }else{
                                $("#classe").empty().append('<option value="">--Choose One--</option>');
                            }
                        });

                        // Baru trigger setelah event terpasang
                        $('#branche').val(kelas.id_branch).trigger('change');
                    }
                }
            });
        }

        function reset() {
            $('#student_name, #class, #address, #tgl_lahir, #nis, #gender, #branch').val('');
        }

        function update(){
            let id = $('#id').val();
            let nama = $('#student_namee').val();
            let address = $('#addresse').val();
            let tgl_lahir = $('#tgl_lahire').val();
            let nis = $('#nise').val();
            let gender = $('#gendere').val();
            let kelas = $('#classe').val();

            if(!nama || !id || !address || !tgl_lahir || !nis || !gender || !kelas){
                toastr.info('Input Masih Kosong');
                return;
            }

            $.ajax({
                url: "<?= BASEURLKU ?>admin/siswa/update",
                type: 'POST',
                data: {
                    id: id,
                    nama: nama,
                    address: address,
                    tgl_lahir: tgl_lahir,
                    nis: nis,
                    gender: gender,
                    kelas: kelas
                },
                success: function (res) {
                    if(res.status == 001){
                        toastr.success(res.message);
                        data();
                        $('#modalEdit').modal('hide');
                    } else {
                        toastr.error(res.message);
                        $('#modalEdit').modal('hide');
                    }
                }, error: function (xhr) {
                    console.error(xhr.responseText);
                }
            })
        }

        function hapus(id, konfirmasi = false){
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data yang sudah dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "<?= BASEURLKU ?>admin/siswa/hapus",
                        type: 'POST',
                        data: {
                            id: id
                        },
                        success: function(res){
                            if(res.status == 001){
                                toastr.success(res.message);
                                toastr.clear();
                                data();
                            } else {
                                toastr.error(res.message);
                            }
                        }, error: function (xhr) {
                            console.error(xhr.responseText);
                        }
                    })
                }
            });
        }
    </script>
<?= $this->endSection() ?>