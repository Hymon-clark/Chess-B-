<!DOCTYPE html>
<html>
<head>
    <title>Chess Board</title>
</head>
<body>
    <h2>Create a script using nested for loop that creates a chess board.<br>
    Use table width="270px" and take 30px as cell height and width.<br>
    Use bgcolor #FFFFFF and #000000.</h2>

    <?php
    echo '<table width="270px" cellspacing="0" cellpadding="0" border="1">';
    
    for ($row = 0; $row < 8; $row++) {
        echo "<tr>";
        for ($col = 0; $col < 8; $col++) {
            $color = ($row + $col) % 2 == 0 ? "#FFFFFF" : "#000000";
            echo "<td bgcolor='$color' height='30px' width='30px'></td>";
        }
        echo "</tr>";
    }

    echo "</table>";
    ?>
</body>
</html>
