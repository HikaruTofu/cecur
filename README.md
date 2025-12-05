# CECUR - Center for Climate and Urban Resilience

A Laravel-based website for managing CECUR (Center for Climate and Urban Resilience) content, including team members, projects, news, events, media coverage, partners, and contact management.

## About CECUR

**CECUR** (Center for Climate and Urban Resilience) is a leading global research center focused on urban resilience. Our mission includes:

- Research on global challenges and urban resilience focusing on gender equality and inclusivity
- Cooperate and collaborate with the global network on promoting local initiatives and best practices
- Enhance cities' capacity and civic participation to respond to pressing urban challenges
- Advocate better policies on pressing urban issues in the region
- Promote urban resiliency through public space and nature-based solutions

## Technology Stack

- **Backend:** Laravel 8+ (PHP)
- **Database:** MySQL
- **Frontend:** Bootstrap 5, Blade Templates
- **Image Processing:** Intervention Image
- **Icons:** Bootstrap Icons
- **Animations:** AOS (Animate On Scroll)

## Features

### Admin Dashboard
- **User Management:** Authentication and user profiles
- **Team/Brand Management:** CRUD operations for team members
- **Project Management:** Full CRUD for research projects
- **News & Events Management:** News, Blog, Events, and Media coverage
- **Partners Management:** Partner logos and information
- **Sliders Management:** Homepage hero sliders
- **HomeAbout Management:** Vision, Mission, and Story content
- **Contact Management:** Contact information and message inbox
- **Statistics Management:** Key statistics display

### Frontend
- Modern, responsive design with V2 aesthetic
- Homepage with hero slider
- About page (Vision, Mission, Story)
- Team page
- Projects showcase
- News, Blog, Events, and Media sections
- Partners page
- Contact page

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd cecur.id
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   - Update `.env` with your database credentials
   - Run migrations:
     ```bash
     php artisan migrate
     ```

5. **Seed initial data (optional)**
   ```bash
   php artisan db:seed --class=HomeAboutSeeder
   ```

6. **Storage link**
   ```bash
   php artisan storage:link
   ```

7. **Run development server**
   ```bash
   php artisan serve
   ```

## Project Structure

```
cecur.id/
├── app/
│   ├── Http/Controllers/     # Application controllers
│   └── Models/               # Eloquent models
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/             # Database seeders
├── public/
│   ├── frontend/             # Frontend assets
│   └── images/               # Uploaded images
├── resources/
│   └── views/                # Blade templates
│       ├── admin/            # Admin dashboard views
│       ├── layouts/          # Layout templates
│       └── pages/            # Frontend pages
└── routes/
    └── web/                  # Web routes
```

## Key Features & Fixes

### Recent Updates (V2 Migration)
- ✅ Fixed HomeAbout CRUD (Vision, Mission, Story management)
- ✅ Fixed Team/Brand CRUD (desc field nullable)
- ✅ Fixed Project CRUD operations
- ✅ Fixed Contact form submission and message display
- ✅ Fixed Event and Media view paths
- ✅ Replaced legacy data with V2 content
- ✅ Updated logo implementation in navbar/header

## Database Schema

Key tables:
- `brands` - Team members
- `home_abouts` - Vision, Mission, Story content
- `projects` - Research projects
- `news` - News, Blog, Events, Media content
- `multipics` - Partner logos
- `sliders` - Homepage sliders
- `contact_forms` - Contact messages
- `contacts` - Contact information

## Admin Access

Access the admin dashboard at `/admin` (or configured route).

Default admin credentials should be set up through database seeding or manual creation.

## Development

### Running Tests
```bash
php artisan test
```

### Compiling Assets
```bash
npm run dev
# or for production
npm run build
```

## Contributing

1. Create a feature branch
2. Make your changes
3. Test thoroughly
4. Submit a pull request

## License

Copyright © 2024 CECUR - Center for Climate and Urban Resilience. All rights reserved.

## Contact

- **Website:** [cecur.id](https://cecur.id)
- **Email:** info@cecur.id
- **Social Media:**
  - Twitter: [@CeCUR_ID](https://x.com/CeCUR_ID)
  - Instagram: [@cecur_id](https://www.instagram.com/cecur_id)
  - LinkedIn: [CECUR Indonesia](https://id.linkedin.com/company/cecur-indonesia)

---

**Note:** This application was migrated from a subdirectory (`/v2-redesign`) to the application root. All CRUD operations have been tested and verified for stability.
