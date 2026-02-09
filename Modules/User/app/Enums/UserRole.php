<?php

namespace Modules\User\app\Enums;

enum UserRole: string
{
    case User = 'user';
    case Admin = 'admin';
}
