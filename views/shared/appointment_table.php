<?php
// Shared appointment table component
$tableId = $tableId ?? 'appointmentsTable';
$showBranchColumn = $showBranchColumn ?? false;
$showActions = $showActions ?? true;
$showFilters = $showFilters ?? false;
$branches = $branches ?? [];
?>

<!-- Appointment Table -->
<div class="card">
    <?php if ($showFilters): ?>
    <div class="card-header">
        <div class="flex justify-between items-center">
            <h3 class="card-title">Appointments</h3>
            <div class="flex gap-2">
                <?php if (!empty($branches)): ?>
                <select id="branchFilter" class="form-select" style="width: auto;" onchange="filterAppointments()">
                    <option value="">All Branches</option>
                    <?php foreach ($branches as $branch): ?>
                        <option value="<?php echo $branch['id']; ?>"><?php echo htmlspecialchars($branch['name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <?php endif; ?>
                <select id="statusFilter" class="form-select" style="width: auto;" onchange="filterAppointments()">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="done">Done</option>
                    <option value="failed">Failed</option>
                </select>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="table-container">
        <table id="<?php echo $tableId; ?>" class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <?php if ($showBranchColumn): ?>
                    <th>Branch</th>
                    <?php endif; ?>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <?php if ($showActions): ?>
                    <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody id="<?php echo $tableId; ?>Body">
                <tr>
                    <td colspan="<?php echo $showBranchColumn ? ($showActions ? 7 : 6) : ($showActions ? 6 : 5); ?>" class="text-center text-gray-500 py-8">
                        <div class="flex items-center justify-center gap-2">
                            <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
                            Loading appointments...
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
// Shared table functions
function filterAppointments() {
    const branchFilter = document.getElementById('branchFilter');
    const statusFilter = document.getElementById('statusFilter');
    const tbody = document.getElementById('<?php echo $tableId; ?>Body');
    const rows = tbody.querySelectorAll('tr');
    
    const selectedBranch = branchFilter ? branchFilter.value : '';
    const selectedStatus = statusFilter ? statusFilter.value : '';
    
    rows.forEach(row => {
        if (row.cells.length === 1) return; // Skip loading/empty rows
        
        let showRow = true;
        
        // Filter by branch (if branch column exists)
        <?php if ($showBranchColumn): ?>
        if (selectedBranch && row.cells[2].textContent.trim() !== selectedBranch) {
            showRow = false;
        }
        <?php endif; ?>
        
        // Filter by status
        const statusCell = row.cells[<?php echo $showBranchColumn ? 5 : 4; ?>];
        const statusText = statusCell.querySelector('.status-badge')?.textContent.trim().toLowerCase();
        if (selectedStatus && statusText !== selectedStatus) {
            showRow = false;
        }
        
        row.style.display = showRow ? '' : 'none';
    });
}

function viewAppointmentDetails(appointmentId) {
    showLoading();
    
    fetch(`api/get_appointments.php?id=${appointmentId}`)
        .then(response => response.json())
        .then(data => {
            hideLoading();
            
            if (data && data.length > 0) {
                const appointment = data[0].extendedProps || data[0];
                
                // Create details modal
                const modal = document.createElement('div');
                modal.className = 'modal-overlay';
                modal.innerHTML = `
                    <div class="modal-content" style="width: 500px;">
                        <div class="modal-header">
                            <h3 class="modal-title">Appointment Details</h3>
                            <button type="button" class="modal-close" onclick="this.closest('.modal-overlay').remove()">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="space-y-4">
                                <div>
                                    <label class="form-label">Name:</label>
                                    <p class="text-gray-900">${appointment.name || 'N/A'}</p>
                                </div>
                                <div>
                                    <label class="form-label">Phone:</label>
                                    <p class="text-gray-900">${appointment.no_telp || 'N/A'}</p>
                                </div>
                                <?php if ($showBranchColumn): ?>
                                <div>
                                    <label class="form-label">Branch:</label>
                                    <p class="text-gray-900">${appointment.branch_name || 'N/A'}</p>
                                </div>
                                <?php endif; ?>
                                <div>
                                    <label class="form-label">Date:</label>
                                    <p class="text-gray-900">${new Date(appointment.appointment_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
                                </div>
                                <div class="form-grid form-grid-2">
                                    <div>
                                        <label class="form-label">Start Time:</label>
                                        <p class="text-gray-900">${appointment.start_time?.substring(0, 5) || 'N/A'}</p>
                                    </div>
                                    <div>
                                        <label class="form-label">End Time:</label>
                                        <p class="text-gray-900">${appointment.end_time?.substring(0, 5) || 'N/A'}</p>
                                    </div>
                                </div>
                                <div>
                                    <label class="form-label">Status:</label>
                                    <span class="status-badge ${getStatusBadgeClass((appointment.status || 'pending').replace(/[\[\]]/g, ''))}">
                                        ${(appointment.status || 'pending').replace(/[\[\]]/g, '').charAt(0).toUpperCase() + (appointment.status || 'pending').replace(/[\[\]]/g, '').slice(1).toLowerCase()}
                                    </span>
                                </div>
                                ${appointment.description ? `
                                <div>
                                    <label class="form-label">Description:</label>
                                    <p class="text-gray-900">${appointment.description}</p>
                                </div>
                                ` : ''}
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline" onclick="this.closest('.modal-overlay').remove()">Close</button>
                        </div>
                    </div>
                `;
                
                document.body.appendChild(modal);
            } else {
                showNotification('Appointment not found', 'error');
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error fetching appointment details:', error);
            showNotification('Error loading appointment details', 'error');
        });
}

// Function to get status badge class with color coding
function getStatusBadgeClass(status) {
    const statusLower = status.toLowerCase();
    switch(statusLower) {
        case 'pending':
            return 'status-pending';
        case 'done':
            return 'status-done';
        case 'failed':
            return 'status-failed';
        case '': // Handle empty status as pending
            return 'status-pending';
        default:
            return 'status-pending';
    }
}

// DataTables initialization function for appointment table
function initializeAppointmentDataTable() {
    // Destroy existing DataTable if it exists
    if ($.fn.DataTable.isDataTable('#<?php echo $tableId; ?>')) {
        $('#<?php echo $tableId; ?>').DataTable().destroy();
    }
    
    // Initialize DataTable after data is loaded
    $('#<?php echo $tableId; ?>').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        order: [[<?php echo $showBranchColumn ? 3 : 2; ?>, 'desc']], // Order by date column
        columnDefs: [
            <?php if ($showActions): ?>
            { orderable: false, targets: -1 } // Disable sorting on Actions column
            <?php endif; ?>
        ],
        language: {
            search: "Search appointments:",
            lengthMenu: "Show _MENU_ appointments per page",
            info: "Showing _START_ to _END_ of _TOTAL_ appointments",
            infoEmpty: "No appointments found",
            infoFiltered: "(filtered from _MAX_ total appointments)",
            emptyTable: "No appointments available",
            loadingRecords: "Loading appointments...",
            processing: "Processing...",
            zeroRecords: "No matching appointments found"
        }
    });
}
</script>