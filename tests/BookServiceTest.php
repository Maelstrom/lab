<?php

use PHPUnit\Framework\TestCase;

require_once 'src/BookService.php';

class BookServiceTest extends TestCase
{
    public function testBookCount()
    {
        $service = new App\BookService();

        $this->assertEquals(
            3,
            $service->getBookCount()
        );
    }
}
