<?php

return [
    // Annual dues a member pays to activate their account (GHS). Used for new registrations and for existing members who activate later.
    'activation_fee' => (float) env('DUES_ACTIVATION_FEE', 50),
    'activation_plan_name' => 'Annual Membership Dues',
];
