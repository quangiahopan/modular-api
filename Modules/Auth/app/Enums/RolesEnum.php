<?php

namespace Modules\Auth\Enums;

enum RolesEnum: string
{
    case SUPER_ADMIN = 'Super Admin';
    case IT_MANAGER = 'IT Manager';
    case MARKETING = 'Marketing';
    case SALES = 'Sales';
    case SEO = 'SEO';
}
