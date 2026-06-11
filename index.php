<?php
$totaltransaksi = 0;

function setnama($nama) {
    if ($nama == "") {
        return "Validasi Gagal: Nama tidak boleh kosong.";
    }
    return $nama;
}

function setNoHp($nohp) {
    if ($nohp < 1000000000) {
        return "Validasi Gagal: Nomor HP minimal 10 digit.";
    }
    return $nohp;
}

function gettarif($paket) {
    if ($paket == "GoRide Premium") {
        return 2500;
    } 
    else if ($paket == "GoRide Prioritas") {
        return 3000;
    } 
    else if ($paket == "GoCar") {
        return 4500;
    } 
    else if ($paket == "GoCar XL") {
        return 6000;
    } 
    else if ($paket == "GoFood") {
        return 2000;
    }

    return 0;
}

function hitungdiskonvoucher($kodevoucher) {

    if ($kodevoucher == "") {
        return 0;
    }

    if ($kodevoucher == "HEMAT10") {
        return 0.1;
    } 
    else if ($kodevoucher == "HEMAT20") {
        return 0.2;
    } 
    else if ($kodevoucher == "HEMAT30") {
        return 0.3;
    }

    return "Validasi Gagal: Voucher tidak sesuai daftar.";
}

function getbiayaadmin($metode) {

    if ($metode == "ewallet") {
        return 1000;
    } 
    else if ($metode == "transferbank") {
        return 2500;
    }

    return 0;
}

