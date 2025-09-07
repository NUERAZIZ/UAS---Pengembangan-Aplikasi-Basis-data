<?php
require_once 'auth.php';
require_once 'models/Appointment.php';
require_once 'models/User.php';

$auth = new Auth();
$auth->requireRole('admin');

$appointment = new Appointment();
$user = new User();
$branches = $appointment->getAllBranches();
$users = $user->getAllUsers();

// Set variables for shared header
$pageTitle = 'Admin Dashboard';
$userRole = 'admin';
$userName = $_SESSION['name'] ?? 'Admin';
$additionalJS = ['https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'];

include 'views/shared/header.php';
?>

<!-- Modern Navigation Tabs -->
<div class="modern-nav-container">
    <div class="nav-header">
        <div class="nav-tabs-wrapper">
            <ul class="modern-nav-tabs" id="navTabs">
                <li><button onclick="showTab('calendars')" id="calendars-tab" class="modern-nav-tab active">
                    <div class="tab-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM19 19H5V8H19V19ZM7 10V12H9V10H7ZM11 10V12H13V10H11ZM15 10V12H17V10H15Z" fill="currentColor"/>
                        </svg>
                    </div>
                    <span class="tab-text">Branch Calendars</span>
                    <div id="calendars-loading" class="tab-loading hidden">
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
                <li><button onclick="showTab('users')" id="users-tab" class="modern-nav-tab">
                    <div class="tab-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16 7C16 9.21 14.21 11 12 11C9.79 11 8 9.21 8 7C8 4.79 9.79 3 12 3C14.21 3 16 4.79 16 7ZM12 13C8.67 13 2 14.67 2 18V21H22V18C22 14.67 15.33 13 12 13Z" fill="currentColor"/>
                        </svg>
                    </div>
                    <span class="tab-text">User Management</span>
                </button></li>
                <li><button onclick="showTab('branches')" id="branches-tab" class="modern-nav-tab">
                    <div class="tab-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2L2 7L12 12L22 7L12 2ZM2 17L12 22L22 17M2 12L12 17L22 12" fill="currentColor"/>
                        </svg>
                    </div>
                    <span class="tab-text">Branch Management</span>
                </button></li>
            </ul>
        </div>
    </div>
</div>

