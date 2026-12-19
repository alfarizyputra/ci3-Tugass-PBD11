$(document).ready(function () {

    // MEMUAT DATA MAHASISWA
    function muatData() {
        $.ajax({
            url: AJAX_URL.data,
            type: 'GET',
            data: {
                keyword: $('#keyword').val(),
                prodi: $('#filterProdi').val()
            },
            dataType: 'json',

            success: function (res) {
                let tabel = $('#tabelMahasiswa');
                tabel.empty();

                let aktif = 0;
                let cuti = 0;

                if (!res.data || res.data.length === 0) {
                    tabel.html(
                        '<tr><td colspan="7" class="text-center">Data tidak ditemukan</td></tr>'
                    );

                    $('#totalMahasiswa').text(0);
                    $('#totalAktif').text(0);
                    $('#totalCuti').text(0);
                    return;
                }

                $.each(res.data, function (i, mhs) {
                    if (mhs.status === 'Aktif') aktif++;
                    if (mhs.status === 'Cuti') cuti++;

                    let tr = $('<tr>');

                    tr.append($('<td>').text(mhs.id));
                    tr.append($('<td>').text(mhs.nim));
                    tr.append($('<td>').text(mhs.nama));
                    tr.append($('<td>').text(mhs.email));
                    tr.append($('<td>').text(mhs.prodi));

                    let badge = $('<span>', {
                        class: 'badge ' +
                            (mhs.status === 'Aktif'
                                ? 'bg-success'
                                : 'bg-warning text-dark'),
                        text: mhs.status
                    });

                    tr.append($('<td>').append(badge));

                    let aksi = $('<td>');

                    let edit = $('<button>', {
                        type: 'button',
                        class: 'btn btn-primary btn-sm me-1 tombolEdit',
                        text: 'Edit'
                    }).attr('data-id', mhs.id);

                    let hapus = $('<button>', {
                        type: 'button',
                        class: 'btn btn-danger btn-sm tombolHapus',
                        text: 'Hapus'
                    }).attr('data-id', mhs.id);

                    aksi.append(edit, hapus);
                    tr.append(aksi);

                    tabel.append(tr);
                });

                $('#totalMahasiswa').text(res.total);
                $('#totalAktif').text(aktif);
                $('#totalCuti').text(cuti);
            },

            error: function (xhr) {
                console.log(xhr.responseText);
                alert('Gagal memuat data mahasiswa.');
            }
        });
    }


    // PENCARIAN
    $('#keyword').on('keyup', muatData);

    // FILTER
    $('#filterProdi').on('change', muatData);


    // TAMBAH MAHASISWA
    $('#formTambah').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
            url: AJAX_URL.tambah,
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',

            success: function (res) {
                alert(res.pesan);

                if (res.status) {
                    $('#formTambah')[0].reset();
                    muatData();
                }
            },

            error: function (xhr) {
                console.log(xhr.responseText);
                alert('Gagal menambahkan mahasiswa.');
            }
        });
    });


    // MENGAMBIL DATA BERDASARKAN ID
    function ambilData(id) {
        $.ajax({
            url: AJAX_URL.cari + '/' + encodeURIComponent(id),
            type: 'GET',
            dataType: 'json',

            success: function (res) {
                if (!res || res.error) {
                    alert(res.error || 'Data tidak ditemukan.');
                    return;
                }

                // MEMASUKKAN DATA KE FORM EDIT
                $('#editId').val(res.id);
                $('#editNim').val(res.nim);
                $('#editNama').val(res.nama);
                $('#editEmail').val(res.email);

                document.getElementById('edit').scrollIntoView({
                    behavior: 'smooth'
                });
            },

            error: function (xhr) {
                console.log(xhr.responseText);
                alert('Gagal mengambil data mahasiswa.');
            }
        });
    }


    // TOMBOL EDIT PADA TABEL
    $(document).on('click', '.tombolEdit', function () {
        let id = $(this).attr('data-id');
        ambilData(id);
    });


    // CARI BERDASARKAN ID
    $('#btnCariId').on('click', function () {
        let id = $('#cariId').val();

        if (id === '') {
            alert('Masukkan ID mahasiswa.');
            return;
        }

        ambilData(id);
    });


    // SIMPAN PERUBAHAN
    $('#formUpdate').on('submit', function (e) {
        e.preventDefault();

        let id = $('#editId').val();

        if (!id) {
            alert('Silakan klik tombol Edit pada tabel terlebih dahulu.');
            return;
        }

        $.ajax({
            url: AJAX_URL.update,
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',

            success: function (res) {
                alert(res.pesan);

                if (res.status === true) {
                    $('#formUpdate')[0].reset();
                    $('#editId').val('');
                    $('#cariId').val('');
                    muatData();
                }
            },

            error: function (xhr) {
                console.log(xhr.responseText);
                alert('Gagal menyimpan perubahan.');
            }
        });
    });


    // RESET FORM EDIT
    $('#formUpdate').on('reset', function () {
        $('#editId').val('');
    });


    // HAPUS MAHASISWA
    $(document).on('click', '.tombolHapus', function () {
        let id = $(this).attr('data-id');

        if (!confirm('Yakin ingin menghapus mahasiswa ini?')) {
            return;
        }

        $.ajax({
            url: AJAX_URL.hapus,
            type: 'POST',
            data: { id: id },
            dataType: 'json',

            success: function (res) {
                alert(res.pesan);

                if (res.status) {
                    muatData();
                }
            },

            error: function (xhr) {
                console.log(xhr.responseText);
                alert('Gagal menghapus mahasiswa.');
            }
        });
    });


    // TAMPILKAN DATA PERTAMA KALI
    muatData();

});