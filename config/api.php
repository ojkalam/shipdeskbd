<?php

return [

    // Requests per minute allowed per API key.
    'rate_limit' => (int) env('API_RATE_LIMIT', 60),

];
