--TEST--
PEAR_Downloader_Package->initialize() with package.xml
--SKIPIF--
<?php
if (!getenv('PHP_PEAR_RUNTESTS')) {
    echo 'skip';
}
?>
--FILE--
<?php
require_once dirname(__FILE__) . DIRECTORY_SEPARATOR . 'setup.php.inc';
$pathtopackagexml = dirname(__FILE__)  . DIRECTORY_SEPARATOR .
    'test_initialize_invalidpackagexml'. DIRECTORY_SEPARATOR . 'invalid.xml';
$dp = newDownloaderPackage(array());
$phpunit->assertNoErrors('after create');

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

$result = $dp->initialize($pathtopackagexml);
$phpunit->assertErrors(
    array(
        'package' => 'PEAR_Error',
        'message' => ""),
    'after initialize');
$phpunit->assertEquals(array(
    array(
        0,
        $errmsg
    ),
    array (
        0 => 2,
        1 => 'Cannot initialize \'' . $pathtopackagexml .'\', invalid or missing package file',
    ),
), $fakelog->getLog(), 'after initialize log');
$phpunit->assertIsa('PEAR_Error', $result, 'no error returned');
$phpunit->assertEquals("", $result->getMessage(), 'wrong error message');


$pathtopackagexml = dirname(__FILE__)  . DIRECTORY_SEPARATOR .
    'test_initialize_invalidpackagexml'. DIRECTORY_SEPARATOR . 'package.xml';
$dp = newDownloaderPackage(array());
$phpunit->assertNoErrors('after create');
$result = $dp->initialize($pathtopackagexml);
$phpunit->assertErrors(array(
    array(
        'package' => 'PEAR_PackageFile_v1',
        'message' => 'Missing Package Name'
    ),
    array(
        'package' => 'PEAR_Error',
        'message' => ""
    )
),
        'after initialize');
$phpunit->assertEquals(array(
    array(
        0,
        'Missing Package Name'
    ),
    array(
        0,
        'Parsing of package.xml from file "' . $pathtopackagexml .'" failed'),
    array (
        0 => 2,
        1 => 'Cannot initialize \'' . $pathtopackagexml . '\', invalid or missing package file',
   ),
), $fakelog->getLog(), 'after initialize log');
$phpunit->assertIsa('PEAR_Error', $result, 'no error returned');
$phpunit->assertEquals("", $result->getMessage(), 'wrong error message');


$pathtopackagexml = dirname(__FILE__)  . DIRECTORY_SEPARATOR .
    'test_initialize_invalidpackagexml'. DIRECTORY_SEPARATOR . 'test-1.0.tgz';
$dp = newDownloaderPackage(array());
$phpunit->assertNoErrors('after create');
$result = $dp->initialize($pathtopackagexml);
$phpunit->assertErrors(array(
    array(
        'package' => 'PEAR_Error',
        'message' => ""
    )
), 'after initialize');

$phpunit->assertEquals(
    array(
        array(
            0,
            'could not extract the package.xml file from "' . $pathtopackagexml . '"'
        ),
        array (
            0 => 2,
            1 => 'Cannot initialize \'' . $pathtopackagexml . '\', invalid or missing package file',
        ),
    ),
$fakelog->getLog(), 'after initialize log');

$phpunit->assertIsa('PEAR_Error', $result, 'no error returned');
$phpunit->assertEquals('', $result->getMessage(), 'wrong error message');
echo 'tests done';
?>
--CLEAN--
<?php
require_once dirname(__FILE__) . '/teardown.php.inc';
?>
--EXPECT--
tests done
