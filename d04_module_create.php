<?php
include_once 'moduleCRUD.php';
if(isset($_POST["btnCreate"])) {
    // get data from form and trim whitespace
    $name = trim($_POST["name"]);
    $long_name = trim($_POST["long_name"]);
    $hours = trim($_POST["hours"]);
    $fee = trim($_POST["fee"]);

    $module = new Module(null, $name, $long_name, $hours, $fee);

    //create new module in database
    ModuleDAO::insert($module);

    //redirect to module list page
    header("Location: d04_module.php");
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>create-new-module</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container">
        <h2>Create New Module</h2>
        <hr>

        <form action="d04_module_create.php" method="post" class="col-md-4">
            <div class="mb-3">
                <label for="name" class="form-label">Module Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>

            <div class="mb-3">
                <label for="long_name" class="form-label">Long Name</label>
                <input type="text" class="form-control" id="long_name" name="long_name" required>
            </div>

            <div class="mb-3">
                <label for="hours" class="form-label">Hours</label>
                <input type="number" class="form-control" id="hours" name="hours" 
                value="40" min="4" max="60" required>
            </div>

            <div class="mb-3">
                <label for="fee" class="form-label">Fee</label>
                <input type="number" class="form-control" id="fee" name="fee" 
                value="100" min="0" max="1000" required>
            </div>

            <button type="submit" class="btn btn-primary" name="btnCreate" >Create Module</button>
            <button type="reset" class="btn btn-secondary">Reset</button>

            </button>
        </form>
    </div>
</body>

</html>