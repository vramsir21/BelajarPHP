<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Cek Khodam</title>
    <style>
        body{
            font-family: Arial;
            background-color: White;
            color: #ab6930;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container{
            background-color: #4a4a4a;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            text-align: center;
        }
        input[type="text"]{
            padding: 10px;
            border: none;
            border-radius: 5px;
            width: 80%;
            margin-bottom: 10px;
        }
        button{
            padding: 10 20px;
            border: none;
            background-color: #00bfff;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }
        button :hover{
            background-color: #00a0d4;
        }
        .result{
            margin-top: 20px;
            font-size: 20px;
            font-weight: bold;
        }
    </style>
    </head>
    <body>
        <div class="container">
            <h2>Cek Khodam</h2>
            <form method="POST" action="">
                <input type="text"name="name" placeholder="Masukkan Nama" require>
                <button type="submit" name="submit">Cek Khodam Kamu</button>
            </form>
            <?
            if($_SERVER['request_method'] == 'POST') {
                $name =htmlspecialchars($_POST['name']);
                $khodam = [
                    "Ayam",
                    "Ikan",
                    "Burung",
                    "Lele",
                    "Pipit",
                ];
                $random = $khodam[array_rand($khodam)];

                echo "<div class='result'>Khodam kamu adalah $random</div";
            }
            ?>
        </div>
    </body>
</html>