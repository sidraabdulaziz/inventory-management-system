<h1 align="center">Stockroom</h1>
<p align="center"><strong>Multi-Warehouse Inventory Management System</strong></p>
<p align="center">Laravel · PHP · MySQL · Inventory Operations</p>
<p align="center"><a href="docs/ARCHITECTURE.md">Architecture</a> · <a href="app/Services/Inventory.php">Transaction Service</a> · <a href="preview.html">Preview Source</a></p>

---

## Project Overview

Stockroom is a single-organization inventory management portfolio project focused on multi-location balances, purchasing, stock movement traceability and transactional business logic. The workspace connects operational decisions to a relational data model and a responsive administrative interface.

## Interface Preview

[![Stockroom dashboard](screenshots/dashboard.png)](screenshots/dashboard.png)

| Stock levels | Purchase orders |
| :---: | :---: |
| [![Stock levels](screenshots/stock.png)](screenshots/stock.png) | [![Purchases](screenshots/purchases.png)](screenshots/purchases.png) |

[Mobile dashboard](screenshots/mobile.png) · [Stock operations](screenshots/operations.png)

The screenshots and `preview.html` are generated from the application workspace using illustrative data. Navigation, filters, charts and CSV export work in the static preview. Database writes are disabled until the Laravel application is installed.

## Operational Modules

| Module | Implementation |
| :--- | :--- |
| Overview | Current-cost inventory valuation, unit count, low stock, open purchases |
| Stock levels | Per-warehouse product balances, SKU search, location and reorder filters |
| Transfers | Paired movement entries and atomic source/destination updates |
| Stock issues | Outgoing stock with insufficient-balance protection |
| Adjustments | Owner-only signed corrections with required reason |
| Purchase orders | Supplier, product, receiving warehouse and ordered quantity |
| Receiving | Partial receipts, outstanding quantity validation and stock updates |
| Movement history | Signed changes, resulting balances, actor IDs and references |
| Catalog | Product, warehouse and supplier creation |
| Analytics | Seven-day receipts/issues and warehouse distribution, CSV export |

## Application Architecture

```mermaid
flowchart TD
    A[Responsive workspace] --> B[Laravel routes and middleware]
    B --> C[Validation and controllers]
    C --> D[Stock transaction service]
    D --> E[(MySQL / InnoDB)]
    C --> F[Reporting queries]
    F --> E
```

The inventory service locks balance rows, validates quantities, updates stock and records movements within database transactions. Transfer entries share a reference, and the receiving workflow updates the purchase order and its inventory together. The composite stock key prevents duplicate balances for a product-location pair.

## Access Control

| Operation | Owner | Staff |
| :--- | :---: | :---: |
| View stock, analytics and history | Yes | Yes |
| Transfer, issue and receive | Yes | Yes |
| Create purchase orders | Yes | No |
| Create catalog records | Yes | No |
| Adjust stock | Yes | No |

Accounts are provisioned through a CLI command. Laravel session authentication, CSRF protection, request validation and server-side role checks protect the operational routes.

## Repository Structure

| Resource | Responsibility |
| :--- | :--- |
| [app/Services/Inventory.php](app/Services/Inventory.php) | Transactional stock movement and receiving |
| [app/Services/StockRules.php](app/Services/StockRules.php) | Quantity and balance invariants |
| [app/Http/Controllers](app/Http/Controllers) | Request validation, reporting and routing actions |
| [database/migrations](database/migrations) | Relational schema |
| [resources/views](resources/views) | Workspace and authentication views |
| [public](public) | Application entry point and interface assets |
| [tests](tests) | Domain checks and preview generator |
| [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) | Design decisions and operational scope |

## Getting Started

Requirements: PHP 8.4 (64-bit), Composer, MySQL 8 with InnoDB, PDO MySQL and Laravel-required PHP extensions.

Clone and install:

```bash
git clone https://github.com/sidraabdulaziz/inventory-management-system.git
cd inventory-management-system
composer install
```

Copy `.env.example` to `.env` (`copy .env.example .env` in Windows Command Prompt). Create a dedicated empty MySQL database named `stockroom_inventory` and configure its credentials in `.env`.

```bash
php artisan key:generate
php artisan migrate
php artisan inventory:user owner@example.test --role=owner
php artisan db:seed
php artisan serve
```

The user command asks for a name and password. The optional seeder inserts sample catalog entries into an empty catalog only. Create a purchase order and receive units, or record an owner adjustment to establish stock. Open `http://127.0.0.1:8000` and sign in with the provisioned account. Use a separate staff account with `--role=staff` to explore permissions.

To run standalone domain checks and rebuild the read-only preview:

```bash
php tests/domain.php
php tests/render-preview.php > preview.html
```

Open `preview.html` locally in a browser. For a static hosting demo, publish only the preview as `index.html` in a dedicated static deployment, never the PHP application's source or environment configuration.

## Project Scope

This is a portfolio demonstration, not a production warehouse or accounting platform. Purchase orders contain one product line; barcode scanning, reservations, batch/serial tracking, costing methods, full pagination, returns and multi-tenant access are outside its scope. The domain rules and static interface have been exercised locally. Laravel dependency installation, MySQL migrations, database transactions, authentication and concurrent requests still require verification in a compatible environment. No production security audit has been performed.

---

<h2 align="center">Let's Work Together</h2>
<p align="center">PHP Development · Laravel Applications · Inventory & Business Software</p>
<p align="center"><a href="https://www.fiverr.com/s/jyo2807">Hire me on Fiverr</a> · <a href="https://www.linkedin.com/in/sidra-abdul-aziz/">Connect on LinkedIn</a></p>
<p align="center">Portfolio project by <a href="https://github.com/sidraabdulaziz">Sidra Aziz</a></p>
