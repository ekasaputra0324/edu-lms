/**
 * Master Data Management JavaScript
 * Handles all CRUD operations for master data tables
 */

// Initialize DataTables
let seasonsTable, categoriesTable, typesTable, timesTable, locationsTable, plansTable, contactTypesTable;

$(document).ready(function() {
    // Initialize all tabs and DataTables
    initializeDataTables();

    // Setup form submissions
    setupFormSubmissions();

    // Setup tab change events to reload tables
    $('a[data-toggle="pill"]').on('shown.bs.tab', function (e) {
        // Adjust column sizes when tab is shown
        $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
    });
});

// ==================== INITIALIZE DATATABLES ====================

function initializeDataTables() {
    // Seasons Table
    seasonsTable = $('#seasons-table').DataTable({
        ajax: {
            url: '/admin/master-data/seasons/data',
            dataSrc: 'data'
        },
        columns: [
            { data: 'id' },
            { data: 'name' },
            {
                data: 'start_date',
                render: function(data) {
                    return data ? moment(data).format('MMM DD, YYYY') : '-';
                }
            },
            {
                data: 'end_date',
                render: function(data) {
                    return data ? moment(data).format('MMM DD, YYYY') : '-';
                }
            },
            {
                data: 'deleted_at',
                render: function(data) {
                    return data
                        ? '<span class="badge badge-danger">Deleted</span>'
                        : '<span class="badge badge-success">Active</span>';
                }
            },
            {
                data: null,
                orderable: false,
                render: function(data, type, row) {
                    return renderSeasonActions(row);
                }
            }
        ],
        order: [[2, 'desc']], // Order by start_date
        responsive: true,
        autoWidth: false
    });

    // Categories Table
    categoriesTable = $('#categories-table').DataTable({
        ajax: {
            url: '/admin/master-data/categories/data',
            dataSrc: 'data'
        },
        columns: [
            { data: 'id' },
            { data: 'name' },
            {
                data: 'deleted_at',
                render: function(data) {
                    return data
                        ? '<span class="badge badge-danger">Deleted</span>'
                        : '<span class="badge badge-success">Active</span>';
                }
            },
            {
                data: null,
                orderable: false,
                render: function(data, type, row) {
                    return renderCategoryActions(row);
                }
            }
        ],
        order: [[1, 'asc']], // Order by name
        responsive: true,
        autoWidth: false
    });

    // Types Table
    typesTable = $('#types-table').DataTable({
        ajax: {
            url: '/admin/master-data/types/data',
            dataSrc: 'data'
        },
        columns: [
            { data: 'id' },
            { data: 'name' },
            {
                data: 'deleted_at',
                render: function(data) {
                    return data
                        ? '<span class="badge badge-danger">Deleted</span>'
                        : '<span class="badge badge-success">Active</span>';
                }
            },
            {
                data: null,
                orderable: false,
                render: function(data, type, row) {
                    return renderTypeActions(row);
                }
            }
        ],
        order: [[1, 'asc']], // Order by name
        responsive: true,
        autoWidth: false
    });

    // Class Times Table
    timesTable = $('#times-table').DataTable({
        ajax: {
            url: '/admin/master-data/times/data',
            dataSrc: 'data'
        },
        columns: [
            { data: 'id' },
            { data: 'name' },
            {
                data: 'start_time',
                render: function(data) {
                    return data || '-';
                }
            },
            {
                data: 'end_time',
                render: function(data) {
                    return data || '-';
                }
            },
            {
                data: 'time_slot',
                render: function(data) {
                    return data || '-';
                }
            },
            {
                data: null,
                orderable: false,
                render: function(data, type, row) {
                    return renderTimeActions(row);
                }
            }
        ],
        order: [[2, 'asc']], // Order by start_time
        responsive: true,
        autoWidth: false
    });

    // Locations Table
    locationsTable = $('#locations-table').DataTable({
        ajax: {
            url: '/admin/master-data/locations/data',
            dataSrc: 'data'
        },
        columns: [
            { data: 'id' },
            { data: 'city' },
            { data: 'address', defaultContent: '-' },
            {
                data: null,
                orderable: false,
                render: function(data, type, row) {
                    return renderLocationActions(row);
                }
            }
        ],
        order: [[1, 'asc']], // Order by city
        responsive: true,
        autoWidth: false
    });

    // Registration Plans Table
    plansTable = $('#plans-table').DataTable({
        ajax: {
            url: '/admin/master-data/plans/data',
            dataSrc: 'data'
        },
        columns: [
            { data: 'id' },
            { data: 'title' },
            {
                data: 'price',
                render: function(data) {
                    return '$' + parseFloat(data).toFixed(2);
                }
            },
            { data: 'description', defaultContent: '-' },
            {
                data: 'deleted_at',
                render: function(data) {
                    return data
                        ? '<span class="badge badge-danger">Deleted</span>'
                        : '<span class="badge badge-success">Active</span>';
                }
            },
            {
                data: null,
                orderable: false,
                render: function(data, type, row) {
                    return renderPlanActions(row);
                }
            }
        ],
        order: [[2, 'asc']], // Order by price
        responsive: true,
        autoWidth: false
    });

    // Contact Types Table
    contactTypesTable = $('#contact-types-table').DataTable({
        ajax: {
            url: '/admin/master-data/contact-types/data',
            dataSrc: 'data'
        },
        columns: [
            { data: 'id' },
            { data: 'name' },
            {
                data: 'deleted_at',
                render: function(data) {
                    return data
                        ? '<span class="badge badge-danger">Deleted</span>'
                        : '<span class="badge badge-success">Active</span>';
                }
            },
            {
                data: null,
                orderable: false,
                render: function(data, type, row) {
                    return renderContactTypeActions(row);
                }
            }
        ],
        order: [[1, 'asc']], // Order by name
        responsive: true,
        autoWidth: false
    });
}

