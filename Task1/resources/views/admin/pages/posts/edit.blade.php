<x-layouts.app>
    <x-slot:title>Edit Post</x-slot:title>

    <x-ui.page-header :title="'Edit Post #'.$post['id']">
        <x-slot:actions>
            <x-ui.button color="light" :href="route('admin.posts.index')">Back to list</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <form action="{{ route('admin.posts.update', $post['id']) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.pages.posts._form', ['post' => $post])

        <x-ui.button type="submit" color="primary">Update Post</x-ui.button>
    </form>
</x-layouts.app>
