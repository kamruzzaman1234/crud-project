<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<section class="py-5">
    <div class="container">

        <!-- Heading -->
        <h2 class="text-center fs-3 fw-bold mb-4">
            Home Page Ready
        </h2>

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success text-center fw-bold">
                {{ session('success') }}
            </div>
        @endif

        <!-- Action Button -->
        <div class="d-flex justify-content-end mb-4">
            <a href="/create" class="btn btn-success">
                + Add New Post
            </a>
        </div>

        <!-- Data Show -->
        <div class="card shadow-sm">
            <div class="card-body">

              <table class="table table-bordered table-striped">
    <thead class="table-dark text-center">
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Description</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($posts as $key => $post)
            <tr class="align-middle text-center">
                <td>{{ $key + 1 }}</td>
                <td>{{ $post->name }}</td>
                <td>{{ $post->description }}</td>
                <td>
                    <img src="{{ asset('uploads/posts/'.$post->image) }}" width="80" class="rounded">
                </td>
                <td>
                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-primary">Edit</a>

                    <form action="{{ route('posts.delete', $post->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center text-muted">No posts available yet.</td>
            </tr>
        @endforelse
    </tbody>
</table>


            </div>
        </div>

    </div>
</section>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
