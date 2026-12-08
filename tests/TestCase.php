<?php

declare(strict_types=1);

namespace Asignua\FilamentNotificationPreferences\Tests;

use Carbon\CarbonImmutable;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Date;
use Workbench\App\Models\User;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase {
        refreshTestDatabase as protected refreshInMemoryDatabase;
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        Date::useDefault();
    }

    protected function setUp(): void
    {
        // Apps may opt into immutable dates; CI runs the suite that way too.
        if (getenv('FILAMENT_TEST_IMMUTABLE_DATES') === '1') {
            Date::use(CarbonImmutable::class);
        }

        parent::setUp();

        $this->actingAs(User::factory()->create());
        Filament::setCurrentPanel('admin');
    }

    protected function refreshTestDatabase(): void
    {
        if (!static::migratesItself()) {
            $this->refreshInMemoryDatabase();

            return;
        }

        // A real server: schema once (a no-op when it is there), then every test in a rolled-back transaction.
        $this->migrate();
        $this->beginDatabaseTransaction();
    }

    /**
     * PHPUnit 13.2 перейменував expectExceptionMessage() на expectExceptionMessageIsOrContains().
     * Laravel 12-гілка CI (testbench 10) тримає PHPUnit на 13.1, де нової назви ще немає.
     */
    protected function expectExceptionMessageContaining(string $message): void
    {
        $method = method_exists($this, 'expectExceptionMessageIsOrContains') ? 'expectExceptionMessageIsOrContains' : 'expectExceptionMessage';
        $this->{$method}($message);
    }
}
