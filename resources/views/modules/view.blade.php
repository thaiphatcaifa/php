<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>View Module</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container mt-5">
        <h2>Module Details</h2>
        <form action="{{ url('modules/update/' . $module->id) }}" method="post" class="mt-3 col-md-6">

            @csrf
            <div class="mb-3">
                <label for="id" class="form-label">ID</label>
                <input type="text" name="id" id="id" class="form-control" value="{{$module->id}}" readonly>
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Short Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{$module->name}}" 
                {{ $edit ? 'required' : 'readonly' }}>
            </div>

            <div class="mb-3">
                <label for="lname" class="form-label">Long Name</label>
                <input type="text" name="lname" id="lname" class="form-control" value="{{$module->lname}}" 
                {{ $edit ? 'required' : 'readonly' }}>
            </div>


            <div class="mb-3">
                <label for="hours" class="form-label">Hours</label>
                <input type="number" name="hours" id="hours" class="form-control" value="{{$module->hours}}" min="4" max="60" 
                {{ $edit ? 'required' : 'readonly' }}>
            </div>

            <div class="mb-3">
                <label for="fee" class="form-label">Fee</label>
                <input type="number" name="fee" id="fee" class="form-control" value="{{$module->fee}}" min="0" max="5000" 
                {{ $edit ? 'required' : 'readonly' }}>
            </div>

            @if ($edit)
                <button type="submit" class="btn btn-warning">Update Module Information</button>
            @else
                <a href="{{ url('/modules') }}" class="btn btn-info">Back to List</a>
            @endif
        </form>
    </div>
</body>

</html>
