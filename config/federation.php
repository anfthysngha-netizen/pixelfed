<?php

return [

    /*
    |--------------------------------------------------------------------------
    | ActivityPub - DISABLED FOR CENTRALIZED MODE
    |--------------------------------------------------------------------------
    |
    | ActivityPub configuration - All federation features disabled
    | This instance operates in centralized mode only
    |
    */
    'activitypub' => [
        'enabled' => false, // Force disabled for centralized mode
        'outbox' => false,
        'inbox' => false,
        'sharedInbox' => false,

        'remoteFollow' => false,

        'delivery' => [
            'timeout' => 0,
            'concurrency' => 0,
            'logger' => [
                'enabled' => false,
                'driver' => 'log'
            ]
        ],

        'ingest' => [
            'store_notes_without_followers' => false,
        ],

        'authorized_fetch' => false,
    ],

    'atom' => [
        'enabled' => false, // Disabled for centralized mode
    ],

    'avatars' => [
        'store_local' => true, // Keep local avatar storage
    ],

    'nodeinfo' => [
        'enabled' => false, // Disabled for centralized mode
    ],

    'webfinger' => [
        'enabled' => false // Disabled for centralized mode
    ],

    'network_timeline' => false, // Disabled for centralized mode
    'network_timeline_days_falloff' => 0,

    'custom_emoji' => [
        'enabled' => false, // Disabled for centralized mode

        // max size in bytes, default is 2mb
        'max_size' => env('CUSTOM_EMOJI_MAX_SIZE', 2000000),
    ],

    'migration' => false, // Disabled for centralized mode
];
