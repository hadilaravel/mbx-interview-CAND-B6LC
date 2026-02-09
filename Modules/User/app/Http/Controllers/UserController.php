<?php

namespace Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{

    public function getSuspiciousUsers()
    {
        $results = DB::select("
             SELECT user_id, COUNT(*) as suspicious_count
             FROM (
                 SELECT
                     user_id,
                     created_at,
                     LAG(created_at) OVER (PARTITION BY user_id ORDER BY created_at) as prev_order_time
                 FROM orders
             ) as subquery
                 WHERE prev_order_time IS NOT NULL
                   AND TIMESTAMPDIFF(SECOND, prev_order_time, created_at) < 300
                    GROUP BY user_id
                      HAVING suspicious_count > 0
    ");

        return $results;
    }

}
