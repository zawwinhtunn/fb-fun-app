<?php
error_reporting(0);
ini_set('max_execution_time',600);
ini_set('memory_limit', '128M');

$DATA = $TEMP = array();

// The MySQL credentials
$DATA['host'] = '<%dbhost%>';
$DATA['user'] = '<%dbuser%>';
$DATA['pass'] = '<%dbpass%>';
$DATA['name'] = '<%dbdatabase%>';

// The themes directory
$DATA['root_path'] = '<%baseurl%>';

// The themes directory
$DATA['theme_path'] = 'themes';

// The plugins directory
$DATA['plugin_path'] = 'plugins';

// The apps directory
$DATA['app_path'] = 'apps';

// The fonts directory
$DATA['fonts_path'] = 'fonts';

// The backup directory
$DATA['backup_dir'] = 'backups';

$action = array('app'			=> 'app',
				'apps'		    => 'apps',
				'share'		    => 'share',
				'result'		=> 'result',
				'filter'		=> 'filter',
				'page'			=> 'page'
				);