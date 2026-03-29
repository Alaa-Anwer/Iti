<x-layouts.app>
    <x-slot:title>View Post</x-slot:title>

    <x-ui.page-header :title="$post['title']">
        <x-slot:actions>
            <x-ui.button color="light" :href="route('admin.posts.index')">Back to list</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card>
        <p class="mb-3 text-sm font-medium text-slate-500">Post ID: {{ $post['id'] }}</p>
        <div class="whitespace-pre-wrap leading-7 text-slate-700">{{ $post['description'] }}</div>
    </x-ui.card>

    <div class="mt-5 flex flex-wrap gap-2">
        <x-ui.button color="primary" :href="route('admin.posts.edit', $post['id'])">Edit</x-ui.button>

        <form action="{{ route('admin.posts.destroy', $post['id']) }}" method="POST" onsubmit="return confirm('Delete this post?');">
            @csrf
            @method('DELETE')
            <x-ui.button type="submit" color="danger">Delete</x-ui.button>
        </form>
    </div>
</x-layouts.app>
