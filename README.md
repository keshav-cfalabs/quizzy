# 🎯 Quizzy - Modern Quiz Management Platform

<p align="center">
  <img src="public/quizzy_banner.png" alt="Quizzy Banner" width="800">
</p>

<p align="center">
  <strong>A comprehensive, modern quiz management system built with Laravel and Vue.js</strong>
</p>

<p align="center">
  <a href="#features">Features</a> •
  <a href="#installation">Installation</a> •
  <a href="#usage">Usage</a> •
  <a href="#tech-stack">Tech Stack</a> •
  <a href="#screenshots">Screenshots</a>
</p>

---

## ✨ Features

### 🔐 **User Management**
- **Public Registration** - Users can sign up and create accounts
- **Secure Authentication** - Login/logout with session management
- **User Dashboard** - Personalized dashboard for quiz creators

### 📝 **Quiz Creation & Management**
- **Intuitive Quiz Builder** - Create quizzes with title, description, and time limits
- **Multiple Question Types**:
  - Multiple Choice Questions (MCQ)
  - True/False Questions
  - Descriptive/Essay Questions
- **Question Management** - Add, edit, delete, and reorder questions
- **Quiz Activation** - Control when quizzes are available to participants

### 🎮 **Enhanced Quiz Taking Experience**
- **Modern Interface** - Clean, responsive design
- **Question Navigation** - Jump to any question with visual progress indicators
- **Real-time Saving** - Answers saved automatically
- **Timer Integration** - Countdown timer for timed quizzes
- **Anti-Cheat Measures**:
  - Disabled copy/paste operations
  - Blocked developer tools (F12, Ctrl+Shift+I)
  - Disabled right-click context menu
  - Prevention of text selection
  - Auto-submit on browser/tab close

### 📊 **Advanced Analytics & Reporting**
- **Question-wise Analysis** - Detailed breakdown of each question's performance
- **Manual Marking** - Grade descriptive answers with custom scoring
- **Performance Metrics** - Score, percentage, correct answers tracking
- **Participant Management** - View all quiz attempts and results

### 🎨 **Modern UI/UX**
- **Responsive Design** - Works seamlessly on desktop, tablet, and mobile
- **Professional Interface** - Market-standard design with smooth animations
- **Dark/Light Theme Support** - Modern color schemes
- **Interactive Elements** - Hover effects, progress bars, and visual feedback

### 🔒 **Security Features**
- **User Isolation** - Users can only manage their own quizzes
- **Secure Quiz Taking** - Anti-cheat measures prevent cheating
- **Data Protection** - Secure handling of user data and quiz responses
- **Session Management** - Proper authentication and authorization

---

## 🚀 Installation

### Prerequisites
- PHP 8.1+
- Composer
- Node.js 16+
- MySQL/PostgreSQL
- Git

### Quick Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/quizzy.git
   cd quizzy
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=quizzy
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Build assets**
   ```bash
   npm run build
   ```

8. **Start the application**
   ```bash
   php artisan serve
   npm run dev
   ```

Visit `http://localhost:8000` to access Quizzy!

---

## 📖 Usage

### For Quiz Creators

1. **Register/Login** - Create an account or sign in
2. **Create Quiz** - Set title, description, and time limit
3. **Add Questions** - Create MCQ, True/False, or descriptive questions
4. **Activate Quiz** - Make quiz available to participants
5. **Share Link** - Distribute quiz URL to participants
6. **Monitor Results** - View attempts and analyze performance

### For Quiz Takers

1. **Access Quiz** - Click on shared quiz link
2. **Register** - Provide name and email to start
3. **Take Quiz** - Navigate through questions with progress tracking
4. **Submit** - Complete quiz with confirmation dialog
5. **View Results** - See score and completion status

### For Administrators

1. **Question Analysis** - Review each question's performance
2. **Manual Marking** - Grade descriptive answers
3. **Performance Tracking** - Monitor participant progress
4. **Data Export** - Generate reports and analytics

---

## 🛠 Tech Stack

### Backend
- **Laravel 10** - PHP framework for robust backend
- **MySQL** - Relational database for data storage
- **Inertia.js** - Modern monolith architecture

### Frontend
- **Vue.js 3** - Progressive JavaScript framework
- **Bootstrap 5** - Responsive CSS framework
- **Font Awesome** - Icon library
- **SweetAlert2** - Beautiful alert dialogs

### Development Tools
- **Vite** - Fast build tool and dev server
- **Composer** - PHP dependency manager
- **NPM** - Node.js package manager

---

## 📱 Screenshots

### Dashboard
![Dashboard](docs/screenshots/dashboard.png)

### Quiz Creation
![Quiz Creation](docs/screenshots/quiz-creation.png)

### Quiz Taking Interface
![Quiz Taking](docs/screenshots/quiz-taking.png)

### Question Analysis
![Analytics](docs/screenshots/analytics.png)

---

## 🔧 Configuration

### Anti-Cheat Settings
The system includes comprehensive anti-cheat measures that can be configured:

```javascript
// Disable copy/paste operations
// Disable developer tools
// Disable right-click menu
// Auto-submit on page leave
```

### Quiz Settings
- **Time Limits** - Set duration in minutes
- **Question Types** - Multiple choice, true/false, descriptive
- **Scoring** - Automatic and manual marking options
- **Access Control** - Public or restricted access

---

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 🆘 Support

If you encounter any issues or have questions:

1. Check the [Issues](https://github.com/yourusername/quizzy/issues) page
2. Create a new issue with detailed information
3. Contact support at support@quizzy.com

---

## 🎉 Acknowledgments

- Laravel community for the amazing framework
- Vue.js team for the reactive frontend framework
- Bootstrap team for the responsive CSS framework
- All contributors who helped make this project better

---

<p align="center">
  Made with ❤️ by the Quizzy Team
</p>

<p align="center">
  <a href="#top">⬆️ Back to Top</a>
</p>