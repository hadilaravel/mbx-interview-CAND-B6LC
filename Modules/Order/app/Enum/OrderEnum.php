<?php

namespace Modules\Order\app\Enum;

enum OrderEnum : string
{

    case Pending = 'pending';
    case Processing = 'processing';
    case Shipped = 'shipped';
    case Cancelled = 'cancelled';

}
