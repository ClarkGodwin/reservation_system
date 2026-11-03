<?php

namespace App\Enums;

enum UserRoleEnum : string
{
    case Client = 'client';
    case Vendor = 'vendor';
    case Admin = 'admin';
}
