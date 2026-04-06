<?php
if (isset($_GET["id"])) {
    include_once 'moduleCRUD.php';
    $id = trim($_GET["id"]);

    $module = ModuleDAO::getById($id);

    if ($module == null) {
        //redirect to module list page if module not found
        header("Location: d04_module.php");
        exit();
    }
}
else if (isset($_POST["btnUpdate"])) {
    include_once 'moduleCRUD.php';

    // get data from form and trim whitespace
    $id = trim($_POST["id"]);
    $name = trim($_POST["name"]);
    $long_name = trim($_POST["long_name"]);
    $hours = trim($_POST["hours"]);
    $fee = trim($_POST["fee"]);

    $module = new Module($id, $name, $long_name, $hours, $fee);

    //update module in database
    ModuleDAO::update($module);

    //redirect to module list page
    header("Location: d04_module.php");
    exit();
}
else {
    //redirect to module list page if id not provided
    header("Location: d04_module.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Module</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container">
        <h2>Update Module Information</h2>
        <hr>

        <form class="col-md-4" action="d04_module_edit.php" method="post">
            <div class="mb-3">
                <label for="id" class="form-label">Module ID</label>
                <input type="text" class="form-control" id="id" name="id" readonly
                value="<?php echo $module->id ?>">
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Module Name</label>
                <input type="text" class="form-control" id="name" name="name" required
                    value="<?php echo $module->name ?>">
            </div>

            <div class="mb-3">
                <label for="long_name" class="form-label">Long Name</label>
                <input type="text" class="form-control" id="long_name" name="long_name" required
                    value="<?php echo $module->lname ?>">
            </div>

            <div class="mb-3">
                <label for="hours" class="form-label">Hours</label>
                <input type="number" class="form-control" id="hours" name="hours" min="4" max="60" required
                    value="<?php echo $module->hours ?>">
            </div>

            <div class="mb-3">
                <label for="fee" class="form-label">Fee</label>
                <input type="number" class="form-control" id="fee" name="fee" min="0" max="1000" required
                    value="<?php echo $module->fee ?>">
            </div>



            <button type="submit" class="btn btn-primary" name="btnUpdate">Update Module</button>
            <button type="reset" class="btn btn-warning">Reset</button>

            <button type="button" class="btn btn-secondary" onclick="window.history.back()">Back</button>
            </button>
        </form>
    </div>
</body>

</html>