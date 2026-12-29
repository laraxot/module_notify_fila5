<?php

declare(strict_types=1);

namespace Modules\Notify\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Notify\Models\MailTemplate;
use Modules\Notify\Models\MailTemplateVersion;

/**
 * @extends Factory<MailTemplateVersion>
 */
class MailTemplateVersionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = MailTemplateVersion::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'mail_template_id' => MailTemplate::factory(),
            'version' => 1,
            'subject' => fake()->sentence(3),
            'html_template' => '<p>'.fake()->sentence().'</p>',
            'text_template' => fake()->sentence(),
        ];
    }
}
