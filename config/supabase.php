<?php

return [

    /*
    | Base project URL only — NOT /rest/v1/
    | Example: https://your-project-id.supabase.co
    */
    'url' => rtrim(preg_replace('#/rest/v1/?$#', '', (string) env('SUPABASE_URL', '')), '/'),

    'service_key' => trim((string) env('SUPABASE_SERVICE_KEY', '')),

    'bucket' => trim((string) env('SUPABASE_BUCKET', 'gown-images')),

];
