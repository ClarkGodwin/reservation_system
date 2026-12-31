<script setup lang="ts"></script>

<template>
    <article class="w-full max-w-[22rem] overflow-hidden rounded-2xl border border-zinc-200 bg-white text-zinc-900">
        <div class="relative h-[4.25rem] bg-indigo-600">
            <div class="absolute left-1/2 top-full grid size-14 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full border-4 border-white bg-zinc-900 text-sm font-semibold text-white">
                SW
            </div>
        </div>

        <div class="flex flex-col items-center px-4 pb-5 pt-10 text-center">
            <h2 class="font-semibold">Haircut</h2>

            <div class="mt-1 flex flex-wrap items-center justify-center gap-2 text-sm text-zinc-600">
                <span>Sarah Weber</span>
                <span class="rounded-full bg-zinc-100 px-2 py-0.5 text-xs">
                    ★ 4.8/5
                </span>
                <span aria-hidden="true">·</span>
                <span>45 min</span>
            </div>

            <div class="mt-1 flex items-center gap-2 text-sm">
                <span aria-label="4 out of 5 stars" class="tracking-tight">
                    <span class="text-orange-500">★★★★</span><span class="text-zinc-300">★</span>
                </span>
                <a href="#" class="text-blue-700 underline">See 32 reviews</a>
            </div>

            <p class="mt-2 text-2xl font-bold">€30</p>

            <p class="mt-1 text-xs font-medium text-green-700">
                <span aria-hidden="true">●</span> Active
            </p>

            <div class="mt-2 flex gap-2">
                <button
                    type="button"
                    class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium hover:bg-zinc-50"
                >
                    Edit
                </button>
                <button
                    type="button"
                    class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium hover:bg-zinc-50"
                >
                    Delete
                </button>
            </div>
        </div>
    </article>
</template>
