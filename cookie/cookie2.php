<?php
$mode = $_COOKIE['mode'];
?>

<html>
    <head>
        <style>
            .terang{
                background-color : white;
                color : black;
            }
            .gelap{
                background-color : black;
                color : white;
            }
        </style>
    </head>
    <body class="<?php echo $mode ?>">
        <h1>Coba cookie untuk gelap terang</h1>
        <form method="POST" action="set_mode.php">
            <select name="mode">
                <option value="terang" <?php if($mode == 'terang') echo 'selected'; ?>>Terang</option>
                <option value="gelap" <?php if($mode == 'gelap') echo 'selected'; ?>>Gelap</option>
            </select>
            <input type="submit" value="Ubah Mode">
        </form>
    </body>
</html>