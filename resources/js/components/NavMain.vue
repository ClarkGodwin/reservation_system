<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import type { NavItem } from '@/types';
import { computed } from 'vue';

defineProps<{
    items: NavItem[];
}>();

const { isCurrentUrl } = useCurrentUrl();

const page = usePage()

const user = computed(() => page.props.auth.user);

const canTheUserSeeTheNavItemLink = (item: NavItem): boolean  => {
    const allowedRoles = item.UserRolesAllowedToUseTheLink;

    if (!allowedRoles) {
        return true;
    }

    return allowedRoles.includes(user.value.role);
}

/**
 * To keep the navItemLink active for the activeUrls elements that you can see in the definition  of the NavItem type
 *
 * @param item
 */
const isItemActive = (item: NavItem): boolean => {
    const urlsToCheck = item.activeUrls ?? [item.href];

    return urlsToCheck.some((url) => isCurrentUrl(url));
};

</script>

<template>
    <SidebarGroup class="px-2 py-0">
        <SidebarGroupLabel>Platform</SidebarGroupLabel>
        <SidebarMenu>
            <SidebarMenuItem v-for="item in items" :key="item.title">
                <SidebarMenuButton
                    as-child
                    :is-active="isItemActive(item)"
                    :tooltip="item.title"
                    v-if="canTheUserSeeTheNavItemLink(item)"
                >
                    <Link :href="item.href">
                        <component :is="item.icon" />
                        <span>{{ item.title }}</span>
                    </Link>
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarGroup>
</template>
