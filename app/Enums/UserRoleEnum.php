<?php

namespace App\Enums;

enum UserRoleEnum : string//any modification here has to match the enum declaration in auth.ts userRoleEnum export
{
    case Client = 'client';
    case Vendor = 'vendor';
    case Admin = 'admin';
}