// ==================== RENDER ACTIONS ====================

function renderSeasonActions(row) {
    let actions = '';

    if (row.deleted_at) {
        actions += `<button class="btn btn-sm btn-success" onclick="restoreSeason(${row.id})">
                        <i class="fas fa-undo"></i> Restore
                    </button>`;
    } else {
        actions += `<button class="btn btn-sm btn-primary" onclick="editSeason(${row.id})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteSeason(${row.id})">
                        <i class="fas fa-trash"></i>
                    </button>`;
    }

    return actions;
}

function renderCategoryActions(row) {
    let actions = '';

    if (row.deleted_at) {
        actions += `<button class="btn btn-sm btn-success" onclick="restoreCategory(${row.id})">
                        <i class="fas fa-undo"></i> Restore
                    </button>`;
    } else {
        actions += `<button class="btn btn-sm btn-primary" onclick="editCategory(${row.id})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteCategory(${row.id})">
                        <i class="fas fa-trash"></i>
                    </button>`;
    }

    return actions;
}

function renderTypeActions(row) {
    let actions = '';

    if (row.deleted_at) {
        actions += `<button class="btn btn-sm btn-success" onclick="restoreType(${row.id})">
                        <i class="fas fa-undo"></i> Restore
                    </button>`;
    } else {
        actions += `<button class="btn btn-sm btn-primary" onclick="editType(${row.id})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteType(${row.id})">
                        <i class="fas fa-trash"></i>
                    </button>`;
    }

    return actions;
}

function renderTimeActions(row) {
    return `<button class="btn btn-sm btn-primary" onclick="editTime(${row.id})">
                <i class="fas fa-edit"></i>
            </button>
            <button class="btn btn-sm btn-danger" onclick="deleteTime(${row.id})">
                <i class="fas fa-trash"></i>
            </button>`;
}

function renderLocationActions(row) {
    return `<button class="btn btn-sm btn-primary" onclick="editLocation(${row.id})">
                <i class="fas fa-edit"></i>
            </button>
            <button class="btn btn-sm btn-danger" onclick="deleteLocation(${row.id})">
                <i class="fas fa-trash"></i>
            </button>`;
}

function renderPlanActions(row) {
    let actions = '';

    if (row.deleted_at) {
        actions += `<button class="btn btn-sm btn-success" onclick="restorePlan(${row.id})">
                        <i class="fas fa-undo"></i> Restore
                    </button>`;
    } else {
        actions += `<button class="btn btn-sm btn-primary" onclick="editPlan(${row.id})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deletePlan(${row.id})">
                        <i class="fas fa-trash"></i>
                    </button>`;
    }

    return actions;
}

function renderContactTypeActions(row) {
    let actions = '';

    if (row.deleted_at) {
        actions += `<button class="btn btn-sm btn-success" onclick="restoreContactType(${row.id})">
                        <i class="fas fa-undo"></i> Restore
                    </button>`;
    } else {
        actions += `<button class="btn btn-sm btn-primary" onclick="editContactType(${row.id})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteContactType(${row.id})">
                        <i class="fas fa-trash"></i>
                    </button>`;
    }

    return actions;
}

// ==================== FORM SUBMISSIONS ====================

