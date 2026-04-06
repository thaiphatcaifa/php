<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>casio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container">
        <h2>Simple Casio</h2>
        <p>This is a sample page for Casio.</p>
        
        <div class="mb-3 col-md-4">
            <form action="" method="POST">
                @csrf
                <div class="mb-5">
                    <label for="" class="form-label">input number</label>
                    <input type="number" name="n1" class="form-control" required value="">
                </div>

                <div class="mb-5">
                    <label for="" class="form-label">input number</label>
                    <input type="number" name="n2" class="form-control" required value="">
                </div>

                <div>
                    <button type="submit" class="btn btn-primary">Add</button>
                </div>
            </form>
            <hr>
            <h4>Result: {{ $result ?? 'N/A' }}</h4>

        </div>
    </div>
</body>

</html>
