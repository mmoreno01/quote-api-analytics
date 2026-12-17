# Quote & Financial Analytics API

RESTful API built with Laravel and MySQL for managing SAT-catalog quotes, financial metrics, and high-volume product data processing.

## Key Features & Architecture
- **Database Optimization:** Composite indexes on (status, created_at) and strict N+1 query prevention (Model::preventLazyLoading).
- **Async Processing & Caching:** Background jobs with Laravel Queues and Redis caching for dashboard aggregations.
- **Clean Architecture:** Business logic encapsulated in dedicated Service/Action classes with atomic database transactions.
- **Automated Testing:** Feature and integration tests powered by Pest.

## Tech Stack
- **Backend:** PHP 8.x, Laravel
- **Database & Cache:** MySQL, Redis
- **Testing & DevOps:** Pest, Docker
 
## Performance Optimization 
- Added a composite index on `(status, created_at)` in `quotes`, shifting query plan access from `ALL` (`~4,943` rows with `Using filesort`) to `ref` (`~1,180` rows, `Using where`).
- Enabled strict lazy-loading prevention (`Model::preventLazyLoading`) in non-production environments and used selective eager loading (`items` and `items.product`) to eliminate N+1 bottlenecks.
