<x-layouts.app>
    <x-slot:title>Posts List</x-slot:title>

    <x-ui.page-header title="Posts">
        <x-slot:actions>
            <x-ui.button color="primary" :href="route('admin.posts.create')">Add New Post</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    @if($posts->isEmpty())
        <x-ui.card>
            <p class="text-slate-600">No posts found. Create your first post.</p>
        </x-ui.card>
    @else
        <x-ui.table>
            <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">ID</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Title</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Description</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
            @foreach($posts as $post)
                <tr>
                    <td class="px-4 py-3 align-top text-slate-700">{{ $post->id }}</td>
                    <td class="px-4 py-3 align-top font-medium text-slate-900">{{ $post->title }}</td>
                    <td class="px-4 py-3 align-top text-slate-600">{{ \Illuminate\Support\Str::limit($post->description, 80) }}</td>
                    <td class="px-4 py-3 align-top">
                        <div class="flex flex-wrap gap-2">
                            <x-ui.button color="light" :href="route('admin.posts.show', $post)">View</x-ui.button>
                            <x-ui.button color="light" :href="route('admin.posts.edit', $post)">Edit</x-ui.button>

                            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post?');">
                                @csrf
                                @method('DELETE')
                                <x-ui.button type="submit" color="danger">Delete</x-ui.button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </x-ui.table>

        <div class="mt-6">
            {{ $posts->links() }}
        </div>
    @endif
</x-layouts.app>
