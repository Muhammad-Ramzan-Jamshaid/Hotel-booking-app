<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passengers Listing</title>
    <!-- Bootstrap CSS via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">

    <h2 class="mb-4 text-center">All Passengers</h2>

    {{-- Session Messages --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Create Passenger Button --}}
    <div class="mb-3">
    <a href="{{ route('passengers.create') }}" class="btn btn-success">Add New Passenger</a>
    <a href="{{ route('passengers.deleted') }}" class="btn btn-success"> Passenger</a>

        
    </div>

    {{-- Passengers Table --}}
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Address</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @forelse($passengers as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->Address }}</td>
                <td>{{ $p->email }}</td>
                <td>{{ $p->PhoneNumber }}</td>
                <td>
                <a href="{{ route('passengers.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>

<form action="{{ route('passengers.destroy', $p->id) }}" method="POST" style="display:inline-block;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm"
            onclick="return confirm('Are you sure you want to delete this passenger?')">Delete</button>
</form>

                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">No Passengers Found</td>
            </tr>
        @endforelse
        </tbody>
    </table>
