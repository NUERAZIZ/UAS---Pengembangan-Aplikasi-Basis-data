<?php
require_once 'auth.php';
require_once 'models/Appointment.php';

$auth = new Auth();
$auth->requireRole('branch');

$appointment = new Appointment();
$branch_id = $auth->getBranchId();
$branches = $appointment->getAllBranches();
$current_branch = null;

foreach ($branches as $branch) {
    if ($branch['id'] == $branch_id) {
        $current_branch = $branch;
        break;
    }
}

// Set variables for shared header
$pageTitle = htmlspecialchars($current_branch['name'] ?? 'Branch') . ' Dashboard';
$userRole = 'Branch Manager';
$userName = htmlspecialchars($_SESSION['username']);
$additionalJS = ['https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'];

include 'views/shared/header.php';
?>

<!-- Modern Navigation Tabs -->
<div class="modern-nav-container">
    <div class="nav-header">
        <div class="nav-tabs-wrapper">
            <ul class="modern-nav-tabs" id="navTabs">
                <li><button onclick="showTab('calendar')" id="calendar-tab" class="modern-nav-tab active">
                    <div class="tab-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM19 19H5V8H19V19ZM7 10V12H9V10H7ZM11 10V12H13V10H11ZM15 10V12H17V10H15Z" fill="currentColor"/>
                        </svg>
                    </div>
                    <span class="tab-text">Calendar View</span>
                    <div id="calendar-loading" class="tab-loading hidden">
                        <div class="loading-spinner"></div>
                    </div>
                </button></li>
                <li><button onclick="showTab('listview')" id="listview-tab" class="modern-nav-tab">
                    <div class="tab-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 13H11V3H3V13ZM3 21H11V15H3V21ZM13 21H21V11H13V21ZM13 3V9H21V3H13Z" fill="currentColor"/>
                        </svg>
                    </div>
                    <span class="tab-text">List View</span>
                    <div id="listview-loading" class="tab-loading hidden">
                        <div class="loading-spinner"></div>
                    </div>
                </button></li>
            </ul>
        </div>
    </div>
</div>

<!-- Calendar Tab -->
<div id="calendar-content" class="tab-content">
    <div class="card">
        <div class="card-header">
            <div class="flex justify-between items-center">
                <h2 class="card-title">Branch Appointments</h2>
                <button onclick="openNewAppointmentModal()" class="btn btn-primary">
                    New Appointment
                </button>
            </div>
        </div>
        <div class="card-content">
            <div id="calendar"></div>
        </div>
    </div>
</div>

<!-- List View Tab -->
<div id="listview-content" class="tab-content hidden max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold text-gray-900">Appointment Management</h2>
            <button onclick="openNewAppointmentModal()" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">Add Appointment</button>
        </div>
        <?php
        $tableId = 'appointmentsTable';
        $showBranchColumn = false;
        $showActions = true;
        $showFilters = true;
        include 'views/shared/appointment_table.php';
        ?>
    </div>
