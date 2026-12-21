--TEST--
PEAR_Common::infoFromString test (invalid xml)
--SKIPIF--
<?php
if (!getenv('PHP_PEAR_RUNTESTS')) {
    echo 'skip';
}
if (!function_exists('token_get_all')) {
    echo 'skip';
}
?>
--FILE--
<?php
require_once dirname(__FILE__) . DIRECTORY_SEPARATOR . 'setup.php.inc';

$errmsg = 'XML error: Empty document at line 1'; // got this <8.4
if (
    version_compare(phpversion(), '8.4.0', '<')
    ||
    version_compare(phpversion(), '8.5.4', '=') // CRB laptop
) {
    $errmsg = 'XML error: Not well-formed (invalid token) at line 1'; // got this 8.4+
}
if (version_compare(phpversion(), '5.6.0', '<')) {
    $errmsg = 'XML error: not well-formed (invalid token) at line 1'; // got this 5.5-
}


$ret = $common->infoFromString('\\goober');
$phpunit->assertErrors(array(
    array('package' => 'PEAR_Error', 'message' => $errmsg),
    array('package' => 'PEAR_PackageFile', 'message' => 'package.xml "" has no package.xml <package> version')), 'error message');
$phpunit->assertIsa('PEAR_Error', $ret, 'return');

echo 'tests done';
?>
--CLEAN--
<?php
require_once dirname(__FILE__) . '/teardown.php.inc';
?>
--EXPECT--
tests done
