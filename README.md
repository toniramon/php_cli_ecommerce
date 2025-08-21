# E-commerce Product API

"The project must be runnable with 1 simple command from any machine."

"Tests should be runnable with 1 command."

## How to Test
```bash
composer run test
```

## How to run the project
```bash
make start
```

### REST API Endpoints
- `GET /products` - Get all products
- `GET /products?category=boots` - Filter by category
- `GET /products?priceLessThan=70000` - Filter by discounted price
- `GET /products?category=boots&priceLessThan=70000` - Combined filters 

Exposing URL with Caddy: http://localhost:9010