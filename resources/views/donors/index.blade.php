<!DOCTYPE html>
<html>
<head>
    <title>Blood Donor System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Card styling */
        .donor-card {
            border-radius: 15px;
            transition: transform 0.3s, box-shadow 0.3s;
            padding: 20px;
            text-align: center;
            background-color: #fff;
            margin-bottom: 20px;
        }

        .donor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .donor-card img {
            object-fit: cover;
        }
    </style>
</head>
<body>

@php
    use Carbon\Carbon;
@endphp

{{-- Navbar filter --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold text-white" href="{{ route('donors.index') }}">🩸 Blood Donor System</a>

    <form method="GET" action="{{ route('donors.index') }}" class="d-flex ms-auto">
        <select name="blood_group" class="form-select me-2">
            <option value="">All Groups</option>
            <option value="A+" {{ request('blood_group') == 'A+' ? 'selected' : '' }}>A+</option>
            <option value="A-" {{ request('blood_group') == 'A-' ? 'selected' : '' }}>A-</option>
            <option value="B+" {{ request('blood_group') == 'B+' ? 'selected' : '' }}>B+</option>
            <option value="B-" {{ request('blood_group') == 'B-' ? 'selected' : '' }}>B-</option>
            <option value="AB+" {{ request('blood_group') == 'AB+' ? 'selected' : '' }}>AB+</option>
            <option value="AB-" {{ request('blood_group') == 'AB-' ? 'selected' : '' }}>AB-</option>
            <option value="O+" {{ request('blood_group') == 'O+' ? 'selected' : '' }}>O+</option>
            <option value="O-" {{ request('blood_group') == 'O-' ? 'selected' : '' }}>O-</option>
        </select>

        <select name="status" class="form-select me-2">
            <option value="">All Status</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="not_active" {{ request('status') == 'not_active' ? 'selected' : '' }}>Not Active</option>
        </select>

        <button class="btn btn-light text-danger fw-bold" type="submit">Filter</button>
    </form>
  </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-4 text-center">Donor Profiles</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        @forelse ($donors as $donor)
            @php
                $isActive = $donor->donate_date_availabel && Carbon::parse($donor->donate_date_availabel)->lte(Carbon::today());
            @endphp

            <div class="col-md-3">
                <div class="donor-card shadow-sm" data-active="{{ $isActive ? 'true' : 'false' }}">
                    @if ($donor->picture)
                        <img src="{{ asset('storage/' . $donor->picture) }}" class="rounded-circle mb-3" width="100" height="100">
                    @else
                        <div class="rounded-circle bg-secondary mb-3" style="width:100px; height:100px;"></div>
                    @endif

                    <h5 class="card-title">{{ $donor->name }}</h5>
                    <p class="mb-1"><strong>Blood Group:</strong> {{ $donor->blood_group }}</p>
                    <p class="mb-1"><strong>Phone:</strong> {{ $donor->phone_number }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $donor->email }}</p>
                    <p class="mb-1"><strong>Address:</strong> {{ $donor->address }}</p>
                    <p class="mb-1"><strong>Donate Date:</strong> {{ $donor->donate_date_availabel ?? 'N/A' }}</p>

                    <div class="mt-2">
                        <a href="{{ route('donors.edit', $donor->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('donors.destroy', $donor->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this donor?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>

        @empty
            <p class="text-center text-muted">No donors found.</p>
        @endforelse
    </div>
</div>

{{-- JavaScript for active border --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const cards = document.querySelectorAll('.donor-card');
        cards.forEach(card => {
            if(card.dataset.active === 'true') {
                card.style.border = '2px solid red';
            } else {
                card.style.border = '1px solid #ccc';
            }
        });
    });
</script>

</body>
</html>
