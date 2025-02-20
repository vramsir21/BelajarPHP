<html lang="en">
    <head>
        <meta charset ="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Daftar Nama-Nama PKL Kurma Media</title>
    </head>
    <body>
        <table border="1">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $daftar_nama = array
            (
                'Abdullah Kuswardanu',
                'Nur wahid aidil nugroho',
                'Habib husain nurrohim',
                'Kevin adisurya nugraha',
                'Salman zulkarnain',
                'Muhammad rifai fadli adzim amril',
                'Rafif dwi prayata',
                'Handika tia saputro',
                'Ali zainal abidin shahab',
                'Firman ramadhan',
            );
            $nomor = 0;
            // $nama = count($daftar_nama); 
            // echo count ($daftar_nama);

            while($nomor < count($daftar_nama)) {
                echo "<tr>";
                echo "<td>" . ($nomor + 1) . "</td>";
                echo "<td>" . $daftar_nama[$nomor] . "</td>";
                echo "</tr>";
                $nomor++;
            }
            ?>
            </tbody>
        </table>


    </body>
</html>