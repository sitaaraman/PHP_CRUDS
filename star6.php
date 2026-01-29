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
            $rows = 7;
            $spaceCount = $rows - 1;
            $starCount = 1;

            for ($i = 1; $i <= $rows; $i++) {

                // print spaces
                for ($s = 1; $s <= $spaceCount; $s++) {
                    echo "&nbsp;";
                }

                // print stars
                for ($st = 1; $st <= $starCount; $st++) {
                    echo "*";
                }

                echo "<br>";

                $spaceCount--;
                $starCount++;
            }
        ?>
    </div>
</body>

</html>