function setupFormSubmissions() {
    // Season Form
    $('#season-form').on('submit', function(e) {
        e.preventDefault();
        saveSeason();
    });

    // Category Form
    $('#category-form').on('submit', function(e) {
        e.preventDefault();
        saveCategory();
    });

    // Type Form
    $('#type-form').on('submit', function(e) {
        e.preventDefault();
        saveType();
    });

    // Time Form
    $('#time-form').on('submit', function(e) {
        e.preventDefault();
        saveTime();
    });

    // Location Form
    $('#location-form').on('submit', function(e) {
        e.preventDefault();
        saveLocation();
    });

    // Plan Form
    $('#plan-form').on('submit', function(e) {
        e.preventDefault();
        savePlan();
    });

    // Contact Type Form
    $('#contact-type-form').on('submit', function(e) {
        e.preventDefault();
        saveContactType();
    });
}

// ==================== SEASONS FUNCTIONS ====================

function showCreateSeasonModal() {
    $('#season-id').val('');
    $('#season-name').val('');
    $('#season-start-date').val('');
    $('#season-end-date').val('');
    $('#season-modal-title').text('Add Season');
    $('#seasonModal').modal('show');
}

function editSeason(id) {
    const row = seasonsTable.rows().data().toArray().find(r => r.id === id);
    if (!row) return;

    $('#season-id').val(row.id);
    $('#season-name').val(row.name);
    $('#season-start-date').val(moment(row.start_date).format('YYYY-MM-DD'));
    $('#season-end-date').val(moment(row.end_date).format('YYYY-MM-DD'));
    $('#season-modal-title').text('Edit Season');
    $('#seasonModal').modal('show');
}

function saveSeason() {
    const id = $('#season-id').val();
    const data = {
        name: $('#season-name').val(),
        start_date: $('#season-start-date').val(),
        end_date: $('#season-end-date').val(),
        _token: $('meta[name="csrf-token"]').attr('content')
    };

    const url = id
        ? `/admin/master-data/seasons/${id}`
        : '/admin/master-data/seasons';

    const method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        type: method,
        data: data,
        success: function(response) {
            $('#seasonModal').modal('hide');
            seasonsTable.ajax.reload();
            Swal.fire('Success!', response.message, 'success');
        },
        error: function(xhr) {
            handleError(xhr);
        }
    });
}

function deleteSeason(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This season will be soft deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/master-data/seasons/${id}`,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    seasonsTable.ajax.reload();
                    Swal.fire('Deleted!', response.message, 'success');
                },
                error: function(xhr) {
                    handleError(xhr);
                }
            });
        }
    });
}

function restoreSeason(id) {
    $.ajax({
        url: `/admin/master-data/seasons/${id}/restore`,
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            seasonsTable.ajax.reload();
            Swal.fire('Restored!', response.message, 'success');
        },
        error: function(xhr) {
            handleError(xhr);
        }
    });
}

// ==================== CATEGORIES FUNCTIONS ====================

function showCreateCategoryModal() {
    $('#category-id').val('');
    $('#category-name').val('');
    $('#category-modal-title').text('Add Category');
    $('#categoryModal').modal('show');
}

function editCategory(id) {
    const row = categoriesTable.rows().data().toArray().find(r => r.id === id);
    if (!row) return;

    $('#category-id').val(row.id);
    $('#category-name').val(row.name);
    $('#category-modal-title').text('Edit Category');
    $('#categoryModal').modal('show');
}

function saveCategory() {
    const id = $('#category-id').val();
    const data = {
        name: $('#category-name').val(),
        _token: $('meta[name="csrf-token"]').attr('content')
    };

    const url = id
        ? `/admin/master-data/categories/${id}`
        : '/admin/master-data/categories';

    const method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        type: method,
        data: data,
        success: function(response) {
            $('#categoryModal').modal('hide');
            categoriesTable.ajax.reload();
            Swal.fire('Success!', response.message, 'success');
        },
        error: function(xhr) {
            handleError(xhr);
        }
    });
}

function deleteCategory(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This category will be soft deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/master-data/categories/${id}`,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    categoriesTable.ajax.reload();
                    Swal.fire('Deleted!', response.message, 'success');
                },
                error: function(xhr) {
                    handleError(xhr);
                }
            });
        }
    });
}

function restoreCategory(id) {
    $.ajax({
        url: `/admin/master-data/categories/${id}/restore`,
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            categoriesTable.ajax.reload();
            Swal.fire('Restored!', response.message, 'success');
        },
        error: function(xhr) {
            handleError(xhr);
        }
    });
}

// ==================== TYPES FUNCTIONS ====================

