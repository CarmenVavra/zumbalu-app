<?php

// No scheduled tasks. In production QUEUE_CONNECTION=sync sends mails immediately
// (netcup webhosting has no long-running queue worker); locally start.bat runs queue:listen.
