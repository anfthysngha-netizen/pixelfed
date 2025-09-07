<?php

return [

    /*
    |--------------------------------------------------------------------------
    | AWS Configuration for Centralized Pixelfed
    |--------------------------------------------------------------------------
    |
    | This file contains AWS-specific configuration for the centralized
    | Pixelfed instance. All federation features are disabled.
    |
    */

    'enabled' => env('AWS_ENABLED', true),

    'credentials' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
    ],

    'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),

    /*
    |--------------------------------------------------------------------------
    | S3 Storage Configuration
    |--------------------------------------------------------------------------
    */
    's3' => [
        'bucket' => env('AWS_BUCKET'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
        'url' => env('AWS_URL'),
        'endpoint' => env('AWS_ENDPOINT'),
        'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
        'visibility' => env('AWS_VISIBILITY', 'public'),
        
        // Backup bucket configuration
        'backup' => [
            'enabled' => env('ALT_PRI_ENABLED', false),
            'bucket' => env('ALT_PRI_AWS_BUCKET'),
            'region' => env('ALT_PRI_AWS_DEFAULT_REGION', 'us-west-2'),
            'url' => env('ALT_PRI_AWS_URL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | CloudFront CDN Configuration
    |--------------------------------------------------------------------------
    */
    'cloudfront' => [
        'enabled' => env('CDN_ENABLED', false),
        'domain' => env('CDN_DOMAIN'),
        'distribution_id' => env('CLOUDFRONT_DISTRIBUTION_ID'),
    ],

    /*
    |--------------------------------------------------------------------------
    | SES Email Configuration
    |--------------------------------------------------------------------------
    */
    'ses' => [
        'enabled' => env('AWS_SES_ENABLED', true),
        'key' => env('AWS_SES_KEY'),
        'secret' => env('AWS_SES_SECRET'),
        'region' => env('AWS_SES_REGION', 'us-east-1'),
        'configuration_set' => env('AWS_SES_CONFIGURATION_SET'),
    ],

    /*
    |--------------------------------------------------------------------------
    | ElastiCache Redis Configuration
    |--------------------------------------------------------------------------
    */
    'elasticache' => [
        'enabled' => env('AWS_ELASTICACHE_ENABLED', true),
        'cluster_endpoint' => env('REDIS_HOST'),
        'port' => env('REDIS_PORT', 6379),
        'password' => env('REDIS_PASSWORD'),
        'ssl' => env('REDIS_SSL', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | RDS Database Configuration
    |--------------------------------------------------------------------------
    */
    'rds' => [
        'enabled' => env('AWS_RDS_ENABLED', true),
        'endpoint' => env('DB_HOST'),
        'port' => env('DB_PORT', 3306),
        'ssl_ca' => env('MYSQL_ATTR_SSL_CA'),
        'ssl_verify' => env('MYSQL_ATTR_SSL_VERIFY_SERVER_CERT', false),
        'timeout' => env('DB_TIMEOUT', 60),
        'persistent' => env('DB_PERSISTENT', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | CloudWatch Logging Configuration
    |--------------------------------------------------------------------------
    */
    'cloudwatch' => [
        'enabled' => env('LOG_CLOUDWATCH_ENABLED', false),
        'log_group' => env('AWS_CLOUDWATCH_LOG_GROUP', 'pixelfed-logs'),
        'log_stream' => env('AWS_CLOUDWATCH_LOG_STREAM', 'pixelfed-app'),
        'region' => env('AWS_CLOUDWATCH_REGION', env('AWS_DEFAULT_REGION', 'us-east-1')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Lambda Functions Configuration
    |--------------------------------------------------------------------------
    */
    'lambda' => [
        'enabled' => env('AWS_LAMBDA_ENABLED', false),
        'functions' => [
            'video_processing' => env('AWS_LAMBDA_VIDEO_PROCESSING'),
            'image_optimization' => env('AWS_LAMBDA_IMAGE_OPTIMIZATION'),
            'thumbnail_generation' => env('AWS_LAMBDA_THUMBNAIL_GENERATION'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | SNS Notifications Configuration
    |--------------------------------------------------------------------------
    */
    'sns' => [
        'enabled' => env('AWS_SNS_ENABLED', false),
        'topics' => [
            'user_notifications' => env('AWS_SNS_USER_NOTIFICATIONS'),
            'admin_alerts' => env('AWS_SNS_ADMIN_ALERTS'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | SQS Queue Configuration
    |--------------------------------------------------------------------------
    */
    'sqs' => [
        'enabled' => env('AWS_SQS_ENABLED', false),
        'queues' => [
            'default' => env('AWS_SQS_DEFAULT_QUEUE'),
            'video_processing' => env('AWS_SQS_VIDEO_PROCESSING_QUEUE'),
            'notifications' => env('AWS_SQS_NOTIFICATIONS_QUEUE'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Backup Configuration
    |--------------------------------------------------------------------------
    */
    'backup' => [
        'enabled' => env('PF_BACKUP_ENABLED', true),
        'driver' => env('PF_BACKUP_DRIVER', 's3'),
        'bucket' => env('PF_BACKUP_BUCKET'),
        'region' => env('PF_BACKUP_REGION', env('AWS_DEFAULT_REGION', 'us-east-1')),
        'path' => env('PF_BACKUP_ROOT', '/'),
        'schedule' => env('PF_BACKUP_SCHEDULE', 'daily'),
        'retention_days' => env('PF_BACKUP_RETENTION_DAYS', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Security and Performance Settings
    |--------------------------------------------------------------------------
    */
    'security' => [
        'force_https' => env('FORCE_HTTPS_URLS', true),
        'ssl_verify' => env('AWS_SSL_VERIFY', true),
        'encryption_at_rest' => env('AWS_ENCRYPTION_AT_REST', true),
        'encryption_in_transit' => env('AWS_ENCRYPTION_IN_TRANSIT', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Monitoring and Analytics
    |--------------------------------------------------------------------------
    */
    'monitoring' => [
        'enabled' => env('AWS_MONITORING_ENABLED', true),
        'cloudwatch_metrics' => env('AWS_CLOUDWATCH_METRICS_ENABLED', true),
        'x_ray_tracing' => env('AWS_XRAY_ENABLED', false),
        'performance_insights' => env('AWS_PERFORMANCE_INSIGHTS_ENABLED', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Cost Optimization
    |--------------------------------------------------------------------------
    */
    'cost_optimization' => [
        's3_intelligent_tiering' => env('AWS_S3_INTELLIGENT_TIERING', true),
        's3_lifecycle_policies' => env('AWS_S3_LIFECYCLE_POLICIES', true),
        'reserved_instances' => env('AWS_RESERVED_INSTANCES', false),
    ],

];