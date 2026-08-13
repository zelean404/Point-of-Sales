<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Point of Sale</title>

    <!-- Bootstrap 3.3.5 -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link href="datatables/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="datatables/css/dataTables.bootstrap.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="datatables/js/jquery-1.12.3.js"></script>
    <script src="datatables/js/jquery.dataTables.min.js"></script>
    <script src="datatables/js/dataTables.bootstrap.js"></script>

    <style>
        body {
            background: #f4f6f9;
            font-family: "Helvetica Neue", Arial, sans-serif;
            color: #333;
        }

        .main-wrapper {
            padding: 30px 0 50px;
        }

        /* HEADER */
        .page-header-custom {
            background: #ffffff;
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.06);
        }

        .page-header-custom h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }

        .page-header-custom p {
            margin: 8px 0 0;
            color: #888;
            font-size: 14px;
        }

        /* CARD */
        .content-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.06);
            margin-bottom: 25px;
        }

        .section-title {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 21px;
            font-weight: 600;
        }

        .section-title small {
            display: block;
            margin-top: 5px;
            color: #999;
            font-size: 13px;
            font-weight: normal;
        }

        /* MENU CARD */
        .menu-card {
            position: relative;
            cursor: pointer;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #eee;
            margin-bottom: 20px;
            transition: all .2s ease;
        }

        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .10);
            border-color: #ddd;
        }

        .menu-image {
            height: 145px;
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .menu-info {
            padding: 12px 14px;
            background: #fff;
        }

        .menu-name {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .menu-price {
            color: #777;
            font-size: 13px;
        }

        /* SUMMARY */
        .summary-box {
            background: #f8f9fb;
            border: 1px solid #e8eaed;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .summary-row {
            overflow: hidden;
            margin-bottom: 10px;
        }

        .summary-row:last-child {
            margin-bottom: 0;
        }

        .summary-label {
            float: left;
            color: #777;
            font-size: 13px;
        }

        .summary-value {
            float: right;
            font-weight: 600;
            font-size: 14px;
        }

        .grand-total {
            font-size: 22px;
            font-weight: 700;
        }

        /* PAYMENT */
        .payment-box {
            border-top: 1px solid #eee;
            padding-top: 20px;
            margin-top: 20px;
        }

        .payment-box label {
            font-size: 13px;
            font-weight: 600;
            color: #555;
        }

        .form-control {
            height: 40px;
            border-radius: 6px;
            box-shadow: none;
        }

        .form-control:focus {
            box-shadow: none;
        }

        .btn-pay {
            width: 100%;
            height: 40px;
            border-radius: 6px;
            font-weight: 600;
            margin-top: 5px;
        }

        /* TABLE */
        .table-wrapper {
            margin-top: 20px;
        }

        #datatabel {
            width: 100% !important;
        }

        #datatabel thead th {
            background: #f7f8fa;
            border-bottom: 1px solid #ddd;
            color: #555;
            font-size: 12px;
            text-transform: uppercase;
            text-align: center;
        }

        #datatabel tbody td {
            vertical-align: middle;
            font-size: 13px;
        }

        .btn-delete {
            border: none;
            background: #fcebea;
            color: #d9534f;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 12px;
        }

        .btn-delete:hover {
            background: #d9534f;
            color: #fff;
        }

        /* EMPTY */
        .empty-text {
            text-align: center;
            color: #aaa;
            padding: 20px;
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .content-card {
                margin-bottom: 20px;
            }

            .menu-image {
                height: 130px;
            }
        }

        @media (max-width: 767px) {
            .main-wrapper {
                padding: 15px 0 30px;
            }

            .page-header-custom {
                padding: 20px;
            }

            .page-header-custom h1 {
                font-size: 23px;
            }

            .content-card {
                padding: 18px;
            }

            .menu-image {
                height: 160px;
            }
        }
    </style>

    <script>
        var table;

        $(document).ready(function () {

            table = $("#datatabel").DataTable({
                "ordering": true,
                "autoWidth": true,
                "lengthChange": true,
                "language": {
                    "search": "Search:",
                    "lengthMenu": "Show _MENU_ items",
                    "zeroRecords": "No items selected",
                    "info": "Showing _START_ to _END_ of _TOTAL_ items",
                    "infoEmpty": "No items available"
                }
            });

        });

        var data_nama = [];
        var data_jumlah = [];
        var data_harga = [];
        var data_total_harga = [];

        function formatRupiah(number) {
            return "Rp " + number.toLocaleString("id-ID");
        }

        function submit_menu(nama_menu) {

            var nama;
            var jumlah;
            var harga;

            if (nama_menu === "nasi goreng") {
                nama = "Nasi Goreng";
                jumlah = 1;
                harga = 12000;

            } else if (nama_menu === "bak mie goreng") {
                nama = "Bak Mie Goreng";
                jumlah = 1;
                harga = 15000;

            } else if (nama_menu === "bihun goreng") {
                nama = "Bihun Goreng";
                jumlah = 1;
                harga = 13000;

            } else if (nama_menu === "indomie") {
                nama = "Indomie";
                jumlah = 1;
                harga = 10000;

            } else if (nama_menu === "teh") {
                nama = "Es Teh";
                jumlah = 1;
                harga = 2500;

            } else if (nama_menu === "jeruk") {
                nama = "Es Jeruk";
                jumlah = 1;
                harga = 4000;

            } else if (nama_menu === "tebu") {
                nama = "Es Tebu";
                jumlah = 1;
                harga = 3000;

            } else if (nama_menu === "degan") {
                nama = "Es Degan";
                jumlah = 1;
                harga = 5000;
            }

            var kondisi = false;
            var index_kembar = -1;

            for (var i = 0; i < data_nama.length; i++) {

                if (data_nama[i] === nama) {

                    kondisi = true;
                    index_kembar = i;

                    i = data_nama.length - 1;
                }
            }

            if (kondisi == true) {

                var jumlah_sekarang = data_jumlah[index_kembar];
                var jumlah_tampil = jumlah_sekarang + 1;

                data_jumlah[index_kembar] = jumlah_tampil;

                data_total_harga[index_kembar] =
                    data_harga[index_kembar] *
                    data_jumlah[index_kembar];

            } else {

                data_nama.push(nama);
                data_jumlah.push(jumlah);
                data_harga.push(harga);
                data_total_harga.push(jumlah * harga);
            }

            /* JUMLAH MENU */

            var parameter_jumlah = 0;

            for (var i = 0; i < data_nama.length; i++) {
                parameter_jumlah =
                    parameter_jumlah + data_jumlah[i];
            }

            $('#jumlah_menu').html(parameter_jumlah + " Items");

            /* GRAND TOTAL */

            var parameter_grandtotal = 0;

            for (var i = 0; i < data_nama.length; i++) {

                parameter_grandtotal =
                    data_total_harga[i] +
                    parameter_grandtotal;
            }

            $('#grand_total').html(formatRupiah(parameter_grandtotal));

            /* UPDATE TABLE */

            table.rows().remove().draw();

            for (var i = 0; i < data_nama.length; i++) {

                table.row.add([
                    '<div style="text-align:center;">' +
                    data_nama[i] +
                    '</div>',

                    '<div style="text-align:center;">' +
                    data_jumlah[i] +
                    '</div>',

                    '<div style="text-align:right;">' +
                    formatRupiah(data_harga[i]) +
                    '</div>',

                    '<div style="text-align:right;font-weight:600;">' +
                    formatRupiah(data_total_harga[i]) +
                    '</div>',

                    '<div style="text-align:center;">' +
                    '<button class="btn-delete" onclick="hapus_data(' +
                    i +
                    ')">Delete</button>' +
                    '</div>'

                ]).draw(false);
            }
        }


        function hapus_data(i) {

            data_nama.splice(i, 1);
            data_jumlah.splice(i, 1);
            data_harga.splice(i, 1);
            data_total_harga.splice(i, 1);

            /* JUMLAH MENU */

            var parameter_jumlah = 0;

            for (var i = 0; i < data_nama.length; i++) {

                parameter_jumlah =
                    parameter_jumlah + data_jumlah[i];
            }

            $('#jumlah_menu').html(parameter_jumlah + " Items");


            /* GRAND TOTAL */

            var parameter_grandtotal = 0;

            for (var i = 0; i < data_nama.length; i++) {

                parameter_grandtotal =
                    data_total_harga[i] +
                    parameter_grandtotal;
            }

            $('#grand_total').html(
                formatRupiah(parameter_grandtotal)
            );


            /* UPDATE TABLE */

            table.rows().remove().draw();

            for (var i = 0; i < data_nama.length; i++) {

                table.row.add([

                    '<div style="text-align:center;">' +
                    data_nama[i] +
                    '</div>',

                    '<div style="text-align:center;">' +
                    data_jumlah[i] +
                    '</div>',

                    '<div style="text-align:right;">' +
                    formatRupiah(data_harga[i]) +
                    '</div>',

                    '<div style="text-align:right;font-weight:600;">' +
                    formatRupiah(data_total_harga[i]) +
                    '</div>',

                    '<div style="text-align:center;">' +
                    '<button class="btn-delete" onclick="hapus_data(' +
                    i +
                    ')">Delete</button>' +
                    '</div>'

                ]).draw(false);
            }
        }


        function bayar() {

            var parameter_grandtotal = 0;

            for (var i = 0; i < data_nama.length; i++) {

                parameter_grandtotal =
                    data_total_harga[i] +
                    parameter_grandtotal;
            }

            var bayarr =
                parseInt(
                    document.getElementById('bayar').value
                );

            if (isNaN(bayarr)) {

                $('#kembalian').val('');

                return;
            }

            var kesimpulan =
                bayarr - parameter_grandtotal;

            $('#kembalian').val(kesimpulan);
        }
    </script>

