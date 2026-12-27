<?php

// Liveness only: no session, no database access, no details. A database
// outage therefore does not make the platform restart the web server.

header('Content-Type: application/json');
header('Cache-Control: no-store');

echo '{"status":"ok"}';
