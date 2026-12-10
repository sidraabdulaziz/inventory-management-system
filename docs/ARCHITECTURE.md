# Inventory architecture

## Data model

A product has one balance per warehouse, identified by a composite primary key. A purchase order references one supplier, one product and one receiving warehouse. Every stock write creates a signed movement with an actor, balance after the operation and reference. The two entries of a transfer share a reference.

```mermaid
erDiagram
    PRODUCTS ||--o{ STOCKS : tracks
    WAREHOUSES ||--o{ STOCKS : holds
    PRODUCTS ||--o{ PURCHASE_ORDERS : ordered
    SUPPLIERS ||--o{ PURCHASE_ORDERS : supplies
    WAREHOUSES ||--o{ PURCHASE_ORDERS : receives
    PRODUCTS ||--o{ MOVEMENTS : recorded
    WAREHOUSES ||--o{ MOVEMENTS : location
    USERS ||--o{ MOVEMENTS : authorizes
```

## Transaction boundaries

- Receiving locks the purchase order, validates its remaining quantity, locks the stock row, changes the balance, inserts the movement and updates the received amount in one transaction.
- Transfers lock stock rows in ascending warehouse ID order, validate both resulting balances, and write both movements atomically. A common UUID links the pair. A failed write rolls back both sides.
- Issues and signed adjustments lock a single balance and reject zero, negative resulting balances or quantities above the application limit.
- The composite stock key and foreign keys protect relational identity. The service creates missing stock rows with a zero starting balance. Use InnoDB and strict SQL mode. All stock writes must go through the service; direct database edits can bypass these rules.
- Deadlock retries are bounded by Laravel's transaction helper. HTTP replay/idempotency and real concurrent load testing are future work.

## Reporting semantics

Inventory value is current catalog unit cost multiplied by units on hand (not FIFO, LIFO or weighted-average accounting). Monetary values are integer cents. Reorder status compares total stock across locations with the product's global reorder point. The seven-day chart counts purchase receipts and issues only; internal transfers and adjustments are excluded. Stock and movement CSV files contain the visible table rows, not an unbounded database dump. Formula-like CSV values are escaped. The workspace lists the latest 200 movements and up to 200 purchase orders with open orders prioritized.

## Access

Owner: catalog creation, purchase creation, adjustments, transfers, issues, receiving and read access. Staff: transfers, issues, receiving and read access. All write routes require authenticated sessions and CSRF protection. Owner-only routes use server middleware. No public account registration. The CLI command provisions accounts using password hashing. This is a single-organization demonstration.

## Preview and deployment

The static preview is generated from the same PHP workspace template, with illustrative data. It has working navigation, filters, chart interaction and CSV export; write buttons are disabled. The seeded Laravel application starts with empty balances and demo catalog records, not the preview's illustrative movement history. Serve only `public/` on the PHP server; never expose the repository root or `.env`. Production deployment needs HTTPS, appropriate environment configuration, restricted database privileges, backups, observability, concurrency/replay tests and a security review.
