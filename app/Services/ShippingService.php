<?php

namespace App\Services;

class ShippingService
{

    public function setShippingCost($cost)
    {
        session(['pos.shipping' => $cost]);
    }
}
