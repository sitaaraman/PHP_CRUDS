<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Output Centered</title>
    <style>
        /* Make the body take the full height and center content */
        body {
            display: flex;
            justify-content: center;
            /* Horizontal center */
            align-items: center;
            /* Vertical center */
            height: 100vh;
            /* Full viewport height */
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .output {
            /* text-align: center; */
            font-size: 24px;
            padding: 20px;
            border: 2px solid #333;
            border-radius: 10px;
            background-color: #f0f0f0;
        }
    </style>
</head>

<body>
    <div class="output">
        <?php

        $num = 5;

        for ($i = 0; $i <= $num; $i++) {
            for ($j = $num; $j >= $i; $j--) {
                echo "&nbsp;";
                //  echo "\n";
            }
            for ($k = 0; $k <= $i; $k++) {
                echo "*";
            }
            
            echo "<br>";
        }

        ?>
    </div>
</body>

</html>