</div>

    <!-- Appointment Details Modal -->
    <div id="appointmentDetailsModal" class="modal-overlay hidden">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Appointment Details</h3>
                <button type="button" class="modal-close" onclick="closeAppointmentDetailsModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div id="appointmentDetails" class="text-left space-y-3">
                    <!-- Details will be populated by JavaScript -->
                </div>
            </div>
            <div class="modal-footer">
                <button onclick="editCurrentAppointment()" class="btn btn-primary">
                    Edit
                </button>
                <button onclick="deleteCurrentAppointment()" class="btn btn-danger">
                    Delete
                </button>
                <button onclick="closeAppointmentDetailsModal()" class="btn btn-outline">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- New/Edit Appointment Modal -->
    <?php 
    $modalId = 'appointmentModal';
    $modalTitle = 'New Appointment';
    $formId = 'appointmentForm';
    $showBranchSelect = false;
    include 'views/shared/appointment_modal.php'; 
    ?>
    
    <script>
        // Fix the close function name for the appointment modal
        function closeAppointmentModal() {
            hideModal('appointmentModal');
            currentAppointmentId = null;
        }
    </script>

    <script>
        let calendar;
        let currentAppointmentId = null;
        let refreshInterval;

        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            
            calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: 'api/get_appointments.php?branch_id=<?php echo $branch_id; ?>',
                eventClick: function(info) {
                    showAppointmentDetails(info.event);
                },
                height: 'auto'
            });
            
            calendar.render();
            updateLastUpdateTime();
            startRealTimeUpdates();
            loadAppointmentsList();
        });

        function startRealTimeUpdates() {
            // Refresh calendar every 30 seconds
            refreshInterval = setInterval(function() {
                showUpdateIndicator();
                calendar.refetchEvents();
                loadAppointmentsList();
                updateLastUpdateTime();
                setTimeout(hideUpdateIndicator, 1000);
            }, 30000);
        }

        function updateLastUpdateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', { 
                hour12: false, 
                hour: '2-digit', 
                minute: '2-digit',
                second: '2-digit'
            });
            const lastUpdateElement = document.getElementById('last-update');
            if (lastUpdateElement) {
                lastUpdateElement.textContent = `Last updated: ${timeString}`;
            }
        }

        function showUpdateIndicator() {
            let indicator = document.getElementById('updateIndicator');
            if (!indicator) {
                indicator = document.createElement('div');
                indicator.id = 'updateIndicator';
                indicator.className = 'fixed top-4 left-1/2 transform -translate-x-1/2 bg-blue-500 text-white px-4 py-2 rounded-md text-sm z-50';
                indicator.innerHTML = '<div class="flex items-center"><div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div>Updating calendar...</div>';
                document.body.appendChild(indicator);
            }
            indicator.style.display = 'block';
        }

        function hideUpdateIndicator() {
            const indicator = document.getElementById('updateIndicator');
            if (indicator) {
                indicator.style.display = 'none';
            }
        }

        function stopRealTimeUpdates() {
            if (refreshInterval) {
                clearInterval(refreshInterval);
            }
        }

        // Stop updates when page is hidden to save resources
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                stopRealTimeUpdates();
            } else {
                startRealTimeUpdates();
            }
        });

        function showAppointmentDetails(event) {
            currentAppointmentId = event.id;
            const props = event.extendedProps;
            
            const details = `
                <div><strong>Name:</strong> ${event.title.split(' - ')[0]}</div>
                <div><strong>Phone:</strong> ${props.no_telp}</div>
                <div><strong>Branch:</strong> ${props.branch_name}</div>
                <div><strong>Date & Time:</strong> ${event.start.toLocaleString()}</div>
                <div><strong>Description:</strong> ${props.description || 'No description'}</div>
                <div><strong>Status:</strong> <span class="capitalize font-medium ${getStatusColor(props.status)}">${props.status}</span></div>
            `;
            
            document.getElementById('appointmentDetails').innerHTML = details;
            document.getElementById('appointmentModal').classList.remove('hidden');
        }

        function getStatusColor(status) {
            switch(status) {
                case 'approved': return 'text-green-600';
                case 'rejected': return 'text-red-600';
                default: return 'text-yellow-600';
            }
        }

        function closeAppointmentModal() {
            hideModal('appointmentModal');
            currentAppointmentId = null;
        }

        function openNewAppointmentModal() {
            document.getElementById('appointmentForm').reset();
            document.getElementById('appointmentId').value = '';
            document.getElementById('modalTitle').textContent = 'New Appointment';
            const submitBtn = document.querySelector('#appointmentForm button[type="submit"]');
            if (submitBtn) {
                submitBtn.textContent = 'Save Appointment';
            }
            currentAppointmentId = null;
            showModal('appointmentModal');
        }

        function showTab(tabName) {
            // Hide all tab contents
            document.getElementById('calendar-content').classList.add('hidden');
            document.getElementById('listview-content').classList.add('hidden');
            
            // Remove active class from all tabs
            document.querySelectorAll('.modern-nav-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName + '-content').classList.remove('hidden');
            
            // Add active class to selected tab
            document.getElementById(tabName + '-tab').classList.add('active');
            
            if (tabName === 'listview') {
                loadAppointmentsList();
            }
        }

        function loadAppointmentsList() {
            // Destroy existing DataTable if it exists
            if ($.fn.DataTable.isDataTable('#appointmentsTable')) {
                $('#appointmentsTable').DataTable().destroy();
            }
            
            fetch(`api/get_appointments.php?branch_id=<?php echo $branch_id; ?>`)
                .then(response => response.json())
                .then(data => {
                    const tbody = document.getElementById('appointmentsTableBody');
                    
                    if (!tbody) {
                        console.error('Appointments table body not found');
                        return;
                    }
                    
                    tbody.innerHTML = '';
                    
                    if (!data || data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No appointments found</td></tr>';
                        return;
                    }
                    
                    data.forEach(event => {
                        const appointment = event.extendedProps || event;
                        const row = document.createElement('tr');
                        
                        let appointmentDate = appointment.appointment_date;
                        if (appointment.start) {
                            appointmentDate = appointment.start.split(' ')[0];
                        }
                        
                        const date = new Date(appointmentDate);
                        const formattedDate = date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
                        
                        let startTime = appointment.start_time || '';
                        let endTime = appointment.end_time || '';
                        
                        if (appointment.start && !startTime) {
                            startTime = appointment.start.split(' ')[1]?.substring(0, 5) || '';
                        }
                        if (appointment.end && !endTime) {
                            endTime = appointment.end.split(' ')[1]?.substring(0, 5) || '';
                        }
                        
                        if (startTime && startTime.length > 5) startTime = startTime.substring(0, 5);
                        if (endTime && endTime.length > 5) endTime = endTime.substring(0, 5);
                        
                        row.innerHTML = `
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${appointment.name || event.title?.split(' - ')[0] || 'N/A'}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${appointment.no_telp || 'N/A'}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formattedDate}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${startTime} - ${endTime}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="status-badge ${getStatusBadgeClass((appointment.status || 'pending').replace(/[\[\]]/g, ''))}">
                                    ${appointment.status ? appointment.status.replace(/[\[\]]/g, '').charAt(0).toUpperCase() + appointment.status.replace(/[\[\]]/g, '').slice(1).toLowerCase() : 'Pending'}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="viewAppointmentDetails(${event.id || appointment.id})" class="text-blue-600 hover:text-blue-900 mr-3">View</button>
                                <button onclick="deleteAppointment(${event.id || appointment.id})" class="text-red-600 hover:text-red-900">Delete</button>
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                    
                    // Initialize DataTable after data is loaded
                    if (typeof initializeAppointmentDataTable === 'function') {
                        initializeAppointmentDataTable();
                    }
                })
                .catch(error => {
                    console.error('Error loading appointments:', error);
                    document.getElementById('appointmentsTableBody').innerHTML = 
                        '<tr><td colspan="6" class="px-6 py-4 text-center text-red-500">Error loading appointments</td></tr>';
                });
        }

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

        function viewAppointmentDetails(appointmentId) {
            fetch(`api/get_appointments.php?id=${appointmentId}`)
                .then(response => response.json())
                .then(data => {
                    if (data && data.length > 0) {
                        const appointment = data[0].extendedProps || data[0];
                        currentAppointmentId = appointmentId;
                        
                        const details = `
                            <div><strong>Name:</strong> ${appointment.name || 'N/A'}</div>
                            <div><strong>Phone:</strong> ${appointment.no_telp || 'N/A'}</div>
                            <div><strong>Date & Time:</strong> ${new Date(appointment.appointment_date).toLocaleDateString()} ${appointment.start_time} - ${appointment.end_time}</div>
                            <div><strong>Description:</strong> ${appointment.description || 'No description'}</div>
                            <div><strong>Status:</strong> <span class="capitalize font-medium ${getStatusColor(appointment.status)}">${appointment.status}</span></div>
                        `;
                        
                        document.getElementById('appointmentDetails').innerHTML = details;
                        showModal('appointmentDetailsModal');
                    }
                })
                .catch(error => {
                    showNotification('Error loading appointment details', 'error');
                });
        }

        function deleteAppointment(appointmentId) {
            console.log('Delete appointment called with ID:', appointmentId);
            
            if (!appointmentId) {
                showNotification('Invalid appointment ID', 'error');
                return;
            }
            
            if (confirm('Are you sure you want to delete this appointment?')) {
                const formData = new FormData();
                formData.append('id', appointmentId);
                
                console.log('Sending delete request for appointment ID:', appointmentId);
                
                fetch('api/delete_appointment.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    console.log('Delete response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Delete response data:', data);
                    if (data.success) {
                        calendar.refetchEvents();
                        loadAppointmentsList();
                        showNotification('Appointment deleted successfully!', 'success');
                    } else {
                        showNotification('Error: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Delete error:', error);
                    showNotification('An error occurred. Please try again.', 'error');
                });
            }
        }

        function closeAppointmentDetailsModal() {
            hideModal('appointmentDetailsModal');
            currentAppointmentId = null;
        }
        
        function closeAppointmentModal() {
            hideModal('appointmentModal');
            document.getElementById('appointmentForm').reset();
            currentAppointmentId = null;
        }
        
        function editCurrentAppointment() {
            if (!currentAppointmentId) {
                showNotification('No appointment selected', 'error');
                return;
            }
            
            // Fetch appointment data using the correct endpoint
            fetch(`api/get_appointments.php?branch_id=<?php echo $branch_id; ?>`)
                .then(response => response.json())
                .then(data => {
                    if (data && data.length > 0) {
                        // Find the specific appointment
                        const appointment = data.find(apt => apt.id == currentAppointmentId);
                        if (!appointment) {
                            showNotification('Appointment not found', 'error');
                            return;
                        }
                        
                        // Populate form with appointment data
                        document.getElementById('appointmentId').value = currentAppointmentId;
                        document.getElementById('name').value = appointment.name || '';
                        document.getElementById('no_telp').value = appointment.no_telp || '';
                        document.getElementById('description').value = appointment.description || '';
                        document.getElementById('appointment_date').value = appointment.appointment_date || '';
                        document.getElementById('start_time').value = appointment.start_time ? appointment.start_time.substring(0, 5) : '';
                        document.getElementById('end_time').value = appointment.end_time ? appointment.end_time.substring(0, 5) : '';
                        document.getElementById('status').value = appointment.status || 'pending';
                        
                        // Update modal title and button
                        document.getElementById('modalTitle').textContent = 'Edit Appointment';
                        const submitBtn = document.querySelector('#appointmentForm button[type="submit"]');
                        if (submitBtn) {
                            submitBtn.textContent = 'Update Appointment';
                        }
                        
                        // Close details modal and open edit modal
                        hideModal('appointmentDetailsModal');
                        showModal('appointmentModal');
                    } else {
                        showNotification('Error loading appointment data', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error loading appointment data', 'error');
                });
        }

        function createAppointment() {
            const form = document.getElementById('appointmentForm');
            const formData = new FormData(form);
            const appointmentId = document.getElementById('appointmentId').value;
            
            // For branch users, ensure branch_id is always set
            const branchIdField = document.getElementById('branch_id');
            if (branchIdField) {
                formData.set('branch_id', branchIdField.value);
            } else {
                // If no branch selection field, use the current user's branch ID
                formData.set('branch_id', '<?php echo $branch_id; ?>');
            }
            
            const url = appointmentId ? 'api/update_appointment.php' : 'api/create_appointment.php';
            const action = appointmentId ? 'updated' : 'created';
            
            fetch(url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    calendar.refetchEvents();
                    loadAppointmentsList();
                    closeAppointmentModal();
                    showNotification(`Appointment ${action} successfully!`, 'success');
                } else {
                    showNotification(`Error ${action.replace('ed', 'ing')} appointment: ` + (data.message || 'Unknown error'), 'error');
                }
            })
            .catch(error => {
                showNotification(`Error ${action.replace('ed', 'ing')} appointment`, 'error');
            });
        }

        function deleteCurrentAppointment() {
            console.log('Delete current appointment called with ID:', currentAppointmentId);
            
            if (!currentAppointmentId) {
                showNotification('No appointment selected', 'error');
                return;
            }
            
            if (confirm('Are you sure you want to delete this appointment?')) {
                const formData = new FormData();
                formData.append('id', currentAppointmentId);
                
                console.log('Sending delete request for current appointment ID:', currentAppointmentId);
                
                fetch('api/delete_appointment.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    console.log('Delete current response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Delete current response data:', data);
                    if (data.success) {
                        calendar.refetchEvents();
                        loadAppointmentsList();
                        closeAppointmentDetailsModal();
                        showNotification('Appointment deleted successfully!', 'success');
                    } else {
                        showNotification('Error: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Delete current error:', error);
                    showNotification('An error occurred. Please try again.', 'error');
                });
            }
        }

        // Branch-specific functions
        function loadBranchAppointments() {
            fetch(`api/get_appointments.php?branch_id=<?php echo $branch_id; ?>`)
                .then(response => response.json())
                .then(data => {
                    // Handle appointment data
                })
                .catch(error => {
                    console.error('Error loading appointments:', error);
                });
        }
        
        // Form submission handler
        document.getElementById('appointmentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            createAppointment();
        });
    </script>

<?php include 'views/shared/footer.php'; ?>