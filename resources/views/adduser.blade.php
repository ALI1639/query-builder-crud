<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">

            <div class="col-md-6">
                <div class="card shadow">

                    <div class="card-header text-center">
                        <h3>User Form</h3>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('addUser') }}" method="POST">
                            @csrf
                            <!-- Name -->
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" value="{{ old('username') }}" name="username"
                                    placeholder="Enter your name">
                                @error('username')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Gmail -->
                            <div class="mb-3">
                                <label class="form-label">Gmail</label>
                                <input type="email" class="form-control" value="{{ old('useremail') }}" name="useremail"
                                    placeholder="Enter your gmail">
                                @error('useremail')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Age -->
                            <div class="mb-3">
                                <label class="form-label">Age</label>
                                <input type="number" class="form-control" value="{{ old('userage') }}" name="userage"
                                    placeholder="Enter your age">
                                @error('userage')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- City -->
                            <div class="mb-3">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" value="{{ old('usercity') }}" name="usercity"
                                    placeholder="Enter your city">
                                @error('usercity')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>
</body>

</html>