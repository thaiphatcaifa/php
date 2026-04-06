<?php

isset($_GET['searchTerm']) or die("No search term provided.");
$searchTerm = $_GET['searchTerm'];

include_once "../d05_mysql/moduleCRUD.php";

$modules = ModuleDAO::getByName($searchTerm);
if (count($modules) > 0) {
    echo "<table class='table table-bordered table-striped table-hover'>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>Name</th><th>Last Name</th><th>Hours</th><th>Fee</th>";
    echo "</tr>";
    echo "</thead>";

    echo "<tbody>";
    foreach ($modules as $item) {
        echo "<tr>";
        echo "<td>" . $item->name . "</td>";
        echo "<td>" . $item->lname . "</td>";
        echo "<td>" . $item->hours . "</td>";
        echo "<td>$" . $item->fee . "</td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
} else {
    echo "<p>No modules found matching '$searchTerm'.</p>";
}

