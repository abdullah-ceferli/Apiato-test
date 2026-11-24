<?php

namespace App\Ship\Tests\Unit\Configs;

use App\Ship\Tests\ShipTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class IdeHelperTest extends ShipTestCase
{
    public function testConfigHasCorrectValues(): void
    {
        $config = config('ide-helper');
        $expected = [
            'filename' => '_ide_helper.php',
            'models_filename' => '_ide_helper_models.php',
            'meta_filename' => '.phpstorm.meta.php',
            'include_fluent' => true,
            'include_factory_builders' => true,
            'write_query_methods' => true,
            'write_model_magic_where' => true,
            'write_model_external_builder_methods' => true,
            'write_model_relation_count_properties' => true,
            'write_model_relation_exists_properties' => false,
            'write_eloquent_model_mixins' => false,
            'include_helpers' => true,
            'helper_files' => [
                base_path() . '/vendor/laravel/framework/src/Illuminate/Support/helpers.php',
            ],
            'model_locations' => [
                'app/Containers/*/*/Models',
            ],
            'ignored_models' => [],
            'model_hooks' => [],
            'extra' => [
                'Eloquent' => ['Illuminate\Database\Eloquent\Builder', 'Illuminate\Database\Query\Builder'],
                'Session' => ['Illuminate\Session\Store'],
            ],
            'magic' => [],
            'interfaces' => [],
            'model_camel_case_properties' => false,
            'type_overrides' => [
                'integer' => 'int',
                'boolean' => 'bool',
            ],
            'include_class_docblocks' => true,
            'force_fqn' => false,
            'use_generics_annotations' => true,
            'macro_default_return_types' => [
                \Illuminate\Http\Client\Factory::class => \Illuminate\Http\Client\PendingRequest::class,
            ],
            'additional_relation_types' => [],
            'additional_relation_return_types' => [],
            'enforce_nullable_relationships' => true,
            'soft_deletes_force_nullable' => true,
            'post_migrate' => [],
        ];

        $this->assertEquals($expected, $config);
    }
}
