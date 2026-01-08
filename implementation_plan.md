# Implementation Plan: Migration to "Sovereign Static" Architecture (Astro + S3)

## 1. Executive Summary
**Goal:** Migrate the current dynamic PHP website (`bsl-lab.ru`) to a high-performance, cost-effective "Sovereign Static" architecture.
**Target Stack:** 
- **Core:** [Astro](https://astro.build) (Static Site Generator) - Chosen for its zero-JS-by-default performance and excellent HTML-first approach, perfect for replacing legacy PHP.
- **Hosting:** Beget S3 (Object Storage) - Extremely low cost (~40 RUB/mo) and high reliability.
- **CDN/DNS:** Yandex or Beget DNS.
- **CI/CD:** GitHub Actions - Automated building and deploying to S3 upon commit.
- **Compliance:** Full 152-FZ compliance (no personal data collection forms detected on current site).

## 2. Technical Architecture

### 2.1 Current vs. New
| Feature | Current (Legacy PHP) | New (Astro Static) |
|---------|----------------------|--------------------|
| **Rendering** | Server-Side (PHP) | Pre-rendered Static HTML |
| **Templating** | PHP `include()` | Astro Components (`.astro`) |
| **i18n** | `lang_config.php` (Session/GET) | Astro i18n Routing (`/ru/`, `/en/`) |
| **Assets** | Direct file access | Optimized/Bundled (Vite) |
| **Hosting** | Web Server (Apache/Nginx) | Object Storage (S3) |

### 2.2 Directory Structure (Proposed)
```
/
├── public/                  # Static assets (images, pdfs, robots.txt)
│   ├── images/
│   ├── files/
│   └── scripts/             # Legacy JS (moved here initially)
├── src/
│   ├── components/          # Reusable UI parts
│   │   ├── Navbar.astro     # was includes/navbar.php
│   │   ├── Footer.astro     # was includes/footer.php
│   │   ├── Seo.astro        # was includes/schema_org.php
│   │   └── ...
│   ├── layouts/
│   │   └── Layout.astro     # Main HTML shell
│   ├── pages/
│   │   ├── index.astro      # Landing page redirect
│   │   └── [lang]/          # Localized routes
│   │       ├── index.astro  # Home page
│   │       ├── about.astro
│   │       └── ...
│   ├── i18n/
│   │   ├── ui.ts            # UI Translations (was lang/*.php)
│   │   └── utils.ts         # Helper functions (t(), getLangFromUrl)
│   └── styles/
│       └── global.css       # Imported existing CSS
└── astro.config.mjs         # Configuration
```

## 3. Migration Strategy

### Phase 1: Foundation Setup
1.  **Initialize Astro:** Create a new empty Astro project.
2.  **Asset Migration:** Copy `images/`, `files/`, `plugins/`, and `js/` to the `public/` folder to maintain path compatibility initially.
3.  **Style Migration:** Copy `css/style.css` to `src/styles/` and import it globally. Ensure Bootstrap is loaded (via CDN or local file in `public/`).

### Phase 2: Logic & Component Migration
1.  **i18n System:**
    *   Convert `lang/ru.php` and `lang/en.php` arrays into a TypeScript/JSON object in `src/i18n/ui.ts`.
    *   Create a helper function `useTranslations(lang)` to replicate the PHP `t()` function.
2.  **Layouts & Components:**
    *   Create `Layout.astro` containing the `<head>` (meta tags, CSS links) and `<body>` structure.
    *   Convert `includes/navbar.php` and `includes/footer.php` to Astro components.
    *   Implement `Seo.astro` to handle the dynamic Schema.org JSON-LD generation.

### Phase 3: Page Migration
1.  **Route Structure:** Create the `[lang]` directory to handle `/ru/*` and `/en/*` routes.
2.  **Page Conversion:**
    *   Convert `index.php` -> `src/pages/[lang]/index.astro`
    *   Convert `about.php` -> `src/pages/[lang]/about.astro`
    *   ...and so on for all 9 pages.
3.  **Content Injection:** Replace PHP `<?= t('key') ?>` calls with Astro's `{t('key')}` syntax.

### Phase 4: Functionality & Scripts
1.  **Interactive Elements:**
    *   Ensure Swiper.js initializes correctly in the browser.
    *   Move `theme.js` logic into a `<script>` tag within `Layout.astro` or specific components.
2.  **Map Integration:** Ensure Yandex Maps iframe/script works in the static output (it should work without changes).

### Phase 5: SEO & Final Polish
1.  **Sitemap:** Configure `@astrojs/sitemap` to automatically generate `sitemap.xml` based on routes.
2.  **Robots.txt:** Ensure it points to the new sitemap location.
3.  **Redirects:** Setup a root `index.astro` to redirect users to their preferred language (or default to `/ru/`).

## 4. Deployment Pipeline
1.  **GitHub Repo:** Push the new Astro project to a GitHub repository.
2.  **S3 Bucket:** Create a bucket in Beget Object Storage (public access enabled).
3.  **GitHub Actions:** Create a workflow `.github/workflows/deploy.yml`:
    *   **Build:** `npm run build` (Generates `dist/` folder).
    *   **Deploy:** Use `rclone` or an S3 action to sync `dist/` to the Beget bucket.

## 5. Risk Assessment & Mitigation
| Risk | Probability | Mitigation |
|------|-------------|------------|
| **Broken Links** | Medium | Strict stricture mirroring + 404 page setup. |
| **SEO Drop** | Low | Preserve all meta tags, Schema.org data, and URL structure (using `cleanUrls`). |
| **Dynamic Features** | Low | Site audit confirmed no backend forms; all contact is via direct links. |

## 6. Next Steps
1.  Confirm this plan.
2.  Execute **Phase 1 (Foundation)** immediately.
