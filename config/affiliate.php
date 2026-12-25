<?php

/**
 * RayLife Affiliate System Configuration
 */

return [
    /*
    |--------------------------------------------------------------------------
    | Top Performer Bonus
    |--------------------------------------------------------------------------
    |
    | Bonus amount (in Rupiah) awarded to the top commission earner
    | over the rolling 3-month period.
    | "Stay tuned" — set this value once reward details are finalized.
    |
    */
    'top_performer_bonus' => 0,

    /*
    |--------------------------------------------------------------------------
    | Rolling Leaderboard Months
    |--------------------------------------------------------------------------
    |
    | Number of months to look back for the commission leaderboard.
    | Default: 3 months.
    |
    */
    'leaderboard_months' => 3,
];
