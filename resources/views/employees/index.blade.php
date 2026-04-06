<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>employee-list</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container mt-5">
        <h2>Employee List</h2>
        <p>(Applied Query Builder Method)</p>
        <a href="/employees/create" class="btn btn-success">Create Employee</a>
        <table class="table table-bordered table-striped table-hover mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Position</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($list as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->gender ? 'Male' : 'Female' }}</td>
                        <td>{{ $item->position }}</td>
                        <td>
                            <a href="{{ route('employees.view', $item->id) }}" class="btn btn-info">View

                            </a> <a href="{{ route('employees.edit', $item->id) }}" class="btn btn-warning">Edit
                            </a>

                            <a href="{{ route('employees.destroy', $item->id) }}" class="btn btn-danger"
                                onclick="return confirmDelete({{ $item->id }});">Delete</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
    <script>
        //ham xac nhan truoc khi xoa
        function confirmDelete(id) {
            return confirm(`Are you sure you want to delete this employee [id = ${id}]?`);
        }
    </script>
</body>

</html>