</head>


<body>

    <div class="container main-wrapper">

        <!-- HEADER -->

        <div class="page-header-custom">

            <h1>
                Point of Sale
            </h1>

            <p>
                Restaurant ordering and payment management system
            </p>

        </div>


        <div class="row">

            <!-- LEFT : MENU -->

            <div class="col-md-7">

                <div class="content-card">

                    <h2 class="section-title">
                        Food Menu
                        <small>Select a menu item to add it to the order.</small>
                    </h2>


                    <div class="row">

                        <!-- NASI GORENG -->

                        <div class="col-xs-6 col-sm-3">

                            <div class="menu-card"
                                onclick="submit_menu('nasi goreng');">

                                <div class="menu-image"
                                    style="background-image:url('gambar_makanan/nasi goreng.jpg');">
                                </div>

                                <div class="menu-info">

                                    <span class="menu-name">
                                        Nasi Goreng
                                    </span>

                                    <span class="menu-price">
                                        Rp 12.000
                                    </span>

                                </div>

                            </div>

                        </div>


                        <!-- BAK MIE -->

                        <div class="col-xs-6 col-sm-3">

                            <div class="menu-card"
                                onclick="submit_menu('bak mie goreng');">

                                <div class="menu-image"
                                    style="background-image:url('gambar_makanan/bak mi goreng.jpg');">
                                </div>

                                <div class="menu-info">

                                    <span class="menu-name">
                                        Bak Mie Goreng
                                    </span>

                                    <span class="menu-price">
                                        Rp 15.000
                                    </span>

                                </div>

                            </div>

                        </div>


                        <!-- BIHUN -->

                        <div class="col-xs-6 col-sm-3">

                            <div class="menu-card"
                                onclick="submit_menu('bihun goreng');">

                                <div class="menu-image"
                                    style="background-image:url('gambar_makanan/bihun goreng.jpg');">
                                </div>

                                <div class="menu-info">

                                    <span class="menu-name">
                                        Bihun Goreng
                                    </span>

                                    <span class="menu-price">
                                        Rp 13.000
                                    </span>

                                </div>

                            </div>

                        </div>


                        <!-- INDOMIE -->

                        <div class="col-xs-6 col-sm-3">

                            <div class="menu-card"
                                onclick="submit_menu('indomie');">

                                <div class="menu-image"
                                    style="background-image:url('gambar_makanan/indomie.jpg');">
                                </div>

                                <div class="menu-info">

                                    <span class="menu-name">
                                        Indomie
                                    </span>

                                    <span class="menu-price">
                                        Rp 10.000
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>


                    <hr>


                    <h2 class="section-title">
                        Drinks
                        <small>Select a drink to add it to the order.</small>
                    </h2>


                    <div class="row">

                        <!-- ES TEH -->

                        <div class="col-xs-6 col-sm-3">

                            <div class="menu-card"
                                onclick="submit_menu('teh');">

                                <div class="menu-image"
                                    style="background-image:url('gambar_minuman/es teh.jpg');">
                                </div>

                                <div class="menu-info">

                                    <span class="menu-name">
                                        Es Teh
                                    </span>

                                    <span class="menu-price">
                                        Rp 2.500
                                    </span>

                                </div>

                            </div>

                        </div>


                        <!-- ES JERUK -->

                        <div class="col-xs-6 col-sm-3">

                            <div class="menu-card"
                                onclick="submit_menu('jeruk');">

                                <div class="menu-image"
                                    style="background-image:url('gambar_minuman/es jeruk.jpg');">
                                </div>

                                <div class="menu-info">

                                    <span class="menu-name">
                                        Es Jeruk
                                    </span>

                                    <span class="menu-price">
                                        Rp 4.000
                                    </span>

                                </div>

                            </div>

                        </div>


                        <!-- ES TEBU -->

                        <div class="col-xs-6 col-sm-3">

                            <div class="menu-card"
                                onclick="submit_menu('tebu');">

                                <div class="menu-image"
                                    style="background-image:url('gambar_minuman/es tebu.jpg');">
                                </div>

                                <div class="menu-info">

                                    <span class="menu-name">
                                        Es Tebu
                                    </span>

                                    <span class="menu-price">
                                        Rp 3.000
                                    </span>

                                </div>

                            </div>

                        </div>


                        <!-- ES DEGAN -->

                        <div class="col-xs-6 col-sm-3">

                            <div class="menu-card"
                                onclick="submit_menu('degan');">

                                <div class="menu-image"
                                    style="background-image:url('gambar_minuman/es degan.jpg');">
                                </div>

                                <div class="menu-info">

                                    <span class="menu-name">
                                        Es Degan
                                    </span>

                                    <span class="menu-price">
                                        Rp 5.000
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- RIGHT : ORDER -->

            <div class="col-md-5">

                <div class="content-card">

                    <h2 class="section-title">
                        Current Order
                        <small>Review selected items and complete payment.</small>
                    </h2>


                    <!-- SUMMARY -->

                    <div class="summary-box">

                        <div class="summary-row">

                            <span class="summary-label">
                                Total Items
                            </span>

                            <span
                                class="summary-value"
                                id="jumlah_menu">
                                0 Items
                            </span>

                        </div>


                        <div class="summary-row">

                            <span class="summary-label">
                                Grand Total
                            </span>

                            <span
                                class="summary-value grand-total"
                                id="grand_total">
                                Rp 0
                            </span>

                        </div>

                    </div>


                    <!-- PAYMENT -->

                    <div class="payment-box">

                        <div class="form-group">

                            <label for="bayar">
                                Payment Amount
                            </label>

                            <input
                                type="number"
                                id="bayar"
                                class="form-control"
                                placeholder="Enter payment amount">

                        </div>


                        <button
                            type="button"
                            class="btn btn-success btn-pay"
                            onclick="bayar();">

                            Calculate Change

                        </button>


                        <div class="form-group"
                            style="margin-top:15px;">

                            <label for="kembalian">
                                Change
                            </label>

                            <input
                                type="number"
                                id="kembalian"
                                class="form-control"
                                placeholder="Change amount"
                                readonly>

                        </div>

                    </div>


                    <!-- ORDER TABLE -->

                    <div class="table-wrapper">

                        <table
                            id="datatabel"
                            class="table table-hover table-bordered">

                            <thead>

                                <tr>

                                    <th>
                                        Item
                                    </th>

                                    <th>
                                        Qty
                                    </th>

                                    <th>
                                        Price
                                    </th>

                                    <th>
                                        Total
                                    </th>

                                    <th>
                                        Action
                                    </th>

                                </tr>

                            </thead>

                            <tbody>
                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Bootstrap JS -->

    <script src="js/bootstrap.min.js"></script>

</body>

</html>