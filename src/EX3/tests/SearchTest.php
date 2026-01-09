<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/Models/Product.php';

class SearchTest extends TestCase
{
    private $pdo;
    private $product;

    protected function setUp(): void
{
    $this->pdo = new PDO('sqlite::memory:');
    $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    
    $this->pdo->exec("
        CREATE TABLE products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL
        )
    ");

    $stmt = $this->pdo->prepare("INSERT INTO products (name) VALUES (?)");
    foreach (['Apple iPhone', 'AirPod', 'Samsung', 'Oppo'] as $name) {
        $stmt->execute([$name]);
    }

    $this->product = new Product($this->pdo);
}


public function testSearchFound(): void
{
    $results = $this->product->search('Apple');
    $this->assertCount(1, $results);
    $this->assertSame('Apple iPhone', $results[0]['name']);
}

public function testSearchNotFound(): void
{
    $results = $this->product->search('Nokia');
    $this->assertEmpty($results);
}

}