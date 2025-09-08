<?php
    function calculationResults($voltage, $current, $rateSen){
        $power = $voltage*$current/1000;
        $rateRM = $rateSen/100;

        echo "<div class='mt-4 mb-4 p-3 font-weight-bold border border-dark rounded'>";
        echo "POWER: " . $power . "kw<br>";
        echo "RATE: " . $rateRM . "RM<br>";
        echo "</div>";
        
        echo "<table class='table'>";
        echo "<tr style='border-bottom: 2px solid black;'><th>#</th><th>Hour</th><th>Energy (kWh)</th><th>TOTAL (RM)</th></tr>";
        for( $i= 1; $i<25; $i++){
            echo "<tr><td class='font-weight-bold'>$i</td><td>$i</td><td>" . $power*$i . "</td><td>" . number_format($power*$i*$rateRM, 2) . "</td></tr>";
        }
        echo "</table>";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <title>Electric Rate Calculator</title>
</head>
<body>
    <div class="container mt-5">
    <h1 class="text-center mb-4">Electric Rate Calculator</h1>
    <p class="text-center mb-4">This calculator requires inputs for voltage, current and current rate from the user</p>
    <form action="index.php" method="post">
        <div class="form-group">
        <label for="voltage">Voltage</label><br>
        <input type="number" name="voltage" class="form-control" value="<?php echo isset($_POST['voltage']) ? $_POST['voltage'] : ''; ?>" min="0" step="0.01" required>
        <label for="voltage">Voltage (V)</label><br>
        </div>

        <div class="form-group">
        <label for="current">Current</label><br>
        <input type="number" name="current" class="form-control" value="<?php echo isset($_POST['current']) ? $_POST['current'] : ''; ?>" min="0" step="0.01" required>
        <label for="current">Current (A)</label><br>
        </div>

        <div class="form-group">
        <label for="rateSen">Current Rate</label><br>
        <input type="number" name="rateSen" class="form-control" value="<?php echo isset($_POST['rateSen']) ? $_POST['rateSen'] : ''; ?>" min="0" step="0.01" required>
        <label for="rateSen">sen/kWh</label><br>
        </div>

        <input type="submit" class="btn btn-primary d-block mx-auto" value="Calculate">
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST"){
        $voltage = $_POST["voltage"];
        $current = $_POST["current"];
        $rateSen = $_POST["rateSen"];

        calculationResults($voltage, $current, $rateSen);
    }
    ?>
    </div>
</body>
</html>
