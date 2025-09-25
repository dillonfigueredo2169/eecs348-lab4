<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Practice 4 — Multiplication Table (Dillon Figueredo)</title>
  <style>
    body { font-family: Arial, sans-serif; margin:40px; background:#f5f7fb; }
    .card { background:#fff; padding:20px; border-radius:10px; max-width:700px; box-shadow:0 6px 18px rgba(0,0,0,.08); }
    form { margin-bottom:20px; }
    table { border-collapse: collapse; width:100%; margin-top:10px; }
    th, td { border:1px solid #333; padding:8px; text-align:center; }
    th { background:#2563eb; color:#fff; }
    caption { font-weight:bold; margin-bottom:10px; }
  </style>
</head>
<body>
  <div class="card">
    <h1>Practice 4 — PHP Multiplication Table</h1>
    <form method="post">
      <label for="num">Enter a number:</label>
      <input type="number" name="num" id="num" min="1" required />
      <button type="submit">Generate Table</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $n = intval($_POST["num"]);
      if ($n > 0) {
        echo "<table>";
        echo "<caption>Multiplication Table up to $n</caption>";

        // Header row
        echo "<tr><th>*</th>";
        for ($i = 1; $i <= $n; $i++) {
          echo "<th>$i</th>";
        }
        echo "</tr>";

        // Rows
        for ($i = 1; $i <= $n; $i++) {
          echo "<tr>";
          echo "<th>$i</th>"; // row label
          for ($j = 1; $j <= $n; $j++) {
            echo "<td>" . ($i * $j) . "</td>";
          }
          echo "</tr>";
        }

        echo "</table>";
      } else {
        echo "<p>Please enter a number greater than 0.</p>";
      }
    }
    ?>
  </div>
</body>
</html>
