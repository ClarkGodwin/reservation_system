import type { InertiaLinkProps } from '@inertiajs/vue3';
import type { LucideIcon } from '@lucide/vue';
import { UserRoleEnum } from './auth';

export type BreadcrumbItem = {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
};

export type NavItem = {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon?: LucideIcon;
    isActive?: boolean;
    activeUrls?: NonNullable<InertiaLinkProps['href']>[]; //The urls that keep the navItem active
    UserRolesAllowedToUseTheLink?: UserRoleEnum[]
};
