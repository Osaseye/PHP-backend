# Group Assignment Backend API

A REST API built with PHP to serve group assignment data including members, payroll, GPA, and personal details.

## Project Structure

```
PROJECT/
├── public/
│   ├── index.php              # Main API entry point
│   └── .htaccess              # Apache URL rewriting
├── src/
│   ├── api/                   # API controllers (future expansion)
│   └── data/
│       ├── DataRepository.php # Data access layer
│       └── fixtures/
│           ├── members.php    # Group members and courses
│           ├── payroll.php    # Employee payroll data
│           ├── gpa.php        # GPA data
│           └── personal.php   # Personal details
├── .env.example               # Environment variables template
├── .htaccess                  # URL rewriting rules
└── README.md                  # This file
```

## API Endpoints

### Members
- **GET** `/api/members` - Get all group members with courses
  ```json
  {
    "success": true,
    "data": [
      {
        "id": 1,
        "matric_number": "CS/2023/001",
        "name": "Chioma Okafor",
        "courses": [...]
      }
    ]
  }
  ```

### Payroll
- **GET** `/api/payroll` - Get all employees with payroll calculations
- **GET** `/api/payroll?search=EMP0001` - Search payroll by employee ID or name
- **GET** `/api/payroll/:id` - Get single employee payroll
  ```json
  {
    "success": true,
    "data": [
      {
        "id": 1,
        "employee_id": "EMP0001",
        "first_name": "John",
        "last_name": "Smith",
        "hours_worked": 40,
        "hourly_rate": 1500,
        "deductions": 5000,
        "gross_pay": 60000,
        "net_pay": 55000
      }
    ]
  }
  ```

### GPA
- **GET** `/api/gpa` - Get all members with GPA
  ```json
  {
    "success": true,
    "data": [
      {
        "id": 1,
        "name": "Chioma Okafor",
        "gpa": 3.85
      }
    ]
  }
  ```

### Personal Details
- **GET** `/api/personal` - Get all members' personal details
  ```json
  {
    "success": true,
    "data": [
      {
        "id": 1,
        "name": "Chioma Okafor",
        "blood_group": "O+",
        "state_of_origin": "Enugu",
        "phone_number": "+234-802-123-4567",
        "hobbies": ["Reading", "Coding", "Photography"]
      }
    ]
  }
  ```

## Local Development

### Prerequisites
- PHP 7.4+ (comes with XAMPP)
- XAMPP or similar local server

### Running Locally

1. Navigate to the project directory:
   ```bash
   cd "c:\xampp\htdocs\PHP class\PROJECT"
   ```

2. Start PHP server:
   ```bash
   php -S localhost:8000
   ```

3. Test API:
   ```bash
   curl http://localhost:8000/api/members
   ```

The API will be available at `http://localhost:8000/api/`

## Environment Configuration

Copy `.env.example` to `.env` and update values:
```bash
cp .env.example .env
```

Configure CORS origins for your frontend URL.

## Deployment to Render

### Prerequisites
- GitHub account
- Render account (free tier available)

### Steps

1. **Push to GitHub**
   ```bash
   git init
   git add .
   git commit -m "Initial commit"
   git push origin main
   ```

2. **Create Render Service**
   - Go to https://render.com
   - Click "New +" → "Web Service"
   - Connect your GitHub repository
   - Configure:
     - **Name**: `group-assignment-api`
     - **Build Command**: `echo "Building PHP API"` (optional)
     - **Start Command**: `php -S 0.0.0.0:10000`
     - **Environment**: Add variables from `.env`

3. **Add Environment Variable**
   - In Render dashboard, add:
     - Key: `CORS_ORIGINS`
     - Value: `https://your-vercel-app.vercel.app,http://localhost:3000`

4. **Deploy**
   - Render will automatically deploy when you push to GitHub
   - Your API will be available at: `https://php-api-xxxxx.onrender.com/api/`

### Notes
- Free tier instances spin down after 15 minutes of inactivity
- First request after spin-down will take ~30s (cold start)
- Upgrade to paid tier to avoid cold starts

## Development Notes

- All data is currently stored in fixtures (PHP arrays)
- To migrate to MySQL database, create migrations and update DataRepository
- CORS is configured for localhost by default; update for production
- All responses are JSON format

## Future Enhancements

- [ ] MySQL database integration
- [ ] Authentication (JWT tokens)
- [ ] Request validation middleware
- [ ] Pagination for large datasets
- [ ] Filtering and sorting
- [ ] Error logging
- [ ] Unit tests
