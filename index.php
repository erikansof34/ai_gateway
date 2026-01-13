<?php
// Simple forwarder to the CodeIgniter front controller under /public.
// This replaces the legacy preview entrypoint so /ai_gateway/index.php and /ai_gateway/ both hit CI routes (including /api/*).
require __DIR__ . '/public/index.php';
