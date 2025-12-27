<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Nama Orang</title>
</head>
<body>
    <h1>Berikut nama mahasiswa baru tahun ini</h1>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Umur</th>
                <th>Kota</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            require_once 'User.php';

             $list_nama = [
            ["Reza", 28, "Jakarta"],
            ["Agung", 27, "Solo"],
            ["Deden", 26, "Bandung"],
            ["Rizky", 29, "Bengkulu"],
            ["Erna", 27, "Bekasi"]
            ];

                foreach($list_nama as $orang) {
                    $user = new User($orang[0], $orang[1], $orang[2]);
                    $user->insertToDatabase();
                    $data = $user->getData();
                        echo "<tr>";
                        echo "<td>{$data[0]}</td>";
                        echo "<td>{$data[1]}</td>";
                        echo "<td>{$data[2]}</td>";
                        echo "</tr>";
                }
            ?>
        </tbody>
    </table>
</body>
</html>