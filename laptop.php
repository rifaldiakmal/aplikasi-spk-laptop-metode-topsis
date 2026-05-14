<?php
  include "header.php";
include "menu.php";
  ini_set("display_errors","Off");
  include("connect.php");
?>


<div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Bread crumb and right sidebar toggle -->
                <!-- ============================================================== -->
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">DATA LAPTOP</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                            <li class="breadcrumb-item active">Data Laptop>
                        </ol>
                    </div>
                   
                </div>
                <!-- ============================================================== -->
                <!-- End Bread crumb and right sidebar toggle -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-block">
                  <p align="left"><a class='btn btn-primary' href="tambahdatalaptop.php">Tambah Data Laptop</a></p> 
                              
                 <div class="table-responsive">               
                <table id="datatable" class="table table-striped table-bordered" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama Laptop</th>
                                            <th>Prossesor</th>
                                            <th>Dimensi Layar</th>
                                            <th>RAM</th>
                                            <th>VGA</th>
                                            <th>Daya Tahan Baterai</th>
                                            <th>Storage</th>
                                            <th>Price</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        

                                        <?php

                                        $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

                                        if($keyword != ''){
                                            $keyword = mysqli_real_escape_string($koneksi, $keyword);

                                            $sql = "SELECT * FROM t_laptop 
                                                    WHERE LOWER(nama_laptop) LIKE LOWER('%$keyword%')
                                                    OR LOWER(Processor) LIKE LOWER('%$keyword%')
                                                    OR LOWER(VGA) LIKE LOWER('%$keyword%')
                                                    ORDER BY id_laptop DESC";
                                        } else {
                                            $sql = "SELECT * FROM t_laptop ORDER BY id_laptop DESC";
                                        }

                                        $query = mysqli_query($koneksi, $sql);

                                        $no=1;

                                        while ($row = mysqli_fetch_assoc($query)){
                                            ?>

                                          <tr>

                                            <td><?php echo $no; ?></td>
                                            <td><?php echo $row['nama_laptop']; ?></td>
                                            <td><?php echo $row['Processor']; ?></td>
                                            <td><?php echo $row['Dimensi_layar']; ?></td>
                                            <td><?php echo $row['RAM']; ?></td>
                                            <td><?php echo $row['VGA']; ?></td>
                                            <td><?php echo $row['Daya_tahan_baterai']; ?></td>
                                            <td><?php echo $row['Storage']; ?></td>
                                            <td><?php echo $row['Price']; ?></td>
                                            
                                             

                                        <?php

                                              
                                              print("
                                                <td>
                                                <a class='btn btn-warning' href='editlaptop.php?idk=".$row['id_laptop']."'>
                                                Ubah
                                                </a>
                                                <a class='btn btn-danger' href=javascript:KonfirmasiHapus('deletelaptop.php?idk','$row[id_laptop]')>
                                                Hapus
                                                </a>
                                                <a class='btn btn-primary' href=inputkamaradmin.php?idk=$row[id_laptop]>
                                                Tambah Data Laptop
                                                </a>
                                                </td>
                                              </tr>");
                                              

                                              $no++;

                                        ?>
                                        </tr>
                                        <?php }?>
                                        

                                    </tbody>
                                </table>
                               </div> 
                                
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            
           
    
        
        <script type="text/javascript">
            $(function() {
                $("#datatable").dataTable();
            });
        </script>
<?php
include "footer.php";
?>