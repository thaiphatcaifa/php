<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>view-employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container mt-5">
        <h2>Employee Details</h2>
        <form action="{{ url('employees/update/' . $employee->id) }}" method="post" class="mt-3 col-md-6">
            @csrf
            <div class="mb-3">
                <label for="id" class="form-label">ID</label>
                <input type="text" name="id" id="id" class="form-control" readonly
                    value="{{ $employee->id }}">
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $employee->name }}"
                    {{ $edit ? 'required' : 'readonly' }}>
            </div>

            <div class="mb-3">
                <label for="gender" class="form-label">Gender</label>
                <div>
                    <input type="radio" name="gender" id="male" value="1" class="form-check-input"
                        {{ $employee->gender ? 'checked' : '' }}
                        {{ !$edit ? 'disabled' : '' }}>
                    <label for="male" class="form-check-label">Male</label>
                </div>
                <div>
                    <input type="radio" name="gender" id="female" value="0" class="form-check-input"
                        {{ !$employee->gender ? 'checked' : '' }}
                        {{ !$edit ? 'disabled' : '' }}>
                    <label for="female" class="form-check-label">Female</label>
                </div>
            </div>


            <div class="mb-3">
                <label for="position" class="form-label">Position</label>
                <input type="text" name="position" id="position" class="form-control"
                    value="{{ $employee->position }}" {{ $edit ? 'required' : 'readonly' }}>
            </div>

            <div class="mb-3">
                <label for="salary" class="form-label">Salary</label>
                <input type="number" name="salary" id="salary" class="form-control" min="0" max="100000"
                    value="{{ $employee->salary }}" {{ $edit ? 'required' : 'readonly' }}>
            </div>

            @if ($edit)
                <button type="submit" class="btn btn-primary">
                    Update Employee Information
                </button>
            @else
                <a href="{{ route('nv') }}" class="btn btn-primary">
                    Back to List
                </a>
            @endif

        </form>
    </div>
</body>

</html>
