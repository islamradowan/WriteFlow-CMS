# WriteFlow CMS

A modern, role-based Content Management System built with Laravel and Vue.js, featuring a clean "Swiss Tech" design aesthetic.

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![Laravel](https://img.shields.io/badge/Laravel-11.x-red.svg)
![Vue.js](https://img.shields.io/badge/Vue.js-3.x-green.svg)

## 📋 Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [User Roles & Permissions](#user-roles--permissions)
- [API Documentation](#api-documentation)
- [Project Structure](#project-structure)
- [Contributing](#contributing)
- [License](#license)

## ✨ Features

### Content Management

- **Posts**: Create, edit, and publish blog posts with rich text editor (TipTap)
- **Categories & Tags**: Organize content with hierarchical categories and flexible tagging
- **Media Library**: Upload and manage images with Laravel storage integration
- **Comments System**: Nested comments with moderation capabilities
- **Search & Filtering**: Advanced search and filtering across all content types

### User Management

- **Role-Based Access Control (RBAC)**: Three distinct user roles with granular permissions
- **Authentication**: Secure authentication using Laravel Sanctum
- **User Profiles**: Self-service profile management

### Design & UX

- **Swiss Tech Aesthetic**: Clean, minimalist design with bold typography
- **Responsive Design**: Fully responsive across all devices
- **Dark Mode Support**: Built-in dark mode for better accessibility
- **Loading Animations**: Smooth transitions and loading states throughout
- **Interactive Elements**: Hover effects, click animations, and visual feedback

## 🛠 Tech Stack

### Backend

- **Framework**: Laravel 11.x
- **Database**: MySQL/PostgreSQL
- **Authentication**: Laravel Sanctum
- **API**: RESTful API architecture
- **Storage**: Laravel File Storage

### Frontend

- **Framework**: Vue.js 3 (Composition API)
- **State Management**: Pinia
- **Routing**: Vue Router
- **Styling**: Tailwind CSS 4.x
- **HTTP Client**: Axios
- **Rich Text Editor**: TipTap
- **Markdown**: markdown-it

### Development Tools

- **Build Tool**: Vite
- **Package Manager**: npm/Composer
- **Version Control**: Git

## 📦 Prerequisites

Before you begin, ensure you have the following installed:

- **PHP**: >= 8.2
- **Composer**: >= 2.0
- **Node.js**: >= 18.x
- **npm**: >= 9.x
- **MySQL**: >= 8.0 or PostgreSQL >= 13
- **Git**: Latest version

## 🚀 Installation

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/writeflow-cms.git
cd writeflow-cms
```

### 2. Backend Setup (Laravel API)

```bash
cd writeflow-api

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure your database in .env file
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=writeflow
# DB_USERNAME=root
# DB_PASSWORD=

# Run migrations
php artisan migrate

# Seed database with sample data (optional)
php artisan db:seed

# Create storage symlink
php artisan storage:link

# Start the development server
php artisan serve
```

The API will be available at `http://localhost:8000`

### 3. Frontend Setup (Vue.js)

```bash
cd ../writeflow-frontend

# Install Node dependencies
npm install

# Copy environment file
cp .env.example .env

# Configure API URL in .env
# VITE_API_BASE_URL=http://localhost:8000/api/v1

# Start the development server
npm run dev
```

The frontend will be available at `http://localhost:5173`

## ⚙️ Configuration

### Environment Variables

#### Backend (.env)

```env
APP_NAME=WriteFlow
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=writeflow
DB_USERNAME=root
DB_PASSWORD=

SANCTUM_STATEFUL_DOMAINS=localhost:5173
SESSION_DOMAIN=localhost
```

#### Frontend (.env)

```env
VITE_API_BASE_URL=http://localhost:8000/api/v1
```

### Database Seeding

The project includes seeders for quick setup:

```bash
# Seed all data
php artisan db:seed

# Seed specific seeders
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=CategorySeeder
php artisan db:seed --class=PostSeeder
```

**Default Admin Credentials:**

- Email: `admin@writeflow.com`
- Password: `password`

## 📖 Usage

### Accessing the Application

1. **Public Site**: Navigate to `http://localhost:5173`
2. **Admin Dashboard**: Navigate to `http://localhost:5173/admin/dashboard`
3. **Login**: Navigate to `http://localhost:5173/login`

### Creating Your First Post

1. Log in with admin credentials
2. Navigate to **Dashboard** → **Posts** → **New Post**
3. Fill in the post details:
   - Title
   - Body (using the rich text editor)
   - Category
   - Tags
   - Featured Image (optional)
   - Status (draft/published)
4. Click **Publish**

### Managing Users

1. Navigate to **Dashboard** → **Users**
2. Click **Add User**
3. Fill in user details and assign a role
4. Click **Create User**

### Moderating Comments

1. Navigate to **Dashboard** → **Comments**
2. Filter by status (Pending/Approved/Spam)
3. Use action buttons to:
   - Approve comments
   - Mark as spam
   - Delete comments

## 👥 User Roles & Permissions

### Admin

**Full system access**

- ✅ Manage all posts, categories, tags, and media
- ✅ Manage all users
- ✅ Moderate all comments
- ✅ Access all admin features

### Editor

**Content creation and management**

- ✅ Create, edit, and delete **own** posts
- ✅ Create, edit, and delete **own** categories and tags
- ✅ Upload and manage **own** media
- ✅ Moderate **own** comments
- ✅ Manage own profile
- ❌ Cannot manage users
- ❌ Cannot edit others' content

### Viewer

**Read-only with limited interaction**

- ✅ View published content
- ✅ Leave comments on posts
- ✅ Manage **own** comments
- ✅ Manage own profile
- ❌ Cannot access admin dashboard (except for own comments)
- ❌ Cannot create or edit content

## 📡 API Documentation

### Authentication

#### Login

```http
POST /api/v1/auth/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password"
}
```

#### Logout

```http
POST /api/v1/auth/logout
Authorization: Bearer {token}
```

#### Get Current User

```http
GET /api/v1/auth/user
Authorization: Bearer {token}
```

### Posts

#### List Posts

```http
GET /api/v1/posts?page=1&category_slug=tech&tag_slug=vue
```

#### Get Single Post

```http
GET /api/v1/posts/{id_or_slug}
```

#### Create Post (Authenticated)

```http
POST /api/v1/posts
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "My Post",
  "body": "<p>Content here</p>",
  "excerpt": "Short description",
  "category_id": 1,
  "tags": [1, 2, 3],
  "status": "published",
  "featured_image": "path/to/image.jpg"
}
```

#### Update Post (Authenticated)

```http
PUT /api/v1/posts/{id}
Authorization: Bearer {token}
```

#### Delete Post (Authenticated)

```http
DELETE /api/v1/posts/{id}
Authorization: Bearer {token}
```

### Comments

#### List Comments for Post

```http
GET /api/v1/posts/{postId}/comments
```

#### Create Comment

```http
POST /api/v1/comments
Content-Type: application/json

{
  "post_id": 1,
  "body": "Great post!",
  "parent_id": null,
  "author_name": "John Doe",  // For guests
  "author_email": "john@example.com"  // For guests
}
```

#### Moderate Comments (Authenticated)

```http
GET /api/v1/comments/moderate?status=pending
Authorization: Bearer {token}
```

#### Update Comment Status (Authenticated)

```http
PUT /api/v1/comments/{id}/status
Authorization: Bearer {token}
Content-Type: application/json

{
  "status": "approved"  // approved, pending, spam
}
```

### Categories & Tags

#### List Categories

```http
GET /api/v1/categories
```

#### Create Category (Authenticated)

```http
POST /api/v1/categories
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Technology",
  "description": "Tech-related posts"
}
```

#### List Tags

```http
GET /api/v1/tags
```

### Media

#### Upload Media (Authenticated)

```http
POST /api/v1/media
Authorization: Bearer {token}
Content-Type: multipart/form-data

file: [binary]
alt_text: "Image description"
```

## 📁 Project Structure

```
writeflow-cms/
├── writeflow-api/              # Laravel Backend
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   └── Api/V1/    # API Controllers
│   │   │   └── Requests/      # Form Requests
│   │   └── Models/            # Eloquent Models
│   ├── database/
│   │   ├── migrations/        # Database Migrations
│   │   └── seeders/           # Database Seeders
│   ├── routes/
│   │   └── api.php           # API Routes
│   └── storage/              # File Storage
│
├── writeflow-frontend/         # Vue.js Frontend
│   ├── src/
│   │   ├── components/        # Reusable Components
│   │   ├── layouts/          # Layout Components
│   │   ├── pages/            # Page Components
│   │   │   ├── Admin/        # Admin Pages
│   │   │   ├── Home.vue      # Public Homepage
│   │   │   ├── Post.vue      # Single Post View
│   │   │   └── Login.vue     # Login Page
│   │   ├── router/           # Vue Router
│   │   ├── services/         # API Services
│   │   ├── stores/           # Pinia Stores
│   │   └── style.css         # Global Styles
│   └── public/               # Static Assets
│
└── README.md                  # This file
```

## 🎨 Design System

### Colors

- **Primary**: Violet (#7C3AED)
- **Secondary**: Indigo (#4F46E5)
- **Background**: White (#FFFFFF)
- **Text**: Slate (#0F172A)
- **Accent**: Black (#000000)

### Typography

- **Font Family**: System UI Stack
- **Headings**: Bold, Tight Tracking
- **Body**: Regular, Relaxed Leading

### Components

All components follow the "Swiss Tech" design principles:

- Minimal shadows
- High contrast
- Clean grid lines
- Bold typography
- Purposeful whitespace

## 🧪 Testing

### Backend Tests

```bash
cd writeflow-api
php artisan test
```

### Frontend Tests

```bash
cd writeflow-frontend
npm run test
```

## 🚢 Deployment

### Production Build

#### Backend

```bash
cd writeflow-api

# Optimize for production
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### Frontend

```bash
cd writeflow-frontend

# Build for production
npm run build

# The dist/ folder contains the production-ready files
```

### Environment Setup

1. Set `APP_ENV=production` in backend `.env`
2. Set `APP_DEBUG=false` in backend `.env`
3. Configure proper database credentials
4. Set up SSL certificates
5. Configure CORS settings
6. Set up proper file permissions

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Coding Standards

- Follow PSR-12 for PHP code
- Use ESLint for JavaScript/Vue code
- Write meaningful commit messages
- Add tests for new features

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- Laravel Framework
- Vue.js Team
- Tailwind CSS
- TipTap Editor
- All contributors and supporters

## 📧 Contact

For questions or support, please open an issue on GitHub.

---

**Built with ❤️ using Laravel and Vue.js**
