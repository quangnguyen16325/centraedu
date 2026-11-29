<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Throwable;

class CacheHelper
{
    public const PRIVATE_DISK = 'private_cache';
    private const LEGACY_PUBLIC_DISK = 'public';

    /**
     * Store a JSON cache payload on the private cache disk and purge any legacy public copy.
     *
     * @param string $path
     * @param mixed $data
     *
     * @return void
     */
    public static function put(string $path, mixed $data): void
    {
        $content = is_string($data) ? $data : json_encode($data, JSON_UNESCAPED_UNICODE);
        Storage::disk(self::PRIVATE_DISK)->put($path, (string)$content);

        try {
            $publicDisk = Storage::disk(self::LEGACY_PUBLIC_DISK);

            if ($publicDisk->exists($path)) {
                $publicDisk->delete($path);
            }
        } catch (Throwable) {
        }
    }

    /**
     * Check whether a JSON cache file exists in private storage or legacy fallback.
     *
     * @param string $path
     *
     * @return bool
     */
    public static function exists(string $path): bool
    {
        try {
            if (Storage::disk(self::PRIVATE_DISK)->exists($path)) {
                return true;
            }

            return Storage::disk(self::LEGACY_PUBLIC_DISK)->exists($path);
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Read raw JSON string from private storage with legacy public fallback.
     *
     * @param string $path
     *
     * @return string|null
     */
    public static function getRaw(string $path): ?string
    {
        try {
            $privateDisk = Storage::disk(self::PRIVATE_DISK);

            if ($privateDisk->exists($path)) {
                return $privateDisk->get($path);
            }

            $publicDisk = Storage::disk(self::LEGACY_PUBLIC_DISK);

            if ($publicDisk->exists($path)) {
                return $publicDisk->get($path);
            }

            return null;
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Read and decode a JSON cache file.
     *
     * @param string $path
     * @param bool $assoc
     *
     * @return mixed
     */
    public static function get(string $path, bool $assoc = false): mixed
    {
        $raw = static::getRaw($path);

        if (null === $raw) {
            return null;
        }

        return json_decode($raw, $assoc);
    }

    /**
     * Read and decode a JSON cache file, guaranteed to return an array.
     *
     * @param string $path
     *
     * @return array
     */
    public static function getArray(string $path): array
    {
        $data = static::get($path);

        if (is_array($data)) {
            return $data;
        }

        if (is_object($data)) {
            return (array)$data;
        }

        return [];
    }

    /**
     * Read and decode a JSON cache file, guaranteed to return a list.
     *
     * @param string $path
     *
     * @return array
     */
    public static function getList(string $path): array
    {
        $data = static::get($path);

        return is_array($data) ? $data : [];
    }

    /**
     * Delete a JSON cache file from both private and legacy public disks.
     *
     * @param string $path
     *
     * @return bool
     */
    public static function delete(string $path): bool
    {
        $deletedPrivate = Storage::disk(self::PRIVATE_DISK)->delete($path);
        $deletedLegacy = Storage::disk(self::LEGACY_PUBLIC_DISK)->delete($path);

        return $deletedPrivate || $deletedLegacy;
    }

    /**
     * Clear a JSON cache directory from both private and legacy public disks.
     *
     * @param string $directory
     *
     * @return bool
     */
    public static function clearDirectory(string $directory): bool
    {
        $deletedPrivate = Storage::disk(self::PRIVATE_DISK)->deleteDirectory($directory);
        $deletedLegacy = Storage::disk(self::LEGACY_PUBLIC_DISK)->deleteDirectory($directory);

        return $deletedPrivate || $deletedLegacy;
    }
}
