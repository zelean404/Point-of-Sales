<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
        <title>Bootstrap 101 Template</title>
<!--        <script src="datatables/js/jquery-1.12.3.js"></script>-->
        <!-- Bootstrap -->
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="datatables/css/jquery.dataTables.min.css" rel="stylesheet">
        <link href="datatables/css/dataTables.bootstrap.css" rel="stylesheet">
       
        <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
        <script src="datatables/js/jquery-1.12.3.js"></script>
        <script src="datatables/js/jquery.dataTables.min.js"></script>
        <script src="datatables/js/dataTables.bootstrap.js"></script>

        
        
        <script>
            var table;
            $(document).ready(function ()
            {
                table = $("#datatabel").DataTable
                 ({
                     "ordering": true,
                     "autoWidth": true,
                     "lengthChange": true,
                 }); 
             });
            
            //langkah 0 membuat variabel array
            var data_nama = [];
            var data_jumlah = [];
            var data_harga = [];
            var data_total_harga = [];
            
             function submit_menu (nama_menu)
             {
                 //langkah 1 membuat variabel data yg ditampilkan
                 var nama;
                 var jumlah;
                 var harga;
                 
                 //langkah 2 mengecek data dan input data berdasarkan nama menu dan 
                 if(nama_menu === "nasi goreng")
                 {
                     nama = "Nasi Goreng";
                     jumlah = 1;
                     harga = 12000;
                 }
                 
                 else if (nama_menu === "bak mie goreng")
                 {
                     nama = "Bak Mie Goreng";
                     jumlah = 1;
                     harga = 15000;
                 }
                 
                 else if (nama_menu === "bihun goreng")
                 {
                     nama = "Bihun Goreng";
                     jumlah = 1;
                     harga = 13000;
                 }
                 
                 else if (nama_menu === "indomie")
                 {
                     nama = "Indomie";
                     jumlah = 1;
                     harga = 10000;
                 }
                 
                 else if (nama_menu === "teh")
                 {
                     nama = "Es Teh";
                     jumlah = 1;
                     harga = 2500;
                 }
                 
                 else if (nama_menu === "jeruk")
                 {
                     nama = "Es Jeruk";
                     jumlah = 1;
                     harga = 4000;
                 }
                 
                 else if (nama_menu === "tebu")
                 {
                     nama = "Es Tebu";
                     jumlah = 1;
                     harga = 3000;
                 }
                 
                 else if (nama_menu === "degan")
                 {
                     nama = "Es Degan";
                     jumlah = 1;
                     harga = 5000;
                 }
                 
                 //langkah 3 memasukan variabel data tadi ke array yg langkah 0
                 var kondisi = false;
                 var index_kembar = -1;
                 for(var i = 0; i < data_nama.length; i++)
                 {
                     if(data_nama[i] === nama)
                     {
                         kondisi = true;
                         index_kembar = i;
                         
                         i = data_nama.length - 1; // kondisi harus berhenti perulangan
                     }
                 }
                 
                 if(kondisi == true)
                 {
                     console.log("Ada yang kembar");
                     // kita update yang ke index
                     // kira harus tau jumlah saat ini
                     var jumlah_sekrang = data_jumlah[index_kembar];
                     var jumlah_tampil = jumlah_sekrang + 1;
                     
                     data_jumlah[index_kembar] = jumlah_tampil;
                     console.log(data_jumlah[index_kembar]);
                     
                     data_total_harga[index_kembar] = data_harga[index_kembar] * data_jumlah[index_kembar];
                 }
                 
                 
                 else
                 {
                    data_nama.push(nama);
                    data_jumlah.push(jumlah);
                    data_harga.push(harga);
                    data_total_harga.push(jumlah * harga);

                    var length = data_nama.length;
                 }
                 
                 // Ini sudauh di luar if else yg diatas !
                 
                 
                 // Menghitung jumlah menu
                    var parameter_jumlah = 0;
                    for (var i = 0; i< data_nama.length; i++)
                    {
                       parameter_jumlah = parameter_jumlah + data_jumlah[i];
                    }
                    $('#jumlah_menu').html('Jumlah Menu : '+ parameter_jumlah);
                 
                 // Menghitung Grand Total
                    var parameter_grantotal = 0;
                    for (var i = 0; i < data_nama.length; i++)
                    {
                       parameter_grantotal = data_total_harga[i] + parameter_grantotal;
                    }
                    $('#grand_total').html('Grand Total : ' + parameter_grantotal);
                    
                 //Memasukan & menampilkan data di layar
                    table.rows().remove().draw() ;
                    for(var i = 0; i < data_nama.length; i++)
                    {  
                        table.row.add
                        ([
                            '<p style="text-align: center;"> '+data_nama[i]+' </p>',
                            '<p style="text-align: center;"> '+data_jumlah[i]+' </p>',
                            '<p style="text-align: center;"> '+data_harga[i]+' </p>',
                            '<p style="text-align: center;"> '+data_total_harga[i]+' </p>',
                            '<p> <input type="button" value="Hapus" style="texta-align: center; " onclick="hapus_data('+i+')"> </p>'
                        ]) .draw(false);
                    }
             }
             
             
             
             
             function hapus_data (i)
             {
                 data_nama.splice(i,1);
                 data_jumlah.splice(i,1);
                 data_harga.splice(i,1);
                 data_total_harga.splice(i,1);
                 
                 var length = data_nama.length;
                
                
                // Menghitung jumlah menu
                    var parameter_jumlah = 0;
                    for (var i = 0; i< data_nama.length; i++)
                    {
                       parameter_jumlah = parameter_jumlah + data_jumlah[i];
                    }
                    $('#jumlah_menu').html('Jumlah Menu : '+ parameter_jumlah);
                 
                 // Menghitung Grand Total
                    var parameter_grantotal = 0;
                    for (var i = 0; i < data_nama.length; i++)
                    {
                       parameter_grantotal = data_total_harga[i] + parameter_grantotal;
                    }
                    $('#grand_total').html('Grand Total : ' + parameter_grantotal);
                    
                
                table.rows().remove().draw() ;// reset dt tble
                for(var i = 0; i < length; i++)
                {
                    table.row.add 
                    ([
                        '<p style="text-align: center;">'+data_nama[i]+'</p>',
                        '<p style="text-align: center;">'+data_jumlah[i]+'</p>',
                        '<p style="text-align: center;">'+data_harga[i]+'</p>',
                        '<p style="text-align: center;">'+data_total_harga[i]+'</p>',
                        '<input type="button" value="Hapus" onclick="hapus_data()">'
                    ]) .draw(false);
                }
             }   
             
            function bayar ()
            {
                // Menghitung Grand Total
                    var parameter_grantotal = 0;
                    for (var i = 0; i < data_nama.length; i++)
                    {
                       parameter_grantotal = data_total_harga[i] + parameter_grantotal;
                    }
                    var bayarr = parseInt(document.getElementById('bayar').value);
                    var kesimpulan;
                    
                    kesimpulan = bayarr - parameter_grantotal;
                    $('#kembalian').val(kesimpulan);
            }
        </script>
    </head>
    
    <body>
        <div class="container-fluid">

            <h1 style="text-align: center; margin-bottom: 80px;"> POINT OF SALE </h1>
            <hr>

            <div class="row">
                <style>
                .bulat
                {
                    border-radius: 10px;
                    border: 2px solid ;
                    width: 100%;
                    height: 150px;
                }
                </style>
            
                <div class="col-md-7">
                    <h1 style="text-align: center;"> Daftar Makanan </h1>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="bulat" style="text-align: center; background-image: url('gambar_makanan/nasi goreng.jpg'); background-repeat: no-repeat; background-size: 100% 100%;" onclick="submit_menu('nasi goreng');"> </div>
                        </div>

                        <div class="col-md-3">
                            <div class="bulat" style="text-align: center; background-image: url('gambar_makanan/bak mi goreng.jpg'); background-repeat: no-repeat; background-size: 100% 100%;"onclick="submit_menu('bak mie goreng');"> </div>
                        </div>

                        <div class="col-md-3">
                            <div class="bulat" style="text-align: center; background-image: url('gambar_makanan/bihun goreng.jpg'); background-repeat: no-repeat; background-size: 100% 100%;" onclick="submit_menu('bihun goreng')"> </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="bulat" style="text-align: center; background-image: url('gambar_makanan/indomie.jpg'); background-repeat: no-repeat; background-size: 100% 100%;" onclick="submit_menu('indomie')"> </div>
                        </div>
                    </div> <br> <br>
                    
                    <h1 style="text-align: center;"> Daftar Minuman </h1>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="bulat" style="text-align: center; background-image: url('gambar_minuman/es teh.jpg'); background-repeat: no-repeat; background-size: 100% 100%;" onclick="submit_menu('teh')"> </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="bulat" style="text-align: center; background-image: url('gambar_minuman/es jeruk.jpg'); background-repeat: no-repeat; background-size: 100% 100%;" onclick="submit_menu('jeruk')"> </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="bulat" style="text-align: center; background-image: url('gambar_minuman/es tebu.jpg'); background-repeat: no-repeat; background-size: 100% 100%;" onclick="submit_menu('tebu')"> </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="bulat" style="text-align: center; background-image: url('gambar_minuman/es degan.jpg'); background-repeat: no-repeat; background-size: 100% 100%;" onclick="submit_menu('degan')"> </div>
                        </div>
                    </div>
                </div>
                
                
                <div class="col-md-5">
                    <h2 style="text-align: center;"> Daftar Harga </h2>
                    <hr>
                    <label id="jumlah_menu" style="text-align: right; width: 100%; color: blue; font-size: 17px;"> </label>
                    <label id="grand_total" style="text-align: right; width: 100%; color: green;font-size: 17px;">  </label>
                    
                    <table align="right" style="text-align: right; right: 0px;">
                        <tr>
                            <td> <label style="color: purple"> Bayar | RP </label> </td>
                            <td> <input type="number" id="bayar"> </td>
                        </tr>
                        <tr>
                            <td> <input type="button" class="btn btn-success" value="Enter" onclick="bayar();"> </td>
                        </tr>
                        
                        <tr>
                            <td> <label style="color: purple"> Kembalian </label> </td>
                            <td> <input type="number" id="kembalian"> </td>
                        </tr>
                    </table>
                    
                    
                    <table id="datatabel" class="table table-hover" >
                        <thead>
                            <tr>
                                <th style="text-align: center"> Menu Makanan </th>
                                <th style="text-align: center"> Jumlah Menu </th>
                                <th style="text-align: center"> Harga </th>
                                <th style="text-align: center"> Total Harga </th>
                                <th style="text-align: center"> Delete </th>
                            </tr>
                        </thead>
                    </table>
                    
                </div>
                
            </div>         
        </div>
        <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<!--        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>-->
        <!-- Include all compiled plugins (below), or include individual files as needed -->
        <script src="js/bootstrap.min.js"></script>
    </body>
</html>