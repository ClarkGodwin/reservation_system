<?php

namespace App\Enums;

enum UserStatusEnum : string
{
    case Client = 'client';
    case Vendor = 'vendor';
    case Admin = 'admin';
}
