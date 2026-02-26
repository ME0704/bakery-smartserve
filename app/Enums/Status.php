<?php

    namespace App\Enums;

    interface Status
    {
        const ACTIVE       = 5;
        const INACTIVE     = 10;
        const RESERVED     = 15;
        const OCCUPIED     = 20;
        const BILL_PRINTED = 25;
        const AVAILABLE    = 30;
    }
