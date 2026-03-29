<x-layouts.app>
    <x-slot:title>Create Post</x-slot:title>

    <x-ui.page-header title="Create Post">
        <x-slot:actions>
            <x-ui.button color="light" :href="route('admin.posts.index')">Back to list</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <form action="{{ route('admin.posts.store') }}" method="POST">
        @csrf
        @include('admin.pages.posts._form')

        <x-ui.button type="submit" color="primary">Save Post</x-ui.button>
    </form>
</x-layouts.app>
