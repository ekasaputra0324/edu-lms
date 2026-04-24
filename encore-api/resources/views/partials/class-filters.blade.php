<!-- Class Filters Component -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-filter mr-2"></i>Filter Classes
        </h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>
    
    <div class="card-body">
        <div id="classFilterForm">
            <div class="row">
                <!-- Category Filter -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label for="category_filter" class="form-label">Category</label>
                    <select name="category" id="category_filter" class="form-control filter-select select2">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Class Type Filter -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label for="type_filter" class="form-label">Class Type</label>
                    <select name="type" id="type_filter" class="form-control filter-select select2">
                        <option value="">All Types</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}" 
                                {{ request('type') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Location Filter -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label for="location_filter" class="form-label">Location</label>
                    <select name="location" id="location_filter" class="form-control filter-select select2">
                        <option value="">All Locations</option>
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}" 
                                {{ request('location') == $location->id ? 'selected' : '' }}>
                                {{ $location->city }}
                            </option>
                        @endforeach
                    </select>
                </div>


                <!-- Approval Status Filter -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label for="approval_filter" class="form-label">Approval Status</label>
                    <select name="approval_status" id="approval_filter" class="form-control filter-select select2">
                        <option value="">All Status</option>
                        <option value="1" {{ request('approval_status') === '1' ? 'selected' : '' }}>
                            Approved
                        </option>
                        <option value="0" {{ request('approval_status') === '0' ? 'selected' : '' }}>
                            Pending
                        </option>
                    </select>
                </div>

                <!-- Search Filter -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label for="search_filter" class="form-label">Search</label>
                    <input type="text" name="search" id="search_filter" class="form-control" 
                           placeholder="Search class name..." 
                           value="{{ request('search') }}">
                </div>

                <!-- Season Filter -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label for="season_filter" class="form-label">Season</label>
                    <select name="season" id="season_filter" class="form-control filter-select select2">
                        <option value="">All Seasons</option>
                        @foreach($seasons as $season)
                            <option value="{{ $season->id }}" 
                                {{ request('season') == $season->id ? 'selected' : '' }}>
                                {{ $season->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Clear All Filters -->
                <div class="col-md-6 col-lg-3 mb-3 d-flex align-items-end">
                    <button type="button" id="clearAllFilters" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-times mr-1"></i>Clear All
                    </button>
                </div>
            </div>

            <!-- Active Filters Display -->
            @if(request()->hasAny(['category', 'type', 'location', 'approval_status', 'search', 'season']))
                <div class="row mt-2">
                    <div class="col-12">
                        <div class="d-flex flex-wrap align-items-center">
                            <span class="mr-2 text-muted">Active filters:</span>
                            
                            @if(request('category'))
                                <span class="badge badge-info mr-1 mb-1">
                                    Category: {{ $categories->find(request('category'))->name ?? 'Unknown' }}
                                    <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}" class="text-white ml-1">×</a>
                                </span>
                            @endif

                            @if(request('type'))
                                <span class="badge badge-success mr-1 mb-1">
                                    Type: {{ $types->find(request('type'))->name ?? 'Unknown' }}
                                    <a href="{{ request()->fullUrlWithQuery(['type' => null]) }}" class="text-white ml-1">×</a>
                                </span>
                            @endif

                            @if(request('location'))
                                <span class="badge badge-warning mr-1 mb-1">
                                    Location: {{ $locations->find(request('location'))->city ?? 'Unknown' }}
                                    <a href="{{ request()->fullUrlWithQuery(['location' => null]) }}" class="text-white ml-1">×</a>
                                </span>
                            @endif


                            @if(request('approval_status') !== null)
                                <span class="badge badge-{{ request('approval_status') == '1' ? 'success' : 'warning' }} mr-1 mb-1">
                                    Status: {{ request('approval_status') == '1' ? 'Approved' : 'Pending' }}
                                    <a href="{{ request()->fullUrlWithQuery(['approval_status' => null]) }}" class="text-white ml-1">×</a>
                                </span>
                            @endif

                            @if(request('search'))
                                <span class="badge badge-dark mr-1 mb-1">
                                    Search: "{{ request('search') }}"
                                    <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="text-white ml-1">×</a>
                                </span>
                            @endif

                            @if(request('season'))
                                <span class="badge badge-secondary mr-1 mb-1">
                                    Season: {{ $seasons->find(request('season'))->name ?? 'Unknown' }}
                                    <a href="{{ request()->fullUrlWithQuery(['season' => null]) }}" class="text-white ml-1">×</a>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />
@endpush

@push('scripts')
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Select2 Initialization -->
<script>
$(document).ready(function() {
    console.log('Initializing Select2 filters...');
    
    // Initialize Select2 for specific filter fields with custom placeholders
    $('#category_filter').select2({
        theme: 'bootstrap4',
        placeholder: 'Search and select category...',
        allowClear: true,
        width: '100%'
    });
    
    $('#type_filter').select2({
        theme: 'bootstrap4',
        placeholder: 'Search and select type...',
        allowClear: true,
        width: '100%'
    });
    
    $('#location_filter').select2({
        theme: 'bootstrap4',
        placeholder: 'Search and select location...',
        allowClear: true,
        width: '100%'
    });
    
    
    $('#approval_filter').select2({
        theme: 'bootstrap4',
        placeholder: 'Search and select status...',
        allowClear: true,
        width: '100%'
    });
    
    $('#season_filter').select2({
        theme: 'bootstrap4',
        placeholder: 'Search and select season...',
        allowClear: true,
        width: '100%'
    });
    
    console.log('Select2 filters initialized successfully');
});
</script>
@endpush

<style>
.badge-purple {
    background-color: #6f42c1;
}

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

/* Additional styling for better UX */
.card-header h3.card-title {
    color: #495057;
    font-weight: 600;
}

.form-label {
    font-weight: 500;
    color: #495057;
    margin-bottom: 0.5rem;
}

.btn-group .btn {
    font-weight: 500;
}

/* Loading state styling */
.filter-loading {
    opacity: 0.7;
    pointer-events: none;
}

.filter-loading .filter-select,
.filter-loading #search_filter {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23007bff'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m9.09 3.91-.91-.91'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 16px 12px;
}

</style>