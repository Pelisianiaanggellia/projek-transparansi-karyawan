<?php

namespace App\Models;

use Spatie\Activitylog\Models\Activity as BaseActivity;

class ActivityLog extends BaseActivity
{
    protected $table = 'activity_log'; // Ini nama tabel di phpMyAdmin Anda
}
