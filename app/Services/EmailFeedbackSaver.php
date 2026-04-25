<?php

namespace App\Services;

use App\Contracts\FeedbackSaverInterface;

class EmailFeedbackSaver implements FeedbackSaverInterface
{
    public function save(array $data): array
    {
        return [
            'id' => (string) str()->uuid(),
            'name' => $data['name'],
            'appeal' => $data['appeal'],
            'target' => 'email',
            'saved_to' => 'email',
        ];
    }
}
