<?php

namespace Tests\Unit\Center;

use App\Constants\CenterNotificationConstants;
use App\Constants\CenterNotificationTemplateConstants;
use Tests\TestCase;

class NotificationTemplateCatalogTest extends TestCase
{
    /**
     * Provide complete default templates for the initial seed.
     *
     * @return void
     */
    public function testProvidesCompleteDefaultTemplates(): void
    {
        $templates = CenterNotificationTemplateConstants::DEFAULT_TEMPLATES;
        $names = array_column($templates, 'name');
        $targets = array_column(CenterNotificationConstants::TARGET_MODAL_OPTIONS, 'value');

        $this->assertNotEmpty($templates);
        $this->assertCount(count($names), array_unique($names));

        foreach ($templates as $template) {
            $this->assertNotSame('', trim($template['name']));
            $this->assertNotSame('', trim($template['title']));
            $this->assertNotSame('', trim($template['content']));
            $this->assertArrayHasKey($template['loai'], CenterNotificationConstants::TYPE_LABELS);
            $this->assertLessThanOrEqual(CenterNotificationTemplateConstants::NAME_MAX_LENGTH, mb_strlen($template['name']));
            $this->assertLessThanOrEqual(CenterNotificationTemplateConstants::TITLE_MAX_LENGTH, mb_strlen($template['title']));

            if (null !== $template['default_target']) {
                $this->assertContains($template['default_target'], $targets);
            }
        }
    }
}
