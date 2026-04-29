# FlowLedger

FlowLedger is a PHP-centered product showcase built to publish cleanly on GitHub Pages while preserving a real local PHP/MySQL demo path in the same repository.

## Repository structure

- `site/`: polished static showcase for GitHub Pages.
- `backend/`: cleaned PHP backend demo, SQL schema, and workflow notes.
- `legacy/`: original imported coursework files preserved as raw source material.
- `index.html`: root redirect into the public showcase.

## Public deploy

GitHub Pages cannot execute PHP, so the public site is intentionally static. It presents:

- the product story,
- the PHP workflows,
- the future backend API contract,
- and curated source excerpts from the cleaned local backend.

Publish the repository with the root as the Pages source and visitors will land on `site/index.html` through the redirect in `index.html`.

## Local PHP/MySQL demo

1. Import `backend/sql/schema.sql` into a local MySQL instance.
2. Update the placeholders in `backend/config.php`.
3. Serve `backend/` through XAMPP, MAMP, Laragon, or `php -S localhost:8000 -t backend`.
4. Open `backend/index.php` through that local server.

## Why this structure exists

The original repository mixed a simple bookstore site with several classroom PHP exercises. The current version separates those concerns:

- `site/` is presentable to the public.
- `backend/` shows a coherent PHP implementation path.
- `legacy/` keeps the old exercises available without letting them define the project.

## License

This project is licensed under the [MIT License](LICENSE). 
<br><br> Copyright (c) 2026 <br>
<img src="name-geo3.avif" alt="Logo" width="600"/>  <br> <br>
[![License](https://img.shields.io/github/license/vermashaurya/ai-math-logic)](LICENSE) <br>
Feel free to take inspiration. <br>Happy Coding!