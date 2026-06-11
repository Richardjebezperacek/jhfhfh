<?php
$pripojeni = new mysqli(
    "localhost",
    "root",
    "",
    "nekr"
);

$v = $pripojeni->query("SELECT * FROM osoba");

echo "<table border='1' cellpadding='10' cellspacing='0'>";
echo "<tr>";
echo "<th>Jméno</th>";
echo "<th>Příjmení</th>";
echo "<th>Věk</th>";
echo "</tr>";

while ($pole = $v->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $pole['jmeno'] . "</td>";
    echo "<td>" . $pole['prijmeni'] . "</td>";
    echo "<td>" . $pole['vek'] . "</td>";
    echo "</tr>";
}

echo "</table>";
?>