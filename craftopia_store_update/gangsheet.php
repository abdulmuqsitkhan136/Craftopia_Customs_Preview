<?php
/**
 * gangsheet.html is now the real page (same reason index.html replaced
 * index.php — opening a .php file directly, without a running PHP
 * server, just dumps its raw source code instead of rendering it).
 *
 * This file only exists so any old links/bookmarks to gangsheet.php
 * still land in the right place when served through a real PHP server
 * (e.g. your live Hostinger site).
 */
header('Location: gangsheet.html');
exit;
