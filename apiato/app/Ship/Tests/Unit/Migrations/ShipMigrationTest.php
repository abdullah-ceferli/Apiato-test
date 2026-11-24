<?php

namespace App\Ship\Tests\Unit\Migrations;

use App\Ship\Tests\ShipTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class ShipMigrationTest extends ShipTestCase
{
    public function testCacheTableHasExpectedColumns(): void
    {
        $columns = [
            'key' => 'varchar',
            'value' => 'text',
            'expiration' => 'integer',
        ];

        $this->assertDatabaseTable('cache', $columns);
    }

    public function testCacheLocksTableHasExpectedColumns(): void
    {
        $columns = [
            'key' => 'varchar',
            'owner' => 'varchar',
            'expiration' => 'integer',
        ];

        $this->assertDatabaseTable('cache_locks', $columns);
    }

    public function testJobsTableHasExpectedColumns(): void
    {
        $columns = [
            'id' => 'integer',
            'queue' => 'varchar',
            'payload' => 'text',
            'attempts' => 'integer',
            'reserved_at' => 'integer',
            'available_at' => 'integer',
            'created_at' => 'integer',
        ];

        $this->assertDatabaseTable('jobs', $columns);
    }

    public function testJobBatchesTableHasExpectedColumns(): void
    {
        $columns = [
            'id' => 'varchar',
            'name' => 'varchar',
            'total_jobs' => 'integer',
            'pending_jobs' => 'integer',
            'failed_jobs' => 'integer',
            'failed_job_ids' => 'text',
            'options' => 'text',
            'cancelled_at' => 'integer',
            'created_at' => 'integer',
            'finished_at' => 'integer',
        ];

        $this->assertDatabaseTable('job_batches', $columns);
    }

    public function testFailedJobsTableHasExpectedColumns(): void
    {
        $columns = [
            'id' => 'integer',
            'connection' => 'text',
            'queue' => 'text',
            'payload' => 'text',
            'exception' => 'text',
            'failed_at' => 'datetime',
            'uuid' => 'varchar',
        ];

        $this->assertDatabaseTable('failed_jobs', $columns);
    }

    public function testNotificationsTableHasExpectedColumns(): void
    {
        $columns = [
            'id' => 'varchar',
            'type' => 'varchar',
            'notifiable_id' => 'integer',
            'notifiable_type' => 'varchar',
            'data' => 'text',
            'read_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];

        $this->assertDatabaseTable('notifications', $columns);
    }
}
