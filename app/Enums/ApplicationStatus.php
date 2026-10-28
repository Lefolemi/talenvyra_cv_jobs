<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case NEW = 'new';
    case SCREENING = 'screening';
    case INTERVIEW = 'interview';
    case HIRED = 'hired';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match($this) {
            self::NEW => 'New Applicant',
            self::SCREENING => 'In Screening',
            self::INTERVIEW => 'Interview Stage',
            self::HIRED => 'Hired',
            self::REJECTED => 'Rejected',
        };
    }
}