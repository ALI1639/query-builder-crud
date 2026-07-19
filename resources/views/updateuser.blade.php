<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Form</title>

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

                        <form action="{{ route('update.user', $data->id) }}" method="POST">
                            @csrf
                            <!-- Name -->
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="username" value="{{$data->name}}"
                                    placeholder="Enter your name">
                            </div>

                            <!-- Gmail -->
                            <div class="mb-3">
                                <label class="form-label">Gmail</label>
                                <input type="email" class="form-control" name="useremail" value="{{$data->email}}"
                                    placeholder="Enter your gmail">
                            </div>

                            <!-- Age -->
                            <div class="mb-3">
                                <label class="form-label">Age</label>
                                <input type="number" class="form-control" name="userage" value="{{$data->age}}"
                                    placeholder="Enter your age">
                            </div>

                            <!-- City -->
                            <div class="mb-3">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" value="{{$data->city}}" name="usercity"
                                    placeholder="Enter your city">
                            </div>

                            <!-- Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    Update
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