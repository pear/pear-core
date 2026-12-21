--TEST--
package-validate command failure
--SKIPIF--
<?php
if (!getenv('PHP_PEAR_RUNTESTS')) {
    echo 'skip';
}
?>
--FILE--
<?php

require_once dirname(dirname(__FILE__)) . DIRECTORY_SEPARATOR . 'setup.php.inc';
touch($temp_path . DIRECTORY_SEPARATOR . 'bloob.xml');
$ret = $command->run('package-validate', array(), array($temp_path . DIRECTORY_SEPARATOR . 'bloob.xml'));

$errmsg = 'XML error: Empty document at line 1'; // got this <8.4
if (
    version_compare(phpversion(), '8.4.0', '<')
    ||
    version_compare(phpversion(), '8.5.4', '=') // CRB laptop
) {
    $errmsg = 'XML error: Not well-formed (invalid token) at line 1'; // got this 8.4+
}
if (version_compare(phpversion(), '5.6.0', '<')) {
    $errmsg = 'XML error: no element found at line 1'; // got this 5.5-
}

$phpunit->assertErrors(array(
    array('package' => 'PEAR_PackageFile', 'message' => 'package.xml "' .
        $temp_path . DIRECTORY_SEPARATOR . 'bloob.xml" has no package.xml <package> version'),
    array('package' => 'PEAR_Error', 'message' => $errmsg),
), 'ret 1');
$phpunit->assertIsa('PEAR_Error', $ret, 'bloob.xml');
$phpunit->assertEquals(array (
), $fakelog->getLog(), 'log');
echo 'tests done';
?>
--CLEAN--
<?php
require_once dirname(dirname(__FILE__)) . '/teardown.php.inc';
?>
--EXPECT--
tests done
