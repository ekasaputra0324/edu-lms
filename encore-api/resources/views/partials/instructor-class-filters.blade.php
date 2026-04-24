<!-- Instructor Class Filters Component -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-filter mr-2"></i>Filter My Classes
        </h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>
    
    <div class="card-body">
        <div id="instructorClassFilterForm">
            <div class="row">
                <!-- Category Filter -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label for="category_filter" class="form-label">Category</label>
                    <select name="category_id" id="category_filter" class="form-control filter-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Class Type Filter -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label for="type_filter" class="form-label">Class Type</label>
                    <select name="type_id" id="type_filter" class="form-control filter-select">
                        <option value="">All Types</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}" 
                                {{ request('type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Location Filter -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label for="location_filter" class="form-label">Location</label>
                    <select name="location_id" id="location_filter" class="form-control filter-select">
                        <option value="">All Locations</option>
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}" 
                                {{ request('location_id') == $location->id ? 'selected' : '' }}>
                                {{ $location->city }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Approval Status Filter -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label for="approval_filter" class="form-label">Approval Status</label>
                    <select name="approval_status" id="approval_filter" class="form-control filter-select">
                        <option value="">All Status</option>
                        <option value="1" {{ request('approval_status') === '1' ? 'selected' : '' }}>
                            <span class="text-success">Approved</span>
                        </option>
                        <option value="0" {{ request('approval_status') === '0' ? 'selected' : '' }}>
                            <span class="text-warning">Pending</span>
                        </option>
                    </select>
                </div>

                <!-- Season Filter -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label for="season_filter" class="form-label">Season</label>
                    <select name="season_id" id="season_filter" class="form-control filter-select">
                        <option value="">All Seasons</option>
                        @foreach($seasons as $season)
                            <option value="{{ $season->id }}" 
                                {{ request('season_id') == $season->id ? 'selected' : '' }}>
                                {{ $season->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Search Filter -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label for="search_filter" class="form-label">Search</label>
                    <input type="text" name="search" id="search_filter" class="form-control" 
                           placeholder="Search class name..." 
                           value="{{ request('search') }}">
                </div>

                <!-- Class Status Filter -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label for="status_filter" class="form-label">Class Status</label>
                    <select name="status" id="status_filter" class="form-control filter-select">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <!-- Clear All Filters -->
                <div class="col-md-6 col-lg-3 mb-3 d-flex align-items-end">
                    <button type="button" id="clearAllInstructorFilters" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-times mr-1"></i>Clear All Filters
                    </button>
                </div>
            </div>

            <!-- Active Filters Display -->
            @if(request()->hasAny(['category_id', 'type_id', 'location_id', 'approval_status', 'season_id', 'search', 'status']))
                <div class="row mt-2">
                    <div class="col-12">
                        <div class="d-flex flex-wrap align-items-center">
                            <span class="mr-2 text-muted">Active filters:</span>
                            
                            @if(request('category_id'))
                                <span class="badge badge-info mr-1 mb-1">
                                    Category: {{ $categories->find(request('category_id'))->name ?? 'Unknown' }}
                                    <a href="{{ request()->fullUrlWithQuery(['category_id' => null]) }}" class="text-white ml-1">×</a>
                                </span>
                            @endif

                            @if(request('type_id'))
                                <span class="badge badge-success mr-1 mb-1">
                                    Type: {{ $types->find(request('type_id'))->name ?? 'Unknown' }}
                                    <a href="{{ request()->fullUrlWithQuery(['type_id' => null]) }}" class="text-white ml-1">×</a>
                                </span>
                            @endif

                            @if(request('location_id'))
                                <span class="badge badge-warning mr-1 mb-1">
                                    Location: {{ $locations->find(request('location_id'))->city ?? 'Unknown' }}
                                    <a href="{{ request()->fullUrlWithQuery(['location_id' => null]) }}" class="text-white ml-1">×</a>
                                </span>
                            @endif

                            @if(request('approval_status') !== null)
                                <span class="badge badge-{{ request('approval_status') == '1' ? 'success' : 'warning' }} mr-1 mb-1">
                                    Status: {{ request('approval_status') == '1' ? 'Approved' : 'Pending' }}
                                    <a href="{{ request()->fullUrlWithQuery(['approval_status' => null]) }}" class="text-white ml-1">×</a>
                                </span>
                            @endif

                            @if(request('season_id'))
                                <span class="badge badge-secondary mr-1 mb-1">
                                    Season: {{ $seasons->find(request('season_id'))->name ?? 'Unknown' }}
                                    <a href="{{ request()->fullUrlWithQuery(['season_id' => null]) }}" class="text-white ml-1">×</a>
                                </span>
                            @endif

                            @if(request('search'))
                                <span class="badge badge-dark mr-1 mb-1">
                                    Search: "{{ request('search') }}"
                                    <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="text-white ml-1">×</a>
                                </span>
                            @endif

                            @if(request('status'))
                                <span class="badge badge-primary mr-1 mb-1">
                                    Status: {{ ucfirst(request('status')) }}
                                    <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}" class="text-white ml-1">×</a>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Real-time Filter JavaScript for Instructor -->
<script>
// Ensure jQuery is loaded before executing
(function() {
    if (typeof jQuery === 'undefined') {
        console.error('jQuery is not loaded! Instructor filter script will not work.');
        return;
    }
    
    jQuery(document).ready(function($) {
    let instructorTable;
    
    // Initialize DataTable for instructor classes
    if ($('#classesTable').length) {
        instructorTable = $('#classesTable').DataTable({
            responsive: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
            order: [[0, 'desc']],
            columnDefs: [
                { orderable: false, targets: [-1] }
            ],
            language: {
                search: "Search classes:",
                lengthMenu: "Show _MENU_ classes per page",
                info: "Showing _START_ to _END_ of _TOTAL_ classes",
                emptyTable: "No classes found matching your criteria",
                zeroRecords: "No matching classes found"
            }
        });
        
        // Setup real-time filtering for instructor
        setupInstructorFilters(instructorTable);
    }
    
    function setupInstructorFilters(table) {
        // Category filter (adjust column indexes based on instructor table structure)
        $('#category_filter').on('change', function() {
            const value = $(this).val();
            const text = value ? $(this).find('option:selected').text() : '';
            table.column(1).search(text).draw(); // Adjust column index
        });
        
        // Type filter
        $('#type_filter').on('change', function() {
            const value = $(this).val();
            const text = value ? $(this).find('option:selected').text() : '';
            table.column(2).search(text).draw(); // Adjust column index
        });
        
        // Location filter
        $('#location_filter').on('change', function() {
            const value = $(this).val();
            const text = value ? $(this).find('option:selected').text() : '';
            table.column(3).search(text).draw(); // Adjust column index
        });
        
        // Approval status filter
        $('#approval_filter').on('change', function() {
            const value = $(this).val();
            let searchTerm = '';
            if (value === '1') searchTerm = 'Approved';
            else if (value === '0') searchTerm = 'Pending';
            table.column(4).search(searchTerm).draw(); // Adjust column index
        });
        
        // Season filter
        $('#season_filter').on('change', function() {
            const value = $(this).val();
            const text = value ? $(this).find('option:selected').text() : '';
            table.column(5).search(text).draw(); // Adjust column index
        });
        
        // Search filter (debounced)
        let searchTimeout;
        $('#search_filter').on('input', function() {
            clearTimeout(searchTimeout);
            const searchValue = $(this).val();
            
            searchTimeout = setTimeout(function() {
                table.search(searchValue).draw();
            }, 300);
        });
        
        // Clear all filters
        $('#clearAllInstructorFilters').on('click', function() {
            // Reset all filter inputs
            $('.filter-select').val('');
            $('#search_filter').val('');
            
            // Clear all DataTable filters
            table.search('').columns().search('').draw();
            
            // Show success message
            showInstructorFilterMessage('All filters cleared', 'success');
        });
    }
    
    function showInstructorFilterMessage(message, type = 'info') {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-info';
        const $alert = $(`
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle mr-2"></i>${message}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        `);
        
        $('#instructorClassFilterForm').prepend($alert);
        
        // Auto dismiss after 3 seconds
        setTimeout(() => {
            $alert.alert('close');
        }, 3000);
    }
    }); // End jQuery document ready
})(); // End wrapper function
</script>

<style>
.filter-select, #search_filter {
    border-radius: 5px;
    border: 1px solid #d1d3e2;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.filter-select:focus, #search_filter:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.badge a {
    text-decoration: none;
}

.badge a:hover {
    font-weight: bold;
}
</style>