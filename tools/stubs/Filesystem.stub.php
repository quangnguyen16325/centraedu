<?php

namespace Illuminate\Contracts\Filesystem;

use Aws\S3\S3Client;
use DateTimeInterface;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * @method string url(string $path)
 * @method string temporaryUrl(string $path, DateTimeInterface $expiration, array<mixed> $options = [])
 * @method array<string, mixed> temporaryUploadUrl(string $path, DateTimeInterface $expiration, array<mixed> $options = [])
 * @method StreamedResponse download(string $path, ?string $name = null, array<string, mixed> $headers = [])
 * @method StreamedResponse response(string $path, ?string $name = null, array<string, mixed> $headers = [], ?string $disposition = 'inline')
 * @method string|false mimeType(string $path)
 * @method S3Client getClient()
 */
interface Filesystem
{
}
