<?php

namespace App\Services;

use App\Contracts\FeedbackSaverInterface;

class DatabaseFeedbackSaver implements FeedbackSaverInterface
{
    public function save(array $data): array
    {
        return [
            'id' => (string) str()->uuid(),
            'name' => $data['name'],
            'appeal' => $data['appeal'],
            'target' => 'database',
            'saved_to' => 'database',
        ];
    }
}
