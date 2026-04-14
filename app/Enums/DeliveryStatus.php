<?php

namespace App\Enums;

enum DeliveryStatus: string
{
    case Preparing = 'preparing';
    case PickedUp = 'picked_up';
    case OutForDelivery = 'out_for_delivery';
    case Delivered = 'delivered';
}

