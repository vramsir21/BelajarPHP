<?php
if(isset($_POST['result'])){

    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operation = $_POST['operation'];
    // $result=0;

    switch($operation){
        case'+' : $result = $num1 + $num2;
        break;
        case'-' : $result = $num1 - $num2;
        break;
        case'*' : $result = $num1 * $num2;
        break;
        case'/' : $result = $num1 / $num2;
        break;
        case'%' : $result = $num1 % $num2;
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Aplikasi Kalkulator</title>
        <style>
            body{
                font-family : 'Times New Roman', Times, serif;
                display : flex;
                justify-content : center;
                align-items : center;
                height : 100vh;
                background-color : white;
            }
            .kalkulator{
                background-color : #2c3e50;
                padding : 20px;
                box-shadow : 0 0 10px rgba(0,0,0, 0.1);
                color : white;
                width:300px;
                text-align:center;
            }
            .operaration{
                font-size: 16pt;
                border: none;
                width: 215px;
                margin: 5px;
                border-radius: 5px;
                padding: 10px;
            }
            .tombol{
                background: #EC5159;
                border-top: none;
                border-right: none;
                border-left: none;
                border-radius: 5px;
                padding: 10px 20px;
                color: #eee;
                font-size: 15pt;
                border-bottom:4px solid #BF3D3D;
            }
            .kalkulator input,
            .kalkulator select,
            .kalkulator{
                width: 65%;
                padding: 10px;
                margin: 10px 0;
                font-size: 15px;
                border-radius: 5px;
                border: none;
            }
            .kalkulator button{
                background-color: #e74c3c;
                color : white;
                cursor: pointer;
            }
            .kalkulator button :hover{
                background-color: #c0392b;
            }
        </style>
    </head>
    <body>
        <div class="kalkulator">
            <h2>Aplikasi Kalkulator</h2>
            <form method="POST" action="">
            <input type="number" name="num1" placeholder="Masukkan Angka Pertama" required>
            <input type="number" name="num2" placeholder="Masukkan Angka Kedua" required>
            <select class="operation" name="operation" name="operation" required>
                <option value="+">+</option> 
                <option value="-">-</option> 
                <option value="*">*</option> 
                <option value="/">/</option>
                <option value="%">%</option>
            </select>
            <!-- <br><button type="submit" name="hitung" value="hitung">Hitung</button> -->
            <br><input type="submit" name="hitung" value="Hitung" class="tombol">
            </form>
            <? if (isset($_POST['hitung'])){?>
                <input type="number" value="<?echo $result;?>" class="result">
                <? } else{?>
                    <input type="number" value="0" class="result">
                <? }?> 
        </div>
    </body>
</html>