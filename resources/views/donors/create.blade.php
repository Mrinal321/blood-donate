<!DOCTYPE html>
<html>
<head>
    <title>Blood Donor System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
<div class="container mt-4">
    <h2>Add New Donor</h2>
    <a href="{{ route('donors.index') }}" class="btn btn-secondary mb-3">← Back</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('donors.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Name:</label>
                <input type="text" name="name" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Blood Group:</label>
                <input type="text" name="blood_group" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Occupation:</label>
                <input type="text" name="occupation" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Phone Number:</label>
                <input type="text" name="phone_number" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Sex:</label>
                <input type="text" name="sex" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Email:</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Address:</label>
                <input type="text" name="address" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Donate Date Available:</label>
                <input type="date" name="donate_date_availabel" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Picture:</label>
                <input type="file" name="picture" class="form-control">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Save Donor</button>
    </form>
</div>

</body>
</html>