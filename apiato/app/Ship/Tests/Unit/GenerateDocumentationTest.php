<?php

namespace App\Ship\Tests\Unit;

use App\Ship\Tests\ShipTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class GenerateDocumentationTest extends ShipTestCase
{
    public function testDocumentationCreation(): void
    {
        $executable = PHP_OS_FAMILY === 'Windows' ? 'apidoc.cmd' : 'apidoc';
        config(['vendor-documentation.executable' => base_path(implode(DIRECTORY_SEPARATOR, ['node_modules', '.bin', $executable]))]);

        $this->artisan('apiato:apidoc')
            ->assertSuccessful();
    }
}
