<?php

namespace App\Enums;

enum Month: string
{
    case January = '01';
    case February = '02';
    case March = '03';
    case April = '04';
    case May = '05';
    case June = '06';
    case July = '07';
    case August = '08';
    case September = '09';
    case October = '10';
    case November = '11';
    case December = '12';

    public static function fromValue(int $value): self
    {
        $monthMapping = [
            1 => self::January,
            2 => self::February,
            3 => self::March,
            4 => self::April,
            5 => self::May,
            6 => self::June,
            7 => self::July,
            8 => self::August,
            9 => self::September,
            10 => self::October,
            11 => self::November,
            12 => self::December,
        ];

        if (!isset($monthMapping[$value])) {
            throw new \InvalidArgumentException("Invalid month value: $value");
        }

        return $monthMapping[$value];
    }
}
