<?php

    namespace App\Enums;

    enum BookingType: string
    {
        case PACKAGE = 'package';
        case CUSTOM = 'custom';
    }
