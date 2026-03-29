<?php

namespace App\Services;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class PostService
{
    private const POSTS_FILE = 'posts.json';

    public function all(): array
    {
        return $this->readPosts();
    }

    public function findById(int $id): ?array
    {
        foreach ($this->readPosts() as $post) {
            if ((int) $post['id'] === $id) {
                return $post;
            }
        }

        return null;
    }

    public function create(array $data): array
    {
        $posts = $this->readPosts();

        $post = [
            'id' => $this->nextId($posts),
            'title' => $data['title'],
            'description' => $data['description'],
        ];

        $posts[] = $post;

        $this->debug('create called', [
            'new_post_id' => $post['id'],
            'total_posts_after_append' => count($posts),
        ]);

        $this->writePosts($posts);

        return $post;
    }

    public function update(int $id, array $data): bool
    {
        $posts = $this->readPosts();

        foreach ($posts as $index => $post) {
            if ((int) $post['id'] === $id) {
                $posts[$index]['title'] = $data['title'];
                $posts[$index]['description'] = $data['description'];

                $this->debug('update called', [
                    'post_id' => $id,
                    'total_posts' => count($posts),
                ]);

                $this->writePosts($posts);

                return true;
            }
        }

        return false;
    }

    public function delete(int $id): bool
    {
        $posts = $this->readPosts();

        foreach ($posts as $index => $post) {
            if ((int) $post['id'] === $id) {
                unset($posts[$index]);

                // Re-index array to keep JSON structure predictable.
                $this->debug('delete called', [
                    'post_id' => $id,
                    'total_posts_after_delete' => count($posts),
                ]);

                $this->writePosts(array_values($posts));

                return true;
            }
        }

        return false;
    }

    public function nextId(array $posts): int
    {
        if ($posts === []) {
            return 1;
        }

        $maxId = max(array_map(static fn(array $post): int => (int) $post['id'], $posts));

        return $maxId + 1;
    }

    private function readPosts(): array
    {
        $this->ensurePostsFileExists();

        try {
            $raw = $this->postsDisk()->get(self::POSTS_FILE);
        } catch (Throwable $exception) {
            $this->debug('read failed, returning empty array', [
                'error' => $exception->getMessage(),
            ]);

            return [];
        }

        if (trim($raw) === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        if (! is_array($decoded)) {
            $this->debug('corrupted json detected, returning empty array', [
                'file_path' => $this->postsDisk()->path(self::POSTS_FILE),
            ]);

            return [];
        }

        // Keep only valid post-like records to avoid runtime errors.
        return array_values(array_filter($decoded, static function ($item): bool {
            return is_array($item)
                && isset($item['id'], $item['title'], $item['description'])
                && is_numeric($item['id'])
                && is_string($item['title'])
                && is_string($item['description']);
        }));
    }

    private function writePosts(array $posts): void
    {
        $this->ensurePostsFileExists();

        $payload = json_encode($posts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        if ($payload === false) {
            throw new RuntimeException('Failed to encode posts data to JSON.');
        }

        // First write attempt.
        $written = $this->postsDisk()->put(self::POSTS_FILE, $payload);

        // Fallback: re-ensure file then retry once.
        if (! $written) {
            $this->ensurePostsFileExists();
            $written = $this->postsDisk()->put(self::POSTS_FILE, $payload);
        }

        $this->debug('write called', [
            'written' => $written,
            'post_count' => count($posts),
            'file_path' => $this->postsDisk()->path(self::POSTS_FILE),
        ]);

        if (! $written) {
            Log::error('PostService failed to persist posts.json', [
                'file_path' => $this->postsDisk()->path(self::POSTS_FILE),
                'post_count' => count($posts),
            ]);

            throw new RuntimeException('Unable to save posts to storage/app/posts.json.');
        }
    }

    private function ensurePostsFileExists(): void
    {
        if (! $this->postsDisk()->exists(self::POSTS_FILE)) {
            $this->postsDisk()->put(self::POSTS_FILE, '[]');

            $this->debug('posts file created', [
                'file_path' => $this->postsDisk()->path(self::POSTS_FILE),
            ]);
        }
    }

    private function postsDisk(): FilesystemAdapter
    {
        // Explicitly target storage/app/posts.json as required.
        return Storage::build([
            'driver' => 'local',
            'root' => storage_path('app'),
            'throw' => false,
        ]);
    }

    private function debug(string $message, array $context = []): void
    {
        // Temporary debug logs requested for write verification.
        if (config('app.debug')) {
            Log::debug('PostService: ' . $message, $context);
        }
    }
}
