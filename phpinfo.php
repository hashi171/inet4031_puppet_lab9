# --- phpinfo test page managed inline ---
file { '/var/www/html/phpinfo.php':
  ensure  => file,
  content => "<?php\nphpinfo();\n?>\n",
  notify  => Service['apache2'],
  require => Package['apache2'],
}
