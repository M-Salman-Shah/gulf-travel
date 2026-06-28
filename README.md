# 🌍 Gulf Travel – Client & Visa Management Portal

A professional **Laravel** web application for managing clients, visas, and travel operations.  
Built with **Laravel 10+, Vite, MySQL, Composer, Git**, and modern frontend tooling.

---

## 📌 Features

- 🔐 Authentication (Login / Register with Free Trial)
- 🧑‍🤝‍🧑 Client & Visa Management
- 📂 Document Uploads & File Management
- 📊 Dashboard with Insights
- 🌐 Bootstrap 5 + Select2 + Vite for modern UI
- 📦 Role & Permission Management (Spatie)
- ⚡ Optimized for performance and scalability
- ✅ Optimized with **Vite bundler**
- ✅ Free trial option (14 days) for new users

---

## 🛠️ Tech Stack

- **Backend:** [Laravel](https://laravel.com/) 10+
- **Frontend:** [Bootstrap 5](https://getbootstrap.com/), [Select2](https://select2.org/), [Vite](https://vitejs.dev/)
- **Database:** [MySQL](https://www.mysql.com/)
- **Version Control:** [Git](https://git-scm.com/)
- **Dependency Manager:** [Composer](https://getcomposer.org/)
- **Runtime:** PHP 8.2+

---

## 📦 Requirements

Before running this project, make sure you have installed:

- [PHP 8.2+](https://www.php.net/)
- [Composer](https://getcomposer.org/)
- [Node.js 18+ & NPM](https://nodejs.org/)
- [MySQL 8+](https://www.mysql.com/)
- [Git](https://git-scm.com/)
- [Laravel 10+](https://laravel.com/)

## 🚀 Getting Started

```bash
### 1️⃣ Clone the Repository
git clone git@bitbucket.org:faisal4004/gulf-travel.git 
cd gulf-travel

# 2️⃣ Set Up the Environment
cp .env.example .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gulf_travel
DB_USERNAME=root
DB_PASSWORD=yourpassword
APP_URL=http://localhost:8001


# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Generate application key
php artisan key:generate

# Run database migrations
php artisan migrate

# Run database seeders
php artisan db:seed --class=DatabaseSeeder

# Start the development server  
php artisan serve

# Start Vite dev server
npm run dev

# For production build
npm run build
```     

---

## 📖 Version Control (Git Workflow)

```
# Create feature branch
git checkout -b feature/new-feature

# Create feature branch
git checkout -b feature/new-feature

# Create hotfix branch
git checkout -b hotfix/new-hotfix

# Create bug branch
git checkout -b bug/new-bug

# Stage changes
git add .

# Commit changes
git commit -m "Added new feature"

# Push branch
git push 

```
# gulf-travel
