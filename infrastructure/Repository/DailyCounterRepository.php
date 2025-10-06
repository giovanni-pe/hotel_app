<?php

namespace Infrastructure\Repository;

use Domain\Entity\DailyCounter;
use Exception;


class DailyCounterRepository
{
    private const FILE = __DIR__ . '/../../storage/counters/rc_ra.json';

    public function find(string $date, string $type): ?DailyCounter
    {
        $data = $this->load();
        $key  = strtoupper("$type-$date");

        if (!isset($data[$key])) return null;

        $entry = new DailyCounter();
        $entry->set_date($date);
        $entry->set_type($type);
        $entry->set_correlative((int)$data[$key]);

        return $entry;
    }

    public function increment(string $date, string $type): int
    {
        $type = strtoupper($type);
        $key  = "$type-$date";

        $fp = fopen(self::FILE, 'c+');
        if (!$fp) throw new Exception('No se pudo abrir rc_ra.json');

        flock($fp, LOCK_EX);

        $json = stream_get_contents($fp);
        $data = $json ? json_decode($json, true) ?: [] : [];

        $next = ($data[$key] ?? 0) + 1;
        $data[$key] = $next;

        rewind($fp);
        fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        ftruncate($fp, ftell($fp));

        flock($fp, LOCK_UN);
        fclose($fp);

        return $next;
    }
    private function load(): array
    {
        if (!file_exists(self::FILE)) return [];
        $json = file_get_contents(self::FILE);
        return $json ? json_decode($json, true) ?: [] : [];
    }
}
