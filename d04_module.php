<?php
include_once 'moduleCRUD.php';
if (isset($_GET["id"])) {
    $id = $_GET["id"];

    //remove module by id
    ModuleDAO::delete($id);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>modules</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container mt-5">
        <h2>Modules Control Panel</h2>
        <hr />

        <a href="d04_module_create.php" class="btn btn-success mb-3">Create New Module</a>

        <table class="table table-hover table-striped">
            <thead>
                <tr>
                    <th>id</th>
                    <th>name</th>
                    <th>hours</th>
                    <th>fee</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody>
                <?php

                $ds = ModuleDAO::get();

                foreach ($ds as $item) {
                    echo "<tr>";
                    echo "<td>" . $item->id . "</td>";
                    echo "<td>" . $item->name . "</td>";
                    echo "<td>" . $item->hours . "</td>";
                    echo "<td>" . $item->fee . "</td>";

                    // action group
                    echo "<td>";
                    echo "<a href='d04_module_view.php?id={$item->id}' class='btn btn-primary btn-sm'>View</a> ";

                    echo "<a href='d04_module_edit.php?id={$item->id}' class='btn btn-warning btn-sm'>Edit</a> ";
                    echo "<a href='?id={$item->id}' 
                    class='btn btn-danger btn-sm' 
                    onclick='return confirmDelete({$item->id})'>Remove</a> ";
                    echo "</td>";
                    echo "</tr>";
                }
                ?>
        </table>
    </div>
</body>
<script>
    function confirmDelete(id) {
        return confirm(`Are you sure you want to delete this module [id = ${id}]?`)
    }
</script>

</html>