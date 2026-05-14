<?php
  include "header.php";
include "menu.php";
  ini_set("display_errors","Off");
  error_reporting(E_ALL);
  include("connect.php");
?>
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap4.min.js"></script>

<div class="page-wrapper">
            
            <div class="container-fluid">
                
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">Dashboard</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>
                   
                </div>
                
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-block">
                                
                                
                                
                        <?php

                                function get_kriteria_all($koneksi){

                                            $kri = array();
                                            $kep = array();
                                            $cb = array();

                                            $query = mysqli_query($koneksi, "SELECT * FROM kriteria ORDER BY id_kriteria");

                                            while ($data = mysqli_fetch_assoc($query)) {
                                                $id = $data['id_kriteria'];

                                                $kri[$id] = $data['nama_kriteria'];
                                                $kep[$id] = $data['bobot'];
                                                $cb[$id] = $data['atribut'];
                                            }
                                            
                                            return array(
                                                'kri' => $kri,
                                                'kep' => $kep,
                                                'cb'  => $cb
                                            );
                                        }

                                function jml_alternatif($koneksi){  

                                            $query = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM t_laptop");
                                            $data = mysqli_fetch_assoc($query);

                                            return $data['total'];
                                            
                                        }

                                function get_alt_name($koneksi){
                                            
                                            $alt = array();
                                            $query = mysqli_query($koneksi, "SELECT * FROM t_laptop ORDER BY id_laptop");
                                            while ($data = mysqli_fetch_assoc($query)) {
                                                $alt[$data['id_laptop']] = $data['nama_laptop'];
                                            }    

                                            return $alt;

                                        }

                                function get_alternatif_kriteria($koneksi){

                                            $data = array();

                                            $query = mysqli_query($koneksi, "SELECT * FROM analisa");
                                            while ($row = mysqli_fetch_assoc($query)){
                                                $data[$row['id_laptop']][$row['id_kriteria']] = $row['nilainya'];
                                            }
                                            return $data;
                                        }

                                function pembagi($alternatifkriteria){

                                    $pembagi = array();
    
                                    foreach ($alternatifkriteria as $id_laptop => $kriteria)
                                    {
                                        foreach ($kriteria as $id_kriteria => $nilai){

                                            // inisialisasi
                                            if (!isset($pembagi[$id_kriteria])) {
                                                $pembagi[$id_kriteria] = 0;
                                            }
                                            // jumlah kuadrat
                                            $pembagi[$id_kriteria] += pow($nilai, 2);
                                        }
                                    }
                                     // akar
                                    foreach ($pembagi as $id_kriteria => $nilai) {
                                         $pembagi[$id_kriteria] = sqrt($nilai);
                                    }

                                    return $pembagi;
                                }
                                function print_ar($kri){
                                echo "<pre>";
                                print_r($kriteria);
                                echo "</pre>";
                                }


                                $data = get_kriteria_all($koneksi);

                                $kri = $data['kri'];
                                $kep = $data['kep'];
                                $cb = $data['cb'];

                                $alternatifkriteria = get_alternatif_kriteria($koneksi);

                                $alt_name = get_alt_name($koneksi);


                                ?>

    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-center">
          <h1 class="mt-5">PERHITUNGAN TOPSIS</h1>

          <div class="panel panel-default">
                        
                        <div class="panel-body">
                            <div class="table-responsive">
                                
                            <ul class="nav nav-tabs">
                              <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#home">Matrix Ternormalisasi</a>
                              </li>
                              <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#menu1">Matrix Normalisasi Terbobot</a>
                              </li>
                              <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#menu2">Solusi Ideal positif Negatif</a>
                              </li>
                              <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#menu3">Preferensi</a>
                              </li>
                            </ul>

                            <!-- Tab panes -->
                            <div class="tab-content">
                              <div class="tab-pane container active" id="home">
                                <hr>
                                <h3 class="page-head-line">HASIL ANALISA</h3>
                                <hr>

                                    <div class="table-responsive">
                              

                                <table class="table table-striped table-bordered table-hover">

                                    <thead>
                                        <tr><th>Alternatif / Kriteria</th>

                                        <?php
                                        foreach ($kri as $nama_kriteria){
                                            echo "<th>" .ucwords($nama_kriteria)."</th>";
                                            
                                        }
                                        ?>
                                        </tr>
                                    </thead>
                                    
                                    <tr>
                                        <?php
                                        foreach ($alternatifkriteria as $id_laptop => $kriteria) {

                                            echo "<tr>";
                                            echo "<td><b>" . ucwords($alt_name[$id_laptop]) . "</b></td>";

                                            foreach ($kriteria as $id_kriteria => $nama_kriteria) {
                                                 $nilai = isset($kriteria [$id_kriteria])
                                                 ? $kriteria[$id_kriteria]
                                                 : 0;

                                                 echo "<td>" . $nilai . "</td>";
                                            }
                                            echo "</tr>";

                                        }

                                        ?>

                                    </tr>
                                    

                                </table>





                            </div>
                                 
                                <hr>
                                <h3 class="page-head-line">PEMBAGI</h3>
                                <hr>

                                    <div class="table-responsive">
                              

                                <table class="table table-striped table-bordered table-hover">

                                    <thead>
                                        <tr><th>#</th>

                                        <?php
                                        foreach ($kri as $nama_kriteria){
                                            echo "<th>" .ucwords($nama_kriteria)."</th>";
                                            
                                        }
                                        ?>
                                        </tr>
                                    </thead>
                                    
                                    <tr><td><b>Pembagi</b></td>

                                    <?php
                                    
                                        foreach ($kriteria as $id_kriteria => $nama_kriteria)
                                        {
                                            $total = 0;
                                            
                                            foreach ($alternatifkriteria as $id_laptop => $nilai_kriteria)
                                            {
                                                $nilai = isset($nilai_kriteria[$id_kriteria]) ? (float)$nilai_kriteria[$id_kriteria] : 0;
                                                $total += pow($nilai, 2);
                                            }
                                            
                                            $pembagi[$id_kriteria] = ($total > 0) ? round(sqrt($total), 4) : 0;
                                            echo "<td>".$pembagi[$id_kriteria]."</td>";

                                        }
                                                                        
                                    ?>

                                    </tr>
                                </table>

                                



                            </div>
                            <hr>
                            <h3 class="page-head-line">MATRIX TERNORMALISASI</h3>
                            <hr>

                                    <div class="table-responsive">
                              

                                <table class="table table-striped table-bordered table-hover">

                                    <thead>
                                        <tr><th>Alternatif / Kriteria</th>

                                        <?php
                                        foreach ($kri as $nama_kriteria){
                                            echo "<th>" .ucwords($nama_kriteria)."</th>";
                                            
                                        }
                                        ?>
                                        </tr>
                                    </thead>
                                    
                                    <tr>
                                        <?php
                                        
                                        foreach ($alternatifkriteria as $id_laptop => $nilai_kriteria){
                                            echo "<tr>";
                                            echo "<td><b>" . ucwords($alt_name[$id_laptop]) . "</b></td>";
                                            foreach ($kriteria as $id_kriteria => $nama_kriteria){
                                                
                                                $nilai = isset($nilai_kriteria[$id_kriteria]) 
                                                ? $nilai_kriteria[$id_kriteria]
                                                : 0;
                                                
                                                $pembagi_nilai = (!empty($pembagi[$id_kriteria]) && $pembagi[$id_kriteria] != 0)
                                                ? $pembagi[$id_kriteria]
                                                : 1;

                                                
                                                $nor[$id_laptop][$id_kriteria] = $nilai / $pembagi_nilai;
                                                

                                                echo "<td>" . round($nor[$id_laptop][$id_kriteria], 4) . "</td>";
                                            }
                                            echo "</tr>";
                                        }
                                        ?>

                                    </tr>
                                    

                                </table>


                                <?php
                                        $total_bobot = array_sum($kep);
                                        $wb = array();
                                    
                                        foreach ($kep as $id_kriteria => $bobot) {
                                            $wb[$id_kriteria] = ($total_bobot != 0) ? ($bobot / $total_bobot) : 0;
                                        }
                                        ?>


                            </div>

                              </div>

                              <div class="tab-pane container fade" id="menu1">
                                <hr>
                                <h3 class="page-head-line">MATRIX NORMALISASI TERBOBOT</h3>
                                <hr>


                                    <div class="table-responsive">
                              

                                <table class="table table-striped table-bordered table-hover">

                                    <thead>
                                        <tr><th>Alternatif / Kriteria</th>

                                        <?php
                                        foreach ($kri as $nama_kriteria){
                                            echo "<th>" .ucwords($nama_kriteria)."</th>";
                                            
                                        }
                                        ?>
                                        </tr>
                                    </thead>
                                    
                                    <tr>
                                        <?php
                                        foreach ($alternatifkriteria as $id_laptop => $nilai_kriteria){

                                         echo "<tr>";
                                        echo "<td><b>" . ucwords($alt_name[$id_laptop]) . "</b></td>";

                                        foreach ($kriteria as $id_kriteria => $nama_kriteria){

                                        // ambil nilai
                                        $nilai = isset($nilai_kriteria[$id_kriteria]) 
                                        ? floatval($nilai_kriteria[$id_kriteria]) 
                                        : 0;

                                        // pembagi
                                        $pembagi_nilai = (!empty($pembagi[$id_kriteria]) && $pembagi[$id_kriteria] != 0) 
                                         ? $pembagi[$id_kriteria] 
                                        : 1;

                                        // normalisasi
                                        $nor[$id_laptop][$id_kriteria] = $nilai / $pembagi_nilai;

                                        // bobot (PASTIKAN SUDAH DINORMALISASI)
                                        $bobot = isset($wb[$id_kriteria]) ? $wb[$id_kriteria] : 0;

                                        // normalisasi terbobot
                                        $nor_bobot[$id_laptop][$id_kriteria] = $nor[$id_laptop][$id_kriteria] * $bobot;

                                        echo "<td>" . round($nor_bobot[$id_laptop][$id_kriteria], 4) . "</td>";
                                        }

                                        echo "</tr>";
                                        }
                                        ?>

                                    </tr>
                                    

                                </table>

                                <?php
                                // Definisikan array utama (sebelum loop tabel norbobot selesai)
                                        foreach ($nor_bobot as $id_laptop => $nilai_kriteria)
                                        foreach ($alternatifkriteria as $idlaptop => $nilaikriteria) {
                                            foreach ($kriteria as $idkriteria => $namakriteria) {
                                                $nilai = isset($nilaikriteria[$idkriteria]) ? floatval($nilaikriteria[$idkriteria]) : 0;
                                                $pembagi_val = (!empty($pembagi[$idkriteria]) && $pembagi[$idkriteria] != 0) ? $pembagi[$idkriteria] : 1;
                                                $normalisasi = $nilai / $pembagi_val;
                                                $bobot = isset($wb[$idkriteria]) ? $wb[$idkriteria] : 0;
                                                $nor_bobot[$idlaptop][$idkriteria] = $normalisasi * $bobot;
                                            }
                                        }

                                                                        
                                    ?>



                            </div>

                              </div>

                              <div class="tab-pane container fade" id="menu2">
                                <hr>
                                <h3 class="page-head-line">Min Max Berdasarkan Cost Benefit Kriteria</h3>
                                <hr>

                                <div class="table-responsive">
                              

                                <table class="table table-striped table-bordered table-hover">

                                    <thead>
                                        <tr><th>#</th>

                                        <?php
                                        foreach ($kri as $nama_kriteria){
                                            echo "<th>" .ucwords($nama_kriteria)."</th>";
                                            
                                        }
                                        ?>
                                        </tr>
                                    </thead>
                                    
                                    <tr><td><b>A+</b></td>

                                    <?php
                                    foreach ($kriteria as $id_kriteria => $nama_kriteria) {
                                        $temp = array();

                                        foreach ($alternatifkriteria as $id_laptop => $nilai_kriteria){
                                            $temp[] = isset($nor_bobot[$id_laptop][$id_kriteria])
                                            ? $nor_bobot[$id_laptop][$id_kriteria]
                                            : 0;
                                        }
                                        if (!empty($temp)){
                                            if ($cb[$id_kriteria] == 'benefit') {
                                                $aplus[$id_kriteria] = max($temp);
                                            } else {
                                                $aplus[$id_kriteria] = min($temp);
                                            }
                                        } else {
                                            $aplus[$id_kriteria] = 0;
                                        }
                                        echo "<td>" . round($aplus[$id_kriteria], 4) . "</td>";
                                    }
                                    ?>
                                    </tr>

                                    <tr><td><b>A-</b></td>

                                    <?php
                                    foreach ($kriteria as $id_kriteria => $nama_kriteria){
                                        $temp = array();

                                        foreach ($alternatifkriteria as $id_laptop => $nilai_kriteria){
                                            $temp[] = isset($nor_bobot[$id_laptop][$id_kriteria])
                                            ? $nor_bobot[$id_laptop][$id_kriteria]
                                            : 0;
                                        }
                                        if (!empty($temp)){
                                            if ($cb[$id_kriteria] == 'benefit') {
                                                $amin[$id_kriteria] = min($temp);
                                            } else {
                                                $amin[$id_kriteria] = max($temp);
                                            }
                                        } else {
                                            $amin[$id_kriteria] = 0;
                                        }
                                        echo "<td>" . round($amin[$id_kriteria], 4) . "</td>";
                                    }
                                    ?>
                                    </tr>


                                </table>
                                <?php
                                    $dplus = array();
                                    $dmin = array();

                                    foreach ($alternatifkriteria as $id_laptop => $nilai_kriteria) {
                                        $dplus[$id_laptop] = 0;
                                        $dmin[$id_laptop] = 0;

                                        foreach ($kriteria as $id_kriteria => $nama_kriteria) {
                                            $y = isset($nor_bobot[$id_laptop][$id_kriteria]) ? $nor_bobot[$id_laptop][$id_kriteria] : 0;
                                            $ap = isset($aplus[$id_kriteria]) ? $aplus[$id_kriteria] : 0;
                                            $am = isset($amin[$id_kriteria]) ? $amin[$id_kriteria] : 0;

                                            $dplus[$id_laptop] += pow($y - $ap, 2);
                                            $dmin[$id_laptop] += pow($y - $am, 2);
                                        }

                                        $dplus[$id_laptop] = sqrt($dplus[$id_laptop]);
                                        $dmin[$id_laptop] = sqrt($dmin[$id_laptop]);
                                    }
                                    ?>

                                <table class="table table-striped table-bordered table-hover">

                                    <thead><tr><th>#</th><th>D+</th><th>D-</th></tr></thead>
                                    
                                    
                                    <?php
                                    
                                        foreach ($alternatifkriteria as $id_laptop => $nilai_kriteria): ?>
                                            <tr>
                                                <td><b><?php echo ucwords($alt_name[$id_laptop]); ?></b></td>
                                                <td><?php echo round($dplus[$id_laptop], 8); ?></td>
                                                <td><?php echo round($dmin[$id_laptop], 8); ?></td>
                                            </tr>
                                        <?php endforeach;
                                                         
                                    ?>

                                    </tr>

                                    

                                    


                                </table>


                            </div>

                              </div>
                              <div class="tab-pane container fade" id="menu3">
                                <hr>
                                <h3 class="page-head-line">Preferensi</h3>
                                <hr>

                                <?php
                                        echo "<table class='table table-striped table-bordered table-hover'>";
                                        echo "<thead><tr><th></th><th>V</th></tr></thead>";
                                        echo "<tbody>";

                                        $v = array();

                                        foreach ($dplus as $id_laptop => $nilai_dplus) {
                                            echo "<tr>";
                                            echo "<td><b>" . ucwords($alt_name[$id_laptop]) . "</b></td>";

                                            $dp = isset($dplus[$id_laptop]) ? $dplus[$id_laptop] : 0;
                                            $dm = isset($dmin[$id_laptop]) ? $dmin[$id_laptop] : 0;

                                            $nilai = ($dp + $dm) != 0 ? ($dm / ($dp + $dm)) : 0;

                                            $v[$id_laptop] = $nilai;
                                            echo "<td>" . round($nilai, 6) . "</td>";
                                            echo "</tr>";
                                        }

                                        echo "</tbody>";
                                        echo "</table><hr>";

                                        arsort($v);

                                        $hsl = array();
                                        $rank = 1;
                                        foreach ($v as $id_laptop => $nilai) {
                                            $hsl[] = array(
                                                'id' => $id_laptop,
                                                'nama' => $alt_name[$id_laptop],
                                                'nilai' => $nilai,
                                                'rank' => $rank
                                            );
                                            $rank++;
                                        }

                                        $terbaik = $hsl[0];
                                        ?>
                                    
                                    <?php
                                    echo "<b>Hasil Akhir Analisa</b><br>";
                                    echo "Berikut ini hasil analisa diurutkan berdasarkan hasil nilai tertinggi.<br>";
                                    echo "Jadi dapat disimpulkan bahwa Alternatif terbaik adalah <b>" . ucwords($terbaik['nama']) . "</b> dengan nilai <b>" . round($terbaik['nilai'], 6) . "</b>.";

                                    echo "<table class='table table-striped table-bordered table-hover'>";
                                    echo "<thead><tr><th>No.</th><th>Alternatif</th><th>Hasil Akhir</th><th>Hasil Keputusan</th></tr></thead>";
                                    echo "<tbody>";

                                    foreach ($hsl as $row) {
                                        $rank = $row['rank'];

                                        if ($rank == 1 || $rank == 2) {
                                            $keputusan = "Laptop ini cocok untuk programmer";
                                            $style = "style='background:#d4edda; font-weight:bold;'";
                                        } elseif ($rank == 3 || $rank == 4) {
                                            $keputusan = "Laptop ini cocok untuk desain grafis";
                                            $style = "style='background:#fff3cd;'";
                                        } else {
                                            $keputusan = "Laptop ini cocok untuk pemula";
                                            $style = "style='background:#f8d7da;'";
                                        }

                                        echo "<tr $style>";
                                        echo "<td>" . $rank . "</td>";
                                        echo "<td>" . ucwords($row['nama']) . "</td>";
                                        echo "<td>" . round($row['nilai'], 6) . "</td>";
                                        echo "<td>" . $keputusan . "</td>";
                                        echo "</tr>";
                                    }

                                    echo "</tbody></table><hr>";
                                    ?>


                              </div>
                            </div>


                            </div>
                        </div>
                    </div>
          
        </div>
      </div>
    </div>

                            
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>


<?php
include 'footer.php';
?>