function showCreateTypeModal() {
    $('#type-id').val('');
    $('#type-name').val('');
    $('#type-modal-title').text('Add Class Type');
    $('#typeModal').modal('show');
}

function editType(id) {
    const row = typesTable.rows().data().toArray().find(r => r.id === id);
    if (!row) return;

    $('#type-id').val(row.id);
    $('#type-name').val(row.name);
    $('#type-modal-title').text('Edit Class Type');
    $('#typeModal').modal('show');
}

function saveType() {
    const id = $('#type-id').val();
    const data = {
        name: $('#type-name').val(),
        _token: $('meta[name="csrf-token"]').attr('content')
    };

    const url = id
        ? `/admin/master-data/types/${id}`
        : '/admin/master-data/types';

    const method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        type: method,
        data: data,
        success: function(response) {
            $('#typeModal').modal('hide');
            typesTable.ajax.reload();
            Swal.fire('Success!', response.message, 'success');
        },
        error: function(xhr) {
            handleError(xhr);
        }
    });
}

function deleteType(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This type will be soft deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/master-data/types/${id}`,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    typesTable.ajax.reload();
                    Swal.fire('Deleted!', response.message, 'success');
                },
                error: function(xhr) {
                    handleError(xhr);
                }
            });
        }
    });
}

function restoreType(id) {
    $.ajax({
        url: `/admin/master-data/types/${id}/restore`,
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            typesTable.ajax.reload();
            Swal.fire('Restored!', response.message, 'success');
        },
        error: function(xhr) {
            handleError(xhr);
        }
    });
}

// ==================== CLASS TIMES FUNCTIONS ====================

function showCreateTimeModal() {
    $('#time-id').val('');
    $('#time-name').val('');
    $('#time-start-time').val('');
    $('#time-end-time').val('');
    $('#time-time-slot').val('');
    $('#time-modal-title').text('Add Class Time');
    $('#timeModal').modal('show');
}

function editTime(id) {
    const row = timesTable.rows().data().toArray().find(r => r.id === id);
    if (!row) return;

    $('#time-id').val(row.id);
    $('#time-name').val(row.name);
    $('#time-start-time').val(row.start_time);
    $('#time-end-time').val(row.end_time);
    $('#time-time-slot').val(row.time_slot || '');
    $('#time-modal-title').text('Edit Class Time');
    $('#timeModal').modal('show');
}

function saveTime() {
    const id = $('#time-id').val();
    const data = {
        name: $('#time-name').val(),
        start_time: $('#time-start-time').val(),
        end_time: $('#time-end-time').val(),
        time_slot: $('#time-time-slot').val(),
        _token: $('meta[name="csrf-token"]').attr('content')
    };

    const url = id
        ? `/admin/master-data/times/${id}`
        : '/admin/master-data/times';

    const method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        type: method,
        data: data,
        success: function(response) {
            $('#timeModal').modal('hide');
            timesTable.ajax.reload();
            Swal.fire('Success!', response.message, 'success');
        },
        error: function(xhr) {
            handleError(xhr);
        }
    });
}

function deleteTime(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This class time will be deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/master-data/times/${id}`,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    timesTable.ajax.reload();
                    Swal.fire('Deleted!', response.message, 'success');
                },
                error: function(xhr) {
                    handleError(xhr);
                }
            });
        }
    });
}

// ==================== LOCATIONS FUNCTIONS ====================

function showCreateLocationModal() {
    $('#location-id').val('');
    $('#location-city').val('');
    $('#location-address').val('');
    $('#location-modal-title').text('Add Location');
    $('#locationModal').modal('show');
}

function editLocation(id) {
    const row = locationsTable.rows().data().toArray().find(r => r.id === id);
    if (!row) return;

    $('#location-id').val(row.id);
    $('#location-city').val(row.city);
    $('#location-address').val(row.address || '');
    $('#location-modal-title').text('Edit Location');
    $('#locationModal').modal('show');
}

function saveLocation() {
    const id = $('#location-id').val();
    const data = {
        city: $('#location-city').val(),
        address: $('#location-address').val(),
        _token: $('meta[name="csrf-token"]').attr('content')
    };

    const url = id
        ? `/admin/master-data/locations/${id}`
        : '/admin/master-data/locations';

    const method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        type: method,
        data: data,
        success: function(response) {
            $('#locationModal').modal('hide');
            locationsTable.ajax.reload();
            Swal.fire('Success!', response.message, 'success');
        },
        error: function(xhr) {
            handleError(xhr);
        }
    });
}

