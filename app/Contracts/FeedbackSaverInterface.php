<?php

namespace App\Contracts;

interface FeedbackSaverInterface
{
    public function save(array $data): array;
}
