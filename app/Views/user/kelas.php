<?= $this->extend('layoutuser/index') ?>

<?= $this->section('title') ?>
Class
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
                                    <th>Class</th>
                                    <th>Branch</th>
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
                    <div class="mb-3">
                        <label for="branch" class="form-label">Nama Branch</label>
                        <select name="branch" id="branch" class="form-control">
                            <option value="">-- Choose One --</option>
                            <?php foreach($branch as $b): ?>
                                <option value="<?= $b['id'] ?>"><?= $b['nama_branch'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="kelas" class="form-label">Kelas</label>
                        <input type="text" class="form-control" id="kelas" name="kelas" required>
                    </div>
                    <div class="mb-3">
                        <label for="tingkat" class="form-label">Tingkat</label>
                        <select class="form-control" id="tingkat" name="tingkat" required>
                            <option value="">-- Pilih Tingkat --</option>
                            <option value="playgroup">Playgroup</option>
                            <option value="kindergarten1">Kindergarten 1</option>
                            <option value="kindergarten2">Kindergarten 2</option>
                            <option value="1">Kelas 1</option>
                            <option value="2">Kelas 2</option>
                            <option value="3">Kelas 3</option>
                            <option value="4">Kelas 4</option>
                            <option value="5">Kelas 5</option>
                            <option value="6">Kelas 6</option>
                            <option value="7">Kelas 7</option>
                            <option value="8">Kelas 8</option>
                            <option value="9">Kelas 9</option>
                            <option value="10">Kelas 10</option>
                            <option value="11">Kelas 11</option>
                            <option value="12">Kelas 12</option>
                        </select>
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
                    <input type="hidden" name="id" id="id">
                    <div class="mb-3">
                        <label for="branche" class="form-label">Nama Branch</label>
                        <select name="branche" id="branche" class="form-control">
                            <option value="">-- Choose One --</option>
                            <?php foreach($branch as $b): ?>
                                <option value="<?= $b['id'] ?>"><?= $b['nama_branch'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="kelase" class="form-label">Kelas</label>
                        <input type="text" class="form-control" id="kelase" name="kelase" required>
                    </div>
                    <div class="mb-3">
                        <label for="tingkate" class="form-label">Tingkat</label>
                        <select class="form-control" id="tingkate" name="tingkate" required>
                            <option value="">-- Pilih Tingkat --</option>
                            <option value="playgroup">Playgroup</option>
                            <option value="kindergarten1">Kindergarten 1</option>
                            <option value="kindergarten2">Kindergarten 2</option>
                            <option value="1">Kelas 1</option>
                            <option value="2">Kelas 2</option>
                            <option value="3">Kelas 3</option>
                            <option value="4">Kelas 4</option>
                            <option value="5">Kelas 5</option>
                            <option value="6">Kelas 6</option>
                            <option value="7">Kelas 7</option>
                            <option value="8">Kelas 8</option>
                            <option value="9">Kelas 9</option>
                            <option value="10">Kelas 10</option>
                            <option value="11">Kelas 11</option>
                            <option value="12">Kelas 12</option>
                        </select>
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
        });
        let rowsPerPage = 5;
        function data(){
            $.ajax({
                url: "<?= BASEURLKU ?>admin/kelas/data",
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
            let branch = $('#branch').val();
            let kelas = $('#kelas').val();
            let tingkat = $('#tingkat').val();

            if(!branch || !kelas || !tingkat){
                toastr.error('Input ada yang kosong');
            }

            $.ajax({
                url: '<?= BASEURLKU ?>admin/kelas/save',
                type: 'POST',
                data: {
                    branch: branch,
                    kelas: kelas,
                    tingkat: tingkat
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
                url: "<?= BASEURLKU ?>admin/kelas/edit",
                type: 'POST',
                data: {
                    id: id,
                },
                success: function(res){
                    let data = res.data;
                    if(res.status == 001){
                        $('#id').val(id);
                        $('#branche').val(data.id_school).change();
                        $('#kelase').val(data.name_class);
                        $('#tingkate').val(data.tingkat).change();
                        $('#modalEdit').modal('show');
                    } else{
                        toastr.error(res.message);
                    }
                }, error: function (xhr) {
                    console.error(xhr.responseText);
                }
            })
        }

        function reset() {
            $('#branch, #kelas, #tingkat').val('');
        }

        function update(){
            let id = $('#id').val();
            let branch = $('#branche').val();
            let kelas = $('#kelase').val();
            let tingkat = $('#tingkate').val();

            if(!id || !branch || !kelas || !tingkat){
                toastr.error('Input Masih Kosong');
            }

            $.ajax({
                url: "<?= BASEURLKU ?>admin/kelas/update",
                type: 'POST',
                data: {
                    id: id,
                    branch: branch,
                    kelas: kelas,
                    tingkat: tingkat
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
                        url: "<?= BASEURLKU ?>admin/kelas/hapus",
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