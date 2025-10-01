<html>
    <head>
        <title>PERSONAL WEB</title>
        <link rel="shorcut icon" href="gambar/logo_2.jpg" type="image/x-icon">
        <link rel="stylesheet" href="maulana.css">
    </head>

    <body>
        <!-- php -->
        <?php
        $nama="Sahal Dafa Maulana";
        $nim="102092400017";
        $kelas="SI-08-A";
        $prodi="Sistem informasi";
        $fakultas="Rekayasa Industri";
        ?>
        <!-- --------------------------------------------------------------------------------- -->
        <!-- Bagian atas -->
         <div>
            <div class="c-ulatas">
                <h1>Halo, saya <?php echo $nama?></h1>
            </div>
         </div>

         <div class="c-poto">
            <img src="PPP.jpg" class="c-gambar">
         </div>

        <!-- Isi Konten -->
        <div class="c-konten">
            <h2>Sosial Media</h2>
            <div class="c-fotoso">
                <a href="https://www.tiktok.com/@dudenjay0?is_from_webapp=1&sender_device=pc">
                    <img src="tiktok.png" class="c-sosmed" >
                </a>
                <a href="https://youtube.com/@sahaldafamaulana7048?si=7d_b6tuuEtfJFmHx">
                    <img src="youtube.png" class="c-sosmed" >
                </a>
                <a href="https://open.spotify.com/user/31k3filiq5nseeumqy3pttxbx5ia?si=befb0f076b3340fd">
                    <img src="spotify.png" class="c-sosmed" >
                </a>
                
            </div>
        </div>
        <table class="c-tabel">
            <tr>
                <th>Nama</th>
                <td><?php echo $nama?></td>
            </tr>
            <tr>
                <th>NIM</th>
                <td><?php echo $nim?></td>
            </tr>
            <tr>
                <th>Kelas</th>
                <td><?php echo $kelas?></td>
            </tr>
            <tr>
                <th>Prodi</th>
                <td><?php echo $prodi?></td>
            </tr>
            <tr>
                <th>Fakultas</th>
                <td><?php echo $fakultas?></td>
            </tr>
        </table>
    </body>
</html>