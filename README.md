# UPSA Health Chatbot & Appointment System

<div align="center">

![Bot Icon](home/images/favicon.ico)

**An AI-powered healthcare consultation chatbot integrated with a comprehensive doctor appointment scheduling system**

[Features](#features) • [Tech Stack](#tech-stack) • [Installation](#installation) • [Usage](#usage) • [Project Structure](#project-structure) • [Academic Context](#academic-context)

</div>

---

## 📋 Overview

This is a full-stack web application that combines an intelligent health chatbot with a hospital management system. The chatbot uses OpenAI's GPT-3.5-turbo to provide medical advice and health guidance, while the appointment scheduler module handles the complete workflow of patient registration, doctor management, and appointment booking.

### 🎯 Project Goals

- Create an accessible virtual health consultation platform
- Reduce hospital wait times through online appointment scheduling
- Demonstrate integration of AI APIs in healthcare applications
- Implement secure user authentication and role-based access control

---

## ✨ Features

### 🤖 AI Health Chatbot
- **Intelligent Conversations**: Natural language medical consultations using GPT-3.5-turbo
- **Context-Aware**: Maintains conversation history for follow-up questions
- **Safety First**: Recommends emergency services (112) when detecting critical symptoms
- **Multi-Chat Support**: Users can manage multiple conversation threads
- **Auto-Titling**: AI automatically generates descriptive titles for conversations
- **Rich Formatting**: Markdown support with syntax highlighting

### 🏥 Appointment Scheduler
- **Multi-Role System**: 
  - **Admin**: Manage doctors, schedules, and appointments
  - **Doctor**: View appointments, patient records, and schedules
  - **Patient**: Book appointments, browse doctors by specialty
- **Schedule Management**: Doctors can set availability and session limits
- **Specialty Filtering**: Find doctors by medical specialization
- **Real-time Availability**: Live booking system with capacity management

### 👤 User Management
- Secure registration with password hashing (bcrypt)
- Profile picture upload and management
- Session-based authentication
- User-specific conversation history

---

## 🛠️ Tech Stack

### Backend
- **PHP 8.2+**: Server-side logic
- **MySQL**: Relational database for users, conversations, appointments
- **PDO**: Database abstraction layer with prepared statements

### Frontend
- **HTML5/CSS3**: Semantic markup and responsive design
- **JavaScript (ES6+)**: Dynamic UI interactions
- **Bootstrap 5**: UI framework
- **Font Awesome**: Icon library

### Integrations
- **OpenAI API (GPT-3.5-turbo)**: Natural language processing for chatbot
- **ShowdownJS**: Markdown to HTML conversion
- **Highlight.js**: Code syntax highlighting

### DevOps
- **Docker**: Containerized deployment
- **Apache**: Web server
- **XAMPP**: Local development environment

---

## 📦 Installation

### Prerequisites
- XAMPP 8.2 or higher (includes PHP 8.2 & MySQL)
- OpenAI API key ([Get one here](https://platform.openai.com/api-keys))
- Modern web browser

### Step-by-Step Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/Benkmsn/Healthbot-Webapp-and-Appointment-Scheduler.git
   cd Healthbot-Webapp-and-Appointment-Scheduler
   ```

2. **Install XAMPP**
   - Download from [https://www.apachefriends.org/](https://www.apachefriends.org/)
   - Install and launch the XAMPP Control Panel
   - Start Apache and MySQL servers

3. **Setup Database**
   ```bash
   # Navigate to phpMyAdmin: http://localhost/phpmyadmin
   # Create database named: upsabot_db
   # Import the SQL file: db/upsabot_db.sql
   ```
   Or via command line:
   ```bash
   mysql -u root -p
   CREATE DATABASE upsabot_db;
   USE upsabot_db;
   SOURCE db/upsabot_db.sql;
   ```

4. **Configure API Keys**
   ```bash
   # Copy the example settings file
   cp settings.example.php settings.php
   
   # Edit settings.php and add your OpenAI API key
   ```

5. **Move to XAMPP Directory**
   ```bash
   # Copy project folder to XAMPP's htdocs directory
   # Windows: C:/xampp/htdocs/
   # macOS: /Applications/XAMPP/htdocs/
   # Linux: /opt/lampp/htdocs/
   ```

6. **Access the Application**
   ```
   http://localhost/upsahealthbotapp
   ```

### 🐳 Docker Setup (Alternative)

```bash
# Build and run the container
docker build -t upsa-health-bot .
docker run -p 80:80 upsa-health-bot

# Access at: http://localhost
```

---

## 🚀 Usage

### First Time Setup

1. **Register an Account**
   - Navigate to Sign Up page
   - Upload a profile picture
   - Create your account

2. **Login**
   - Use your registered email and password
   - You'll be redirected to the chatbot interface

3. **Start Chatting**
   - Type your health-related question
   - The AI will respond with medical advice
   - Create multiple chat threads for different topics

### Appointment Booking

1. Navigate to the Appointment Scheduler
2. Login or register as a patient
3. Browse available doctors by specialty
4. Select a doctor and available time slot
5. Confirm your appointment

### Admin Access
- **Email**: `admin@upsaclinic.com`
- **Password**: `123`
- *(Change these credentials in production)*

---

## 📁 Project Structure

```
upsahealthbotapp/
├── appointment_scheduler/     # Hospital appointment system
│   ├── admin/                # Admin dashboard
│   ├── doctor/               # Doctor portal
│   ├── patient/              # Patient portal
│   └── css/                  # Appointment system styles
├── assets/                    # Chatbot frontend assets
│   ├── css/                  # Stylesheets
│   └── js/                   # JavaScript files
├── db/                        # Database schemas
│   ├── upsabot_db.sql       # Main database structure
│   └── newdb.sql            # Extended schema with appointments
├── home/                      # Landing pages
│   ├── login.php            # User authentication
│   ├── register.php         # User registration
│   └── faq.php              # About & FAQ page
├── src/                       # Core PHP classes
│   ├── ChatGPT.php          # OpenAI API wrapper
│   ├── SQLConversation.php  # Database conversation handler
│   └── ConversationInterface.php
├── index.php                  # Application entry point
├── chat.index.php            # Main chatbot interface
├── message.php               # Message handling & API calls
├── settings.php              # Configuration (not in git)
├── settings.example.php      # Configuration template
└── database.php              # Database connection handler
```

---

## 🎓 Academic Context

**Course**: Web Development / Software Engineering Project  
**Institution**: University of Professional Studies, Accra (UPSA)  
**Year**: 2023-2024  

### Learning Objectives Achieved

✅ **API Integration**: Implementing third-party REST APIs (OpenAI)  
✅ **Database Design**: Normalized relational database with foreign keys  
✅ **Authentication**: Secure user login with password hashing  
✅ **Session Management**: Maintaining user state across requests  
✅ **MVC Pattern**: Separation of concerns in application architecture  
✅ **Security**: Input sanitization, prepared statements, CSRF consideration  
✅ **Responsive Design**: Mobile-friendly user interface  

### Key Challenges Solved

1. **Real-time Streaming**: Implemented Server-Sent Events for live AI responses
2. **Conversation Context**: Maintaining chat history for contextual responses
3. **Role-Based Access**: Three-tier permission system (Admin/Doctor/Patient)
4. **File Uploads**: Secure profile picture upload with validation

---

## 🔒 Security Features

- **Password Hashing**: Using PHP's `password_hash()` with bcrypt
- **Prepared Statements**: Preventing SQL injection attacks
- **Input Sanitization**: Filtering user inputs with `filter_var()`
- **Session Security**: Server-side session management
- **API Key Protection**: Environment-based configuration (not in version control)

---

## ⚠️ Known Limitations

- **Demo Credentials**: Default passwords should be changed for production
- **Rate Limiting**: No API rate limiting implemented
- **Error Handling**: Limited error messaging for better UX
- **Mobile Optimization**: Some UI elements need mobile refinement
- **Testing**: Manual testing only; no automated test suite

---

## 🔮 Future Enhancements

- [ ] Add email notifications for appointments
- [ ] Implement appointment reminders via SMS
- [ ] Add video consultation feature
- [ ] Multi-language support
- [ ] Export chat history as PDF
- [ ] Add doctor ratings and reviews
- [ ] Implement payment gateway for appointments

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

---

## 👨‍💻 Author

**Benjamin Kusiemsem**  
- GitHub: [@Benkmsn](https://github.com/Benkmsn)
- Project Repository: [Healthbot-Webapp-and-Appointment-Scheduler](https://github.com/Benkmsn/Healthbot-Webapp-and-Appointment-Scheduler)

---

## 🙏 Acknowledgments

- OpenAI for GPT-3.5-turbo API
- UPSA Department of Computer Science
- PHP-GPT library by [unconv](https://github.com/unconv/php-gpt-funcs)
- Bootstrap & Font Awesome communities

---


---

**⭐ If you found this project helpful, please consider giving it a star!**