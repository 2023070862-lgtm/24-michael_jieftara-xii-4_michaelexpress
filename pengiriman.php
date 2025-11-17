<?php
// =============================
// KONEKSI DATABASE
// =============================
$host   = "localhost";
$user   = "root";
$pass   = "mysql";   // ubah jika password MySQL beda
$dbname = "mj.express";

$conn = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}


// =============================
// PROSES SAAT FORM DIKIRIM
// =============================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Generate Resi Random
    $resi = "MJ" . rand(100000, 999999);

    // Ambil data dari form
    $nama_pengirim  = $_POST['nama_pengirim'];
    $nama_penerima  = $_POST['nama_penerima'];
    $alamat         = $_POST['alamat'];
    $no_hp          = $_POST['no_hp'];
    $jenis_paket    = $_POST['jenis_paket'];
    $berat          = $_POST['berat'];

    // Query Simpan
    $sql = "INSERT INTO pengiriman (resi, nama_pengirim, nama_penerima, alamat, no_hp, jenis_paket, berat)
            VALUES ('$resi', '$nama_pengirim', '$nama_penerima', '$alamat', '$no_hp', '$jenis_paket', '$berat')";

    if ($conn->query($sql) === TRUE) {
        echo "
        <script>
            alert('Paket Anda berhasil dikirim!\\nSilahkan menuju kantor terdekat.\\n\\nNomor Resi: $resi');
            window.location.href = 'landingpage.php';
        </script>
        ";
        exit;
    } else {
        echo "Gagal menyimpan: " . $conn->error;
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengiriman Barang - MJ EXPRESS</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #d60000;
            padding: 15px 30px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h1 { margin: 0; font-size: 22px; }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            background-color: #a30000;
            padding: 10px 18px;
            border-radius: 5px;
        }

        .navbar a:hover { background-color: #7a0000; }

        .container { display: flex; justify-content: center; margin-top: 40px; padding: 20px; }

        .form-card {
            width: 420px;
            background-color: #fff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
            border-top: 5px solid #d60000;
        }

        .form-card h2 { text-align: center; margin-top: 0; color: #d60000; }

        .form-group { margin-bottom: 18px; }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            color: #333;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            border: 1px solid #bbb;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .form-group textarea { height: 80px; resize: none; }

        .btn-submit {
            width: 100%;
            padding: 12px;
            color: white;
            background-color: #d60000;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover { background-color: #a30000; }
    </style>
</head>
<body>

    <div class="navbar">
        <h1>MJ EXPRESS</h1>
        <a href="landingpage.php">Landing Page</a>
    </div>

    <div class="container">
        <div class="form-card">
            <h2>Form Pengiriman Barang</h2>

            <form method="POST" action="">

                <div class="form-group">
                    <label>Nama Pengirim</label>
                    <input type="text" name="nama_pengirim" required>
                </div>

                <div class="form-group">
                    <label>Nama Penerima</label>
                    <input type="text" name="nama_penerima" required>
                </div>

                <div class="form-group">
                    <label>Alamat Tujuan</label>
                    <textarea name="alamat" required></textarea>
                </div>

                <div class="form-group">
                    <label>Nomor HP Penerima</label>
                    <input type="number" name="no_hp" required>
                </div>

                <div class="form-group">
                    <label>Jenis Paket</label>
                    <select name="jenis_paket" required>
                        <option value="">-- Pilih Jenis Paket --</option>
                        <option value="Dokumen">Dokumen</option>
                        <option value="Paket Sedang">Paket Sedang</option>
                        <option value="Paket Besar">Paket Besar</option>
                        <option value="Makanan">Makanan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Berat (Kg)</label>
                    <input type="number" name="berat" required>
                </div>

                <input type="submit" value="Kirim Paket" class="btn-submit">
            </form>
        </div>
    </div>

</body>
</html>