function deleteLocation(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This location will be deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/master-data/locations/${id}`,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    locationsTable.ajax.reload();
                    Swal.fire('Deleted!', response.message, 'success');
                },
                error: function(xhr) {
                    handleError(xhr);
                }
            });
        }
    });
}

// ==================== REGISTRATION PLANS FUNCTIONS ====================

function showCreatePlanModal() {
    $('#plan-id').val('');
    $('#plan-title').val('');
    $('#plan-price').val('');
    $('#plan-description').val('');
    $('#plan-modal-title').text('Add Registration Plan');
    $('#planModal').modal('show');
}

function editPlan(id) {
    const row = plansTable.rows().data().toArray().find(r => r.id === id);
    if (!row) return;

    $('#plan-id').val(row.id);
    $('#plan-title').val(row.title);
    $('#plan-price').val(row.price);
    $('#plan-description').val(row.description || '');
    $('#plan-modal-title').text('Edit Registration Plan');
    $('#planModal').modal('show');
}

function savePlan() {
    const id = $('#plan-id').val();
    const data = {
        title: $('#plan-title').val(),
        price: $('#plan-price').val(),
        description: $('#plan-description').val(),
        _token: $('meta[name="csrf-token"]').attr('content')
    };

    const url = id
        ? `/admin/master-data/plans/${id}`
        : '/admin/master-data/plans';

    const method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        type: method,
        data: data,
        success: function(response) {
            $('#planModal').modal('hide');
            plansTable.ajax.reload();
            Swal.fire('Success!', response.message, 'success');
        },
        error: function(xhr) {
            handleError(xhr);
        }
    });
}

function deletePlan(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This plan will be soft deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/master-data/plans/${id}`,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    plansTable.ajax.reload();
                    Swal.fire('Deleted!', response.message, 'success');
                },
                error: function(xhr) {
                    handleError(xhr);
                }
            });
        }
    });
}

function restorePlan(id) {
    $.ajax({
        url: `/admin/master-data/plans/${id}/restore`,
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            plansTable.ajax.reload();
            Swal.fire('Restored!', response.message, 'success');
        },
        error: function(xhr) {
            handleError(xhr);
        }
    });
}

// ==================== CONTACT TYPES FUNCTIONS ====================

function showCreateContactTypeModal() {
    $('#contact-type-id').val('');
    $('#contact-type-name').val('');
    $('#contact-type-modal-title').text('Add Contact Type');
    $('#contactTypeModal').modal('show');
}

function editContactType(id) {
    const row = contactTypesTable.rows().data().toArray().find(r => r.id === id);
    if (!row) return;

    $('#contact-type-id').val(row.id);
    $('#contact-type-name').val(row.name);
    $('#contact-type-modal-title').text('Edit Contact Type');
    $('#contactTypeModal').modal('show');
}

function saveContactType() {
    const id = $('#contact-type-id').val();
    const data = {
        name: $('#contact-type-name').val(),
        _token: $('meta[name="csrf-token"]').attr('content')
    };

    const url = id
        ? `/admin/master-data/contact-types/${id}`
        : '/admin/master-data/contact-types';

    const method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        type: method,
        data: data,
        success: function(response) {
            $('#contactTypeModal').modal('hide');
            contactTypesTable.ajax.reload();
            Swal.fire('Success!', response.message, 'success');
        },
        error: function(xhr) {
            handleError(xhr);
        }
    });
}

function deleteContactType(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This contact type will be soft deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/master-data/contact-types/${id}`,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    contactTypesTable.ajax.reload();
                    Swal.fire('Deleted!', response.message, 'success');
                },
                error: function(xhr) {
                    handleError(xhr);
                }
            });
        }
    });
}

function restoreContactType(id) {
    $.ajax({
        url: `/admin/master-data/contact-types/${id}/restore`,
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            contactTypesTable.ajax.reload();
            Swal.fire('Restored!', response.message, 'success');
        },
        error: function(xhr) {
            handleError(xhr);
        }
    });
}

// ==================== HELPER FUNCTIONS ====================

function handleError(xhr) {
    if (xhr.responseJSON && xhr.responseJSON.errors) {
        let errorMsg = '';
        $.each(xhr.responseJSON.errors, function(key, value) {
            errorMsg += value[0] + '<br>';
        });
        Swal.fire('Error!', errorMsg, 'error');
    } else if (xhr.responseJSON && xhr.responseJSON.message) {
        Swal.fire('Error!', xhr.responseJSON.message, 'error');
    } else {
        Swal.fire('Error!', 'An error occurred. Please try again.', 'error');
    }
}
