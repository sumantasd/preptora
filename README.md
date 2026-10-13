# PREPTORA — Premium Home Appliances Website
**Brand Tagline**: *Smart Living. Pure Living.*  
**Specialization**: Kitchen Chimneys & Multi-Stage RO Water Purifiers

---

## 1. Project Overview
PREPTORA is a high-end, responsive e-commerce storefront and brand portal designed for premium Indian modular kitchen appliances. Built with Laravel 12, Vite, Tailwind CSS, and Vanilla JavaScript, it offers high-contrast dark/gold luxury aesthetics for Kitchen Chimneys and crystal-blue purity aesthetics for RO Water Purifiers.

### Core Modules
- **Two-Level Responsive Navigation**: Sticky desktop header with utility bar (Warranty, Dealer, Service, Brochure) and mobile off-canvas drawer.
- **Three Hero Slides Carousel**: Exactly three slides (1: All Products, 2: Kitchen Chimney, 3: RO Water Purifier) with smooth autoplay, pause on hover, pagination dots, arrow navigation, and mobile touch swiping.
- **Brand Benefits Strip**: Highlighting verified values (100% Copper Motors, High Suction, Multi-Stage Filtration, PAN-India Network).
- **Product Catalogues**: Dynamic category listings (`/products`, `/products/kitchen-chimney`, `/products/ro-water-purifier`) with model search, category filters, and sorting.
- **Product Detail Pages**: Dynamic specifications table, dimension breakdowns, warranty badges, photo gallery, and enquiry triggers.
- **Side-by-Side Product Comparison**: Category-filtered comparison matrix (`/compare`) with sticky headers and scrollable specifications.
- **Dealership Application Portal**: `/dealer-enquiry` with full multi-field submission and admin review pipeline.
- **Customer Support & Service Hub**: `/support`, `/support/service-request` (with auto-generated ticket numbers like `#PRP-SR-1001`), `/support/warranty`, `/support/spare-parts`, and `/faqs`.
- **Blog & Buying Guides**: Educational guides on chimney suction sizing and RO/UV/UF filtration technologies.
- **Lead Generation**: Quick AJAX/Modal enquiry form and direct WhatsApp consultation action button.
- **SEO & Discoverability**: Dynamic XML sitemap (`/sitemap.xml`), `robots.txt`, JSON-LD Brand schema markup, and meta tags.
- **Secure Custom Admin Panel**: Role-protected backend (`/admin`) for full management of products, categories, specifications, hero slides, inquiries, dealer applications, service requests, blog posts, FAQs, and site settings.

---

## 2. Design System & Brand Palette

| Color Name | Hex Code | Purpose |
|---|---|---|
| **Deep Navy** | `#06182B` | Header, Hero backgrounds, Footer, Brand dominance |
| **Dark Blue** | `#0A2743` | Card backgrounds, Surface elevation, Secondary buttons |
| **Metallic Gold** | `#E8AE2A` | Accents, Chimney highlights, CTA buttons, Badges |
| **Premium Black** | `#101418` | Chimney theme backdrops, High-contrast headers |
| **Pure White** | `#FFFFFF` | Body surfaces, Clean card backgrounds |
| **Light Grey** | `#F5F7FA` | Section backgrounds, Divider lines |
| **Text Charcoal** | `#19283A` | Body typography, Readable high-contrast text |
| **Water Blue Accent** | `#168DD4` | RO Purifier highlights, Purity badges |

**Typography**: Google Fonts `Outfit` (Headings) and `Plus Jakarta Sans` (Body).

---

## 3. Environment & Prerequisites
- **PHP**: 8.2 or higher (Extensions: `pdo_mysql`, `curl`, `mbstring`, `openssl`, `fileinfo`)
- **Composer**: 2.x
- **Node.js**: v18+ & **npm**: 9+
- **MySQL Database**: 8.0+ or MariaDB 10.4+

---

## 4. Setup & Installation

### Step 1: Clone or Open Workspace
```bash
cd c:/Projects/Preptora
```

### Step 2: Install PHP & Node Dependencies
```bash
composer install
npm install
```

