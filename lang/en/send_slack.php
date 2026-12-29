<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Slack',
        'group' => 'Channels',
        'icon' => 'heroicon-o-hashtag',
    ],
    'label' => 'Slack send test',
    'sections' => [
        'page' => [
            'title' => 'Test message',
            'description' => 'Test message via Incoming Webhook (typed URL) or the services.slack.notifications bot token.',
        ],
    ],
    'fields' => [
        'webhook_url' => [
            'label' => 'Webhook URL',
            'helper_text' => 'Slack Incoming Webhook. Empty = bot token from config.',
        ],
        'channel' => [
            'label' => 'Channel',
            'helper_text' => 'Bot token only, e.g. #alerts.',
        ],
        'text' => [
            'label' => 'Text',
            'helper_text' => '',
        ],
    ],
    'title' => 'Slack send test',
    'plural_label' => 'Slack send test',
];
