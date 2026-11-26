<?php
// Optional: paste an Anthropic API key to turn on the AI second look.
// With it, answers the keyword grader marks wrong are re-checked by Claude, so a
// correct answer in different words is not failed. Leave empty to grade by keywords only.
return [
    'anthropic_api_key' => '',
    'anthropic_model' => 'claude-haiku-5-5',
];
