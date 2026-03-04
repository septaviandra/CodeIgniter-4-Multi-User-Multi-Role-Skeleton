<?php
namespace Config;

use CodeIgniter\Config\BaseConfig;

class Filters extends BaseConfig
{
    public $aliases = [
        'csrf'     => \CodeIgniter\Filters\CSRF::class,
        'toolbar'  => \CodeIgniter\Filters\DebugToolbar::class,
        'auth'     => \App\Filters\AuthFilter::class,
        'perm'     => \App\Filters\PermissionFilter::class,
        'viewperms' => \App\Filters\ViewPermissionsFilter::class,
        'audit'    => \App\Filters\AuditFilter::class,
    ];

    public $globals = [
        'before' => [
            // populate permissions for views when user is logged in
            'viewperms'
            // 'csrf'
        ],
        'after'  => [
            'toolbar',
        ],
    ];

    public $methods = [];

    public $filters = [];
}
