# PHP Product View Tracker

A  demonstration of a product management system with caching and view counting.

## Installation & Usage
### 1. **Clone the repository**:
```bash
git clone git@github.com:irkhandri/productController.git
```

### 2. **Run the Built-in PHP Server**:
```bash
   php -S localhost:8000 index.php
```
### 3. **Access the Application**
- Home: http://localhost:8000/
- Product Detail: http://localhost:8000/product/1

## Example Output
When accessing a product, the system returns a JSON response:
```JSON
{
    "id": "1",
    "name": "I am fake product from fake DB",
    "something": "smth",
    "view_count": 1
}
```


