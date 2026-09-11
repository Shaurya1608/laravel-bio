<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Auth;

class ActivityService
{
    public static function log($uid=null,$activity, $table = null, $recordData = null)
    {
        DB::table('user_activities')->insert([
            'user_id'     => $uid ?? null,
            'activity'    => $activity,
            'table_name'  => $table,
            'record_data' => $recordData ? json_encode($recordData) : null,
            'ip'          => Request::ip(),
            'url'         => Request::fullUrl(),
            'user_agent'  => Request::header('User-Agent'),

        ]);
    }
}
