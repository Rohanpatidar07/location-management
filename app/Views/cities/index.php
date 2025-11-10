<!DOCTYPE html>
<html>
<head>
    <title>City Management - Location Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <style>
        .filter-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body class="p-4">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>City Management</h3>
        <a href="/import" class="btn btn-outline-primary">📥 Import Excel</a>
    </div>

    <!-- City Form -->
    <div class="card p-3 mb-4">
        <h5 class="mb-3">Add / Edit City</h5>
        <form id="cityForm">
            <input type="hidden" id="id" name="id">

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Country <span class="text-danger">*</span></label>
                    <select class="form-select" id="country_id" name="country_id" required>
                        <option value="">Select Country</option>
                        <?php foreach ($countries as $country): ?>
                            <option value="<?= $country['id'] ?>"><?= esc($country['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">State <span class="text-danger">*</span></label>
                    <select class="form-select" id="state_id" name="state_id" required>
                        <option value="">Select State</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">City Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="name" id="name" placeholder="Enter city name" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Population</label>
                    <input type="number" class="form-control" name="population" id="population" placeholder="Enter population" min="0">
                </div>

                <div class="col-md-4 d-flex align-items-center mt-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                        <label class="form-check-label">Active</label>
                    </div>
                </div>

                <div class="col-md-4 text-end mt-4">
                    <button type="submit" class="btn btn-primary">Save City</button>
                    <button type="button" class="btn btn-secondary" id="btnReset">Reset</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Filters -->
    <div class="filter-section">
        <h5 class="mb-3">Filter Cities</h5>
        <div class="row">
            <div class="col-md-4">
                <label class="form-label">Filter by Country</label>
                <select class="form-select" id="filter_country">
                    <option value="">All Countries</option>
                    <?php foreach ($countries as $country): ?>
                        <option value="<?= $country['id'] ?>"><?= esc($country['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Filter by State</label>
                <select class="form-select" id="filter_state">
                    <option value="">All States</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="button" class="btn btn-outline-secondary" id="btnClearFilter">Clear Filters</button>
            </div>
        </div>
    </div>

    <!-- DataTable -->
    <div class="card p-3">
        <table id="cityTable" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Country</th>
                    <th>State</th>
                    <th>City</th>
                    <th>Population</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
$(function() {
    // Configure Toastr
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "3000"
    };

    // Initialize DataTable with Server-side Processing
    let table = $('#cityTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '/cities/fetch',
            type: 'POST',
            data: function(d) {
                d.country_filter = $('#filter_country').val();
                d.state_filter = $('#filter_state').val();
            }
        },
        columns: [
            { data: 'id' },
            { data: 'country_name' },
            { data: 'state_name' },
            { data: 'name' },
            { 
                data: 'population',
                render: function(data) {
                    return data ? data.toLocaleString() : '-';
                }
            },
            {
                data: 'is_active',
                render: function(data) {
                    return data == 1
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    return `
                        <button class="btn btn-sm btn-info edit-btn" data-id="${row.id}">Edit</button>
                        <button class="btn btn-sm btn-danger delete-btn" data-id="${row.id}">Delete</button>`;
                }
            }
        ],
        order: [[0, 'asc']],
        pageLength: 10
    });

    // AJAX: Load States when Country is selected
    $('#country_id').on('change', function() {
        let countryId = $(this).val();
        let stateSelect = $('#state_id');
        
        stateSelect.html('<option value="">Loading...</option>');
        
        if (countryId) {
            $.ajax({
                url: '/states/by-country/' + countryId,
                type: 'GET',
                dataType: 'json',
                success: function(states) {
                    stateSelect.html('<option value="">Select State</option>');
                    $.each(states, function(i, state) {
                        stateSelect.append(`<option value="${state.id}">${state.name}</option>`);
                    });
                },
                error: function() {
                    toastr.error('Error loading states');
                    stateSelect.html('<option value="">Select State</option>');
                }
            });
        } else {
            stateSelect.html('<option value="">Select State</option>');
        }
    });

    // AJAX: Load States for Filter when Country is selected
    $('#filter_country').on('change', function() {
        let countryId = $(this).val();
        let stateSelect = $('#filter_state');
        
        stateSelect.html('<option value="">All States</option>');
        
        if (countryId) {
            $.ajax({
                url: '/states/by-country/' + countryId,
                type: 'GET',
                dataType: 'json',
                success: function(states) {
                    $.each(states, function(i, state) {
                        stateSelect.append(`<option value="${state.id}">${state.name}</option>`);
                    });
                },
                error: function() {
                    toastr.error('Error loading states');
                }
            });
        }
        
        // Reload table when filter changes
        table.ajax.reload();
    });

    // Filter by State
    $('#filter_state').on('change', function() {
        table.ajax.reload();
    });

    // Clear Filters
    $('#btnClearFilter').on('click', function() {
        $('#filter_country').val('');
        $('#filter_state').val('').html('<option value="">All States</option>');
        table.ajax.reload();
    });

    // Save city (Insert or Update)
    $('#cityForm').on('submit', function(e) {
        e.preventDefault();
        
        let formData = $(this).serialize();
        
        $.ajax({
            url: '/cities/store',
            type: 'POST',
            data: formData,
            dataType: 'json',
            beforeSend: function(xhr) {
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            },
            success: function(response) {
                if (response.status === 'success') {
                    toastr.success(response.message);
                    $('#cityForm')[0].reset();
                    $('#state_id').html('<option value="">Select State</option>');
                    table.ajax.reload();
                } else {
                    toastr.error(response.message || 'Error saving city');
                    if (response.errors) {
                        $.each(response.errors, function(key, value) {
                            toastr.error(value);
                        });
                    }
                }
            },
            error: function(xhr) {
                let errorMsg = 'Error saving city';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                toastr.error(errorMsg);
            }
        });
    });

    // Reset Form
    $('#btnReset').on('click', function() {
        $('#cityForm')[0].reset();
        $('#state_id').html('<option value="">Select State</option>');
    });

    // Edit City
    $(document).on('click', '.edit-btn', function() {
        let id = $(this).data('id');
        
        $.ajax({
            url: '/cities/edit/' + id,
            type: 'GET',
            dataType: 'json',
            beforeSend: function(xhr) {
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            },
            success: function(response) {
                if (response.status === 'success' && response.data) {
                    let city = response.data;
                    
                    $('#id').val(city.id);
                    $('#country_id').val(city.country_id).trigger('change');
                    
                    // Wait for states to load, then set state
                    setTimeout(function() {
                        $('#state_id').val(city.state_id);
                    }, 500);
                    
                    $('#name').val(city.name);
                    $('#population').val(city.population);
                    $('#is_active').prop('checked', city.is_active == 1);
                    
                    // Scroll to form
                    $('html, body').animate({
                        scrollTop: $('#cityForm').offset().top - 100
                    }, 500);
                } else {
                    toastr.error(response.message || 'Error loading city data');
                }
            },
            error: function(xhr) {
                let errorMsg = 'Error loading city';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                toastr.error(errorMsg);
            }
        });
    });

    // Delete City
    $(document).on('click', '.delete-btn', function() {
        let id = $(this).data('id');
        
        Swal.fire({
            title: 'Are you sure?',
            text: 'You will not be able to recover this city!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/cities/delete/' + id,
                    type: 'GET',
                    dataType: 'json',
                    beforeSend: function(xhr) {
                        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            toastr.success(response.message);
                            table.ajax.reload();
                        } else {
                            toastr.error(response.message || 'Error deleting city');
                        }
                    },
                    error: function(xhr) {
                        let errorMsg = 'Error deleting city';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        toastr.error(errorMsg);
                    }
                });
            }
        });
    });
});
</script>
</body>
</html>
