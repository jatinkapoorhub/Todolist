<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <title>Todo List</title>
</head>
<body>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-sm-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-3">Todo List</h5>

                    <form method="POST" action="/tasks" class="form-inline">
                        @csrf
                        <input type="text" name="title" class="form-control mr-2" placeholder="New task" required>
                        <button class="btn btn-primary">Add</button>
                    </form>
                </div>

                <div class="card-body">
                    <table class="table">
                        <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Status</th>
                            <th>Task</th>
                        </tr>
                        </thead>

                        <tbody>
                            @foreach($tasks as $task)
                                <tr>
                                    <td>{{ $task->id }}</td>
                                    <td>
                                        @if ($task->completed == 0)
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @else
                                            <span class="badge bg-success">Completed</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form method="POST" action="/tasks/{{ $task->id }}" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="checkbox" name="completed" value="1"
                                                {{ $task->completed ? 'checked' : '' }}>

                                            <input type="text" name="title"
                                                value="{{ $task->title }}"
                                                class="form-control d-inline-block w-auto">

                                            <button class="btn btn-sm btn-success">Update</button>
                                        </form>

                                        <form method="POST" action="/tasks/{{ $task->id }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
</body>
</html>
