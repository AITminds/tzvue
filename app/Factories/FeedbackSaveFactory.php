<?php

namespace App\Factories;

use App\Contracts\FeedbackSaverInterface;
use App\Services\DatabaseFeedbackSaver;
use App\Services\EmailFeedbackSaver;
use InvalidArgumentException;

class FeedbackSaveFactory
{
    public static function make(string $target): FeedbackSaverInterface
    {
        return match ($target) {
            'database' => new DatabaseFeedbackSaver(),
            'email' => new EmailFeedbackSaver(),
            default => throw new InvalidArgumentException('Unsupported save target.'),
        };
    }
}
