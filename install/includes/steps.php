<?php
$steps = array(

	// Step 1
	array(
		'name' => 'Select your language',

		'fields' => array(

			array(
				'type' => 'info',
				'value' => 'To begin, please select the preferred language and click on "Next".',
			),

			array(
				'type' => 'language',
				'label' => 'Language',
				'name' => 'language',
			),
		),
	),

	// Step 2
	array(
		'name' => 'License verification',

		'fields' => array(

			array(
				'type' => 'info',
				'value' => 'Welcome to the "PHPFunApps" installation wizard.
				This automatic wizard will help you get the system up and running in just a couple of minutes.
				Please type in the license key that was given to you by an operator.',
			),
			array(
				'type' => 'info',
				'value' => 'You can get it in the Customer Area in our website.',
			),

			array(
				'type' => 'text',
				'label' => 'License Key',
				'name' => 'license_number',
				'attributes' => array('class' => 'medium'),
				'default' => '',
				'validate' => array(
					array('rule' => 'required'),
					array(
						'rule' => 'validate_license',
						'error' => 'License number does not appear to be valid.'
					),
				),
			),
		),
	),

	// Step 3
	array(
		'name' => 'Server requirements',

		'fields' => array(

			array(
				'type' => 'info',
				'value' => 'Before proceeding with the full installation, we will carry out some tests on your server configuration to ensure that you are able to install and run our software.
				Please ensure you read through the results thoroughly and do not proceed until all the required tests are passed.',
			),

			array(
				'type' => 'info',
				'value' => 'And this wizard will create the Config File',
			),

			array(
				'type' => 'php-config',
				'label' => 'Required PHP settings',
				'items' => array(
					'php_version' => array('>=5.4', 'PHP Version'),
					'register_globals' => false,
					'upload_max_filesize' => '>=5mb',
				),
			),

			// Check loaded PHP modules
			array(
				'type' => 'php-modules',
				'label' => 'Required PHP modules',
				'items' => array(
					'mysqli' => array(true, 'MySQLi'), 
					'curl' => array(true, 'cURL'),
				),
			),

			array(
				'type' => 'file-permissions',
				'label' => 'Folders and files',
				'items' => array(
					'./config.php' => 'write',
				),
			),
		),
	),

	// Step 4
	array(
		'name' => 'Folder paths',

		'fields' => array(

			array(
				'type' => 'info',
				'value' => 'We have automatically predefined the paths required by the system. Please make sure everything is correct before you continue on to the next step.',
			),
			array(
				'type' => 'info',
				'value' => 'You need to set the absolute path of the script. For example: /licensing (Without the dash at the end.',
			),

			array(
				'type' => 'text',
				'label' => 'Website URL',
				'name' => 'virtual_path',
				'default' => rtrim(preg_replace('#/install/$#', '', VIRTUAL_PATH), '').'',
				'validate' => array(
					array('rule' => 'required'),
				),
			),

			array(
				'type' => 'text',
				'label' => 'Installation path',
				'name' => 'system_path',
				'default' => rtrim(preg_replace('#/install/$#', '', BASE_PATH), '').'',
				'validate' => array(
					array('rule' => 'required'), 
					array('rule' => 'validate_system_path'), 
				),
			),
		),
	),

	// Step 5
	array(
		'name' => 'Database settings',

		'fields' => array(

			array(
				'type' => 'info',
				'value' => 'Specify your database settings here. Please note that the database for our software must be created prior to this step. If you have not created one yet, do so now.',
			),

			array(
				'label' => 'Database hostname',
				'name' => 'db_hostname',
				'type' => 'text',
				'default' => 'localhost',
				'validate' => array(
					array('rule' => 'required'),
				),
			),

			array(
				'label' => 'Database username',
				'name' => 'db_username',
				'type' => 'text',
				'default' => '',
				'validate' => array(
					array('rule' => 'required'),
				),
			),

			array(
				'label' => 'Database password',
				'name' => 'db_password',
				'type' => 'text',
				'default' => '',
				'validate' => array(
					array('rule' => 'required'),
				),
			),

			array(
				'label' => 'Database name',
				'name' => 'db_name',
				'type' => 'text',
				'default' => '',
				'highlight_on_error' => false,
				'validate' => array(
					array('rule' => 'required'),
					array(
						'rule' => 'database',
						'params' => array(
							'db_host' => 'db_hostname',
							'db_user' => 'db_username',
							'db_pass' => 'db_password',
							'db_name' => 'db_name'
						)
					),
				),
			),
		),
	),

	// Step 6
	array(
		'name' => 'Ready to install',

		'fields' => array(

			array(
				'type' => 'info',
				'value' => 'We are now ready to proceed with installation. At this step we will attempt to create all required tables and populate them with data. Should something go wrong, go back to the Database Settings step and make sure everything is correct.',
			),
		),

		'callbacks' => array(
			array('name' => 'install'),
		),
	),

	// Step 7
	array(
		'name' => 'Administrator account',

		'fields' => array(

			array(
				'type' => 'info',
				'value' => 'Database tables have been successfully created and populated with data!',
			),
			array(
				'type' => 'info',
				'value' => 'You may now set up an administrator account for yourself. This will allow you to manage the website through the control panel.',
			),

			array(
				'label' => 'Email',
				'name' => 'user_email',
				'type' => 'text',
				'default' => '',
				'validate' => array(
					array('rule' => 'required'), 
					array('rule' => 'valid_email'),
				),
			),
			array(
				'label' => 'Your Name',
				'name' => 'name',
				'type' => 'text',
				'default' => '',
				'validate' => array(
					array('rule' => 'required'),
				),
			),
			array(
				'label' => 'Username',
				'name' => 'username',
				'type' => 'text',
				'default' => '',
				'validate' => array(
					array('rule' => 'required'),
				),
			),
			array(
				'label' => 'Password',
				'name' => 'user_password',
				'type' => 'text',
				'default' => '',
				'validate' => array(
					array('rule' => 'required'), 
					array('rule' => 'alpha_numeric'), 
					array('rule' => 'min_length', 'params' => 5), 
					array('rule' => 'max_length', 'params' => 20),
				),
			),

			array(
				'label' => 'Password (confirm)',
				'name' => 'user_password2',
				'type' => 'text',
				'default' => '',
				'validate' => array(
					array('rule' => 'required'),
					array('rule' => 'matches', 'params' => 'user_password'),
				),
			),
		),

		'callbacks' => array(
			array('name' => 'setup_admin'), 
		),
	),

	// Step 8
	array(
		'name' => 'General Settings',

		'fields' => array(

			array(
				'type' => 'info',
				'value' => 'Administrator Account created successfully!',
			),
			array(
				'type' => 'info',
				'value' => 'Add your details in general settings to make website live. You can also change settings in admin panel.',
			),

			array(
				'label' => 'Site Title',
				'name' => 'title',
				'type' => 'text',
				'default' => '',
				'validate' => array(
					array('rule' => 'required')
				),
			),
			array(
				'label' => 'Site Url',
				'name' => 'site_url',
				'type' => 'text',
				'default' => $_SESSION['params']['virtual_path'],
				'validate' => array(
					array('rule' => 'required'),
				),
			),
			array(
				'label' => 'Support Email',
				'name' => 'support_email',
				'type' => 'text',
				'default' => '',
				'validate' => array(
					array('rule' => 'required'),
				),
			),
			array(
				'label' => 'Facebook App ID',
				'name' => 'fbappid',
				'type' => 'text',
				'default' => '',
				'validate' => array(
					array('rule' => 'required'),
				),
			),

			array(
				'label' => 'Facebook App Secret',
				'name' => 'fbappsecret',
				'type' => 'text',
				'default' => '',
				'validate' => array(
					array('rule' => 'required'),
				),
			),

			array(
				'label' => 'Facebook Page Url',
				'name' => 'fbpageurl',
				'type' => 'text',
				'default' => '',
				'validate' => array(
					array('rule' => 'required'),
				),
			),
		),

		'callbacks' => array(
			array('name' => 'setup_settings'), 
		),
	),

	// Step 8
	array(
		'name' => 'Completed',

		'fields' => array(

			array(
				'type' => 'info',
				'value' => 'Administrator\'s account has been successfully created.',
			),
			array(
				'type' => 'info',
				'value' => '<font color="red">ATTENTION: DELETE THE INSTALL FOLDER, FOR SECURITY REASONS!!!</font>',
			),
			array(
				'type' => 'info',
				'value' => 'Your website is available at <a href="'.rtrim(isset($_SESSION['params']['virtual_path']) ? $_SESSION['params']['virtual_path'] : '', '/').'/cpadmin/" target="_blank">'.rtrim(isset($_SESSION['params']['virtual_path']) ? $_SESSION['params']['virtual_path'] : '', '/').'/cpadmin/</a>'),
			array(
				'type' => 'info',
				'value' => 'You may login using these details:',
			),
			array(
				'type' => 'info',
				'value' => 'Email is '.(isset($_SESSION['params']['user_email']) ? $_SESSION['params']['user_email'] : '').'<br/>
				Username is '.(isset($_SESSION['params']['username']) ? $_SESSION['params']['username'] : '').'<br/>
				Password is '.(isset($_SESSION['params']['user_password']) ? $_SESSION['params']['user_password'] : ''),
			),
		),
	),
);
