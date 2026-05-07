<?= $this->extend('layoutuser/index') ?>

<?= $this->section('title') ?>
Branch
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
                                    <th>Nama Branch</th>
                                    <th>Address</th>
                                    <th>Image</th>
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
                        <label for="nama_branch" class="form-label">Nama Branch</label>
                        <input type="text" class="form-control" id="nama_branch" name="nama_branch" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Alamat</label>
                        <input type="text" class="form-control" id="alamat" name="alamat" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Foto Branch</label>
                        <input type="file" class="form-control" id="foto" name="foto" required>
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
                    <div class="mb-3">
                        <label for="nama_branche" class="form-label">Nama Branch</label>
                        <input type="text" class="form-control" id="nama_branche" name="nama_branche" required>
                    </div>
                    <div class="mb-3">
                        <label for="namae" class="form-label">Alamat</label>
                        <input type="text" class="form-control" id="alamate" name="alamate" required>
                    </div>
                    <div class="mb-3">
                        <label for="namae" class="form-label">Foto Branch</label>
                        <input type="file" class="form-control" id="fotoe" name="fotoe" required>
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
        let rowsPerPage = 10;
        function data(){
            $.ajax({
                url: "<?= BASEURLKU ?>admin/branch/data",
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
            let rows = $("#myTable tbody tr:visible"); // ambil yg masih terlihat (misal setelah search)
            let totalRows = rows.length;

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
            let nama = $('#nama_branch').val();
            let address = $('#alamat').val();
            let foto = $('#foto')[0].files[0];

            if(!nama || !address || !foto){
                toastr.error('Input Masih Kosong');
            }

            let form = new FormData();
            form.append('nama_branch', nama);
            form.append('alamat', address);
            form.append('foto', foto);

            $.ajax({
                url: '<?= BASEURLKU ?>admin/branch/save',
                type: 'POST',
                data: form,
                processData: false,
                contentType: false,
                success: function (res) {
                    if(res.status == 001){
                        toastr.success(res.message);
                        reset();
                        data();
                        $('#modalTambah').modal('hide');
                    }else{
                        toastr.error(res.message);
                        $('#modalTambah').modal('hide');
                    }
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                }
            })
        }

        function reset() {
            $('#nama_branch, #alamat, #foto').val('');
        }

        function edit(id){
            $.ajax({
                url: "<?= BASEURLKU ?>admin/branch/edit",
                type: 'POST',
                data: {
                    id: id
                },
                success: function(res){
                    let data = res.data;
                    if(res.status == 001){
                        $('#id').val(id);
                        $('#nama_branche').val(data.nama_branch);
                        $('#alamate').val(data.address);
                        $('#modalEdit').modal('show');
                    } else{
                        toastr.error(res.message);
                    }
                }, error: function (xhr) {
                    console.error(xhr.responseText);
                }
            })
        }

        function update(){
            let id = $('#id').val();
            let nama = $('#nama_branche').val();
            let alamat = $('#alamate').val();
            let foto = $('#foto')[0].files[0];

            if(!id || !nama || !alamat){
                toastr.error('Input Masih Kosong');
            }

            let form = new FormData();
            form.append('id', id);
            form.append('nama_branch', nama);
            form.append('alamat', alamat);
            form.append('foto', foto);

            $.ajax({
                url: "<?= BASEURLKU ?>admin/branch/update",
                type: 'POST',
                data: form,
                processData: false,
                contentType: false,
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
                        url: "<?= BASEURLKU ?>admin/branch/hapus",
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