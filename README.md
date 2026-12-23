# PHP Practical 3: Product Discount Application – Enhancement

## Objective
Enhance the Product Discount Calculator from Practical 1 by adding input validation and calculating 8% sales tax on the discounted price.

## Starter files
- `index.html` – the same input form supplied for Practical 1.
- `display_discount.php` – the same incomplete result page from Practical 1, with two additional output rows for Sales Tax Rate and Sales Tax Amount.
- `main.css` – basic page styling.
- `tests/test_product_discount_enhancement.php` – automated test cases.
- `.github/workflows/php-autograding.yml` – GitHub Actions workflow.

## Practical requirements

### Task 1: Add data validation
Validate all three form inputs before performing calculations. Use the following rules for this exercise:

1. Product description must not be empty.
2. List price must be a numeric value greater than zero.
3. Discount percent must be numeric and between 0 and 100, inclusive.

Display these error messages when the corresponding input is invalid:

- `Product description is required.`
- `List price must be a number greater than zero.`
- `Discount percent must be a number between 0 and 100.`

Do not calculate or display the result values when validation fails. Preserve the entered values where practical so that the user can correct them.

### Task 2: Calculate sales tax
After calculating the discount amount and discounted price, calculate sales tax at a fixed rate of 8%.

- `discount amount = list price * discount percent / 100`
- `discounted price = list price - discount amount`
- `sales tax = discounted price * 8 / 100`

Display the following two additional values immediately after Discount Price:

1. Sales Tax Rate: `8%`
2. Sales Tax Amount: formatted as currency with two decimal places.

Sales tax must be calculated using the discounted price, not the original list price.

## Example

Input:

| Field | Value |
|---|---:|
| Product Description | Laptop |
| List Price | 50000 |
| Discount Percent | 10 |

Expected output:

| Output | Expected value |
|---|---:|
| Product Description | Laptop |
| List Price | $50,000.00 |
| Standard Discount | 10% |
| Discount Amount | $5,000.00 |
| Discount Price | $45,000.00 |
| Sales Tax Rate | 8% |
| Sales Tax Amount | $3,600.00 |

The currency symbol in the automated tests is `$`. Monetary values must have exactly two decimal places and thousands separators where needed.

## Suggested implementation steps

1. Open `display_discount.php`.
2. Retrieve the three submitted values using the `$_POST` array.
3. Validate the product description, list price, and discount percent.
4. If all values are valid, calculate the discount amount and discounted price.
5. Calculate 8% sales tax based on the discounted price.
6. Format the list price, discount amount, discounted price, and sales tax amount as currency.
7. Display the sales tax rate as `8%`.
8. Replace `This page is under construction` with `Product Discount Calculator`.
9. Test valid and invalid entries in the browser.

## Automated test cases

| Test | Product | List price | Discount | Expected result |
|---|---|---:|---:|---|
| 1. Normal calculation | Laptop | 50000 | 10 | Discounted price $45,000.00; tax $3,600.00 |
| 2. Decimal calculation | Notebook | 1250.50 | 20 | Discounted price $1,000.40; tax $80.03 |
| 3. Zero discount | USB Drive | 999 | 0 | Discounted price $999.00; tax $79.92 |
| 4. Full discount | Monitor | 8000 | 100 | Discounted price $0.00; tax $0.00 |
| 5. Empty description | empty | 500 | 10 | Product description error |
| 6. Empty list price | Mouse | empty | 10 | List price error |
| 7. Non-numeric list price | Mouse | abc | 10 | List price error |
| 8. Negative list price | Mouse | -50 | 10 | List price error |
| 9. Negative discount | Mouse | 500 | -1 | Discount percent error |
| 10. Discount above 100 | Mouse | 500 | 101 | Discount percent error |
| 11. Non-numeric discount | Mouse | 500 | abc | Discount percent error |

## Run locally using XAMPP

1. Start Apache in XAMPP.
2. Copy this folder into `xampp/htdocs/`.
3. Open `http://localhost/product-discount-enhancement-starter/`.
4. Enter values and click **Calculate Discount**.
5. Test both valid and invalid inputs.

## Run automated tests locally

Install PHP 8.1 or later and run this command from the project folder:

```bash
php tests/test_product_discount_enhancement.php
```

The starter PHP file is intentionally incomplete. The tests are expected to fail until the required validation and calculations are implemented.

## GitHub Actions

1. Create a GitHub repository, for example `PHP_Product_Discount_Enhancement`.
2. Upload all files and folders from this project. Keep the workflow file at `.github/workflows/php-autograding.yml`.
3. Push the files to GitHub.
4. Open the **Actions** tab.
5. The workflow runs automatically on every push and pull request. It checks PHP syntax and executes the automated test cases.
6. Open the workflow run to review the PASS/FAIL results.

GitHub Actions runs the PHP program and tests it in a temporary environment. It does not publish a permanent PHP website. GitHub Pages cannot execute PHP; use PHP-supported hosting if a public live PHP webpage is required.

## Submission
Submit the GitHub repository URL and ensure the GitHub Actions workflow completes successfully.
