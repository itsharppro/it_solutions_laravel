<div align="center">

# IT Solutions

**Company website for IT service providers – built and owned by ITSharpPRO (IT Pro Software Development)**

[![License: Proprietary](https://img.shields.io/badge/license-proprietary-B91C1C?style=for-the-badge)](LICENSE)
[![ITSharpPRO](https://img.shields.io/badge/ITSharpPRO-IT_Pro_Software_Development-1D88D0?style=for-the-badge)](https://itsharppro.com)
[![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)

</div>

> [!CAUTION]
> **Proprietary software – all rights reserved.** This repository is the property of **ITSharpPRO
> (IT Pro Software Development)** and **Andrii Voznesenskyi**. Viewing the code does **not** grant any licence:
> using, copying, modifying, hosting or distributing it requires written permission from ITSharpPRO.
> See [LICENSE](LICENSE). Requests: [info@itsharppro.com](mailto:info@itsharppro.com).

## About the project

**IT Solutions** is a Laravel website for IT solution companies and digital agencies, developed by
**ITSharpPRO – IT Pro Software Development** (founder and lead developer: **Andrii Voznesenskyi**,
[@SaintAngeLs](https://github.com/SaintAngeLs)).

It is built for IT service providers, software houses, SEO and marketing agencies, creative studios and
consulting firms. The front end is based on the "HighTech" template by [HTML Codex](https://htmlcodex.com)
(Creative Commons Attribution 4.0 – the "Designed By HTML Codex" credit in the footer is kept as the licence requires).

### Key features

- **9 pages**: Home, About, Services, Projects, Blog, Team, Testimonials, Contact and a 404 page.
- **Responsive design** for desktops, tablets and phones (Bootstrap 5, Sass).
- **Interactive elements**: animations, carousels, hover effects, sticky navigation, "back to top".
- **Dynamic navigation**: the active page is highlighted from the current route.
- **Laravel 11** back end: routing, Blade layouts and partials, ready for a contact form and CMS features.
- Google Fonts, Font Awesome and Bootstrap Icons; Google Maps on the contact page.

## Installation (authorised developers only)

1. Clone the repository:

    ```bash
    git clone https://github.com/itsharppro/it_solutions_laravel.git
    ```

2. Navigate to the project directory:

    ```bash
    cd it_solutions_laravel
    ```

3. Install the dependencies using Composer:

    ```bash
    composer install
    ```

4. Copy the `.env.example` file to `.env`:

    ```bash
    cp .env.example .env
    ```

5. Generate the application key:

    ```bash
    php artisan key:generate
    ```

6. Run the database migrations:

    ```bash
    php artisan migrate
    ```

7. Start the local development server:

    ```bash
    php artisan serve
    ```

## Preview of Pages

Here are some previews of the main pages of the application:

### Home Page

![Home Page](public/page/page_1.png)

### About Page

![About Page](public/page/page_2.png)

### Services Page

![Services Page](public/page/page_3.png)

### Projects Page

![Projects Page](public/page/page_4.png)

### Blog Page

![Blog Page](public/page/page_5.png)

### Team Page

![Team Page](public/page/page_6.png)

### Testimonials Page

![Testimonials Page](public/page/page_7.png)

### Contact Page

![Contact Page](public/page/page_8.png)

## Deployment

For deployment, ensure that you configure your `.env` file with the correct settings for your database, caching, and mail services.

## Preview

| Home | About | Services | Projects |
|---|---|---|---|
| ![Home](public/page/page_1.png) | ![About](public/page/page_2.png) | ![Services](public/page/page_3.png) | ![Projects](public/page/page_4.png) |

| Blog | Team | Testimonials | Contact |
|---|---|---|---|
| ![Blog](public/page/page_5.png) | ![Team](public/page/page_6.png) | ![Testimonials](public/page/page_7.png) | ![Contact](public/page/page_8.png) |

## Deployment

Configure `.env` (database, cache, mail) on the target server. Deployments are performed only by ITSharpPRO
or under a written agreement with ITSharpPRO.

## Authors and ownership

| | |
|---|---|
| **Owner** | ITSharpPRO – IT Pro Software Development · [itsharppro.com](https://itsharppro.com) · [info@itsharppro.com](mailto:info@itsharppro.com) |
| **Author** | Andrii Voznesenskyi · [@SaintAngeLs](https://github.com/SaintAngeLs) · [voznesenskijandrej5@gmail.com](mailto:voznesenskijandrej5@gmail.com) |
| **Organisation** | [github.com/itsharppro](https://github.com/itsharppro) |

Full list: [AUTHORS.md](AUTHORS.md).

## License

**Proprietary – © 2024–2026 ITSharpPRO (IT Pro Software Development) and Andrii Voznesenskyi. All rights reserved.**

- Application code, configuration, documentation and all modifications: [proprietary licence](LICENSE).
- Third-party components keep their own licences – Laravel (MIT), Bootstrap (MIT), the HTML Codex template
  (CC BY 4.0, [licence text](licenses/HTML-CODEX-TEMPLATE-LICENSE.txt)) and others: [THIRD_PARTY_NOTICES.md](THIRD_PARTY_NOTICES.md).

For licensing, partnership or permission requests contact **[info@itsharppro.com](mailto:info@itsharppro.com)**.
