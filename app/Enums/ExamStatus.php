<?php

namespace App\Enums;

enum ExamStatus: string
{
    case Draft = 'draft';
    case Upcoming = 'upcoming';
    case Ongoing = 'ongoing';
    case Ended = 'ended';
    case Completed = 'completed';
}
