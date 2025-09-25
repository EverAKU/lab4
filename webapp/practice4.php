<!DOCTYPE html>
<html>
<head>
    <title>Multiplication Table</title>
</head>
<body>
    <h1>EECS 348 Lab 3 Practice 4: Multiplication Table</h1>
    <form method="post">
        Enter a number: <input type="text" name="num">
        <input type="submit" value="Generate">
    </form>
    <br>
    <?php
      if (isset($_POST["num"])) {
        $n = intval($_POST["num"]);
        echo "<table border='1'>";
        echo "<tr><th>*</th>";
        for ($i = 1; $i <= $n; $i++) {
            echo "<th>$i</th>";
        }
        echo "</tr>";
        for ($i = 1; $i <= $n; $i++) {
            echo "<tr><th>$i</th>";
            for ($j = 1; $j <= $n; $j++) {
                echo "<td>" . ($i * $j) . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }
  ?>
</body>
</html>