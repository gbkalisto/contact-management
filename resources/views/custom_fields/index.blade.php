<!doctype html>
<html>

<head>
    <title>Custom Fields</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css" />
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('contacts.index') }}">
                Contact Manager
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contacts.index') ? 'active' : '' }}"
                            href="{{ route('contacts.index') }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('custom-fields.*') ? 'active' : '' }}"
                            href="{{ route('custom-fields.index') }}">
                            Custom Fields
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">

        <div class="card">
            <div class="card-header fw-bold">
                Manage Custom Fields
            </div>

            <div class="card-body">
                <form id="customFieldForm" action="{{ route('custom-fields.store') }}" method="POST"
                    class="row g-2 mb-4">
                    @csrf

                    <div class="col-md-5">
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror" placeholder="Field Name">
                        @error('name')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <select name="field_type" class="form-select @error('field_type') is-invalid @enderror">
                            <option value="">Select Type</option>
                            <option value="text" {{ old('field_type') == 'text' ? 'selected' : '' }}>Text</option>
                            <option value="number" {{ old('field_type') == 'number' ? 'selected' : '' }}>Number</option>
                            <option value="date" {{ old('field_type') == 'date' ? 'selected' : '' }}>Date</option>
                            <option value="email" {{ old('field_type') == 'email' ? 'selected' : '' }}>Email</option>
                        </select>
                        @error('field_type')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <button class="btn btn-primary w-100">Add Field</button>
                    </div>
                </form>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Field Name</th>
                            <th>Type</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>

                    <tbody id="fieldTable">
                        @foreach ($fields as $field)
                            <tr id="field_{{ $field->id }}">
                                <td>{{ $field->name }}</td>
                                <td>{{ $field->field_type }}</td>
                                <td>
                                    <form action="{{ route('custom-fields.destroy', $field->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this field?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Delete
                                        </button>
                                    </form>


                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>

    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js"></script>

</body>

</html>
