<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        echo "<h1>Diamond Pyramid</h1>";
        $rows = 5;
        for ($i = 1; $i <= $rows; $i++) {
            for ($j = 1; $j <= $rows - $i; $j++) {
                echo "&nbsp;&nbsp;&nbsp;";
            }
            for ($k = 1; $k <= (2 * $i - 1); $k++) {
                echo "* ";
            }
            echo "<br>";
        }

        echo "<h1>Inverted Triangle Pyramid</h1>";
        for ($i = $rows; $i >= 1; $i--) {
            for ($j = 1; $j <= $rows - $i; $j++) {
                echo "&nbsp;&nbsp;&nbsp;";
            }
            for ($k = 1; $k <= (2 * $i - 1); $k++) {
                echo "* ";
            }
            echo "<br>";
        }

        echo "<h1>Right-Angled Triangle Pyramid</h1>";
        for ($i = 1; $i <= $rows; $i++) {
            for ($j = 1; $j <= $i; $j++) {
                echo "* ";
            }
            echo "<br>";
        }

        echo "<h1>Inverted Right-Angled Triangle Pyramid</h1>";
        for ($i = $rows; $i >= 1; $i--) {
            for ($j = 1; $j <= $i; $j++) {
                echo "* ";
            }
            echo "<br>";
        }

        echo "<h1>Hollow Pyramid</h1>";
        for ($i = 1; $i <= $rows; $i++) {
            for ($j = 1; $j <= $rows - $i; $j++) {
                echo "&nbsp;&nbsp;&nbsp;";
            }
            for ($k = 1; $k <= (2 * $i - 1); $k++) {
                if ($k == 1 || $k == (2 * $i - 1) || $i == $rows) {
                    echo "* ";
                } else {
                    echo "&nbsp;&nbsp;&nbsp;";
                }
            }
            echo "<br>";
        }

        echo "<h1>Hollow Inverted Pyramid</h1>";
        for ($i = $rows; $i >= 1; $i--) {
            for ($j = 1; $j <= $rows - $i; $j++) {
                echo "&nbsp;&nbsp;&nbsp;";
            }
            for ($k = 1; $k <= (2 * $i - 1); $k++) {
                if ($k == 1 || $k == (2 * $i - 1) || $i == 1) {
                    echo "* ";
                } else {
                    echo "&nbsp;&nbsp;&nbsp;";
                }
            }
            echo "<br>";
        }

        echo "<h1>Diamond shape</h1>";
        $rows = 5;
        for ($i = 1; $i <= $rows; $i++) {
            for ($j = 1; $j <= $rows - $i; $j++) {
                echo "&nbsp;&nbsp;&nbsp;";
            }
            for ($k = 1; $k <= (2 * $i - 1); $k++) {
                echo "* ";
            }
            echo "<br>";
        }

        for ($i = $rows - 1; $i >= 1; $i--) {
            for ($j = 1; $j <= $rows - $i; $j++) {
                echo "&nbsp;&nbsp;&nbsp;";
            }
            for ($k = 1; $k <= (2 * $i - 1); $k++) {
                echo "* ";
            }
            echo "<br>";
        }

        echo "<h1>Hourglass shape</h1>";
        for ($i = $rows; $i >= 1; $i--) {
            for ($j = 1; $j <= $rows - $i; $j++) {
                echo "&nbsp;&nbsp;&nbsp;";
            }
            for ($k = 1; $k <= (2 * $i - 1); $k++) {
                echo "* ";
            }
            echo "<br>";
        }

        for ($i = 2; $i <= $rows; $i++) {
            for ($j = 1; $j <= $rows - $i; $j++) {
                echo "&nbsp;&nbsp;&nbsp;";
            }
            for ($k = 1; $k <= (2 * $i - 1); $k++) {
                echo "* ";
            }
            echo "<br>";
        }

    ?>
</body>
</html>