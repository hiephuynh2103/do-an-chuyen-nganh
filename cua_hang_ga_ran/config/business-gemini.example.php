<?php
// Gemini key is independent from the previous OpenAI configuration.
// Use a Google AI Studio Free Tier project for free quota. A paid project may incur charges.
return [
    'enabled' => true,
    'api_key' => 'CHANGE_ME',
    'model' => 'gemini-3.5-flash-lite',
    'max_output_tokens' => 4096,
    'timeout_seconds' => 65,
    'ca_bundle' => '',
];
