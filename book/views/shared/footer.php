</main>
    
    <!-- Notification container -->
    <div id="notification" class="notification hidden"></div>
    
    <!-- Loading overlay -->
    <div id="loadingOverlay" class="modal-overlay hidden">
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <div class="flex items-center gap-3">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
                <span class="text-gray-700">Loading...</span>
            </div>
        </div>
    </div>
    
    <script>
        // Shared JavaScript functions
        function showNotification(message, type = 'info') {
            const notification = document.getElementById('notification');
            notification.className = `notification notification-${type}`;
            notification.textContent = message;
            notification.classList.remove('hidden');
            
            setTimeout(() => {
                notification.classList.add('hidden');
            }, 5000);
        }
        
        function showLoading() {
            document.getElementById('loadingOverlay').classList.remove('hidden');
        }
        
        function hideLoading() {
            document.getElementById('loadingOverlay').classList.add('hidden');
        }
        
        function showTab(tabName) {
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(content => {
                content.classList.add('hidden');
            });
            
            // Remove active class from all tabs
            const tabs = document.querySelectorAll('.modern-nav-tab');
            tabs.forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content - try both naming conventions
            let selectedContent = document.getElementById(tabName + 'View');
            if (!selectedContent) {
                selectedContent = document.getElementById(tabName + '-content');
            }
            if (selectedContent) {
                selectedContent.classList.remove('hidden');
            }
            
            // Add active class to selected tab
            const selectedTab = document.querySelector(`[onclick="showTab('${tabName}')"]`);
            if (selectedTab) {
                selectedTab.classList.add('active');
            }
            
            // Refresh data based on the selected tab
            refreshTabData(tabName);
        }
        
        function refreshTabData(tabName) {
            switch(tabName) {
                case 'calendars':
                    if (typeof calendar !== 'undefined' && calendar) {
                        calendar.refetchEvents();
                    }
                    if (typeof loadCalendarData === 'function') {
                        loadCalendarData();
                    }
                    break;
                case 'listview':
                    if (typeof loadAppointmentsList === 'function') {
                        loadAppointmentsList(true);
                    }
                    break;
                case 'users':
                    if (typeof loadUsers === 'function') {
                        loadUsers();
                    }
                    break;
                case 'branches':
                    if (typeof loadBranches === 'function') {
                        loadBranches();
                    }
                    break;
            }
        }
        
        function getStatusBadgeClass(status) {
            const statusClasses = {
                'pending': 'status-pending',
                'confirmed': 'status-confirmed',
                'completed': 'status-completed',
                'cancelled': 'status-cancelled'
            };
            return statusClasses[status] || 'status-pending';
        }
        
        // Modal utility functions
        function showModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('show');
                // Force display to ensure visibility
                modal.style.display = 'flex';
            }
        }
        
        function hideModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('show');
                // Reset inline style
                modal.style.display = '';
            }
        }
        
        // Close modal when clicking outside
        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal-overlay')) {
                const modals = document.querySelectorAll('.modal-overlay');
                modals.forEach(modal => {
                    if (modal.id !== 'loadingOverlay') {
                        modal.classList.add('hidden');
                        modal.classList.remove('show');
                    }
                });
            }
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modals = document.querySelectorAll('.modal-overlay:not(.hidden)');
                modals.forEach(modal => {
                    if (modal.id !== 'loadingOverlay') {
                        modal.classList.add('hidden');
                        modal.classList.remove('show');
                    }
                });
            }
        });
    </script>
</body>
</html>