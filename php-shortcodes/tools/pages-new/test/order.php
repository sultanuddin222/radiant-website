<?php
require __DIR__ . '/wp.php';
$S = __DIR__ . '/../out/snippets/';
$old = '/mnt/project-files/php-shortcodes/snippets/radiant-footer.php'; // footer currently on the site
foreach ([[$S.'radiant-footer.php', $S.'radiant-contact.php'], [$S.'radiant-contact.php', $S.'radiant-footer.php']] as $i => $pair) {
  $cmd = 'php -r ' . escapeshellarg('require "' . __DIR__ . '/wp.php"; require "' . $pair[0] . '"; eval("?>" . file_get_contents("' . $pair[1] . '")); echo "ok";');
  echo "order $i: ", trim(shell_exec($cmd . ' 2>&1')), "\n";
}
$cmd = 'php -r ' . escapeshellarg('require "' . __DIR__ . '/wp.php"; require "' . $old . '"; eval("?>" . file_get_contents("' . $S . 'radiant-contact.php")); echo "ok";');
echo "old footer + new contact: ", trim(shell_exec($cmd . ' 2>&1')), "\n";
$cmd = 'php -r ' . escapeshellarg('require "' . __DIR__ . '/wp.php"; require "' . $old . '"; eval("?>" . file_get_contents("/mnt/project-files/php-shortcodes/snippets/radiant-contact.php")); echo "ok";');
echo "old footer + OLD contact (expected the reported error?): ", trim(shell_exec($cmd . ' 2>&1')), "\n";
