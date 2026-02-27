# UPSA Health Chatbot - Setup Checklist

Use this checklist to ensure proper setup of the application.

## ✅ Pre-Installation

- [ ] XAMPP 8.2 or higher installed
- [ ] OpenAI API account created
- [ ] OpenAI API key obtained

## ✅ Installation Steps

- [ ] Repository cloned to local machine
- [ ] Project folder moved to XAMPP htdocs directory
- [ ] Apache server started in XAMPP
- [ ] MySQL server started in XAMPP

## ✅ Database Configuration

- [ ] Accessed phpMyAdmin (http://localhost/phpmyadmin)
- [ ] Created database named `upsabot_db`
- [ ] Imported `db/upsabot_db.sql` file successfully
- [ ] Verified tables created (users, conversations, messages, etc.)

## ✅ Application Configuration

- [ ] Copied `settings.example.php` to `settings.php`
- [ ] Added OpenAI API key to `settings.php`
- [ ] Configured database credentials (if different from defaults)
- [ ] Set correct `base_uri` if not in root directory

## ✅ Testing

- [ ] Accessed http://localhost/upsahealthbotapp successfully
- [ ] Registration page loads without errors
- [ ] Created test user account
- [ ] Login works with created account
- [ ] Chatbot interface loads properly
- [ ] Can send message and receive AI response
- [ ] Appointment scheduler accessible

## ✅ Optional Features

- [ ] ElevenLabs API key added (for text-to-speech)
- [ ] Speech features enabled and tested
- [ ] Docker setup tested (if using Docker)

## 🐛 Troubleshooting

### Cannot connect to database
- Verify MySQL is running in XAMPP
- Check database credentials in `settings.php`
- Ensure database `upsabot_db` exists

### OpenAI API errors
- Verify API key is correct in `settings.php`
- Check API key has available credits
- Ensure API key has proper permissions

### 404 Errors
- Verify project folder name matches URL
- Check Apache is running
- Ensure .htaccess allows proper routing

### Profile pictures not uploading
- Check `home/profile/images/` folder exists
- Verify folder has write permissions
- Ensure upload size limits in php.ini are adequate

## 📞 Need Help?

Check the main [README.md](README.md) for detailed documentation or open an issue on GitHub.
