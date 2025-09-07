<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Status Debug</title>
    <link rel="stylesheet" href="assets/css/shared.css">
    <style>
        .test-section {
            margin: 20px;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        .status-test {
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <h1>Admin Dashboard Status Color Test</h1>
    
    <div class="test-section">
        <h2>Status Badge CSS Test</h2>
        <div class="status-test">
            <span class="status-badge status-pending">pending</span>
        </div>
        <div class="status-test">
            <span class="status-badge status-done">done</span>
        </div>
        <div class="status-test">
            <span class="status-badge status-failed">failed</span>
        </div>
    </div>
    
    <div class="test-section">
        <h2>JavaScript Status Processing Test</h2>
        <div id="js-test"></div>
    </div>
    
    <div class="test-section">
        <h2>Live API Test</h2>
        <button onclick="testLiveAPI()">Test Live Appointments</button>
        <div id="api-test"></div>
    </div>

    <script>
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
                case '':
                    return 'status-pending';
                default:
                    return 'status-pending';
            }
        }

        // Test JavaScript processing
        const testStatuses = ['pending', 'done', 'failed', 'PENDING', 'DONE', 'FAILED', '[pending]', '[done]', '[failed]'];
        const jsTestDiv = document.getElementById('js-test');
        
        testStatuses.forEach(status => {
            const cleanStatus = status.replace(/[\[\]]/g, '');
            const badgeClass = getStatusBadgeClass(cleanStatus);
            jsTestDiv.innerHTML += `
                <div class="status-test">
                    Original: "${status}" → Cleaned: "${cleanStatus}" → Class: ${badgeClass}
                    <span class="status-badge ${badgeClass}">${cleanStatus}</span>
                </div>
            `;
        });

        async function testLiveAPI() {
            const apiTestDiv = document.getElementById('api-test');
            apiTestDiv.innerHTML = 'Loading...';
            
            try {
                const response = await fetch('api/get_appointments.php');
                const data = await response.json();
                
                apiTestDiv.innerHTML = '<h3>Live Appointments Status:</h3>';
                
                data.forEach(appointment => {
                    const status = appointment.extendedProps?.status || 'pending';
                    const cleanStatus = status.replace(/[\[\]]/g, '');
                    const badgeClass = getStatusBadgeClass(cleanStatus);
                    
                    apiTestDiv.innerHTML += `
                        <div class="status-test">
                            ${appointment.title || 'Appointment'}: 
                            Status: "${status}" → Cleaned: "${cleanStatus}" → Class: ${badgeClass}
                            <span class="status-badge ${badgeClass}">${cleanStatus}</span>
                        </div>
                    `;
                });
            } catch (error) {
                apiTestDiv.innerHTML = `Error: ${error.message}`;
            }
        }
    </script>
</body>
</html>