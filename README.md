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

## What This Project Demonstrates

### **Business Domain**
- **Products** with categories (boots, sandals, sneakers)
- **Dynamic pricing** with automatic discount rules
- **Complex business logic**: discount conflicts, price filtering

### **Architecture Patterns**
- **Domain-Driven Design** - Pure business logic separated from frameworks
- **CQRS** - Query objects for read operations
- **Repository Pattern** - Abstract data access from domain
- **Value Objects** - Rich, immutable price calculations
- **Domain Events** - Audit trail and integration points

### **Current Business Rules**
```
• Boots category → 30% discount
• SKU '000003'  → 15% discount  
• Conflicts     → Higher discount wins
• API response  → Always shows original + final price
```

## Project Structure

```
src/
├── Domain/Product/              # business logic
│   ├── Product.php              # Product aggregate
│   ├── ValueObject/Price.php    # Price with discount logic
│   ├── Service/DiscountService.php  # Business rules
│   └── Repository/ProductRepositoryInterface.php
├── Application/                 # Use case orchestration
│   ├── Service/ProductApplicationService.php
│   └── Query/GetProductsQuery.php
├── Infrastructure/              # Technical implementations
│   ├── Repository/JsonProductRepository.php
│   └── Persistence/JsonDataLoader.php
└── Controller/                  # HTTP interface
    └── ProductController.php
```

## API Usage
- Exposing URL with Caddy: http://localhost:9010

```bash
# Get all products (max 5, with discounts applied)
GET /products

# Filter by category
GET /products?category=boots

# Filter by final price (after discounts)
GET /products?priceLessThan=8000

# Combined filters  
GET /products?category=boots&priceLessThan=9000
```

**Response format:**
```json
[
  {
    "sku": "001",
    "name": "BV Lean leather ankle boots", 
    "category": "boots",
    "price": {
      "original": 89000,
      "final": 62300,
      "discount_percentage": "30%",
      "currency": "EUR"
    }
  }
]
```