function prosesTransaksi($pelanggan, $paket, $metode_bayar, $kode_voucher, $jarak) {

    global $totaltransaksi;

    if ($jarak <= 0) {
        return "Validasi Gagal: Jarak harus lebih dari 0.";
    }

    $tarif = gettarif($paket);
    $subtotal = $tarif * $jarak;

    $diskon_member = 0;

    if ($subtotal > 50000) {
        $diskon_member = $subtotal * 0.05;
    }

    $persen_voucher = hitungdiskonvoucher($kode_voucher);

    if (is_string($persen_voucher)) {
        return $persen_voucher;
    }

    $diskon_voucher = $subtotal * $persen_voucher;
    $biaya_admin = getbiayaadmin($metode_bayar);
    $total_akhir = $subtotal - $diskon_member - $diskon_voucher + $biaya_admin;
    $poin = floor($total_akhir / 10000);
    $totaltransaksi += $total_akhir;

    return [
        'tarif' => $tarif,
        'subtotal' => $subtotal,
        'diskon_member' => $diskon_member,
        'diskon_voucher' => $diskon_voucher,
        'biaya_admin' => $biaya_admin,
        'total_akhir' => $total_akhir,
        'poin' => $poin
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tugas Transaksi Ojek Online</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f9fa;
            color: #333;
            padding: 30px;
        }

        h2, h3 {
            color: #2c3e50;
        }

        form {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            max-width: 550px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
        }

        input[type="text"], input[type="number"], select {
            width: 95%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button[type="submit"] {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
        }

        hr {
            border: 0;
            height: 1px;
            background: #ddd;
            margin: 25px 0;
        }

        .output-box {
            background-color: #e8f4fd;
            border-left: 5px solid #3498db;
            padding: 15px 20px;
            border-radius: 4px;
            max-width: 550px;
            line-height: 1.7;
        }

        .error-box {
            background-color: #fdf2f2;
            border-left: 5px solid red;
            padding: 15px 20px;
            border-radius: 4px;
            max-width: 550px;
        }
    </style>
</head>

<body>

<h2>Form Pemesanan Layanan</h2>

<form method="POST">
    <table border="0" cellpadding="8">

        <tr>
            <td>Nama Pelanggan</td>
            <td>:</td>
            <td><input type="text" name="nama" required></td>
        </tr>

        <tr>
            <td>Nomor HP</td>
            <td>:</td>
            <td><input type="text" name="nohp" required></td>
        </tr>

        <tr>
            <td>Pilih Paket Layanan</td>
            <td>:</td>
            <td>
                <select name="paket" required>
                    <option value="">Pilih Layanan</option>
                    <option value="GoRide Premium">GoRide Premium</option>
                    <option value="GoRide Prioritas">GoRide Prioritas</option>
                    <option value="GoCar">GoCar</option>
                    <option value="GoCar XL">GoCar XL</option>
                    <option value="GoFood">GoFood</option>
                </select>
            </td>
        </tr>

        <tr>
            <td>Jarak (Km)</td>
            <td>:</td>
            <td><input type="number" name="jarak" min="1" required></td>
        </tr>

        <tr>
            <td>Metode Pembayaran</td>
            <td>:</td>
            <td>
                <select name="metode_bayar" required>
                    <option value="">Pilih Metode</option>
                    <option value="cash">Cash</option>
                    <option value="ewallet">E-Wallet</option>
                    <option value="transferbank">Transfer Bank</option>
                </select>
            </td>
        </tr>

        <tr>
            <td>Kode Voucher</td>
            <td>:</td>
            <td><input type="text" name="kode_voucher"></td>
        </tr>

        <tr>
            <td></td>
            <td></td>
            <td><button type="submit" name="hitung">Proses Transaksi</button></td>
        </tr>

    </table>
</form>

<hr>

<?php

if (isset($_POST['hitung'])) {

    $nama = $_POST['nama'];
    $nohp = $_POST['nohp'];
    $paket = $_POST['paket'];
    $jarak = $_POST['jarak'];
    $metode_bayar = $_POST['metode_bayar'];
    $kode_voucher = $_POST['kode_voucher'];

    $cek_nama = setnama($nama);
    $cek_nohp = setNoHp($nohp);

    if (is_string($cek_nama) && $cek_nama != $nama) {

        echo "<div class='error-box'>";
        echo "<h3 style='color:red;'>$cek_nama</h3>";
        echo "</div>";
    }

    else if (is_string($cek_nohp) && $cek_nohp != $nohp) {

        echo "<div class='error-box'>";
        echo "<h3 style='color:red;'>$cek_nohp</h3>";
        echo "</div>";
    }

    else {

        $hasil_akhir = prosesTransaksi($nama, $paket, $metode_bayar, $kode_voucher, $jarak);

        if (is_string($hasil_akhir)) {

            echo "<div class='error-box'>";
            echo "<h3 style='color:red;'>$hasil_akhir</h3>";
            echo "</div>";
        }

        else {

            echo "<div class='output-box'>";

            echo "<h3 style='color:#2980b9;'>Hasil Transaksi:</h3>";

            echo "Nama Pelanggan: " . $cek_nama . "<br>";
            echo "Nomor HP: " . $cek_nohp . "<br>";
            echo "Layanan: " . $paket . "<br>";
            echo "Jarak: " . $jarak . " Km<br>";
            echo "Metode Bayar: " . $metode_bayar . "<br><br>";
            echo "Tarif per Km: Rp " . number_format($hasil_akhir['tarif'],0,',','.') . "<br>";
            echo "Subtotal: Rp " .
            number_format($hasil_akhir['tarif'],0,',','.') .
            " x " . $jarak .
            " = Rp " .
            number_format($hasil_akhir['subtotal'],0,',','.') . "<br>";
            echo "Diskon Member (5%): Rp " .
            number_format($hasil_akhir['diskon_member'],0,',','.') . "<br>";
            echo "Diskon Voucher: Rp " .
            number_format($hasil_akhir['diskon_voucher'],0,',','.') . "<br>";
            echo "Biaya Admin: Rp " .
            number_format($hasil_akhir['biaya_admin'],0,',','.') . "<br><br>";
            echo "Total Biaya:<br>";
            echo "Rp " .
            number_format($hasil_akhir['subtotal'],0,',','.') . " - Rp " .
            number_format($hasil_akhir['diskon_member'],0,',','.') ." - Rp " .
            number_format($hasil_akhir['diskon_voucher'],0,',','.') . " + Rp " .
            number_format($hasil_akhir['biaya_admin'],0,',','.') ." = <b>Rp " .
            number_format($hasil_akhir['total_akhir'],0,',','.') ."</b><br>";
            
            echo "Poin yang Didapat: <b>" . $hasil_akhir['poin'];
            
            echo "</div>";
        }
    }
}
?>
</body>
</html>