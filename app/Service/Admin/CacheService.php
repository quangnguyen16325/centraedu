<?php

namespace App\Service\Admin;

use App\Helpers\CacheHelper;

class CacheService
{
    /**
     * Store data to private cache file.
     *
     * @param string $path
     * @param mixed $data
     *
     * @return void
     */
    public function store(string $path, mixed $data): void
    {
        CacheHelper::put($path, $data);
    }

    /**
     * Get data from cache file.
     *
     * @param string $path
     * @param bool $asArray
     *
     * @return mixed
     */
    public function get(string $path, bool $asArray = false): mixed
    {
        return CacheHelper::get($path, $asArray);
    }

    /**
     * Check if cache file exists.
     *
     * @param string $path
     *
     * @return bool
     */
    public function exists(string $path): bool
    {
        return CacheHelper::exists($path);
    }

    /**
     * Delete cache file.
     *
     * @param string $path
     *
     * @return bool
     */
    public function delete(string $path): bool
    {
        return CacheHelper::delete($path);
    }

    /**
     * Clear all cache files in a directory.
     *
     * @param string $directory
     *
     * @return bool
     */
    public function clearDirectory(string $directory): bool
    {
        return CacheHelper::clearDirectory($directory);
    }
}
