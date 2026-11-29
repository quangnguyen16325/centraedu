<?php

namespace Tests\Unit\Security;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RouteCacheAndMigrationHygieneTest extends TestCase
{
    public function testCenterRoutesHaveNoDuplicateNamesOrSingleMeetDefinition(): void
    {
        $names = [];
        $duplicates = [];

        foreach (Route::getRoutes()->getRoutes() as $route) {
            $name = $route->getName();

            if (null === $name || '' === $name) {
                continue;
            }

            if (isset($names[$name])) {
                $duplicates[] = $name;
            }

            $names[$name] = true;
        }

        $this->assertSame([], array_values(array_unique($duplicates)), 'Duplicate route names found: ' . implode(', ', $duplicates));
        $this->assertNotNull(Route::getRoutes()->getByName('center.meet'));
    }

    public function testMigrationsAndAppPhpFilesContainNoUtf8Bom(): void
    {
        $targets = [
            database_path('migrations/2026_09_28_150000_add_shuffle_questions_to_center_question_group.php'),
            database_path('migrations/2026_09_30_160000_add_form_style_to_center_survey_table.php'),
        ];

        foreach ($targets as $file) {
            $bytes = file_get_contents($file, false, null, 0, 3);
            $this->assertNotSame("\xEF\xBB\xBF", $bytes, 'UTF-8 BOM still present in ' . basename($file));
        }
    }

    public function testComposerJsonHasNoUnboundedWildcardPackageConstraints(): void
    {
        $composer = json_decode((string)file_get_contents(base_path('composer.json')), true);
        $this->assertIsArray($composer);

        foreach (['require', 'require-dev'] as $section) {
            foreach ($composer[$section] ?? [] as $package => $constraint) {
                if (str_starts_with($package, 'ext-')) {
                    continue;
                }

                $this->assertNotSame('*', trim((string)$constraint), "Package {$package} still uses wildcard constraint");
            }
        }
    }
}
