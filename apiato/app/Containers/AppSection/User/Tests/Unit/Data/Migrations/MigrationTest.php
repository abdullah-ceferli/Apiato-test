<?php

namespace App\Containers\AppSection\User\Tests\Unit\Data\Migrations;

use App\Containers\AppSection\User\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class MigrationTest extends UnitTestCase
{
    public function testUsersTableHasExpectedColumns(): void
    {
        $columns = [
            'id' => 'integer',
            'name' => 'varchar',
            'email' => 'varchar',
            'email_verified_at' => 'datetime',
            'password' => 'varchar',
            'gender' => 'varchar',
            'birth' => 'date',
            'remember_token' => 'varchar',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];

        $this->assertDatabaseTable('users', $columns);
    }

    public function testPasswordResetsTableHasExpectedColumns(): void
    {
        $columns = [
            'email' => 'varchar',
            'token' => 'varchar',
            'created_at' => 'datetime',
        ];

        $this->assertDatabaseTable('password_reset_tokens', $columns);
    }

    public function testSessionsTableHasExpectedColumns(): void
    {
        $columns = [
            'id' => 'varchar',
            'user_id' => 'integer',
            'ip_address' => 'varchar',
            'user_agent' => 'text',
            'payload' => 'text',
            'last_activity' => 'integer',
        ];

        $this->assertDatabaseTable('sessions', $columns);
    }
}
