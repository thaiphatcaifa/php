<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>create-module</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container mt-5">
        <h2>Create Module</h2>
        <form action="{{ url('modules/store') }}" method="post" class="mt-3 col-md-6">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Short Name</label>
                <input type="text" name="name" id="name" class="form-control" required value="ABCDE">
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Long Name</label>
                <input type="text" name="lname" id="lname" class="form-control" required value="full name">
            </div>


            <div class="mb-3">
                <label for="hours" class="form-label">Hours</label>
                <input type="number" name="hours" id="hours" class="form-control" value="40" min="4"
                    max="60" required>
            </div>

            <div class="mb-3">
                <label for="fee" class="form-label">Fee</label>
                <input type="number" name="fee" id="fee" class="form-control" 
                    value="300" min="0" max="5000" required>
            </div>

            <button type="submit" class="btn btn-primary">Create Module</button>
        </form>
    </div>
</body>

</html>
