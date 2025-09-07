# Appointment Booking System

A PHP-based appointment booking system with branch management capabilities.

## Features

- Admin dashboard for managing branches, users, and appointments
- Branch dashboard for managing branch-specific appointments
- User authentication with role-based access (admin/branch)
- Real-time appointment status updates
- Responsive web interface

## Docker Setup (Recommended)

### Prerequisites

- Docker
- Docker Compose

### Quick Start

1. Clone or download this repository
2. Navigate to the project directory
3. Run the following command:

```bash
docker-compose up -d
```

### Access the Application

- **Main Application**: http://localhost:8080
- **phpMyAdmin**: http://localhost:8081
  - Username: `root`
  - Password: `rootpassword`

### Default Login Credentials

**Admin Account:**
- Username: `admin`
- Password: `password`

**Branch Accounts:**
- Username: `branch1`, `branch2`, `branch3`
- Password: `password` (for all)

### Stopping the Application

```bash
docker-compose down
```

### Removing All Data

```bash
docker-compose down -v
```

## Manual Setup (Alternative)

If you prefer to set up manually without Docker:

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server

### Setup Steps

1. Import `database.sql` into your MySQL database
2. Update `config/database.php` with your database credentials
3. Configure your web server to serve the application
4. Access the application through your web server

## Project Structure

```
├── api/                 # API endpoints
├── assets/             # CSS and static assets
├── config/             # Database configuration
├── models/             # Data models
├── views/              # Shared view components
├── admin_dashboard.php # Admin interface
├── branch_dashboard.php# Branch interface
├── login.php           # Login page
├── database.sql        # Database schema
├── Dockerfile          # Docker configuration
└── docker-compose.yml  # Docker Compose configuration
```

## API Endpoints

- `GET /api/get_appointments.php` - Retrieve appointments
- `POST /api/create_appointment.php` - Create new appointment
- `PUT /api/update_appointment.php` - Update appointment
- `DELETE /api/delete_appointment.php` - Delete appointment
- `GET /api/get_branches.php` - Retrieve branches
- `POST /api/create_branch.php` - Create new branch
- `GET /api/get_users.php` - Retrieve users
- `POST /api/create_user.php` - Create new user

## Troubleshooting

### Docker Issues

1. **Port conflicts**: If ports 8080, 8081, or 3306 are already in use, modify the ports in `docker-compose.yml`
2. **Permission issues**: Ensure Docker has permission to access the project directory
3. **Database connection**: Wait a few seconds after starting for the database to initialize

### Application Issues

1. **Login problems**: Use the default credentials provided above
2. **Database errors**: Check that the database container is running and accessible
3. **Permission errors**: Ensure proper file permissions in the Docker container

## Development

For development, you can mount the source code as a volume (already configured in docker-compose.yml) to see changes in real-time without rebuilding the container.

## License

This project is open source and available under the MIT License.