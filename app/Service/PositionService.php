<?php

namespace App\Service;
use App\Models\Position;
class PositionService
{
    public function create(array $data)
    {
        return Position::create($data);
    }
}