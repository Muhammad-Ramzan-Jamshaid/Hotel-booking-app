<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deleted Passengers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4 text-center">Deleted Passengers</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('passengers.index') }}" class="btn btn-primary mb-3">Back to All Passengers</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Phone Number</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($deletedPassengers as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->Address }}</td>
                    <td>{{ $p->PhoneNumber }}</td>
                    <td>
                        <form action="{{ route('passengers.restored', $p->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('GET')
                            <button class="btn btn-success btn-sm">Restore</button>
                        </form>

                        <form action="{{ route('passengers.forceDelete', $p->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Permanently delete?')">Delete Permanently</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No deleted passengers found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
