<?php 

    $koneksi = mysqli_connect("localhost", "root", "", "warung_abc");
    if ( !$koneksi) {
        die ("Koneksi gagal! " . mysqli_connect_error());
    }

?>