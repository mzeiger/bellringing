<?php

/**
 * Production mail settings for newbellringing (gitignored — deploy via FTP).
 * From address matches bellringingreminder.php, which successfully sends on this host.
 */
return [
    'from' => [
        'name' => 'Monument Hill Kiwanis Bell Ringing',
        'address' => 'noreply-bellringing@monumenthillkiwanis.org',
    ],
    'smtp' => [
        'enabled' => false,
        'host' => 'mail.monumenthillkiwanis.org',
        'port' => 587,
        'user' => '',
        'pass' => '',
        'secure' => 'tls',
    ],
];
