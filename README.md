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

## Project Structure

```
src/
├── Controller/          # HTTP layer - handles web requests
├── Domain/             # Core business logic - no dependencies
├── Interface/          # Contracts - define behavior expectations
├── Repository/         # Data access - reads/writes data
└── Service/           # Application logic - orchestrates operations

tests/
├── App/Tests/Unit/           # Fast isolated tests
└── App/Tests/Integration/    # Tests with real dependencies

config/                 # Application configuration
data/                  # JSON data files
```

### REST API Endpoints
- `GET /products` - Get all products
- `GET /products?category=boots` - Filter by category
- `GET /products?priceLessThan=70000` - Filter by discounted price
- `GET /products?category=boots&priceLessThan=70000` - Combined filters

### Price Filtering Behavior
- **Always filters by final (discounted) price** when `priceLessThan` is used
- **Always returns full price structure** with original and discounted prices

### Response Format
```json
{
  "sku": "000001",
  "name": "BV Lean leather ankle boots", 
  "category": "boots",
  "price": {
    "original": 89000,
    "final": 62300,
    "discount_percentage": "30%",
    "currency": "EUR"
  }
}
```

### Discount Rules
- **Boots category**: 30% discount
- **Special SKU 000003**: 15% discount  
- **Conflict resolution**: Highest discount wins
- Products without applicable discounts remain unchanged

### Data Storage
- JSON file-based product catalog (`data/products.json`)
- Validation for required fields and data types
- Runtime error handling for file operations

## Testing Strategy

### Unit Tests (`tests/App/Tests/Unit/`)

### Integration Tests (`tests/App/Tests/Integration/`)

## Technical Implementation

- **Clean Architecture** with clear layer separation
- **SOLID principles** throughout the codebase
- **Dependency Injection** via Symfony container
- **Immutable entities** for data integrity
- **Comprehensive error handling** and validation
- **Type safety** with strict PHP typing
