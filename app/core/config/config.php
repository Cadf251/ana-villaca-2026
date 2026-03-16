<?php

// use Cadud\Helpers\Email\Mailer;
use Cadud\Helpers\Support\GenerateLog;

// Settings
// $useDbConn = false;
// $useMailer = false;

// Other
GenerateLog::config("logs/");
GenerateLog::observe();

// if ($useMailer) {
//   Mailer::config(
//     $_ENV["SMTP_HOST"],
//     $_ENV["SMTP_USER"],
//     $_ENV["SMTP_PASS"],
//     (int)$_ENV["SMTP_PORT"],
//     $_ENV["SMTP_FROM_EMAIL"],
//     $_ENV["SMTP_FROM_NAME"] ?? ''
//   );
// }