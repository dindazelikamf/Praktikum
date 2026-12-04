<?php
/* Nama: Dinda Zelika Muthi Frida
Nim: 252520098
Kelas: Teknologi Informasi_B*/

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_praktikum"
);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$query = "SELECT * FROM matakuliah
          ORDER BY semester ASC, kode_mk ASC";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$query_sks = "SELECT SUM(sks) AS total_sks
              FROM matakuliah";

$result_sks = mysqli_query($koneksi, $query_sks);

$data_sks = mysqli_fetch_assoc($result_sks);

$total_sks = $data_sks['total_sks'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Kuliah</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f4f4f4;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #eeeeee;
        }

        .total {
            margin-top: 20px;
            padding: 15px;
            background-color: #d9ead3;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h2>DATA MATA KULIAH</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Semester</th>
            <th>Jenis</th>
            <th>Dosen Pengampu</th>
        </tr>

        <?php
        $no = 1;

        while ($data = mysqli_fetch_assoc($result)) {
        ?>

        <tr>
            <td><?php echo $no++; ?></td>

            <td><?php echo htmlspecialchars($data['kode_mk']); ?></td>

            <td><?php echo htmlspecialchars($data['nama_mk']); ?></td>

            <td><?php echo $data['sks']; ?></td>

            <td><?php echo $data['semester']; ?></td>

            <td><?php echo htmlspecialchars($data['jenis']); ?></td>

            <td><?php echo htmlspecialchars($data['dosen_pengampu']); ?></td>
        </tr>

        <?php
        }
        ?>

    </table>

    <div class="total">
        Total SKS Seluruh Mata Kuliah :
        <?php echo $total_sks; ?> SKS
    </div>

</body>
</html>

<?php
mysqli_close($koneksi);
?>