<?php
namespace App\Enum;

enum RoomType: string
{
    case Lecture = 'lecture';
    case Lab = 'lab';
    case Meeting = 'meeting';
}