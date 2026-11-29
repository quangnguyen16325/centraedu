<?php

return [
    'ffmpeg_path' => env('HLS_FFMPEG_PATH', 'ffmpeg'),
    'ffprobe_path' => env('HLS_FFPROBE_PATH', 'ffprobe'),
    'output_disk' => env('HLS_OUTPUT_DISK', 'r2'),
    'output_prefix' => env('HLS_OUTPUT_PREFIX', 'hls_output'),
    'segment_duration' => (int)env('HLS_SEGMENT_DURATION', 6),
    'key_ttl' => (int)env('HLS_KEY_TTL', 28800),
];
