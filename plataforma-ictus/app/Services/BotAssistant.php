<?php

namespace App\Services;

use App\Models\Bot;
use Illuminate\Support\Collection;

class BotAssistant
{
    public function findBestMatch(string $query): ?Bot
    {
        $query = $this->normalize($query);
        if ($query === '') {
            return null;
        }

        $best = null;
        $bestScore = 0;

        foreach ($this->activeEntries() as $entry) {
            $score = $this->scoreEntry($entry, $query);
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $entry;
            }
        }

        return $bestScore >= 2 ? $best : null;
    }

    /** @return Collection<int, Bot> */
    public function suggestions(int $limit = 6): Collection
    {
        return $this->activeEntries()->take($limit)->values();
    }

    /** @return Collection<int, Bot> */
    private function activeEntries(): Collection
    {
        return Bot::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    private function scoreEntry(Bot $entry, string $query): int
    {
        $haystack = $this->normalize(implode(' ', array_filter([
            $entry->question,
            $entry->keywords,
            strip_tags($entry->answer),
        ])));

        $score = 0;

        if (str_contains($haystack, $query)) {
            $score += 12;
        }

        foreach ($this->words($query) as $word) {
            if (str_contains($haystack, $word)) {
                $score += 3;
            }
        }

        return $score;
    }

    /** @return list<string> */
    private function words(string $text): array
    {
        $parts = preg_split('/\s+/u', $this->normalize($text), -1, PREG_SPLIT_NO_EMPTY);

        return array_values(array_filter($parts, fn (string $word): bool => mb_strlen($word) >= 3));
    }

    private function normalize(string $text): string
    {
        $text = mb_strtolower(trim($text));

        return preg_replace('/\s+/u', ' ', $text) ?? $text;
    }
}
