<script setup lang="ts">
import { computed } from 'vue';
import type { PaginationLinks } from '@/types/paginationLinks';
import { Link } from '@inertiajs/vue3';

type PageLink = PaginationLinks[number];

type CompactItem = { type: 'link'; link: PageLink };

const props = defineProps<{
    paginationLinks: PaginationLinks
}>();

function displayLabel(label: string): string {
    return label
        .replaceAll('&laquo;', '«')
        .replaceAll('&raquo;', '»');
}

const compactPagination = computed<CompactItem[]>(() => {
    const links = props.paginationLinks;
    const pageLinks = links
        .map((link) => ({ link, page: Number(link.label.trim()) }))
        .filter(({ link, page }) =>
            Number.isInteger(page) && page > 0 && link.label.trim() === String(page)
        );

    if (pageLinks.length === 0) {
        return [];
    }

    const previousLink = links[0];
    const nextLink = links[links.length - 1];
    const currentPageIndex = pageLinks.findIndex(({ link }) => link.active);
    const startIndex = Math.max(
        0,
        Math.min(currentPageIndex - 1, pageLinks.length - 3),
    );
    const visiblePages = pageLinks.slice(startIndex, startIndex + 3);
    const result: CompactItem[] = [];

    if (previousLink) {
        result.push({ type: 'link', link: previousLink });
    }

    visiblePages.forEach(({ link }) => result.push({ type: 'link', link }));

    if (nextLink) {
        result.push({ type: 'link', link: nextLink });
    }

    return result;
});

</script>

<template>
    <!-- Pagination complète sur écran large -->
    <div v-if="paginationLinks.length > 3" class="hidden sm:flex flex-wrap items-center justify-end space-x-1 mt-4">
        <Link v-for="(link, index) in paginationLinks" :key="index" :href="link.url || '#'" :class="[
            link.active ? 'bg-dark-surface-200 dark:bg-surface-200 text-surface-200 dark:text-dark-surface-200' : 'text-gray-600 dark:text-white',
            link.url ? '' : 'opacity-50 pointer-events-none',
        ]" class="px-3 text-[12px] rounded">
            {{ displayLabel(link.label) }}
        </Link>
    </div>

    <!-- Pagination réduite sur mobile -->
    <div v-if="paginationLinks.length > 3" class="flex sm:hidden flex-nowrap items-center justify-center gap-1 mt-4">
        <template v-for="(item, index) in compactPagination" :key="index">
            <Link :href="item.link.url || '#'" :class="[
                item.link.active ? 'bg-dark-surface-200 dark:bg-surface-200 text-surface-200 dark:text-dark-surface-200' : 'text-gray-600 dark:text-white',
                item.link.url ? '' : 'opacity-50 pointer-events-none',
            ]" class="px-2 py-1 text-[11px] rounded border">
                {{ displayLabel(item.link.label) }}
            </Link>
        </template>
    </div>
</template>
