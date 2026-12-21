# Interior Studio

A responsive interior design studio website built with WordPress and a custom WordPress Block Theme.

The project showcases an interior design studio's services, completed projects, and company information through a clean, modern interface.

## Features

- Custom WordPress Block Theme
- Responsive, mobile-first layout
- Custom post types for Projects and Services
- Custom taxonomies for project types and interior styles
- Project archive with taxonomy-based filtering
- Individual project and service pages
- Custom front page, About page, and Contact page
- Header and footer template parts
- Custom theme settings and styling with `theme.json`
- Contact form integration

## Technologies

- WordPress
- PHP
- HTML5
- CSS3
- WordPress Block Editor
- WordPress Theme.json
- DDEV
- Docker

## Theme Structure

```text
interior-studio/
├── assets/
│   └── css/
│       └── main.css
├── inc/
│   ├── contact-form.php
│   ├── post-types.php
│   ├── project-filters.php
│   ├── setup.php
│   └── taxonomies.php
├── parts/
│   ├── footer.html
│   └── header.html
├── patterns/
├── styles/
├── templates/
│   ├── archive-project.html
│   ├── archive-service.html
│   ├── front-page.html
│   ├── index.html
│   ├── page-about.html
│   ├── page-contact.html
│   ├── single-project.html
│   ├── single-service.html
│   ├── taxonomy-project_style.html
│   └── taxonomy-project_type.html
├── functions.php
├── style.css
└── theme.json
```

## Installation

1. Install WordPress.
2. Copy the `interior-studio` theme directory into:

   `wp-content/themes/`

3. Activate **Interior Studio** from the WordPress admin dashboard under **Appearance → Themes**.
4. Configure the required pages and website content.
5. Add projects and services through the WordPress admin dashboard.

## Development Environment

The project was developed locally using DDEV and Docker.

To start a local DDEV environment, configure a WordPress project and place the theme in its `wp-content/themes/` directory.

## Project Purpose

This project was created as part of a full-stack web development portfolio to demonstrate WordPress theme development, PHP, custom content types, taxonomy-based filtering, and responsive front-end implementation.

## License

This project is available for portfolio and educational purposes.
