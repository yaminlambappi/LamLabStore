# Sample work

Add clips here as lowercase, hyphenated pairs such as `sci-fi-teaser.mp4` and `sci-fi-teaser.webp`. Export MP4 with H.264 video at a maximum resolution of 1280×720 and keep each file under 15 MB. Use a matching 16:9 poster, preferably WebP, sized for the clip. Supply English WebVTT captions when speech or sound conveys information.

Add an entry to [config/demos.php](../../config/demos.php) for each clip.

```php
[
    'title' => 'Sci-fi teaser',
    'description' => 'A short visual concept set on a research station.',
    'duration' => '15s',
    'video' => 'sci-fi-teaser.mp4',
    'poster' => 'sci-fi-teaser.webp',
    'captions' => 'sci-fi-teaser.en.vtt', // Optional for clips with no meaningful audio.
],
```

The site lists a clip once its video and poster are both present. The homepage link and sitemap entry appear when the gallery contains a clip. Refresh config with `php artisan config:cache` in production after editing the list.
