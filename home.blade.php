<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container">
        <h1 class="text-center mt-5">Welcome to the Home Page</h1>
        <p class="text-center">This is the home page of our Laravel application.</p>
        <hr>
        <div class="text-center">
            <a href="#" class="btn btn-primary">Home</a>
            <a href="{{ route('nv') }}" class="btn btn-info">Employee Management</a>

            <a href="{{ url('/employees') }}" class="btn btn-warning">Employee Management 2</a>
        </div>
    </div>
</body>

</html>
