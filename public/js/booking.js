$(document).ready(function () {

    /* =====================================
       BOOKING FORM LAMA (FRONTEND)
    ===================================== */
    if ($('#bookingForm').length) {

        $('#layanan').on('change', function () {
            let harga = $(this).val();

            if (harga) {
                $('#total').val('Rp ' + parseInt(harga).toLocaleString('id-ID'));
            } else {
                $('#total').val('');
            }
        });

        $('#bookingForm').on('submit', function (e) {
            e.preventDefault();

            let nama = $('#nama').val();
            let layanan = $('#layanan').val();
            let barber = $('#barber').val();
            let tanggal = $('#tanggal').val();

            if (!nama || !layanan || !barber || !tanggal) {
                alert('Lengkapi data booking!');
                return;
            }

            alert('Booking berhasil ✂️');
            this.reset();
            $('#total').val('');
        });
    }

    /* =====================================
       CREATE BOOKING (BACKEND)
    ===================================== */
    if ($('input[name="customer_name"]').length && !$('input[name="_method"]').length) {

        const form = $('form');
        const submitBtn = form.find('button[type="submit"]');

        form.on('submit', function (e) {

            let customer = $('input[name="customer_name"]').val().trim();
            let service  = $('input[name="service_name"]').val().trim();
            let date     = $('input[name="booking_date"]').val();
            let status   = $('select[name="status"]').val();

            if (!customer || !service || !date || !status) {
                e.preventDefault();
                alert('Semua field wajib diisi!');
                return false;
            }

            if (!confirm('Simpan booking ini?')) {
                e.preventDefault();
                return false;
            }

            submitBtn.prop('disabled', true);
            submitBtn.text('Menyimpan...');
        });
    }

    /* =====================================
       EDIT BOOKING
    ===================================== */
    if ($('input[name="_method"]').val() === 'PUT') {

        const form = $('form');
        const submitBtn = form.find('button[type="submit"]');

        form.on('submit', function () {

            if (!confirm('Simpan perubahan booking ini?')) {
                return false;
            }

            submitBtn.prop('disabled', true);
            submitBtn.text('Menyimpan...');
        });
    }

    /* =====================================
   CREATE PEMBAYARAN SCRIPT
===================================== */
if ($('input[name="payer_name"]').length) {

    const form = $('form');
    const submitBtn = form.find('button[type="submit"]');

    form.on('submit', function (e) {

        let payer   = $('input[name="payer_name"]').val().trim();
        let amount  = $('input[name="amount"]').val();
        let method  = $('select[name="method"]').val();
        let status  = $('select[name="status"]').val();

        if (!payer || !amount || !method || !status) {
            e.preventDefault();
            alert('Semua field wajib diisi!');
            return false;
        }

        if (amount <= 0) {
            e.preventDefault();
            alert('Jumlah pembayaran tidak valid!');
            return false;
        }

        if (!confirm('Simpan pembayaran ini?')) {
            e.preventDefault();
            return false;
        }

        submitBtn.prop('disabled', true);
        submitBtn.text('Menyimpan...');
    });
}

/* =====================================
   EDIT PEMBAYARAN SCRIPT
===================================== */
if ($('input[name="payer_name"]').length && $('input[name="_method"][value="PUT"]').length) {

    const form = $('form');
    const submitBtn = form.find('button[type="submit"]');

    form.on('submit', function (e) {

        let payer  = $('input[name="payer_name"]').val().trim();
        let amount = $('input[name="amount"]').val();
        let status = $('select[name="status"]').val();

        if (!payer || !amount || !status) {
            e.preventDefault();
            alert('Data pembayaran belum lengkap!');
            return false;
        }

        if (amount <= 0) {
            e.preventDefault();
            alert('Jumlah pembayaran tidak valid!');
            return false;
        }

        if (!confirm('Simpan perubahan pembayaran ini?')) {
            e.preventDefault();
            return false;
        }

        submitBtn.prop('disabled', true);
        submitBtn.text('Menyimpan...');
    });
}

/* =====================================
   INDEX PEMBAYARAN DATATABLE
===================================== */
if ($('#dataTable').length && !$.fn.DataTable.isDataTable('#dataTable')) {
    $('#dataTable').DataTable({
        pageLength: 5,
        lengthChange: false,
        language: {
            search: "Cari:",
            zeroRecords: "Data tidak ditemukan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            paginate: {
                next: "›",
                previous: "‹"
            }
        }
    });
}


});
