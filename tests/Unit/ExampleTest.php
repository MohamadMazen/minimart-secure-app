<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_that_true_is_true(): void
    {
        $this->assertTrue(true);
    }

    /**
     * Test basic math addition.
     */
    public function test_basic_addition(): void
    {
        $this->assertEquals(4, 2 + 2);
    }

    /**
     * Test string comparison.
     */
    public function test_strings_are_equal(): void
    {
        $this->assertSame('Minimart', 'Minimart');
    }

    /**
     * Test array contains value.
     */
    public function test_array_contains_value(): void
    {
        $products = ['Milk', 'Bread', 'Eggs'];

        $this->assertContains('Bread', $products);
    }

    /**
     * Test value is not null.
     */
    public function test_value_is_not_null(): void
    {
        $username = 'admin';

        $this->assertNotNull($username);
    }

    /**
     * Test boolean false condition.
     */
    public function test_false_is_false(): void
    {
        $this->assertFalse(false);
    }

    /**
     * Test numeric comparison.
     */
    public function test_number_is_greater_than(): void
    {
        $stock = 50;

        $this->assertGreaterThan(10, $stock);
    }

    /**
     * Test countable array size.
     */
    public function test_array_count(): void
    {
        $items = ['Apple', 'Orange', 'Banana'];

        $this->assertCount(3, $items);
    }

    /**
     * Test empty array.
     */
    public function test_array_is_empty(): void
    {
        $cart = [];

        $this->assertEmpty($cart);
    }

    /**
     * Test object instance.
     */
    public function test_object_instance(): void
    {
        $object = new \stdClass();

        $this->assertInstanceOf(\stdClass::class, $object);
    }
}