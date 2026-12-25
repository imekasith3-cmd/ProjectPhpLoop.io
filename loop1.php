<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        echo "<h1>Looping</h1>";
        echo "<h2>While Loop</h2>";
        $a = 1;
        echo "Numbers: ";
        while ($a <= 100) {
            echo $a . " ";
            $a++;
        }   
        echo "<hr>";

        echo "<h2>For Loop</h2>";
        echo "Numbers: ";
        for ($i = 1; $i <= 100; $i++) {
            echo $i . " ";
        }

        echo "<h2>Do While Loop</h2>";
        $b = 1;
        echo "Numbers: ";
        do {
            echo $b . " ";
            $b++;
        } while ($b <= 100);

        echo "<br><br>";


        echo "Multiplication Chart of 2: <br>";
        for ($j = 1; $j <= 10; $j++) {
            echo "2 x $j = " . (2 * $j) . "<br>";
        }
        echo "<br>";
        echo "Multiplication Chart of 3: <br>";
        for ($k = 1; $k <= 10; $k++) {
            echo "3 x $k = " . (3 * $k) . "<br>";
        }
        echo "<br>";
        echo "Multiplication Chart of 4: <br>";
        for ($l = 1; $l <= 10; $l++){
            echo "4 x $l = " . (4 * $l) . "<br>";
        }
        echo "<br>";
        echo "Multiplication Chart of 5: <br>";
        for ($m = 1; $m <= 10; $m++){
            echo "5 x $m = " . (5 * $m) . "<br>";
        }
        echo "<br>";
        echo "Multiplication Chart of 6: <br>";
        for ($n = 1; $n <= 10; $n++){
            echo "6 x $n = " . (6 * $n) . "<br>";
        }

        echo "<br>";
        echo "Multiplication Chart of 7: <br>";
        for ($o = 1; $o <= 10; $o++){
            echo "7 x $o = " . (7 * $o) . "<br>";
        }
        echo "<br>";
        echo "Multiplication Chart of 8: <br>";
        for ($p = 1; $p <= 10; $p++){
            echo "8 x $p = " . (8 * $p) . "<br>";
        }
        echo "<br>";
        echo "Multiplication Chart of 9: <br>";
        for ($q = 1; $q <= 10; $q++){
            echo "9 x $q = " . (9 * $q) . "<br>";
        }
        
        ?>
</body>
</html>