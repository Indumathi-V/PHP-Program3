<?php
/**
 * Practical 3: Product Discount Enhancement tests.
 * Run from the repository root:
 * php tests/test_product_discount_enhancement.php
 */

$projectRoot = dirname(__DIR__);
$indexHtml = file_get_contents($projectRoot . '/index.html');
$phpFile = $projectRoot . '/display_discount.php';

function failTest(string $message): void {
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}
function assertTrue(bool $condition, string $message): void {
    if (!$condition) failTest($message);
}
function extractSpan(string $html, string $label): string {
    $pattern = '/' . preg_quote($label, '/') . ':?<\/label>\s*<span>(.*?)<\/span>/is';
    if (!preg_match($pattern, $html, $matches)) {
        failTest("Could not find output field '{$label}'.");
    }
    return trim(strip_tags($matches[1]));
}
function numericValue(string $value): float {
    $clean = str_replace([',', '$', '₹', '€', '£', '%', ' '], '', $value);
    if (!is_numeric($clean)) failTest("Expected numeric output, received '{$value}'.");
    return (float)$clean;
}
function assertMoney(string $actual, float $expected, string $field): void {
    $withoutSymbol = str_replace(['$', '₹', '€', '£'], '', $actual);
    assertTrue(
        preg_match('/^-?\d{1,3}(?:,\d{3})*\.\d{2}$/', $withoutSymbol) === 1,
        "{$field} must use thousands separators where needed and exactly two decimal places; received '{$actual}'."
    );
    assertTrue(abs(numericValue($actual) - $expected) < 0.005,
        "{$field}: expected {$expected}, received '{$actual}'.");
}
function runApplication(string $phpFile, array $post): string {
    $_POST = $post;
    ob_start();
    include $phpFile;
    return ob_get_clean();
}

// Check form and starter structure.
assertTrue(stripos($indexHtml, 'method="post"') !== false, 'The form must use POST.');
assertTrue(stripos($indexHtml, 'action="display_discount.php"') !== false,
    'The form action must be display_discount.php.');
foreach (['product_description', 'list_price', 'discount_percent'] as $inputName) {
    assertTrue(strpos($indexHtml, 'name="' . $inputName . '"') !== false,
        "The form must contain input named '{$inputName}'.");
}
assertTrue(is_file($phpFile), 'display_discount.php was not found.');

// Valid calculations: description, list price, discount %, expected discount amount,
// expected discounted price, and expected sales tax.
$validCases = [
    ['Laptop', '50000', '10', 50000.00, 10.00, 5000.00, 45000.00, 3600.00],
    ['Notebook', '1250.50', '20', 1250.50, 20.00, 250.10, 1000.40, 80.032],
    ['USB Drive', '999', '0', 999.00, 0.00, 0.00, 999.00, 79.92],
    ['Monitor', '8000', '100', 8000.00, 100.00, 8000.00, 0.00, 0.00],
];

foreach ($validCases as $i => $case) {
    [$description, $listPrice, $discountPercent, $expectedListPrice,
        $expectedPercent, $expectedDiscountAmount, $expectedDiscountPrice, $expectedTax] = $case;
    $html = runApplication($phpFile, [
        'product_description' => $description,
        'list_price' => $listPrice,
        'discount_percent' => $discountPercent,
    ]);

    assertTrue(stripos($html, 'This page is under construction') === false,
        'The result page heading must no longer say "This page is under construction".');
    assertTrue(stripos($html, 'Product Discount Calculator') !== false,
        'The result page heading must say "Product Discount Calculator".');
    assertTrue(extractSpan($html, 'Product Description') === $description,
        'Product description was not displayed correctly.');

    assertMoney(extractSpan($html, 'List Price'), $expectedListPrice, 'List Price');

    $actualPercent = extractSpan($html, 'Standard Discount');
    assertTrue(strpos($actualPercent, '%') !== false,
        'Standard Discount must include the percentage sign.');
    assertTrue(abs(numericValue($actualPercent) - $expectedPercent) < 0.005,
        'Standard Discount percentage was not displayed correctly.');

    assertMoney(extractSpan($html, 'Discount Amount'), $expectedDiscountAmount, 'Discount Amount');
    assertMoney(extractSpan($html, 'Discount Price'), $expectedDiscountPrice, 'Discount Price');

    $taxRate = extractSpan($html, 'Sales Tax Rate');
    assertTrue(abs(numericValue($taxRate) - 8.0) < 0.005 && strpos($taxRate, '%') !== false,
        "Sales Tax Rate must display 8%; received '{$taxRate}'.");

    $taxAmount = extractSpan($html, 'Sales Tax Amount');
    assertMoney($taxAmount, round($expectedTax, 2), 'Sales Tax Amount');
}

// Invalid input cases: exact messages are specified in README.
$invalidCases = [
    [['product_description' => '', 'list_price' => '500', 'discount_percent' => '10'],
        'Product description is required.'],
    [['product_description' => 'Mouse', 'list_price' => '', 'discount_percent' => '10'],
        'List price must be a number greater than zero.'],
    [['product_description' => 'Mouse', 'list_price' => 'abc', 'discount_percent' => '10'],
        'List price must be a number greater than zero.'],
    [['product_description' => 'Mouse', 'list_price' => '-50', 'discount_percent' => '10'],
        'List price must be a number greater than zero.'],
    [['product_description' => 'Mouse', 'list_price' => '500', 'discount_percent' => '-1'],
        'Discount percent must be a number between 0 and 100.'],
    [['product_description' => 'Mouse', 'list_price' => '500', 'discount_percent' => '101'],
        'Discount percent must be a number between 0 and 100.'],
    [['product_description' => 'Mouse', 'list_price' => '500', 'discount_percent' => 'abc'],
        'Discount percent must be a number between 0 and 100.'],
];

foreach ($invalidCases as $i => [$post, $expectedMessage]) {
    $html = runApplication($phpFile, $post);
    assertTrue(strpos($html, $expectedMessage) !== false,
        'Invalid input case ' . ($i + 1) . " must display: {$expectedMessage}");
}

echo "All Product Discount Enhancement tests passed.\n";
