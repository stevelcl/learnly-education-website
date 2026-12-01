# Learnly — Educational Learning Platform

**A full-stack educational website that brings course materials, learning progress, student discussions, and an academic bookstore together in one place.**

**Tech stack:** PHP · MySQL · HTML · CSS · JavaScript · PDO

## Overview

Students often use separate tools to find learning materials, discuss questions, track their studies, and purchase academic books. Learnly is an educational web application prototype designed to bring these workflows into one responsive platform.

The project includes both student-facing features and an administration interface. It was built to practise full-stack development, relational database design, authentication, and application deployment.

## Features

| Area | What Learnly supports |
| --- | --- |
| **Courses & resources** | Browse courses and access notes, video links, and quiz content. |
| **Student accounts** | Register, sign in, use a personal dashboard, and save courses. |
| **Learning progress** | Track course progress and saved learning resources. |
| **Discussion forum** | Post questions, reply to discussions, and moderate content. |
| **Academic bookstore** | Browse and search books, manage a cart, and view order history. |
| **Administration** | Manage courses, books, users, orders, and forum content. |

> **Project scope:** Learnly is an academic prototype. Bookstore checkout records a `processing` order; it does **not** charge a card or process real payments.

## How it works

```text
Student / Administrator
         |
         v
Responsive browser interface (HTML, CSS, JavaScript)
         |
         v
PHP application (pages, sessions, forms, access checks)
         |
         v
PDO prepared statements
         |
         v
MySQL database
```

The relational database stores accounts, courses, learning resources, progress, forum discussions, books, and orders. Foreign keys link related records—for example, replies to posts and order items to orders.

### Cloud deployment

The application is built with a PHP/MySQL stack and includes configuration for **Azure Database for MySQL** with TLS options. It can be hosted on a PHP-capable server, including a cloud virtual machine. The public repository contains application code and a configuration template, **not** production credentials or proof of a currently running deployment.

## Technical implementation

- **Authentication and access control:** PHP sessions, password hashing, authentication checks, and administrator/moderator role checks.
- **Database operations:** MySQL accessed through PDO prepared statements, with tables for student activity, course resources, discussions, inventory, and purchases.
- **Request protection:** CSRF validation for state-changing forms, session regeneration after authentication, server-side input validation, and escaped output.
- **Storefront workflows:** Session/account-based cart handling, stock validation, order records, and purchase history.
- **Responsive interface:** Adaptable navigation and layouts for desktop and smaller screens.

## Project structure

```text
assets/            CSS, JavaScript, images, and branding
includes/          Shared application, database, auth, and security helpers
database/          Database schema and seed content
docs/              Design and implementation notes
admin-*.php        Administration and moderation pages
courses.php        Course catalogue
forum.php          Discussion forum
bookstore.php      Book catalogue
cart.php           Shopping cart
checkout.php       Simulated checkout
config.example.php Configuration template
```

## Security and limitations

Learnly includes password hashing, prepared statements, CSRF checks, access controls, and safer session handling. These measures reduce common risks but **do not constitute a production security audit**.

Before any public production deployment, additional work would include HTTPS enforcement, authentication rate limiting, reliable transactional email, database backups, monitoring, and security testing. A real bookstore would also require a payment provider; this prototype does not accept real payments.

The quiz content currently displays answers through expandable sections rather than recording scored quiz attempts.

## Future improvements

- Add scored quizzes with attempt history and feedback.
- Introduce richer learning analytics and progress visualisations.
- Expand audit logging and administrative moderation tools.
- Add automated tests and a repeatable deployment pipeline.

## Documentation

Read the [implementation and design notes](docs/documentation.md) for database relationships, student workflows, security decisions, and current limitations.

---

**Project type:** Educational full-stack web application prototype  
**Repository:** [stevelcl/learnly-education-website](https://github.com/stevelcl/learnly-education-website)
