<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Biodata Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .form-section, .result-section {
            margin-bottom: 30px;
        }
        h2 {
            color: #555;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
            margin-top: 0;
        }
        form label, form input, form select, form textarea, form button {
            display: block;
            margin-bottom: 10px;
            width: 100%;
            box-sizing: border-box;
        }
        input[type="text"], input[type="email"], select, textarea {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .radio-group, .checkbox-group {
            margin-bottom: 15px;
        }
        .radio-group label, .checkbox-group label {
            display: inline-block;
            width: auto;
            margin-right: 20px;
        }
        input[type="radio"], input[type="checkbox"] {
            width: auto;
            margin-right: 5px;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="form-section">
        <h2>Form Biodata Mahasiswa</h2>
        <form action="" method="post">
            <label for="nama">Nama Lengkap:</label>
            <input type="text" id="nama" name="nama" required>

            <label for="nim">NIM:</label>
            <input type="text" id="nim" name="nim" required>

            <label for="prodi">Program Studi:</label>
            <select id="prodi" name="prodi" required>
                <option value="">-- Pilih Program Studi --</option>
                <option value="Informatika">Informatika</option>
                <option value="Sistem Informasi">Sistem Informasi</option>
                <option value="Teknik Elektro">Teknik Elektro</option>
            </select>

            <div class="radio-group">
                <label>Jenis Kelamin:</label>
                <input type="radio" id="laki" name="jenis_kelamin" value="Laki-laki" required>
                <label for="laki">Laki-laki</label>
                <input type="radio" id="perempuan" name="jenis_kelamin" value="Perempuan">
                <label for="perempuan">Perempuan</label>
            </div>

            <div class="checkbox-group">
                <label>Hobi:</label>
                <input type="checkbox" id="membaca" name="hobi[]" value="Membaca">
                <label for="membaca">Membaca</label>
                <input type="checkbox" id="olahraga" name="hobi[]" value="Olahraga">
                <label for="olahraga">Olahraga</label>
                <input type="checkbox" id="coding" name="hobi[]" value="Coding">
                <label for="coding">Coding</label>
                <input type="checkbox" id="traveling" name="hobi[]" value="Traveling">
                <label for="traveling">Traveling</label>
            </div>

            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat" rows="4" required></textarea>
            
            <button type="submit">Kirim Biodata</button>
        </form>
    </div>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama = $_POST['nama'];
        $nim = $_POST['nim'];
        $prodi = $_POST['prodi'];
        $jenis_kelamin = $_POST['jenis_kelamin'];
        $hobi = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "Tidak ada";
        $alamat = $_POST['alamat'];

        echo '<div class="result-section">';
        echo '<h2>Hasil Biodata</h2>';
        echo '<table>';
        echo '<tr><th>Nama Lengkap</th><td>' . htmlspecialchars($nama) . '</td></tr>';
        echo '<tr><th>NIM</th><td>' . htmlspecialchars($nim) . '</td></tr>';
        echo '<tr><th>Program Studi</th><td>' . htmlspecialchars($prodi) . '</td></tr>';
        echo '<tr><th>Jenis Kelamin</th><td>' . htmlspecialchars($jenis_kelamin) . '</td></tr>';
        echo '<tr><th>Hobi</th><td>' . htmlspecialchars($hobi) . '</td></tr>';
        echo '<tr><th>Alamat</th><td>' . nl2br(htmlspecialchars($alamat)) . '</td></tr>';
        echo '</table>';
        echo '</div>';
    }
    ?>

    ---
    
    <div class="form-section">
        <h2>Form Pencarian</h2>
        <form action="" method="get">
            <label for="keyword">Kata kunci pencarian:</label>
            <input type="text" id="keyword" name="keyword">
            <button type="submit">Cari</button>
        </form>
    </div>

    <?php
    if (isset($_GET['keyword']) && !empty($_GET['keyword'])) {
        $kata_kunci = $_GET['keyword'];
        echo '<div class="result-section">';
        echo '<h2>Hasil Pencarian</h2>';
        echo '<p>Anda mencari data dengan kata kunci: <strong>' . htmlspecialchars($kata_kunci) . '</strong></p>';
        echo '</div>';
    }
    ?>

</div>

</body>
</html>