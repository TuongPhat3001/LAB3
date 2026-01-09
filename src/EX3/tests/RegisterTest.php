<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/Models/User.php';

class RegisterTest extends TestCase
{
    private $pdo;
    private $user;

    protected function setUp(): void
    {
        $this->pdo = new PDO('mysql:host=localhost;dbname=test', 'root', 'root');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->exec("TRUNCATE TABLE users");
        $this->user = new User($this->pdo);
    }

    public function testRegisterSuccess()
    {
        $result = $this->user->register('testuser', 'test@example.com', 'password123@123');
        $this->assertTrue($result);

        $userFromDb = $this->user->findByEmail('test@example.com');
        $this->assertNotEmpty($userFromDb);
        $this->assertEquals('testuser', $userFromDb['username']);
    }

    public function testRegisterDuplicateEmail()
    {
        $this->user->register('testuser', 'test@example.com', 'password123@123');
        $this->expectException(PDOException::class);
        $this->user->register('anotheruser', 'test@example.com', 'password456');
    }
}