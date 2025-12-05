<!DOCTYPE html>
<html>

<head>
    <title>Set Availability</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: Poppins, sans-serif;
        }

        body {
            background-color: white;
            display: flex;
            margin: 0;
            padding: 0;
        }

        #sidebar {
            height: 100vh;
            width: 330px;
            color: #fff;
            box-sizing: border-box;
            font-size: 18px;
            line-height: 150%;
            display: flex;
            flex-direction: column;
            border-radius: 0px 20px 20px 0;
            overflow: hidden;
            background-color: white;
        }

        .left-top {
            flex: 0.20;
            background-color: rgba(12, 53, 106, 1);
        }

        .left-bottom {
            flex: 0.85;
            background-color: #30A2FF;
            padding: 30px;
            padding-top: 50px;
        }

        .circle1 {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin-top: -120px;
        }

        #sidebar ul {
            list-style-type: none;
            padding: 0;
        }

        #sidebar ul li {
            margin-bottom: 10px;
        }

        #sidebar li {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            padding: 19px;
            font-size: 18px;
        }

        #sidebar ul li a {
            text-decoration: none;
            color: black;
            display: block;
        }

        .img {
            width: 12%;
            height: 4%;
            padding-right: 20px;
        }

        .container {
            display: flex;
            gap: 10px;
            background-color: rgba(12, 53, 106, 1);
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            width: 100%;
            border-radius: 15px;
            color: white;
            padding: 20px;
        }

        .right-container {
            background-color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            flex: 1;
        }

        .circle {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin-bottom: 20px;
        }

        #sidebar ul li a:hover {
            color: white;
            transition: 0.5s;
            cursor: pointer;
        }

        .form-section {
            background-color: rgba(48, 162, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            width: 100%;
            max-width: 600px;
            margin-bottom: 20px;
        }

        .form-section h3 {
            margin-top: 0;
            color: rgba(12, 53, 106, 1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: rgba(12, 53, 106, 1);
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        .btn {
            background-color: rgba(0, 196, 255, 1);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-right: 10px;
        }

        .btn:hover {
            background-color: rgba(0, 150, 200, 1);
        }

        .availability-list {
            width: 100%;
            max-width: 800px;
            margin-top: 20px;
        }

        .availability-list table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        .availability-list th, .availability-list td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .availability-list th {
            background-color: rgba(48, 162, 255, 1);
            color: white;
        }

        .message {
            margin-top: 20px;
            font-size: 16px;
            text-align: center;
        }

        @media (max-width: 768px) {
            #sidebar {
                width: 100%;
                height: auto;
                border-radius: 0;
            }

            .container {
                width: 100%;
                padding: 10px;
            }

            .form-section {
                max-width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="container1">
        <div id="sidebar">
            <div class="left-top">
            </div>
            <div class="left-bottom">
                <img src="logo-Fbc.png" class="circle1" align="center">
                <h2>Admin Dashboard</h2>
                <ul>
                    <li><img src="https://cdn-icons-png.flaticon.com/128/2636/2636428.png" class="img"><a href="admin_appointments.php">Allot Booking</a></li>
                    <li><img src="https://cdn-icons-png.flaticon.com/128/2636/2636428.png" class="img"><a href="time_avail.php" style="color:white;">Set Availability</a></li>
                    <li><img src="https://cdn-icons-png.flaticon.com/128/2645/2645897.png" class="img"><a href="">Notification</a></li>
                    <li><img src="https://cdn-icons-png.flaticon.com/128/1979/1979288.png" class="img"><a href="cancellation.php">Cancellation</a></li>
                    <li><img src="https://cdn-icons-png.flaticon.com/128/3503/3503786.png" class="img"><a href="">History</a></li>
                    <li><img src="https://cdn-icons-png.flaticon.com/128/3503/3503827.png" class="img"><a href="developed-by.html">Developed by</a></li>
                </ul>
            </div>
        </div>

        <div class="right-container">
            <div class="container">
                <img src="logo-Fbc.png" class="circle" align="center">
                <h2>Set Teacher Availability</h2>

                <!-- Form to Set Availability -->
                <div class="form-section">
                    <h3>Set New Availability</h3>
                    <form id="availabilityForm">
                        <div class="form-group">
                            <label for="date">Date:</label>
                            <input type="date" id="date" required>
                        </div>
                        <div class="form-group">
                            <label for="startTime">Start Time:</label>
                            <input type="time" id="startTime" required>
                        </div>
                        <div class="form-group">
                            <label for="endTime">End Time:</label>
                            <input type="time" id="endTime" required>
                        </div>
                        <div class="form-group">
                            <label for="teacher">Teacher:</label>
                            <select id="teacher" required>
                                <option value="">Select Teacher</option>
                                <!-- Teachers will be populated by JavaScript -->
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="status">Status:</label>
                            <select id="status" required>
                                <option value="available">Available</option>
                                <option value="busy">Busy</option>
                                <option value="break">Break</option>
                            </select>
                        </div>
                        <button type="submit" class="btn">Set Availability</button>
                        <button type="button" class="btn" onclick="clearForm()">Clear</button>
                    </form>
                </div>

                <div class="message" id="message"></div>

                <!-- Existing Availabilities -->
                <div class="availability-list">
                    <h3>Existing Availabilities</h3>
                    <table id="availabilityTable">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Teacher</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Availabilities will be populated by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Load teachers
        async function loadTeachers() {
            try {
                const response = await fetch('get_assignments.php');
                if (!response.ok) throw new Error('Failed to load teachers');
                const teachers = await response.json();
                const teacherSelect = document.getElementById('teacher');
                teacherSelect.innerHTML = '<option value="">Select Teacher</option>';
                teachers.forEach(teacher => {
                    const option = document.createElement('option');
                    option.value = teacher.faculty_id;
                    option.textContent = `${teacher.username} (${teacher.faculty_id})`;
                    teacherSelect.appendChild(option);
                });
            } catch (error) {
                console.error('Error loading teachers:', error);
                showMessage('Error loading teachers', 'error');
            }
        }

        // Load availabilities
        async function loadAvailabilities() {
            try {
                const response = await fetch('get_availabilities.php');
                if (!response.ok) throw new Error('Failed to load availabilities');
                const availabilities = await response.json();
                renderAvailabilities(availabilities);
            } catch (error) {
                console.error('Error loading availabilities:', error);
                document.getElementById('availabilityTable').innerHTML = '<tbody><tr><td colspan="5">Error loading availabilities</td></tr></tbody>';
            }
        }

        function renderAvailabilities(availabilities) {
            const tableBody = document.querySelector('#availabilityTable tbody');
            tableBody.innerHTML = '';

            if (availabilities.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="5">No availabilities set</td></tr>';
                return;
            }

            availabilities.forEach(availability => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${availability.date}</td>
                    <td>${availability.start_time} - ${availability.end_time}</td>
                    <td>${availability.teacher_name}</td>
                    <td>${availability.status}</td>
                    <td><button class="btn" onclick="deleteAvailability(${availability.id})">Delete</button></td>
                `;
                tableBody.appendChild(row);
            });
        }

        // Handle form submission
        document.getElementById('availabilityForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData();
            formData.append('date', document.getElementById('date').value);
            formData.append('start_time', document.getElementById('startTime').value);
            formData.append('end_time', document.getElementById('endTime').value);
            formData.append('teacher_id', document.getElementById('teacher').value);
            formData.append('status', document.getElementById('status').value);

            try {
                const response = await fetch('set_availability.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                if (result.success) {
                    showMessage('Availability set successfully', 'success');
                    clearForm();
                    loadAvailabilities();
                } else {
                    showMessage(result.message || 'Failed to set availability', 'error');
                }
            } catch (error) {
                showMessage('Error setting availability', 'error');
            }
        });

        async function deleteAvailability(id) {
            if (confirm('Are you sure you want to delete this availability?')) {
                try {
                    const response = await fetch('delete_availability.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `id=${id}`
                    });
                    const result = await response.json();
                    if (result.success) {
                        showMessage('Availability deleted successfully', 'success');
                        loadAvailabilities();
                    } else {
                        showMessage('Failed to delete availability', 'error');
                    }
                } catch (error) {
                    showMessage('Error deleting availability', 'error');
                }
            }
        }

        function clearForm() {
            document.getElementById('availabilityForm').reset();
        }

        function showMessage(text, type) {
            const message = document.getElementById('message');
            message.textContent = text;
            message.style.color = type === 'error' ? 'red' : 'green';
            setTimeout(() => message.textContent = '', 3000);
        }

        // Load data on page load
        window.onload = function() {
            loadTeachers();
            loadAvailabilities();
        };
    </script>
</body>

</html>
