<?= $this->extend('layoutuser/index') ?>

<?= $this->section('title') ?>
Teacher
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
                                    <th>Nama Teacher</th>
                                    <th>Address</th>
                                    <th>Branch</th>
                                    <th>Guru Kelas</th>
                                    <th>No. Telp</th>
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
                                <label for="name_teacher" class="form-label">Teacher Name</label>
                                <input type="text" class="form-control" id="name_teacher" name="name_teacher" required>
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
                                <label for="username" class="form-label">Username</label>
                                <input type="text" name="username" id="username" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="gender" class="form-label">Gender</label>
                                <select name="gender" id="gender" class="form-control">
                                    <option value="">--Choose One--</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="class" class="form-label">Classroom Teacher</label>
                                <select name="class" id="class" class="form-control">
                                    <option value="">--Choose One--</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="no_hp" class="form-label">No. Telp/WA</label>
                                <input type="number" name="no_hp" id="no_hp" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control">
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
                    <h5 class="modal-title" id="modalEditLabel">Tambah Data</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <input type="hidden" name="id" id="id">
                            <div class="mb-3">
                                <label for="name_teachere" class="form-label">Teacher Name</label>
                                <input type="text" class="form-control" id="name_teachere" name="name_teachere" required>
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
                                <label for="usernamee" class="form-label">Username</label>
                                <input type="text" name="usernamee" id="usernamee" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="gendere" class="form-label">Gender</label>
                                <select name="gendere" id="gendere" class="form-control">
                                    <option value="">--Choose One--</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="classe" class="form-label">Classroom Teacher</label>
                                <select name="classe" id="classe" class="form-control">
                                    <option value="">--Choose One--</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="no_hpe" class="form-label">No. Telp/WA</label>
                                <input type="number" name="no_hpe" id="no_hpe" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="emaile" class="form-label">Email</label>
                                <input type="email" name="emaile" id="emaile" class="form-control">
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

        function loadClass(branchId, target, selectedClass = null) {
            $.ajax({
                url: "<?= BASEURLKU ?>admin/kelas/bybranch",
                type: "POST",
                data: { id: branchId },
                dataType: "json",
                success: function (res) {
                    let response = res.data;
                    $(target).empty();
                    $(target).append('<option value="">--Choose One--</option>');
                    $.each(response, function (index, item) {
                        $(target).append('<option value="' + item.id + '">' + item.name_class + '</option>');
                    });

                    if (selectedClass) {
                        $(target).val(selectedClass).change();
                    }
                }
            });
        }

        let rowsPerPage = 10;
        function data(){
            $.ajax({
                url: "<?= BASEURLKU ?>admin/guru/data",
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
            let rows = $("#myTable tbody tr:visible:not(.no-data)"); 
            let totalRows = rows.length;

            if (totalRows === 0) {
                $("#data-info").text("Menampilkan 0 data");
                $(".pagination").hide();
                return;
            } else {
                $(".pagination").show();
            }

            let start = (page - 1) * rowsPerPage;
            let end = start + rowsPerPage;

            rows.hide();
            rows.slice(start, end).show();

            // aktifkan pagination
            $(".page-item").removeClass("active");
            $(`#page-${page}`).addClass("active");

            // info range data
            let from = start + 1;
            let to = end > totalRows ? totalRows : end;
            $("#data-info").text(`Menampilkan ${from}–${to} dari ${totalRows} data`);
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
            let nama = $('#name_teacher').val();
            let gender = $('#gender').val();
            let branch = $('#branch').val();
            let kelas = $('#class').val();
            let address = $('#address').val();
            let no_hp = $('#no_hp').val();
            let email = $('#email').val();
            let username = $('#username').val();

            if(!nama || !gender || !branch || !kelas || !address || !no_hp || !email || !username){
                toastr.info('Input Ada Yang Kosong');
                return;
            }
            $.ajax({
                url: '<?= BASEURLKU ?>admin/guru/save',
                type: 'POST',
                data: {
                    nama: nama,
                    gender: gender,
                    branch: branch,
                    kelas: kelas,
                    address: address,
                    no_hp: no_hp,
                    email: email,
                    username: username
                },
                success: function(res){
                    if(res.status == '001'){
                        toastr.success(res.message);
                        data();
                        reset()
                        $('#modalTambah').modal('hide');
                        return;
                    } else{
                        toastr.error(res.message);
                        reset()
                        $('#modalTambah').modal('hide');
                        return;
                    }
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                }
            })
        }

        function reset() {
            $('#name_teacher, #gender, #branch, #class, #address, #no_hp, #email, #username').val('');
        }

        function edit(id){
            $.ajax({
                url: '<?= BASEURLKU ?>admin/guru/edit',
                type: 'POST',
                data: {
                    id: id
                },
                success: function(res){
                    let data = res.data;
                    if(res.status == 'success'){
                        $('#id').val(id);
                        $('#name_teachere').val(data.nama_lengkap);
                        $('#addresse').val(data.alamat);
                        $('#usernamee').val(data.username);
                        $('#gendere').val(data.jenis_kelamin).change();
                        $('#branche').val(data.branch).change();
                        $('#no_hpe').val(data.no_hp);
                        $('#emaile').val(data.email);

                        // Set branch first, then load classes
                        $('#branche').val(data.branch);
                        
                        // Load classes for the selected branch
                        loadClass(data.branch, "#classe", data.kelas);
                        
                        $('#modalEdit').modal('show');
                    } else {
                        toastr.error('Data Tidak Ditemukan');
                        return;
                    }
                }, error: function (xhr) {
                    console.error(xhr.responseText);
                    toastr.error('Gagal mengambil data guru');
                }
            })
        }

        function update(){
            let id = $('#id').val();
            let nama = $('#name_teachere').val();
            let branch = $('#branche').val();
            let address = $('#addresse').val();
            let username = $('#usernamee').val();
            let gender = $('#gendere').val();
            let no_hp = $('#no_hpe').val();
            let email = $('#emaile').val();
            let kelas = $('#classe').val();

            // Send data without strict validation
            $.ajax({
                url: '<?= BASEURLKU ?>admin/guru/update',
                type: 'POST',
                data: {
                    id: id,
                    nama: nama,
                    branch: branch,
                    address: address,
                    username: username,
                    gender: gender,
                    no_hp: no_hp,
                    email: email,
                    kelas: kelas
                },
                success: function(res){
                    if(res.status == 'success'){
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
                        url: "<?= BASEURLKU ?>admin/guru/hapus",
                        type: 'POST',
                        data: {
                            id: id
                        },
                        success: function(res){
                            if(res.status == '001'){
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