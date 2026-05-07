<?= $this->extend('layoutuser/index') ?>

<?= $this->section('title') ?>
Kalender Ramadhan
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
                                    <th>Tahun Hijriah</th>
                                    <th>Awal Ramadhan</th>
                                    <th>Jumlah Hari</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr id="data-loader">
                                    <td colspan="6" class="text-center">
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
                    <h5 class="modal-title" id="modalTambahLabel">Tambah Data Kalender Ramadhan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tahun_hijriah" class="form-label">Tahun Hijriah</label>
                        <select class="form-control" id="tahun_hijriah" name="tahun_hijriah" required>
                            <option value="">Loading...</option>
                        </select>
                    </div>
                     <div class="mb-3">
                        <label for="tgl_mulai" class="form-label">Tanggal Mulai (1 Ramadhan)</label>
                        <input type="date" class="form-control" id="tgl_mulai" name="tgl_mulai" required>
                    </div>
                    <div class="mb-3">
                        <label for="tgl_selesai" class="form-label">Tanggal Selesai (1 Syawal)</label>
                        <input type="date" class="form-control" id="tgl_selesai" name="tgl_selesai" required>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah_hari" class="form-label">Jumlah Hari Ramadhan</label>
                        <input type="number" class="form-control" id="jumlah_hari" name="jumlah_hari" readonly>
                    </div>
                    
                    <!-- Preview Hari-hari Ramadhan -->
                    <div class="mb-3">
                        <label class="form-label">Preview Hari-hari Ramadhan</label>
                        <div id="preview-hari" class="border p-3 rounded bg-light" style="max-height: 200px; overflow-y: auto;">
                            <p class="text-muted">Pilih tanggal mulai untuk melihat preview hari-hari Ramadhan</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="button" onclick="saveKalender()" class="btn btn-primary">Simpan</button>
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
                        <label for="rolee" class="form-label">Role</label>
                        <input type="text" class="form-control" id="rolee" name="rolee" required>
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
                url: "<?= BASEURLKU ?>admin/kalender-ramadhan/data",
                method: "GET",
                dataType: "html", // karena server kirim HTML
                success: function(response) {
                    $('#data-loader').remove();
                    $('#myTable tbody').html(response);
                    renderPagination();
                },
                error: function() {
                    $('#data-loader').html('<td colspan="6" class="text-center text-danger">Gagal memuat data</td>');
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
            let role = $('#role').val();

            if(!role){
                toastr.error('Input Masih Kosong');
            }

            $.ajax({
                url: '<?= BASEURLKU ?>admin/role/save',
                type: 'POST',
                data: {
                    role: role
                },
                success: function (res) {
                    if(res.status == 1){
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
            $('#role').val('');
        }

        function edit(id){
            $.ajax({
                url: "<?= BASEURLKU ?>admin/role/edit",
                type: 'POST',
                data: {
                    id: id
                },
                success: function(res){
                    let data = res.data;
                    if(res.status == 1){
                        $('#id').val(id);
                        $('#rolee').val(data.nama);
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
            let nama = $('#rolee').val();

            if(!id || !nama){
                toastr.error('Input Masih Kosong');
            }

            $.ajax({
                url: "<?= BASEURLKU ?>admin/role/update",
                type: 'POST',
                data: {
                    id: id,
                    role: nama
                },
                success: function(res) {
                    if(res.status == 1){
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
                        url: "<?= BASEURLKU ?>admin/kalender-ramadhan/hapus",
                        type: 'POST',
                        data: {
                            id: id
                        },
                        success: function(res){
                            if(res.status == 1){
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

        function setActive(id){
            Swal.fire({
                title: 'Aktifkan Tahun Hijriah Ini?',
                text: "Tahun hijriah yang lain akan menjadi nonaktif. Data lama masih tersimpan dan bisa dilihat di menu Riwayat.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Aktifkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "<?= BASEURLKU ?>admin/kalender-ramadhan/set-active",
                        type: 'POST',
                        data: {
                            id: id
                        },
                        success: function(res){
                            if(res.status == 1){
                                toastr.success(res.message);
                                data();
                            } else {
                                toastr.error(res.message);
                            }
                        }, error: function (xhr) {
                            console.error(xhr.responseText);
                            toastr.error('Terjadi kesalahan');
                        }
                    })
                }
            });
        }

    </script>
    <script>
        let today = new Date();
        let formattedDate = today.getDate() + "-" + (today.getMonth()+1) + "-" + today.getFullYear();

        fetch("https://api.aladhan.com/v1/gToH?date=" + formattedDate)
        .then(res => res.json())
        .then(data => {
            let hijriYear = data.data.hijri.year;
            let select = document.getElementById("tahun_hijriah");
            select.innerHTML = "";

            for(let i=0; i<3; i++){
            let year = parseInt(hijriYear) + i;
            let opt = document.createElement("option");
            opt.value = year;
            opt.textContent = year + " H";
            if(i === 0) opt.selected = true;
            select.appendChild(opt);
            }

            setTanggalRamadhan(select.value);
        });

        function setTanggalRamadhan(hijriYear) {
        fetch("https://api.aladhan.com/v1/hToG?date=01-09-" + hijriYear)
            .then(res => res.json())
            .then(data => {
            let gDate1 = toIsoDate(data.data.gregorian.date);
            document.getElementById("tgl_mulai").value = gDate1;

            fetch("https://api.aladhan.com/v1/hToG?date=01-10-" + hijriYear)
                .then(res => res.json())
                .then(data2 => {
                let gDate2 = toIsoDate(data2.data.gregorian.date);
                document.getElementById("tgl_selesai").value = gDate2;

                let start = new Date(gDate1);
                let end = new Date(gDate2);
                let diffTime = Math.abs(end - start);
                let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                document.getElementById("jumlah_hari").value = diffDays;
                updatePreviewHari(gDate1, diffDays);
                });
            });
        }

        function toIsoDate(dateStr) {
        let parts = dateStr.split("-");
        return parts[2] + "-" + parts[1].padStart(2, '0') + "-" + parts[0].padStart(2, '0');
        }

        document.getElementById("tahun_hijriah").addEventListener("change", function(){
        setTanggalRamadhan(this.value);
        });

        // Recalculate when user edits dates manually
        document.getElementById("tgl_mulai").addEventListener("change", function(){
            const start = this.value;
            const end = document.getElementById("tgl_selesai").value;
            if (start && end) {
                const diffDays = Math.ceil((new Date(end) - new Date(start)) / (1000*60*60*24));
                document.getElementById("jumlah_hari").value = diffDays > 0 ? diffDays : 0;
                updatePreviewHari(start, diffDays);
            }
        });
        document.getElementById("tgl_selesai").addEventListener("change", function(){
            const start = document.getElementById("tgl_mulai").value;
            const end = this.value;
            if (start && end) {
                const diffDays = Math.ceil((new Date(end) - new Date(start)) / (1000*60*60*24));
                document.getElementById("jumlah_hari").value = diffDays > 0 ? diffDays : 0;
                updatePreviewHari(start, diffDays);
            }
        });

        function formatDateLocal(d) {
            const y = d.getFullYear();
            const m = String(d.getMonth()+1).padStart(2,'0');
            const day = String(d.getDate()).padStart(2,'0');
            return `${y}-${m}-${day}`;
        }

        function updatePreviewHari(startDateStr, totalDays) {
            const container = document.getElementById("preview-hari");
            container.innerHTML = "";
            if (!startDateStr || !totalDays || totalDays <= 0) {
                container.innerHTML = '<p class="text-muted">Pilih tanggal mulai untuk melihat preview hari-hari Ramadhan</p>';
                return;
            }
            const ul = document.createElement("ul");
            ul.className = "list-unstyled mb-0";
            let current = new Date(startDateStr);
            for (let i = 1; i <= totalDays; i++) {
                const li = document.createElement("li");
                li.textContent = `Hari ke-${i}: ${formatDateLocal(current)}`;
                ul.appendChild(li);
                current.setDate(current.getDate() + 1);
            }
            container.appendChild(ul);
        }

        function saveKalender(){
            const tahun_hijriah = $('#tahun_hijriah').val();
            const tgl_mulai = $('#tgl_mulai').val();
            const jumlah_hari = parseInt($('#jumlah_hari').val(), 10);

            if(!tahun_hijriah || !tgl_mulai || !jumlah_hari){
                toastr.error('Input masih kosong atau tidak valid');
                return;
            }

            $.ajax({
                url: '<?= BASEURLKU ?>admin/kalender-ramadhan/save',
                type: 'POST',
                data: {
                    tahun_hijriah: tahun_hijriah,
                    tgl_mulai: tgl_mulai,
                    jumlah_hari: jumlah_hari
                },
                success: function (res) {
                    if(res.status == 1){
                        toastr.success(res.message);
                        data();
                        $('#modalTambah').modal('hide');
                    }else{
                        toastr.error(res.message);
                    }
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    toastr.error('Terjadi kesalahan saat menyimpan');
                }
            });
        }
    </script>
<?= $this->endSection() ?>