<?php

declare(strict_types=1);

$htmlPath = dirname(__DIR__, 2) . '/tmp_yt_shorts.html';
if (! is_readable($htmlPath)) {
    fwrite(STDERR, "Missing $htmlPath\n");
    exit(1);
}
$html = file_get_contents($htmlPath);
$data = null;
if (preg_match('/var ytInitialData = (.+?);<\/script>/s', $html, $m)) {
    $data = json_decode($m[1], true);
}
if (! is_array($data) && preg_match('/"ytInitialData"\s*:\s*(\{.+?\})\s*,\s*"ytInitialPlayerResponse"/s', $html, $m)) {
    $data = json_decode($m[1], true);
}
if (! is_array($data) && preg_match('/ytInitialData\s*=\s*(\{.+?\});/s', $html, $m)) {
    $data = json_decode($m[1], true);
}

$found = [];

if (! is_array($data)) {
    if (preg_match_all('/"videoId":"([a-zA-Z0-9_-]{11})"/', $html, $ids, PREG_SET_ORDER)) {
        foreach ($ids as $match) {
            $found[$match[1]] = $match[1];
        }
    }
    if (preg_match_all('/"headline":\{"simpleText":"((?:[^"\\\\]|\\\\.)*)"\}/u', $html, $titles, PREG_SET_ORDER)) {
        $i = 0;
        foreach (array_keys($found) as $id) {
            if (isset($titles[$i])) {
                $found[$id] = stripcslashes($titles[$i][1]);
            }
            $i++;
        }
    }
    echo json_encode(array_values(array_map(
        fn (string $id, string $title): array => ['youtube_id' => $id, 'title' => $title],
        array_keys($found),
        array_values($found)
    )), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
    echo 'count: ' . count($found) . "\n";
    exit(0);
}

$walk = function ($node) use (&$walk, &$found): void {
    if (! is_array($node)) {
        return;
    }
    if (isset($node['reelItemRenderer']['videoId'], $node['reelItemRenderer']['headline']['simpleText'])) {
        $id = $node['reelItemRenderer']['videoId'];
        $title = $node['reelItemRenderer']['headline']['simpleText'];
        $found[$id] = $title;
    }
    if (isset($node['gridVideoRenderer']['videoId'])) {
        $id = $node['gridVideoRenderer']['videoId'];
        $title = $node['gridVideoRenderer']['title']['simpleText']
            ?? $node['gridVideoRenderer']['title']['runs'][0]['text']
            ?? $id;
        $found[$id] = $title;
    }
    if (isset($node['videoId'], $node['title']['simpleText']) && strlen($node['videoId']) === 11) {
        $found[$node['videoId']] = $node['title']['simpleText'];
    }
    foreach ($node as $v) {
        $walk($v);
    }
};
$walk($data);

if ($found === [] && preg_match_all('/"videoId":"([a-zA-Z0-9_-]{11})"/', $html, $idMatches)) {
    $labels = [];
    if (preg_match_all('/"accessibilityData":\{"label":"((?:[^"\\\\]|\\\\.)*)"\}/u', $html, $labelMatches)) {
        $labels = array_map(static fn (string $s): string => stripcslashes($s), $labelMatches[1]);
    }
    $uniqueIds = array_values(array_unique($idMatches[1]));
    foreach ($uniqueIds as $i => $id) {
        $label = $labels[$i] ?? $id;
        if (preg_match('/^(.+?)\s*-\s*\d+\s*(?:minutos|segundos)/u', $label, $tm)) {
            $title = trim($tm[1]);
        } else {
            $title = $label;
        }
        $found[$id] = $title;
    }
}

echo json_encode(array_map(
    fn (string $id, string $title): array => ['youtube_id' => $id, 'title' => $title],
    array_keys($found),
    array_values($found)
), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
echo 'count: ' . count($found) . "\n";