### Step 3: Configure Environment Variables
Copy `.env.example` to `.env` (if not already done) and configure your MySQL database credentials:
```ini
APP_NAME="PREPTORA"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=preptora
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

### Step 4: Run Database Migrations & Seeders
```bash
php artisan migrate --seed
```
*This seeds the default admin user, initial product categories, the 3 homepage hero slides, 6 demonstration appliances with full specifications, FAQs, and initial blog guides.*

### Step 5: Build Frontend Assets
```bash
npm run build
```
*(Or run `npm run dev` for local development hot reload).*

### Step 6: Start Local Development Server
```bash
php artisan serve --port=8000
```
Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your browser.

---

## 5. Admin Authentication & Management
- **Admin Login URL**: `http://127.0.0.1:8000/admin/login`
- **Initial Dev Seed Account**: `admin@preptora.com` (configurable via `ADMIN_PASSWORD` environment variable in production)
- *Note: Demo credentials are strictly hidden from the login UI for production security. Manage credentials securely and change passwords via `/admin/profile`.*

### Admin Features Available:
1. **Dashboard (`/admin`)**: Key metrics, quick shortcuts, recent service requests, dealer applications, and active products.
2. **Category Management (`/admin/categories`)**: Manage categories (Kitchen Chimney, RO Water Purifier), descriptions, and icons.
3. **Product Management (`/admin/products`)**: Create, edit, publish/unpublish products, manage MRP, discounted prices, specifications, and badge labels.
4. **Hero Slides (`/admin/slides`)**: Reorder, toggle active state, modify headlines, subheadings, and CTA links for the homepage carousel.
5. **Customer Enquiries (`/admin/enquiries`)**: Review customer inquiries with status tracking (new, contacted, in_progress, closed).
6. **Dealer Applications (`/admin/dealer-applications`)**: Evaluate incoming franchise/dealer applications.
7. **Service Requests (`/admin/service-requests`)**: Manage maintenance and warranty tickets with tracking numbers.
8. **Blog & Guides (`/admin/blogs`)**: Publish buying advice, chimney sizing guides, and filter care tips.
9. **FAQs (`/admin/faqs`)**: Manage question-and-answer accordions for customer self-service.
10. **Website Settings (`/admin/settings`)**: Update official phone numbers, email addresses, WhatsApp numbers, PAN-India warranty info, and social links.
11. **Profile (`/admin/profile`)**: Update admin name, email, and password.

---

## 6. Public Routes Reference

| URL Path | Purpose |
|---|---|
| `/` | Homepage with 3-Slide Carousel, Benefits, Category Cards, Featured Products, Guides |
| `/about` | Brand Story, Heritage, Manufacturing Excellence |
| `/products` | Complete Product Catalogue with Category & Keyword Filters |
| `/products/kitchen-chimney` | Kitchen Chimneys Category Listing |
| `/products/ro-water-purifier` | RO Water Purifiers Category Listing |
| `/product/{slug}` | Detailed Product Specification, Gallery & Enquiry |
| `/compare` | Side-by-Side Appliance Comparison Matrix |
| `/dealer-enquiry` | Dealership and Channel Partner Application Form |
| `/support` | Customer Support Hub |
| `/support/service-request` | Warranty Service & Installation Booking |
| `/support/warranty` | Warranty Terms & Motor Protection Policies |
| `/support/spare-parts` | Genuine Filters, Motors & Spares Request |
| `/support/brochures` | Product Catalogs & Specification Sheets |
| `/faqs` | Frequently Asked Questions |
| `/blog` | Appliance Buying Guides & Knowledge Base |
| `/blog/{slug}` | In-Depth Guide & Tips Article |
| `/contact` | Corporate Office, Contact Details, Direct Enquiry |
| `/sitemap.xml` | Search Engine XML Sitemap |
| `/robots.txt` | Crawler Directives |

---

## 7. Automated Testing & Verification
Execute the test suite with PHPUnit / Pest:
```bash
php artisan test
```
All feature and unit tests run against in-memory SQLite and verify:
- Public Homepage Status & Branding
- Product Catalogues & Filtering
- Individual Product Detail Rendering
- Customer Enquiry Submission & DB Persistence
- Secure Admin Authentication & Authorization
