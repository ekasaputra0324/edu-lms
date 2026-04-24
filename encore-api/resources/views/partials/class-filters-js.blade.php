@push('scripts')
<!-- Enhanced Class Filter JavaScript -->
<script>
// Enhanced filter initialization with proper dependency handling
$(document).ready(function() {
    
        let table;
        let filterTimeout;
        
        // Wait for DataTable to be initialized (but don't use its filtering)
        function waitForDataTable() {
            if ($.fn.DataTable && $('#classesTable').length && $.fn.DataTable.isDataTable('#classesTable')) {
                table = $('#classesTable').DataTable();
                setupSimpleFilters();
            } else {
                // Try again in 100ms
                setTimeout(waitForDataTable, 100);
            }
        }
        
        // Start checking for DataTable
        waitForDataTable();
        
        function setupSimpleFilters() {
            
            // ULTIMATE DEBUG: Check what's actually in the table
            const $table = $('#classesTable');
            
            const $tbody = $('#classesTable tbody');
            
            const $rows = $('#classesTable tbody tr');
            
            // Check first few rows in detail
            $rows.slice(0, 3).each(function(index) {
                const $row = $(this);
                
                // Check each cell content
                $row.find('td').each(function(cellIndex) {
                    const cellText = $(this).text().trim();
                    const cellHtml = $(this).html();
                });
            });
            
            // Store original table rows for reset
            const $allRows = $('#classesTable tbody tr').clone(true);
            window.originalTableRows = $allRows;
            
            // Category filter
            $('#category_filter').on('change', function() {
                const value = $(this).val();
                const text = value ? $(this).find('option:selected').text() : '';
                
                applyFilters();
                updateActiveFilters();
            });
            
            // Type filter
            $('#type_filter').on('change', function() {
                const value = $(this).val();
                const text = value ? $(this).find('option:selected').text() : '';
                
                applyFilters();
                updateActiveFilters();
            });
            
            // Location filter
            $('#location_filter').on('change', function() {
                const value = $(this).val();
                const text = value ? $(this).find('option:selected').text() : '';
                
                applyFilters();
                updateActiveFilters();
            });
            
            
            // Approval status filter
            $('#approval_filter').on('change', function() {
                const value = $(this).val();
                
                applyFilters();
                updateActiveFilters();
            });
            
            // Season filter
            $('#season_filter').on('change', function() {
                const value = $(this).val();
                const text = value ? $(this).find('option:selected').text() : '';
                
                applyFilters();
                updateActiveFilters();
            });
            
            // Search filter (debounced)
            $('#search_filter').on('input', function() {
                clearTimeout(filterTimeout);
                const searchValue = $(this).val();
                
                filterTimeout = setTimeout(function() {
                    applyFilters();
                    updateActiveFilters();
                }, 300);
            });
            
            // Clear all filters
            $('#clearAllFilters').on('click', function() {
                
                // Reset all filter inputs including Select2
                $('.filter-select').val(null).trigger('change');
                $('#search_filter').val('');
                
                // Show all rows
                showAllRows();
                
                updateActiveFilters();
                showFilterMessage('All filters cleared', 'success');
            });
            
        }
        
        function applyFilters() {
            
            // Get all filter values
            const categoryValue = $('#category_filter').val();
            const typeValue = $('#type_filter').val();
            const locationValue = $('#location_filter').val();
            const approvalValue = $('#approval_filter').val();
            const seasonValue = $('#season_filter').val();
            const searchValue = $('#search_filter').val().toLowerCase().trim();
            
                category: categoryValue,
                type: typeValue,
                location: locationValue,
                approval: approvalValue,
                season: seasonValue,
                search: searchValue
            });
            
            let visibleCount = 0;
            
            $('#classesTable tbody tr').each(function(index) {
                const $row = $(this);
                
                // Skip if this is our "no results" message row
                if ($row.hasClass('no-results-message')) {
                    return;
                }
                
                let shouldShow = true;
                
                // Get row data from each column  
                const className = $row.find('td:eq(0)').text().trim().toLowerCase();
                const categoryName = $row.find('td:eq(2)').text().trim();
                const typeName = $row.find('td:eq(3)').text().trim();
                const seasonName = $row.find('td:eq(5)').text().trim();
                const locationName = $row.find('td:eq(6)').text().trim();
                const approvalStatus = $row.find('td:eq(10)').find('.badge').text().trim();
                
                    className, categoryName, typeName, locationName, 
                    seasonName, approvalStatus
                });
                
                // Use data attributes for more reliable filtering
                const rowCategoryId = $row.data('category');
                const rowTypeId = $row.data('type');
                const rowLocationId = $row.data('location');
                const rowSeasonId = $row.data('season');
                const rowApprovalId = $row.data('approval');

                // Category filter - compare by ID
                if (categoryValue && categoryValue !== '' && shouldShow) {
                    if (rowCategoryId != categoryValue) {
                        shouldShow = false;
                    }
                }
                
                // Type filter - compare by ID
                if (typeValue && typeValue !== '' && shouldShow) {
                    if (rowTypeId != typeValue) {
                        shouldShow = false;
                    }
                }
                
                // Location filter - compare by ID
                if (locationValue && locationValue !== '' && shouldShow) {
                    if (rowLocationId != locationValue) {
                        shouldShow = false;
                    }
                }
                
                // Season filter - compare by ID
                if (seasonValue && seasonValue !== '' && shouldShow) {
                    if (rowSeasonId != seasonValue) {
                        shouldShow = false;
                    }
                }
                
                // Approval status filter - compare by value
                if (approvalValue && approvalValue !== '' && shouldShow) {
                    if (rowApprovalId != approvalValue) {
                        shouldShow = false;
                    }
                }
                
                // Search filter - check class name
                if (searchValue && searchValue !== '' && shouldShow) {
                    if (!className.includes(searchValue)) {
                        shouldShow = false;
                    }
                }
                
                // Show or hide row
                if (shouldShow) {
                    $row.show();
                    $row.css('border', ''); // Remove debug border
                    visibleCount++;
                } else {
                    $row.hide();
                }
            });
            
            
            // Show "no results" message if needed
            showNoResultsMessage(visibleCount);
        }
        
        function showAllRows() {
            $('#classesTable tbody tr').each(function() {
                if (!$(this).hasClass('no-results-message')) {
                    $(this).show();
                    $(this).css('border', ''); // Clear debug styling
                }
            });
            $('.no-results-message').remove();
        }
        
        function showNoResultsMessage(visibleCount) {
            $('.no-results-message').remove();
            
            if (visibleCount === 0) {
                $('#classesTable tbody').append(
                    '<tr class="no-results-message"><td colspan="12" class="text-center text-muted py-4">' +
                    '<i class="fas fa-search mr-2"></i>No matching records found</td></tr>'
                );
            }
        }
        
        function updateActiveFilters() {
            const activeFilters = [];
            
            // Check each filter
            $('.filter-select').each(function() {
                const $select = $(this);
                const value = $select.val();
                const label = $select.prev('label').text();
                const filterId = $select.attr('id');
                
                // Handle single value filters
                if (value && typeof value === 'string' && value !== '') {
                    const text = $select.find('option:selected').text();
                    if (text !== 'All Categories' && text !== 'All Types' && 
                        text !== 'All Locations' && text !== 'All Status' && text !== 'All Seasons') {
                        activeFilters.push({
                            label: label,
                            value: text,
                            filterType: $select.attr('name') || filterId.replace('_filter', '')
                        });
                    }
                }
            });
            
            // Check search filter
            const searchValue = $('#search_filter').val();
            if (searchValue) {
                activeFilters.push({
                    label: 'Search',
                    value: searchValue,
                    filterType: 'search'
                });
            }
            
            // Update active filters display
            displayActiveFilters(activeFilters);
        }
        
        function displayActiveFilters(filters) {
            const $container = $('#active-filters-container');
            
            if (filters.length === 0) {
                $container.hide();
                return;
            }
            
            if ($container.length === 0) {
                $('#classFilterForm').append(`
                    <div id="active-filters-container" class="row mt-2">
                        <div class="col-12">
                            <div id="active-filters-content" class="d-flex flex-wrap align-items-center">
                                <span class="mr-2 text-muted">Active filters:</span>
                                <div id="filter-badges"></div>
                            </div>
                        </div>
                    </div>
                `);
            }
            
            let badgesHtml = '';
            filters.forEach(filter => {
                const badgeClass = getBadgeClass(filter.filterType);
                badgesHtml += `
                    <span class="badge ${badgeClass} mr-1 mb-1">
                        ${filter.label}: ${filter.value}
                        <a href="#" class="text-white ml-1 remove-filter" data-filter-type="${filter.filterType}">×</a>
                    </span>
                `;
            });
            
            $('#filter-badges').html(badgesHtml);
            $('#active-filters-container').show();
            
            // Add remove filter functionality
            $('.remove-filter').on('click', function(e) {
                e.preventDefault();
                const filterType = $(this).data('filter-type');
                removeFilter(filterType);
            });
        }
        
        function getBadgeClass(filterType) {
            const badgeClasses = {
                'category': 'badge-info',
                'type': 'badge-success', 
                'location': 'badge-warning',
                'approval_status': 'badge-primary',
                'season': 'badge-secondary',
                'search': 'badge-dark'
            };
            return badgeClasses[filterType] || 'badge-secondary';
        }
        
        function removeFilter(filterType) {
            const filterMap = {
                'category': '#category_filter',
                'type': '#type_filter',
                'location': '#location_filter', 
                'approval_status': '#approval_filter',
                'season': '#season_filter',
                'search': '#search_filter'
            };
            
            const $filter = $(filterMap[filterType]);
            if ($filter.length) {
                if (filterType === 'search') {
                    $filter.val('').trigger('input');
                } else {
                    // Clear Select2 single
                    $filter.val(null).trigger('change');
                }
            }
        }
        
        function showFilterMessage(message, type = 'info') {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-info';
            const $alert = $(`
                <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-2"></i>${message}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            `);
            
            $('#classFilterForm').prepend($alert);
            
            // Auto dismiss after 3 seconds
            setTimeout(() => {
                $alert.alert('close');
            }, 3000);
        }
        
        // Keyboard shortcuts
        $(document).on('keydown', function(e) {
            // Ctrl/Cmd + K to focus search
            if ((e.ctrlKey || e.metaKey) && e.keyCode === 75) {
                e.preventDefault();
                $('#search_filter').focus();
            }
            
            // Escape to clear search
            if (e.keyCode === 27 && $('#search_filter').is(':focus')) {
                $('#search_filter').val('').trigger('input');
            }
        });
}); // End jQuery document ready
</script>
@endpush

<!-- Filter CSS Enhancements -->
<style>

.filter-select, #search_filter {
    border-radius: 5px;
    border: 1px solid #d1d3e2;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.filter-select:focus, #search_filter:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    transform: translateY(-1px);
    transition: all 0.2s ease;
}

.badge a:hover {
    text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
}

/* Mobile responsive filters */
@media (max-width: 768px) {
    .filter-select,
    #search_filter {
        margin-bottom: 0.5rem;
    }
    
    .btn-group {
        display: flex;
        flex-direction: column;
    }
    
    .btn-group .btn {
        border-radius: 0.25rem !important;
        margin-bottom: 0.25rem;
    }
}

/* Active filters display */
#active-filters-container {
    border-top: 1px solid #dee2e6;
    padding-top: 1rem;
    margin-top: 1rem;
}

.badge a {
    text-decoration: none;
}

.badge a:hover {
    font-weight: bold;
}

.no-results-message td {
    background-color: #f8f9fa !important;
}
</style>