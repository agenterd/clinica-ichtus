<?php

declare(strict_types=1);

$htmlPath = dirname(__DIR__, 2) . '/tmp_yt_shorts.html';
$html = is_readable($htmlPath) ? file_get_contents($htmlPath) : '';
preg_match_all('/"videoId":"([a-zA-Z0-9_-]{11})"/', $html, $m);
$ids = array_values(array_unique($m[1] ?? []));
$out = [];
foreach ($ids as $id) {
    $url = 'https://www.youtube.com/oembed?url=' . rawurlencode('https://www.youtube.com/shorts/' . $id) . '&format=json';
    $json = @file_get_contents($url);
    if ($json === false) {
        continue;
    }
    $data = json_decode($json, true);
    $out[] = ['youtube_id' => $id, 'title' => $data['title'] ?? $id];
    usleep(200000);
}
echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
