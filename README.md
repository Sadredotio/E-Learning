# MyPathshala E-Learning Platform

A comprehensive e-learning platform built with PHP and MySQL, featuring course management, student enrollment, and payment integration.

## Deployment on Render

### Prerequisites

- A Render account
- Git repository with your project
- MySQL database backup (if you have existing data)

### Deployment Steps

1. Fork or clone this repository
2. Create a new Web Service on Render
3. Connect your repository
4. Render will automatically detect the Dockerfile and deploy your application
5. Set up environment variables in Render dashboard:
   - DB_HOST
   - DB_USER
   - DB_PASSWORD
   - DB_NAME
   - PAYTM_MERCHANT_KEY
   - PAYTM_MERCHANT_ID
   - PAYTM_WEBSITE
   - PAYTM_INDUSTRY_TYPE_ID
   - PAYTM_CHANNEL_ID
   - PAYTM_ENVIRONMENT

### Database Setup

1. Create a new MySQL database on Render
2. Import your existing database schema
3. Update the database connection details in environment variables

## Local Development

1. Clone the repository
2. Copy `.env.example` to `.env` and update the values
3. Import the database schema
4. Start your local PHP server

## Features

- User authentication and authorization
- Course management system
- Student enrollment
- Payment integration with Paytm
- Feedback system
- Responsive design

## Tech Stack

- PHP 8.1
- MySQL
- Apache
- Bootstrap
- jQuery

## File Structure

```
├── Admin/           # Admin panel files
├── Student/         # Student dashboard files
├── Main/            # Main layout files
├── PaytmKit/        # Payment integration
├── css/            # Stylesheets
├── js/             # JavaScript files
├── images/         # Image assets
└── vedio/          # Video assets
```

## Security

- All sensitive information is stored in environment variables
- Passwords are securely hashed
- Input validation and sanitization
- SQL injection prevention

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.# E-Learning
