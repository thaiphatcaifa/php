<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>create-employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
<div class="container mt-5">
    <h2>Create Employee</h2>
    <form action="{{ url('employees/store') }}" method="post" class="mt-3 col-md-6">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control" required
                value="no name">
        </div>

        <div class="mb-3">
            <label for="gender" class="form-label">Gender</label>
            <div>
                <input type="radio" name="gender" id="male" value="1" class="form-check-input" checked>
                <label for="male" class="form-check-label">Male</label>
            </div>
            <div>
                <input type="radio" name="gender" id="female" value="0" class="form-check-input">
                <label for="female" class="form-check-label">Female</label>
            </div>
        </div>


        <div class="mb-3">
            <label for="position" class="form-label">Position</label>
            <input type="text" name="position" id="position" class="form-control"
                value="staff" required>
        </div>

        <div class="mb-3">
            <label for="salary" class="form-label">Salary</label>
            <input type="number" name="salary" id="salary" class="form-control"
                value="500" min="0" max="100000" required>
        </div>


        <button type="submit" class="btn btn-primary">Create Employee</button>
    </form>
</div>
</body>

</html>
