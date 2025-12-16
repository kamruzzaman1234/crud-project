<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Page</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-center text-white">
                    <h4 class="mb-0 ">Create New Post</h4>
                </div>
                <div class="card-body">

                    <form method="POST" action="{{ route('store') }}" enctype="multipart/form-data">
                        @csrf
                        <!-- Title -->
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter title">
                            @error('name')
                                <p class="fs-5 text-danger fw-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="4" class="form-control" placeholder="Enter description"></textarea>
                            @error('description')
                                <p class="fs-5 text-danger fw-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Image -->
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control">
                            @error('image')
                                <p class="fs-5 text-danger fw-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                      

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="/" class="btn btn-secondary">Back to Home</a>
                            <button type="submit" class="btn btn-success">Create</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
