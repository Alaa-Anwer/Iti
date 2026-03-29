<x-layouts.app>
    <x-slot:title>Welcome</x-slot:title>

    <div class="space-y-6">
        <x-ui.card>
            <h1 class="text-2xl font-semibold text-slate-900">Laravel 13 Posts Demo</h1>
            <p class="mt-2 text-slate-600">
                This project uses a file-based posts CRUD and reusable Blade components powered by Tailwind CSS.
            </p>
        </x-ui.card>

        <div class="flex flex-wrap gap-2">
            <x-ui.button color="primary" :href="route('admin.posts.index')">Go to Posts</x-ui.button>
        </div>
    </div>
</x-layouts.app>
