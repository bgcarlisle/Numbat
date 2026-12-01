<h2>Installing Numbat</h2>
<div class="nbtSubExtraction">
    <?php

    // delete config.php

    if ( ! file_exists ( $_POST['abs_path'] . "config.php" ) ) {

	$error = FALSE;

	// write new config.php

	$configphp = array ();

	array_push ( $configphp, "<?php\n" );
	array_push ( $configphp, "\n" );
	array_push ( $configphp, "define('DB_USER', '" . $_POST['dbusername'] . "');\n" );
	array_push ( $configphp, "define('DB_PASS', '" . $_POST['dbpassword'] . "');\n" );
	array_push ( $configphp, "define('DB_NAME', '" . $_POST['dbname'] . "');\n" );
	array_push ( $configphp, "define('DB_HOST', '" . $_POST['dbhost'] . "');\n" );
	array_push ( $configphp, "define('ABS_PATH', '" . $_POST['abs_path'] . "');\n" );
	array_push ( $configphp, "define('SITE_URL', '" . $_POST['site_url'] . "');\n" );
	array_push ( $configphp, "\n" );
	array_push ( $configphp, "include_once (ABS_PATH . \"functions.php\");\n" );
	array_push ( $configphp, "\n" );
	array_push ( $configphp, "?>" );

	if ( file_put_contents ( $_POST['abs_path'] . "config.php", $configphp ) ) {

	    echo "<p>Configuration file written &#x2713;</p>";

	} else {

	    echo "<p>Error writing configuration file</p>";

	    $error = TRUE;

	}

	// add new blank numbat database schema

	try { // assignments table

	    $dbh = new PDO('mysql:dbname=' . $_POST['dbname'] . ';host=' . $_POST['dbhost'], $_POST['dbusername'], $_POST['dbpassword'], array(Pdo\Mysql::ATTR_INIT_COMMAND => "SET NAMES utf8"));
	    $stmt = $dbh->prepare("DROP TABLE IF EXISTS `assignments`; CREATE TABLE `assignments` ( `id` int(11) NOT NULL AUTO_INCREMENT, `whenassigned` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP, `userid` int(11) NOT NULL, `assignerid` int(11) NOT NULL, `formid` int(11) NOT NULL, `refsetid` int(11) NOT NULL, `referenceid` int(11) NOT NULL, `hidden` int(11) NOT NULL DEFAULT '0', PRIMARY KEY (`id`), UNIQUE KEY `assign_once` (`userid`,`formid`,`refsetid`,`referenceid`) ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

	    if ( $stmt->execute() ) {

		echo "<p>Assignments table created &#x2713;</p>";

	    } else {

		echo "<p>Error making assignments table</p>";

		$error = TRUE;

	    }

	    $dbh = null;

	}

	catch (PDOException $e) {
	    echo $e->getMessage();
	}

	try { // citations columns table

	    $dbh = new PDO('mysql:dbname=' . $_POST['dbname'] . ';host=' . $_POST['dbhost'], $_POST['dbusername'], $_POST['dbpassword'], array(Pdo\Mysql::ATTR_INIT_COMMAND => "SET NAMES utf8"));
	    $stmt = $dbh->prepare("DROP TABLE IF EXISTS `citationscolumns`; CREATE TABLE `citationscolumns` ( `id` int(11) unsigned NOT NULL AUTO_INCREMENT, `elementid` int(11) DEFAULT NULL, `displayname` varchar(200) DEFAULT NULL, `dbname` varchar(50) DEFAULT NULL, `remind` int(11) DEFAULT '0', `caps` int(11) DEFAULT '0', `sortorder` int(11) DEFAULT NULL, PRIMARY KEY (`id`) ) ENGINE=InnoDB DEFAULT CHARSET=latin1;");

	    if ( $stmt->execute() ) {

		echo "<p>Citations metadata table created &#x2713;</p>";

	    } else {

		echo "<p>Error making citations metadata table</p>";

		$error = TRUE;

	    }

	    $dbh = null;

	}

	catch (PDOException $e) {
	    echo $e->getMessage();
	}

	try { // form elements table

	    $dbh = new PDO('mysql:dbname=' . $_POST['dbname'] . ';host=' . $_POST['dbhost'], $_POST['dbusername'], $_POST['dbpassword'], array(Pdo\Mysql::ATTR_INIT_COMMAND => "SET NAMES utf8"));
	    $stmt = $dbh->prepare("DROP TABLE IF EXISTS `formelements`; CREATE TABLE `formelements` ( `id` int(11) unsigned NOT NULL AUTO_INCREMENT, `formid` int(11) DEFAULT NULL, `sortorder` int(11) DEFAULT NULL, `type` varchar(20) DEFAULT NULL, `columnname` varchar(2500) DEFAULT NULL, `displayname` varchar(200) DEFAULT NULL, `codebook` varchar(2000) DEFAULT NULL, `toggle` varchar(50) DEFAULT NULL, `startup_visible` INT(11) NULL DEFAULT 1, `conditional_logical_operator` CHAR(3) NULL DEFAULT 'any', `destructive_hiding` INT(11) NULL DEFAULT 1, `regex` varchar(500) DEFAULT NULL, `tagprompts` TEXT DEFAULT NULL, PRIMARY KEY (`id`) ) ENGINE=InnoDB DEFAULT CHARSET=latin1;");

	    if ( $stmt->execute() ) {

		echo "<p>Form elements table created &#x2713;</p>";

	    } else {

		echo "<p>Error making form elements table</p>";

		$error = TRUE;

	    }

	    $dbh = null;

	}

	catch (PDOException $e) {
	    echo $e->getMessage();
	}

	try { // forms table

	    $dbh = new PDO('mysql:dbname=' . $_POST['dbname'] . ';host=' . $_POST['dbhost'], $_POST['dbusername'], $_POST['dbpassword'], array(Pdo\Mysql::ATTR_INIT_COMMAND => "SET NAMES utf8"));
	    $stmt = $dbh->prepare("DROP TABLE IF EXISTS `forms`; CREATE TABLE `forms` ( `id` int(11) unsigned NOT NULL AUTO_INCREMENT, `formtype` varchar(100) NOT NULL DEFAULT 'extraction', `name` varchar(500) DEFAULT NULL, `description` varchar(1000) DEFAULT NULL, `version` varchar(50) DEFAULT NULL, `author` varchar(2500) DEFAULT NULL, `affiliation` varchar(2500) DEFAULT NULL, `project` varchar(2500) DEFAULT NULL, `protocol` varchar(2500) DEFAULT NULL, projectdate varchar(500) DEFAULT NULL, PRIMARY KEY (`id`) ) ENGINE=InnoDB DEFAULT CHARSET=latin1;");

	    if ( $stmt->execute() ) {

		echo "<p>Forms table created &#x2713;</p>";

	    } else {

		echo "<p>Error making forms table</p>";

		$error = TRUE;

	    }

	    $dbh = null;

	}

	catch (PDOException $e) {
	    echo $e->getMessage();
	}

	try { // reference sets table

	    $dbh = new PDO('mysql:dbname=' . $_POST['dbname'] . ';host=' . $_POST['dbhost'], $_POST['dbusername'], $_POST['dbpassword'], array(Pdo\Mysql::ATTR_INIT_COMMAND => "SET NAMES utf8"));
	    $stmt = $dbh->prepare("DROP TABLE IF EXISTS `referencesets`; CREATE TABLE `referencesets` ( `id` int(11) NOT NULL AUTO_INCREMENT, `name` varchar(200) NOT NULL DEFAULT '', `refmeta` TEXT DEFAULT NULL, `refmetamore` TEXT DEFAULT NULL, PRIMARY KEY (`id`) ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

	    if ( $stmt->execute() ) {

		echo "<p>Reference sets table created &#x2713;</p>";

	    } else {

		echo "<p>Error making reference sets table</p>";

		$error = TRUE;

	    }

	    $dbh = null;

	}

	catch (PDOException $e) {
	    echo $e->getMessage();
	}

	try { // selection options table

	    $dbh = new PDO('mysql:dbname=' . $_POST['dbname'] . ';host=' . $_POST['dbhost'], $_POST['dbusername'], $_POST['dbpassword'], array(Pdo\Mysql::ATTR_INIT_COMMAND => "SET NAMES utf8"));
	    $stmt = $dbh->prepare("DROP TABLE IF EXISTS `selectoptions`; CREATE TABLE `selectoptions` ( `id` int(11) unsigned NOT NULL AUTO_INCREMENT, `elementid` int(11) DEFAULT NULL, `subelementid` int(11) DEFAULT NULL, `displayname` varchar(200) DEFAULT NULL, `dbname` varchar(50) DEFAULT NULL, `toggle` varchar(50) DEFAULT NULL, `sortorder` int(11) DEFAULT NULL, PRIMARY KEY (`id`) ) ENGINE=InnoDB DEFAULT CHARSET=latin1;");

	    if ( $stmt->execute() ) {

		echo "<p>Selection options table created &#x2713;</p>";

	    } else {

		echo "<p>Error making selection options table</p>";

		$error = TRUE;

	    }

	    $dbh = null;

	}

	catch (PDOException $e) {
	    echo $e->getMessage();
	}

	try { // settings table

	    $dbh = new PDO('mysql:dbname=' . $_POST['dbname'] . ';host=' . $_POST['dbhost'], $_POST['dbusername'], $_POST['dbpassword'], array(Pdo\Mysql::ATTR_INIT_COMMAND => "SET NAMES utf8"));
	    $stmt = $dbh->prepare("DROP TABLE IF EXISTS `settings`; CREATE TABLE `settings` ( `id` int(11) unsigned NOT NULL AUTO_INCREMENT, `key` varchar(100) DEFAULT NULL, `value` varchar(500) DEFAULT NULL, PRIMARY KEY (`id`) ) ENGINE=InnoDB DEFAULT CHARSET=latin1;");

	    if ( $stmt->execute() ) {

		echo "<p>Numbat settings table created &#x2713;</p>";

	    } else {

		echo "<p>Error making Numbat settings table</p>";

		$error = TRUE;

	    }

	    $dbh = null;

	}

	catch (PDOException $e) {
	    echo $e->getMessage();
	}

	try { // sub elements table

	    $dbh = new PDO('mysql:dbname=' . $_POST['dbname'] . ';host=' . $_POST['dbhost'], $_POST['dbusername'], $_POST['dbpassword'], array(Pdo\Mysql::ATTR_INIT_COMMAND => "SET NAMES utf8"));
	    $stmt = $dbh->prepare("DROP TABLE IF EXISTS `subelements`; CREATE TABLE `subelements` ( `id` int(11) unsigned NOT NULL AUTO_INCREMENT, `elementid` int(11) DEFAULT NULL, `sortorder` int(11) DEFAULT NULL, `type` varchar(20) DEFAULT NULL, `dbname` varchar(50) DEFAULT NULL, `displayname` varchar(200) DEFAULT NULL, `codebook` varchar(2000) DEFAULT NULL, `toggle` varchar(50) DEFAULT NULL, `startup_visible` INT(11) NULL DEFAULT 1, `conditional_logical_operator` CHAR(3) NULL DEFAULT 'any', `destructive_hiding` INT(11) NULL DEFAULT 1, `regex` varchar(500) DEFAULT NULL, `copypreviousprompt` int NOT NULL DEFAULT 1, `tagprompts` TEXT DEFAULT NULL, `reference_data_format` TEXT DEFAULT NULL, PRIMARY KEY (`id`) ) ENGINE=InnoDB DEFAULT CHARSET=latin1;");

	    if ( $stmt->execute() ) {

		echo "<p>Sub extraction elements table created &#x2713;</p>";

	    } else {

		echo "<p>Error making sub extraction elements table</p>";

		$error = TRUE;

	    }

	    $dbh = null;

	}

	catch (PDOException $e) {
	    echo $e->getMessage();
	}

	try { // tabledata columns table

	    $dbh = new PDO('mysql:dbname=' . $_POST['dbname'] . ';host=' . $_POST['dbhost'], $_POST['dbusername'], $_POST['dbpassword'], array(Pdo\Mysql::ATTR_INIT_COMMAND => "SET NAMES utf8"));
	    $stmt = $dbh->prepare("DROP TABLE IF EXISTS `tabledatacolumns`; CREATE TABLE `tabledatacolumns` ( `id` int(11) unsigned NOT NULL AUTO_INCREMENT, `elementid` int(11) DEFAULT NULL, `subelementid` int(11) DEFAULT NULL, `displayname` varchar(200) DEFAULT NULL, `dbname` varchar(50) DEFAULT NULL, `sortorder` int(11) DEFAULT NULL, PRIMARY KEY (`id`) ) ENGINE=InnoDB DEFAULT CHARSET=latin1;");

	    if ( $stmt->execute() ) {

		echo "<p>Tabled data columns table created &#x2713;</p>";

	    } else {

		echo "<p>Error making tabled data columns table</p>";

		$error = TRUE;

	    }

	    $dbh = null;

	}

	catch (PDOException $e) {
	    echo $e->getMessage();
	}

	try { // users table

	    $dbh = new PDO('mysql:dbname=' . $_POST['dbname'] . ';host=' . $_POST['dbhost'], $_POST['dbusername'], $_POST['dbpassword'], array(Pdo\Mysql::ATTR_INIT_COMMAND => "SET NAMES utf8"));
	    $stmt = $dbh->prepare("DROP TABLE IF EXISTS `users`; CREATE TABLE `users` ( `id` int(11) NOT NULL AUTO_INCREMENT, `username` varchar(30) NOT NULL, `password` varchar(64) NOT NULL, `salt` varchar(3) NOT NULL, `email` varchar(300) NOT NULL, `privileges` int(11) DEFAULT '0', `emailverify` varchar(10) NOT NULL, `lastlogin` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP, `passwordchangecode` varchar(10) NOT NULL DEFAULT '', PRIMARY KEY (`id`) ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

	    if ( $stmt->execute() ) {

		echo "<p>Users table created &#x2713;</p>";

	    } else {

		echo "<p>Error making users table</p>";

		$error = TRUE;

	    }

	    $dbh = null;

	}

	catch (PDOException $e) {
	    echo $e->getMessage();
	}

	try { // uploads table

	    $dbh = new PDO('mysql:dbname=' . $_POST['dbname'] . ';host=' . $_POST['dbhost'], $_POST['dbusername'], $_POST['dbpassword'], array(Pdo\Mysql::ATTR_INIT_COMMAND => "SET NAMES utf8"));
	    $stmt = $dbh->prepare("DROP TABLE IF EXISTS `uploads`; CREATE TABLE `uploads` ( `id` int(11) NOT NULL AUTO_INCREMENT, `when_uploaded` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, `userid` int(11) NOT NULL, `filename` TEXT NOT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

	    if ( $stmt->execute() ) {

		echo "<p>Uploads table created &#x2713;</p>";

	    } else {

		echo "<p>Error making uploads table</p>";

		$error = TRUE;

	    }

	    $dbh = null;

	}

	catch (PDOException $e) {
	    echo $e->getMessage();
	}

	try { // conditional display table

	    $dbh = new PDO('mysql:dbname=' . $_POST['dbname'] . ';host=' . $_POST['dbhost'], $_POST['dbusername'], $_POST['dbpassword'], array(Pdo\Mysql::ATTR_INIT_COMMAND => "SET NAMES utf8"));
	    $stmt = $dbh->prepare("DROP TABLE IF EXISTS `conditional_display`; CREATE TABLE `conditional_display` ( `id` int(11) NOT NULL AUTO_INCREMENT, `elementid` int(11) DEFAULT NULL, `subelementid` int(11) DEFAULT NULL, `trigger_element` int(11) DEFAULT NULL, `trigger_option` int(11) DEFAULT NULL, `type` varchar(50) DEFAULT 'is', PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

	    if ( $stmt->execute() ) {

		echo "<p>Conditional display table created &#x2713;</p>";

	    } else {

		echo "<p>Error making conditional display table</p>";

		$error = TRUE;

	    }

	    $dbh = null;

	}

	catch (PDOException $e) {

	    echo $e->getMessage();

	}

	// insert admin user

	try {

	    $dbh = new PDO('mysql:dbname=' . $_POST['dbname'] . ';host=' . $_POST['dbhost'], $_POST['dbusername'], $_POST['dbpassword'], array(Pdo\Mysql::ATTR_INIT_COMMAND => "SET NAMES utf8"));
	    $stmt = $dbh->prepare("INSERT INTO `users` (`username`, `password`, `salt`, `email`, `emailverify`, `privileges`) VALUES (:username, :password, :salt, :email, :verification, :privileges);");

	    $stmt->bindParam(':username', $theuser);
	    $stmt->bindParam(':password', $thepass);
	    $stmt->bindParam(':salt', $salt);
	    $stmt->bindParam(':email', $theemail);
	    $stmt->bindParam(':verification', $verification);
	    $stmt->bindParam(':privileges', $priv);

	    $theuser = $_POST['nbt_username'];

	    $theemail = $_POST['nbt_email'];

	    $string = md5(uniqid(rand(), true));
	    $salt = substr($string, 0, 3);

	    $verification = 0;

	    $priv = 4;

	    $thepass = hash('sha256', $salt . $_POST['nbt_password']);

	    if ( $stmt->execute() ) {

		echo "<p>Admin user created &#x2713;</p>";

	    } else {

		echo "<p>Error making admin user</p>";

		$error = TRUE;

	    }

	    $dbh = null;

	}

	catch (PDOException $e) {

	    echo $e->getMessage();

	    return FALSE;

	}

	// add numbat settings (project name and admin email)

	function nbtAddSettings ($key, $value) {

	    try {

		$dbh = new PDO('mysql:dbname=' . $_POST['dbname'] . ';host=' . $_POST['dbhost'], $_POST['dbusername'], $_POST['dbpassword'], array(Pdo\Mysql::ATTR_INIT_COMMAND => "SET NAMES utf8"));
		$stmt = $dbh->prepare("INSERT INTO `settings` (`key`, `value`) VALUES (:key, :value);");

		$stmt->bindParam(':key', $k);
		$stmt->bindParam(':value', $v);

		$k = $key;
		$v = $value;

		$stmt->execute();

		$dbh = null;

	    }

	    catch (PDOException $e) {
		echo $e->getMessage();
	    }
	    
	}

	nbtAddSettings("outgoing_email_activated", $_POST['outgoing_enabled']);
	nbtAddSettings("project_name", $_POST['nbt_projname']);
	nbtAddSettings("admin_email", $_POST['nbt_email']);
	nbtAddSettings("smtp_host", $_POST['smtp_host']);
	nbtAddSettings("smtp_user", $_POST['smtp_user']);
	nbtAddSettings("smtp_password", $_POST['smtp_password']);
	
	// make a place to save backup mysql dumps

	if ( ! file_exists ( $_POST['abs_path'] . "backup/dumpfiles/" ) ) {

	    if ( mkdir ( $_POST['abs_path'] . "backup/dumpfiles/", 0777 ) ) {

		echo "<p>Backup directory created &#x2713;</p>";

	    } else {

		echo "<p>Error creating backup directory</p>";

		$error = TRUE;

	    }

	}

	// make a place to save uploads

	if ( ! file_exists ( $_POST['abs_path'] . "uploads/files/" ) ) {

	    if ( mkdir ( $_POST['abs_path'] . "uploads/files/", 0777 ) ) {

		echo "<p>File upload directory created &#x2713;</p>";

	    } else {

		echo "<p>Error creating file upload directory</p>";

		$error = TRUE;

	    }

	}

    } else {

	echo "<p>There appears to already be a configuration file here.</p>";

	$error = TRUE;

    }



    ?>
</div>
<?php

if (! $error) {

    echo '<p>Numbat has been installed! You may now <a href="';

    echo $_POST['site_url'];

    echo '">log in</a>.</p>';

} else {

    echo '<p>There was an error and Nubmat was not correctly installed.</p>';
}

?>
