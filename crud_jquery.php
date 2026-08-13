<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
        <title>Bootstrap 101 Template</title>
        <script src="datatables/js/jquery-1.12.3.js"></script>
        <!-- Bootstrap -->
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="datatables/css/jquery.dataTables.min.css" rel="stylesheet">
        <link href="datatables/css/dataTables.bootstrap.css" rel="stylesheet">
       
        <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
        <script src="datatables/js/jquery-1.12.3.js"></script>
        <script src="datatables/js/jquery.dataTables.min.js"></script>
        <script src="datatables/js/dataTables.bootstrap.js"></script>

    </head>

    <body>
        
<!--        <script>
            $(document).ready(function () 
            {
                var data = [];
                data.push("A");
                data.push("B");
                data.push("C");
                data.push("D");
                data.push("E");
                
                var length = data.length;
                
                for(var i = 0; i < length; i++)
                {
                    if (i == 2)
                    {
                        console.log(i);
                    }
                }
                
                
            });
        </script>-->
        <script>
            var table;
            $(document).ready(function ()
            {
                table = $("#example").DataTable
                 ({
                     "ordering": true,
                     "autoWidth": true,
                     "lengthChange": true,
                 }); 
             });
            
            //langkah 0 buat variabel array
            var data_nim = [];
            var data_nama = [];
            var data_jkel = [];
            
            function simpan ()
            {
                //langkah 1 isi variabel degan get data di form inputan sebelumnya
                var nim = document.getElementById('nim').value;
                var nama = document.getElementById('nama').value;
                var jkk = "";
                if ($('#laki').is(":checked"))
                {
                    jkk = "Laki-laki";
                }
                else if ($('#perempuan').is(":checked"))
                {
                    jkk = "Perempuan";
                }
                
                //langkah 2 memasukan variabel data tadi ke array yg langkah 0
                data_nim.push(nim);
                data_nama.push(nama);
                data_jkel.push(jkk);
                
                var length = data_nim.length;
                
                //langkah 3 memasukan & menampilkan data di layar
                table.rows().remove().draw() ;// reset dt tble (menghapus history cache data sebelumnya)
                for(var i = 0; i < length; i++)
                {
                    table.row.add 
                    ([
                        '<p style="text-align: center;">'+data_nim[i]+'</p>',
                        '<p style="text-align: center;">'+data_nama[i]+'</p>',
                        '<p style="text-align: center;">'+data_jkel[i]+'</p>',
                        '<input type="button" value="Edit" onclick="setData('+i+')">&nbsp;&nbsp;  <input type="button" value="Hapus" style="texta-align: center; " onclick="hapusdata('+i+')">'
                    ]) .draw(false);
                }
                resetkomponen();
            }
            
            function resetkomponen()
            {
                document.getElementById('nim').value = "";
                document.getElementById('nama').value = "";
                $('#laki').prop('checked', false);
                $('#perempuan').prop('checked', false);
            }
            
            
            function setData(index)
            {
                document.getElementById('kode').value = index; // set kode index
                
                document.getElementById('nim').value = data_nim[index];
                document.getElementById('nama').value = data_nama[index];
                var jk = data_jkel[index];
                if(jk === "Laki-laki")
                {
                    document.getElementById('laki').checked = true;
                }
                else if(jk === "Perempuan")
                {
                    document.getElementById('perempuan').checked = true;
                }
            }
            
            function perbarui ()
            {
                var index = document.getElementById('kode').value;
                
                var nim = document.getElementById('nim').value;
                var nama = document.getElementById('nama').value;
                var jkk = "";
                if ($('#laki').is(":checked"))
                {
                    jkk = "Laki-laki";
                }
                else if($('#perempuan').is(":checked"))
                {
                    jkk = "Perempuan";
                }
                
                data_nim[index] = nim;
                data_nama[index] = nama;
                data_jkel[index] = jkk;
                
                var length = data_nim.length;
                
                table.rows().remove().draw() ;// reset dt tble
                for(var i = 0; i < length; i++)
                {
                    table.row.add 
                    ([
                        '<p style="text-align: center;">'+data_nim[i]+'</p>',
                        '<p style="text-align: center;">'+data_nama[i]+'</p>',
                        '<p style="text-align: center;">'+data_jkel[i]+'</p>',
                        
                        '<input type="button" value="Edit" onclick="setData('+i+')">&nbsp;&nbsp;<input type="button" value="Hapus" onclick="hapusdata()">'
                    ]) .draw(false);
                }
                resetkomponen();
                
            }
            
            function hapusdata(index)
            {
                data_nim.splice(index,1);
                data_nama.splice(index,1);
                data_jkel.splice(index,1);
            
                var length = data_nim.length;
                
                table.rows().remove().draw() ;// reset dt tble
                for(var i = 0; i < length; i++)
                {
                    table.row.add 
                    ([
                        '<p style="text-align: center;">'+data_nim[i]+'</p>',
                        data_nama[i],
                        data_jkel[i],
                        '<input type="button" value="Edit" onclick="setData('+i+')">&nbsp;&nbsp;<input type="button" value="Hapus" onclick="hapusdata()">'
                    ]) .draw(false);
                }
                resetkomponen();
            }
        </script>
        
        
        
        
        
        <div class="container-fluid">
            <input type="hidden" id="kode" name="kode">
            <table>
                <tr>
                    <td> <label> Masukan NIM </label> </td>
                    <td> <input type="text" id="nim" placeholder="Masukan NIM"> </td>
                </tr>
                

                <tr>
                    <td> <label> Masukan Nama </label> </td>
                    <td> <input type="text" id="nama" placeholder="Masukan Nama"> </td>
                </tr>

                <tr>
                    <td> <label> Masukan Jenis Kelamin </label> </td>
                    <td> <label> <input type="radio" id="laki" name="jk"> Laki-laki </label> </td>
                    <td> <label> <input type="radio" id="perempuan" name="jk"> Perempuan </label> </td>
                </tr>
            </table>
            <input type="button" value="Simpan" onclick="simpan();"> 
            <input type="button" value="Update" onclick="perbarui();">
            <br><br>     

            <table class="table table-hover" id="example">
                <thead>
                    <tr>
                        <td style="text-align: center"> NIM </td>
                        <td style="text-align: center"> Nama </td>
                        <td style="text-align: center"> Jenis Kelamin </td>
                        <td style="text-align: center"> Aksi </td>
                    </tr>
                </thead>
                <tbody>
                    
                </tbody>
            </table>
        </div>


            
            <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
            <!-- Include all compiled plugins (below), or include individual files as needed -->
            <script src="js/bootstrap.min.js"></script>
    </body>
</html>