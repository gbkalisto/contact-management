<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css" />

    <title>Contact List</title>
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
                Contact List
                <button class="btn btn-primary btn-sm float-end" data-bs-toggle="modal"
                    data-bs-target="#addContactModal">
                    Add Contact
                </button>
            </div>

            <div class="card-body p-0">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row g-2">

                            <div class="col-md-4">
                                <input type="text" id="filter_name" class="form-control"
                                    placeholder="Search by name , custom fields">
                            </div>

                            <div class="col-md-4">
                                <input type="text" id="filter_email" class="form-control"
                                    placeholder="Search by email">
                            </div>

                            <div class="col-md-3">
                                <select id="filter_gender" class="form-select">
                                    <option value="">All Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>

                            <div class="col-md-1">
                                <button class="btn btn-secondary w-100" id="resetFilter">
                                    Reset
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Gender</th>
                            <th>Custom Fields</th>
                            <th>Profile Picture</th>
                            <th width="200">Action</th>
                        </tr>
                    </thead>

                    <tbody id="contactTable">
                        @if ($contacts->count())
                            @foreach ($contacts as $contact)
                                <tr id={{ 'row_' . $contact->id }}>
                                    <td>{{ $contact->name }}</td>
                                    <td>{{ $contact->email }}</td>
                                    <td>{{ $contact->phone }}</td>
                                    <td>{{ ucfirst($contact->gender) }}</td>
                                    <td>
                                        @if ($contact->customFieldValues->count())
                                            @foreach ($contact->customFieldValues as $cf)
                                                <div>
                                                    <strong>{{ $cf->field->name }}:</strong>
                                                    {{ $cf->value ?? 'N/A' }}
                                                </div>
                                            @endforeach
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($contact->profile_image)
                                            <img src="{{ asset('storage/' . $contact->profile_image) }}"
                                                alt="Profile Picture" class="rounded-circle" width="50"
                                                height="50">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($contact->is_merged)
                                            <button class="btn btn-secondary btn-sm"
                                                title="Action not allowed">Merged</button>
                                        @else
                                            <button class="btn btn-success btn-sm mergeBtn"
                                                data-id="{{ $contact->id }}">Merge</button>
                                            <button class="btn btn-sm btn-warning editBtn"
                                                data-id="{{ $contact->id }}">Edit</button>
                                            <button class="btn btn-sm btn-danger deleteBtn"
                                                data-id="{{ $contact->id }}">Delete</button>
                                        @endif


                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No records found
                                </td>
                            </tr>
                        @endif

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= ADD / EDIT CONTACT MODAL ================= -->
    <div class="modal fade" id="addContactModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="contactForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="contact_id">

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Add Contact</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-md-12">
                                <label>Name</label>
                                <input type="text" name="name" id="name" class="form-control"
                                    placeholder="Name">
                                <small class="text-danger d-none" id="name_error"></small>
                            </div>

                            <div class="col-md-12">
                                <label>Email</label>
                                <input type="text" name="email" class="form-control">
                            </div>

                            <div class="col-md-12">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control">
                            </div>

                            <div class="col-md-12">
                                <label>Gender</label><br>
                                <input type="radio" name="gender" value="male" id="male">
                                <label for="male">Male</label>

                                <input type="radio" name="gender" value="female" id="female">
                                <label for="female">Female</label>
                            </div>

                            @foreach ($customFields as $field)
                                <div class="col-md-12">
                                    <label>{{ ucfirst($field->name) }}</label>
                                    <input type="{{ $field->field_type }}" name="custom_fields[{{ $field->id }}]"
                                        class="form-control">
                                </div>
                            @endforeach

                            <div class="col-md-12">
                                <label>Profile Image</label>
                                <input type="file" name="profile_image" class="form-control">
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ================= MERGE CONTACT MODAL ================= -->
    <div class="modal fade" id="mergeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Merge Contacts</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="secondary_contact_id">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Select Master Contact</label>
                        <select id="master_contact_id" class="form-select">
                            <option value="">Select contact</option>
                        </select>
                    </div>

                    <div class="alert alert-warning small">
                        ⚠ The selected master contact will remain active.
                        The other contact will be marked as merged.
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button class="btn btn-danger" id="confirmMergeBtn">
                        Continue Merge
                    </button>
                </div>

            </div>
        </div>
    </div>


    <!-- ================= SCRIPTS ================= -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js"></script>

    <script>
        // load the contact
        function loadContacts() {
            $.ajax({
                url: "{{ route('contacts.list') }}",
                type: "GET",
                data: {
                    name: $('#filter_name').val(),
                    email: $('#filter_email').val(),
                    gender: $('#filter_gender').val()
                },
                success: function(html) {
                    $('#contactTable').html(html);
                }
            });
        }
        // add and update js script both managed form this script
        $('#contactForm').submit(function(e) {
            e.preventDefault();

            let formData = new FormData(this);
            let contactId = $('#contact_id').val(); // 🔥 source of truth
            let url = contactId ?
                `/contacts/${contactId}` :
                "{{ route('contacts.store') }}";

            if (contactId) {
                formData.append('_method', 'PUT');
            }

            // Reset validation UI
            $('#name').removeClass('is-invalid');
            $('#name_error').addClass('d-none').text('');

            $.ajax({
                url: url,
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,

                success: function(res) {

                    iziToast.success({
                        message: res.message,
                        position: 'topRight'
                    });

                    // update profile picture
                    let imageHtml = res.contact.profile_image ?
                        `<img src="/storage/${res.contact.profile_image}"
                        width="50" height="50"
                        class="rounded-circle"
                        alt="Profile">` :
                        `<span class="text-muted">No Image</span>`;

                    // append the custome value from here
                    let customHtml = `<span class="text-muted">-</span>`;

                    if (res.contact.custom_field_values &&
                        res.contact.custom_field_values.length > 0) {

                        customHtml = '';
                        res.contact.custom_field_values.forEach(function(item) {
                            customHtml += `
                        <div>
                            <strong>${item.field.name}:</strong>
                            ${item.value}
                        </div>`;
                        });
                    }

                    // friom here get the row id for uodate or delete
                    let rowId = contactId ? contactId : res.contact.id;

                    // create new row
                    let rowHtml = `
                <tr id="row_${rowId}">
                    <td>${res.contact.name}</td>
                    <td>${res.contact.email ?? ''}</td>
                    <td>${res.contact.phone ?? ''}</td>
                    <td>${res.contact.gender ?? ''}</td>
                    <td>${customHtml}</td>
                    <td>${imageHtml}</td>
                    <td>
                        <button class="btn btn-success btn-sm mergeBtn"
                            data-id="${rowId}">Merge
                        </button>
                        <button class="btn btn-warning btn-sm editBtn"
                            data-id="${rowId}">
                            Edit
                        </button>
                        <button class="btn btn-danger btn-sm deleteBtn"
                            data-id="${rowId}">
                            Delete
                        </button>
                    </td>
                </tr>
            `;

                    // update and add row
                    if (contactId && $('#row_' + contactId).length) {
                        // UPDATE EXISTING ROW
                        $('#row_' + contactId).replaceWith(rowHtml);
                    } else {
                        // ADD NEW ROW
                        $('#contactTable').prepend(rowHtml);
                    }

                    // after that reset the form
                    $('#contactForm')[0].reset();
                    $('#contact_id').val('');
                    $('#modalTitle').text('Add Contact');
                    $('#addContactModal').modal('hide');
                },

                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        if (errors.name) {
                            $('#name').addClass('is-invalid');
                            $('#name_error')
                                .removeClass('d-none')
                                .text(errors.name[0]);
                        }
                    }
                }
            });
        });

        // edit function
        $(document).on('click', '.editBtn', function() {
            let id = $(this).data('id');
            $.get(`/contacts/${id}/edit`, function(res) {
                $('#contact_id').val(res.contact.id);
                $('#name').val(res.contact.name);
                $('[name="email"]').val(res.contact.email);
                $('[name="phone"]').val(res.contact.phone);
                $(`[name="gender"][value="${res.contact.gender}"]`).prop('checked', true);

                // CUSTOM FIELDS SET
                if (res.custom_fields) {
                    Object.keys(res.custom_fields).forEach(function(fieldId) {
                        $(`[name="custom_fields[${fieldId}]"]`)
                            .val(res.custom_fields[fieldId]);
                    });
                }

                $('#modalTitle').text('Edit Contact');
                $('#addContactModal').modal('show')
            });
        });

        // delete function
        $(document).on('click', '.deleteBtn', function() {
            let btn = $(this);
            let id = btn.data('id');

            if (!confirm(
                    'Are you sure ? Deleting it will also delete all merged contacts and related data.This action cannot be undone!'
                )) return;

            $.ajax({
                url: `/contacts/${id}`,
                type: "DELETE",
                data: {
                    _token: "{{ csrf_token() }}"
                },

                success: function(res) {
                    iziToast.success({
                        message: res.message,
                        position: 'topRight'
                    });

                    // btn.closest('tr').fadeOut(300, function() {
                    //     $(this).remove();
                    // });
                    loadContacts();
                }
            });
        });


        // merge function
        function openMergeModal(id) {
            alert('Merge logic placeholder for contact ID: ' + id);
        }

        // apply filter and reset
        function fetchContacts() {
            $.ajax({
                url: "{{ route('contacts.filter') }}",
                type: "GET",
                data: {
                    name: $('#filter_name').val(),
                    email: $('#filter_email').val(),
                    gender: $('#filter_gender').val()
                },
                success: function(res) {
                    $('#contactTable').html(res.html);
                }
            });
        }


        // add event for search
        $('#filter_name, #filter_email').on('keyup', fetchContacts);
        $('#filter_gender').on('change', fetchContacts);

        // Reset filters
        $('#resetFilter').on('click', function() {
            $('#filter_name').val('');
            $('#filter_email').val('');
            $('#filter_gender').val('');
            fetchContacts();
        });

        // merge script start from here//
        /* ================= oen the model and load the contact ================= */
        $(document).on('click', '.mergeBtn', function() {
            let secondaryId = $(this).data('id');
            $('#secondary_contact_id').val(secondaryId);
            $('#master_contact_id').html('<option value="">Loading...</option>');
            $("#mergeModal").modal('show');
            // Load master contact options via AJAX
            $.ajax({
                url: "{{ route('contacts.merge.options') }}",
                type: "GET",
                data: {
                    exclude_id: secondaryId
                },
                success: function(res) {
                    let options = '<option value="">Select master contact</option>';

                    if (res.contacts.length === 0) {
                        options = '<option value="">No contacts available</option>';
                    } else {
                        res.contacts.forEach(function(contact) {
                            options += `
                        <option value="${contact.id}">
                            ${contact.name} (${contact.email ?? 'no email'})
                        </option>`;
                        });
                    }

                    $('#master_contact_id').html(options);
                }
            });
        });

        // call api for merge
        $('#confirmMergeBtn').on('click', function() {

            let masterId = $('#master_contact_id').val();
            let secondaryId = $('#secondary_contact_id').val();

            if (!masterId) {
                iziToast.error({
                    message: 'Please select a master contact',
                    position: 'topRight'
                });
                return;
            }

            // Final confirmation
            if (!confirm('Are you sure you want to merge these contacts?')) {
                return;
            }

            $.ajax({
                url: "{{ route('contacts.merge') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    master_id: masterId,
                    secondary_id: secondaryId
                },

                success: function(res) {

                    iziToast.success({
                        message: res.message,
                        position: 'topRight'
                    });

                    // Remove secondary contact from table (UI update)
                    $('#row_' + secondaryId).fadeOut(300, function() {
                        $(this).remove();
                    });
                    loadContacts();
                    // Close modal
                    $('#mergeModal').modal('hide');
                },

                error: function(xhr) {
                    iziToast.error({
                        message: xhr.responseJSON?.message || 'Merge failed',
                        position: 'topRight'
                    });
                }
            });
        });
    </script>

</body>

</html>