<!-- Calendar Tab -->
<div id="calendarsView" class="tab-content">
    <div class="card">
        <div class="card-header">
            <div class="flex justify-between items-center">
                <h2 class="card-title">Branch Calendars</h2>
                <button onclick="openCreateModal()" class="btn btn-primary">Create Appointment</button>
            </div>
        </div>
        <div class="card-content">
            <!-- Branch Selector -->
            <div class="form-group">
                <label class="form-label">Select Branch:</label>
                <select id="branchSelector" onchange="loadBranchCalendar()" class="form-select" style="width: 300px;">
                    <option value="">All Branches</option>
                    <?php foreach ($branches as $branch): ?>
                        <option value="<?php echo $branch['id']; ?>"><?php echo htmlspecialchars($branch['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div id="calendar"></div>
        </div>
    </div>
</div>

<!-- List View Tab -->
<div id="listviewView" class="tab-content hidden max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold text-gray-900">Appointment Management</h2>
            <button onclick="openCreateModal()" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">Add Appointment</button>
        </div>
        <?php
        $tableId = 'appointmentsTable';
        $showBranchColumn = true;
        $showActions = true;
        $showFilters = true;
        include 'views/shared/appointment_table.php';
        ?>
    </div>
</div>

        <!-- User Management Tab -->
        <div id="users-content" class="tab-content hidden max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-gray-900">User Management</h2>
                    <button onclick="openCreateUserModal()" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">Add User</button>
                </div>
                
                <div class="overflow-x-auto">
                    <table id="usersTable" class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Branch</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody" class="bg-white divide-y divide-gray-200">
                            <!-- Users will be loaded dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Branch Management Tab -->
        <div id="branches-content" class="tab-content hidden max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-gray-900">Branch Management</h2>
                    <button onclick="openCreateBranchModal()" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">Add Branch</button>
                </div>
                
                <div class="overflow-x-auto">
                    <table id="branchesTable" class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Address</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="branchesTableBody" class="bg-white divide-y divide-gray-200">
                            <!-- Branches will be loaded dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php 
    $showBranchSelect = true;
    include 'views/shared/appointment_modal.php'; 
    ?>

    <!-- User Management Modals -->
    <div id="createUserModal" class="modal-overlay hidden">
        <div class="modal-content" style="width: 600px;">
            <div class="modal-header">
                <h3 class="modal-title">Add New User</h3>
                <button type="button" class="modal-close" onclick="closeCreateUserModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="createUserForm">
                <div class="form-grid form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <input type="text" id="newUsername" name="username" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" id="newPassword" name="password" required class="form-input">
                    </div>
                </div>
                <div class="form-grid form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Role</label>
                        <select id="newRole" name="role" required onchange="toggleBranchField()" class="form-select">
                            <option value="">Select Role</option>
                            <option value="admin">Admin</option>
                            <option value="branch">Branch User</option>
                        </select>
                    </div>
                    <div id="branchField" class="form-group">
                        <label class="form-label">Branch</label>
                        <select id="newBranch" name="branch_id" class="form-select">
                            <option value="">Select Branch</option>
                            <?php foreach ($branches as $branch): ?>
                                <option value="<?php echo $branch['id']; ?>"><?php echo htmlspecialchars($branch['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" onclick="closeCreateUserModal()" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-success">Create User</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <div id="editUserModal" class="modal-overlay hidden">
        <div class="modal-content" style="width: 600px;">
            <div class="modal-header">
                <h3 class="modal-title">Edit User</h3>
                <button type="button" class="modal-close" onclick="closeEditUserModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="editUserForm">
                <input type="hidden" id="editUserId" name="user_id">
                <div class="form-grid form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <input type="text" id="editUsername" name="username" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">New Password (leave blank to keep current)</label>
                        <input type="password" id="editPassword" name="password" class="form-input">
                    </div>
                </div>
                <div class="form-grid form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Role</label>
                        <select id="editRole" name="role" required onchange="toggleEditBranchField()" class="form-select">
                            <option value="">Select Role</option>
                            <option value="admin">Admin</option>
                            <option value="branch">Branch User</option>
                        </select>
                    </div>
                    <div id="editBranchField" class="form-group">
                        <label class="form-label">Branch</label>
                        <select id="editBranch" name="branch_id" class="form-select">
                            <option value="">Select Branch</option>
                            <?php foreach ($branches as $branch): ?>
                                <option value="<?php echo $branch['id']; ?>"><?php echo htmlspecialchars($branch['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" onclick="closeEditUserModal()" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update User</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <div id="createBranchModal" class="modal-overlay hidden">
        <div class="modal-content" style="width: 600px;">
            <div class="modal-header">
                <h3 id="branchModalTitle" class="modal-title">Add New Branch</h3>
                <button type="button" class="modal-close" onclick="closeBranchModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="branchForm">
                <input type="hidden" id="branchId" name="id">
                <div class="form-group">
                    <label class="form-label">Branch Name</label>
                    <input type="text" id="branchName" name="name" required class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Address</label>
                    <textarea id="branchAddress" name="address" rows="3" class="form-input"></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" onclick="closeBranchModal()" class="btn btn-secondary">Cancel</button>
                    <button type="submit" id="branchSubmitBtn" class="btn btn-success">Create Branch</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let calendar;
        let currentBranchId = '';
        let isEditMode = false;
        let refreshInterval;

        document.addEventListener('DOMContentLoaded', function() {
            initializeCalendar();
            loadCalendarData();
            loadAppointmentsList(true);
            loadUsers();
            loadBranches();
            updateLastUpdateTime();
            startRealTimeUpdates();
        });

        function startRealTimeUpdates() {
            refreshInterval = setInterval(function() {
                showUpdateIndicator();
                calendar.refetchEvents();
                loadAppointmentsList();
                updateLastUpdateTime();
                setTimeout(hideUpdateIndicator, 1000);
            }, 30000);
        }

        function showUpdateIndicator() {
            let indicator = document.getElementById('updateIndicator');
            if (!indicator) {
                indicator = document.createElement('div');
                indicator.id = 'updateIndicator';
                indicator.className = 'fixed top-4 left-1/2 transform -translate-x-1/2 bg-blue-500 text-white px-4 py-2 rounded-md text-sm z-50';
                indicator.innerHTML = '<div class="flex items-center"><div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div>Updating data...</div>';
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

        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                stopRealTimeUpdates();
            } else {
                startRealTimeUpdates();
            }
        });

        function initializeCalendar() {
            const calendarEl = document.getElementById('calendar');
            calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: function(fetchInfo, successCallback, failureCallback) {
                    loadCalendarData(successCallback);
                },
                eventClick: function(info) {
                    openEditModal(info.event);
                },
                height: 'auto'
            });
            calendar.render();
        }

        function loadBranchCalendar() {
            currentBranchId = document.getElementById('branchSelector').value;
            calendar.refetchEvents();
        }

        function loadCalendarData(callback) {
            const url = currentBranchId ? `api/get_appointments.php?branch_id=${currentBranchId}` : 'api/get_appointments.php';
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (callback) {
                        callback(data);
                    }
                })
                .catch(error => {
                    console.error('Error loading calendar data:', error);
                });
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

        function openCreateModal() {
            isEditMode = false;
            document.getElementById('modalTitle').textContent = 'Create New Appointment';
            document.getElementById('appointmentForm').reset();
            document.getElementById('appointmentId').value = '';
            showModal('appointmentModal');
        }

        function openEditModal(event) {
            isEditMode = true;
            document.getElementById('modalTitle').textContent = 'Edit Appointment';
            
            document.getElementById('appointmentId').value = event.id;
            document.getElementById('name').value = event.title.split(' - ')[0];
            document.getElementById('no_telp').value = event.extendedProps.no_telp;
            document.getElementById('description').value = event.extendedProps.description;
            document.getElementById('appointment_date').value = event.extendedProps.appointment_date;
            document.getElementById('start_time').value = event.extendedProps.start_time.substring(0, 5);
            document.getElementById('end_time').value = event.extendedProps.end_time.substring(0, 5);
            document.getElementById('branch_id').value = event.extendedProps.branch_id;
            document.getElementById('status').value = event.extendedProps.status;
            
            showModal('appointmentModal');
        }

        function openCreateUserModal() {
            document.getElementById('createUserForm').reset();
            // Reset branch field visibility and requirements
            const branchField = document.getElementById('branchField');
            const branchSelect = document.getElementById('newBranch');
            branchField.style.display = 'none';
            branchSelect.required = false;
            branchSelect.value = '';
            
            showModal('createUserModal');
        }

        function closeCreateUserModal() {
            hideModal('createUserModal');
        }

        function closeEditUserModal() {
            hideModal('editUserModal');
        }
        
        function closeAppointmentModal() {
            hideModal('appointmentModal');
        }

        function toggleBranchField() {
            const role = document.getElementById('newRole').value;
            const branchField = document.getElementById('branchField');
            const branchSelect = document.getElementById('newBranch');
            
            if (role === 'branch') {
                branchField.style.display = 'block';
                branchSelect.required = true;
            } else {
                branchField.style.display = 'none';
                branchSelect.required = false;
                branchSelect.value = '';
            }
        }

        function toggleEditBranchField() {
            const role = document.getElementById('editRole').value;
            const branchField = document.getElementById('editBranchField');
            const branchSelect = document.getElementById('editBranch');
            
            if (role === 'branch') {
                branchField.style.display = 'block';
                branchSelect.required = true;
            } else {
                branchField.style.display = 'none';
                branchSelect.required = false;
                branchSelect.value = '';
            }
        }

        document.getElementById('appointmentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const url = isEditMode ? 'api/update_appointment.php' : 'api/create_appointment.php';
            
            fetch(url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
                .then(data => {
                    if (data.success) {
                    hideModal('appointmentModal');
                    calendar.refetchEvents();
                    loadAppointmentsList();
                    showNotification(isEditMode ? 'Appointment updated successfully!' : 'Appointment created successfully!', 'success');
                } else {
                        showNotification('Error: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('An error occurred. Please try again.', 'error');
                });
        });

        document.getElementById('createUserForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('api/create_user.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                        if (data.success) {
                            closeCreateUserModal();
                            loadUsers(); // Reload user table data
                            showNotification('User created successfully!', 'success');
                        } else {
                            showNotification('Error: ' + data.message, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showNotification('An error occurred. Please try again.', 'error');
                    });
        });

        document.getElementById('editUserForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('api/update_user.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    hideModal('editUserModal');
                    loadUsers(); // Reload user table data
                    showNotification('User updated successfully!', 'success');
                } else {
                    showNotification('Error: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('An error occurred. Please try again.', 'error');
            });
        });

        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user?')) {
                const formData = new FormData();
                formData.append('user_id', userId);
                
                fetch('api/delete_user.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadUsers(); // Reload user table data
                        showNotification('User deleted successfully!', 'success');
                    } else {
                        showNotification('Error: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('An error occurred. Please try again.', 'error');
                });
            }
        }

        function editUser(userId) {
            // Fetch user data
            fetch(`api/get_user.php?user_id=${userId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const user = data.user;
                        
                        // Populate edit form
                        document.getElementById('editUserId').value = user.id;
                        document.getElementById('editUsername').value = user.username;
                        document.getElementById('editRole').value = user.role;
                        document.getElementById('editBranch').value = user.branch_id || '';
                        document.getElementById('editPassword').value = '';
                        
                        // Show/hide branch field based on role
                        toggleEditBranchField();
                        
                        // Show modal
                        showModal('editUserModal');
                    } else {
                        showNotification('Error loading user data', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error loading user data', 'error');
                });
        }

        function loadAppointmentsList(showLoading = false) {
            const branchSelector = document.getElementById('branchFilter');
            const branchId = branchSelector ? branchSelector.value : '';
            const url = branchId ? `api/get_appointments.php?branch_id=${branchId}` : 'api/get_appointments.php';
            const tbody = document.getElementById('appointmentsTableBody');
            
            if (!tbody) {
                console.error('Appointments table body not found');
                return;
            }
            
            // Destroy existing DataTable if it exists
            if ($.fn.DataTable.isDataTable('#appointmentsTable')) {
                $('#appointmentsTable').DataTable().destroy();
            }
            
            if (showLoading) {
                tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-4 text-center text-gray-500"><div class="flex items-center justify-center"><div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600 mr-2"></div>Loading appointments...</div></td></tr>';
            }
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    tbody.innerHTML = '';
                    
                    if (data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-4 text-center text-gray-500">No appointments found</td></tr>';
                        return;
                    }
                    
                    data.forEach(appointment => {
                        const row = document.createElement('tr');
                        const statusValue = (appointment.extendedProps.status || 'pending').replace(/[\[\]]/g, '');
                        const statusBadgeClass = getStatusBadgeClass(statusValue);
                        const displayStatus = statusValue.charAt(0).toUpperCase() + statusValue.slice(1).toLowerCase();
                        
                        row.innerHTML = `
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${appointment.title}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${appointment.extendedProps.no_telp || 'N/A'}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${appointment.extendedProps.branch_name || 'N/A'}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${appointment.extendedProps.appointment_date}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${appointment.extendedProps.start_time} - ${appointment.extendedProps.end_time}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm"><span class="status-badge ${statusBadgeClass}">${displayStatus}</span></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="editAppointmentFromList('${appointment.id}')" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                <button onclick="deleteAppointment('${appointment.id}')" class="text-red-600 hover:text-red-900">Delete</button>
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
                    console.error('Error loading appointments list:', error);
                    tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-4 text-center text-red-500">Error loading appointments. Please try again.</td></tr>';
                });
        }

        function editAppointmentFromList(appointmentId) {
            // Find the appointment data and open edit modal
            const url = `api/get_appointments.php?id=${appointmentId}`;
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        const appointment = data[0];
                        // Ensure time values are properly formatted for HTML time inputs
                        if (appointment.extendedProps.start_time && appointment.extendedProps.start_time.length > 5) {
                            appointment.extendedProps.start_time = appointment.extendedProps.start_time.substring(0, 5);
                        }
                        if (appointment.extendedProps.end_time && appointment.extendedProps.end_time.length > 5) {
                            appointment.extendedProps.end_time = appointment.extendedProps.end_time.substring(0, 5);
                        }
                        openEditModal(appointment);
                    }
                })
                .catch(error => {
                    console.error('Error loading appointment:', error);
                });
        }

        function deleteAppointment(appointmentId) {
            if (confirm('Are you sure you want to delete this appointment?')) {
                const formData = new FormData();
                formData.append('id', appointmentId);
                
                fetch('api/delete_appointment.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        calendar.refetchEvents();
                        loadAppointmentsList();
                        showNotification('Appointment deleted successfully!', 'success');
                    } else {
                        showNotification('Error: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    showNotification('An error occurred. Please try again.', 'error');
                });
            }
        }

        // Branch Management Functions
        let isBranchEditMode = false;

        function loadBranches() {
            console.log('Loading branches...');
            
            // Destroy existing DataTable if it exists
            if ($.fn.DataTable.isDataTable('#branchesTable')) {
                $('#branchesTable').DataTable().destroy();
            }
            
            fetch('api/get_branches.php')
                .then(response => {
                    console.log('Branches API response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Branches API response data:', data);
                    if (data.success) {
                        const tbody = document.getElementById('branchesTableBody');
                        tbody.innerHTML = '';
                        
                        if (data.data && data.data.length > 0) {
                            data.data.forEach(branch => {
                                const row = document.createElement('tr');
                                const createdDate = new Date(branch.created_at).toLocaleDateString();
                                row.innerHTML = `
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${branch.name}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${branch.address || 'N/A'}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${createdDate}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick="editBranch(${branch.id}, '${branch.name}', '${branch.address || ''}')" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                        <button onclick="deleteBranch(${branch.id})" class="text-red-600 hover:text-red-900">Delete</button>
                                    </td>
                                `;
                                tbody.appendChild(row);
                            });
                        } else {
                            tbody.innerHTML = '<tr><td colspan="4" class="px-6 py-4 text-center text-gray-500">No branches found</td></tr>';
                        }
                        
                        // Initialize DataTable after data is loaded
                        $('#branchesTable').DataTable({
                            responsive: true,
                            pageLength: 10,
                            order: [[0, 'asc']], // Sort by name
                            columnDefs: [
                                { orderable: false, targets: [3] } // Disable sorting on Actions column
                            ],
                            language: {
                                search: "Search branches:",
                                lengthMenu: "Show _MENU_ branches per page",
                                info: "Showing _START_ to _END_ of _TOTAL_ branches",
                                infoEmpty: "No branches available",
                                infoFiltered: "(filtered from _MAX_ total branches)",
                                paginate: {
                                    first: "First",
                                    last: "Last",
                                    next: "Next",
                                    previous: "Previous"
                                }
                            }
                        });
                    } else {
                        console.error('Error loading branches:', data.message);
                        const tbody = document.getElementById('branchesTableBody');
                        tbody.innerHTML = '<tr><td colspan="4" class="px-6 py-4 text-center text-red-500">Error loading branches: ' + (data.message || 'Unknown error') + '</td></tr>';
                    }
                })
                .catch(error => {
                    console.error('Error fetching branches:', error);
                    const tbody = document.getElementById('branchesTableBody');
                    tbody.innerHTML = '<tr><td colspan="4" class="px-6 py-4 text-center text-red-500">Network error loading branches</td></tr>';
                });
        }

        function openCreateBranchModal() {
            isBranchEditMode = false;
            document.getElementById('branchModalTitle').textContent = 'Add New Branch';
            document.getElementById('branchSubmitBtn').textContent = 'Create Branch';
            document.getElementById('branchForm').reset();
            document.getElementById('branchId').value = '';
            showModal('createBranchModal');
        }

        function editBranch(id, name, address) {
            isBranchEditMode = true;
            document.getElementById('branchModalTitle').textContent = 'Edit Branch';
            document.getElementById('branchSubmitBtn').textContent = 'Update Branch';
            document.getElementById('branchId').value = id;
            document.getElementById('branchName').value = name;
            document.getElementById('branchAddress').value = address;
            showModal('createBranchModal');
        }

        function closeBranchModal() {
            hideModal('createBranchModal');
            document.getElementById('branchForm').reset();
        }

        function deleteBranch(branchId) {
            if (confirm('Are you sure you want to delete this branch? This action cannot be undone.')) {
                const formData = new FormData();
                formData.append('id', branchId);
                
                fetch('api/delete_branch.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadBranches();
                        showNotification('Branch deleted successfully!', 'success');
                    } else {
                        showNotification('Error: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('An error occurred. Please try again.', 'error');
                });
            }
        }

        // Branch form submission
        document.getElementById('branchForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = {
                name: document.getElementById('branchName').value,
                address: document.getElementById('branchAddress').value
            };
            
            if (isBranchEditMode) {
                formData.id = document.getElementById('branchId').value;
            }
            
            const url = isBranchEditMode ? 'api/update_branch.php' : 'api/create_branch.php';
            
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        closeBranchModal();
                        loadBranches();
                        showNotification(isBranchEditMode ? 'Branch updated successfully!' : 'Branch created successfully!', 'success');
                    } else {
                        showNotification('Error: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    showNotification('An error occurred. Please try again.', 'error');
                });
        });
        // Mobile menu functionality removed - tabs are now horizontally scrollable

        // Admin-specific functions
        function loadUsers() {
            console.log('Loading users...');
            
            // Destroy existing DataTable if it exists
            if ($.fn.DataTable.isDataTable('#usersTable')) {
                $('#usersTable').DataTable().destroy();
            }
            
            fetch('api/get_users.php')
                .then(response => {
                    console.log('Users API response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Users API response data:', data);
                    if (data.success) {
                        const tbody = document.getElementById('usersTableBody');
                        tbody.innerHTML = '';
                        
                        if (data.users && data.users.length > 0) {
                            data.users.forEach(user => {
                                const row = document.createElement('tr');
                                const createdDate = new Date(user.created_at).toLocaleDateString();
                                row.innerHTML = `
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${user.username}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${user.role.replace('_', ' ').toUpperCase()}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${user.branch_name || 'N/A'}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${createdDate}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick="editUser(${user.id})" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                        <button onclick="deleteUser(${user.id})" class="text-red-600 hover:text-red-900">Delete</button>
                                    </td>
                                `;
                                tbody.appendChild(row);
                            });
                        } else {
                            tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No users found</td></tr>';
                        }
                        
                        // Initialize DataTable after data is loaded
                        $('#usersTable').DataTable({
                            responsive: true,
                            pageLength: 10,
                            order: [[0, 'asc']], // Sort by username
                            columnDefs: [
                                { orderable: false, targets: [4] } // Disable sorting on Actions column
                            ],
                            language: {
                                search: "Search users:",
                                lengthMenu: "Show _MENU_ users per page",
                                info: "Showing _START_ to _END_ of _TOTAL_ users",
                                infoEmpty: "No users available",
                                infoFiltered: "(filtered from _MAX_ total users)",
                                paginate: {
                                    first: "First",
                                    last: "Last",
                                    next: "Next",
                                    previous: "Previous"
                                }
                            }
                        });
                    } else {
                        console.error('Error loading users:', data.message);
                        const tbody = document.getElementById('usersTableBody');
                        tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-4 text-center text-red-500">Error loading users: ' + (data.message || 'Unknown error') + '</td></tr>';
                    }
                })
                .catch(error => {
                    console.error('Error fetching users:', error);
                    const tbody = document.getElementById('usersTableBody');
                    tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-4 text-center text-red-500">Network error loading users</td></tr>';
                });
        }
        
        // Function to get status badge class with color coding
        function getStatusBadgeClass(status) {
            const statusLower = status.toLowerCase();
            console.log('Status processing:', status, '->', statusLower);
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
                    console.log('Unknown status:', status, 'using pending');
                    return 'status-pending';
            }
        }
    </script>

<?php include 'views/shared/footer.php'; ?>