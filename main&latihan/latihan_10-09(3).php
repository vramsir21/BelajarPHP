
<!DOCTYPE html>
<html>
    <head>
    <title>Aplikasi Kalkulator</title>
    <style>
        body{
            background: #F2F2F2;
            font-family: sans-serif;
        }
 
        .kalkulator{
            width: 335px;
            background: #2F495A;
            margin: 100px auto;
            padding: 10px 20px 50px 20px;
            border-radius: 5px;
            box-shadow: 0px 10px 20px 0px #D1D1D1;
        }
        .num{
            width: 300px;
            margin: 5px;
            border: none;
            font-size: 16pt;
            border-radius: 5px;
            padding: 10px;
        }
        .operasi{
            font-size: 16pt;
            border: none;
            width: 215px;
            margin: 5px;
            border-radius: 5px;
            padding: 10px;
        }
        .button{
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
        .judul{
            text-align: center;
            color: #eee;
            font-weight: normal;
        }
    </style>
    </head>
<body>
<?
if(isset($_POST['hitung'])){
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operation = $_POST['operation'];

    switch($operation){
        case '+' : $result = $num1 + $num2;
        case '-' : $result = $num1 - $num2;
        case '*' : $result = $num1 * $num2;
        case '/' : $result = $num1 / $num2;
        case '%' : $result = $num1 % $num2;
    }
}
?>

    <div class="kalkulator">
        <h2 class="judul">Kalkulator</h2>
        <form method="post" action="">
        <input type="text" name="num1" class="num1" autocomplete="off" placeholder="Masukkan Angka Pertama">
        <input type="text" name="num2" class="num2" autocomplete="off" placeholder="Masukkan Angka Kedua">
        <select class="operasi" name="operation">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
            <option value="%">%</option>
        </select>
        <input type="submit" name="hitung" value="Hitung" class="button">
        </form>
        <?php if(isset($_POST['hitung'])){ ?>
			<input type="text" value="<?php echo $result; ?>" class="num">
		<?php }else{ ?>
			<input type="text" value="0" class="num">
		<?php } ?>			
	</div> 
</body>
</html>
