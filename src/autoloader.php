<?php

/**
 * \AppserverIo\Server\autoloader.php
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 *
 * PHP version 8
 *
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      https://github.com/appserver-io/server
 * @link      http://www.appserver.io
 */

// Every thread of the standalone server requires this file. Composer registers its class loader
// only once per process, because the generated class remembers the instance in a static member.
// Threads get that member from their creator, but not the registration.
$loader = require STANDALONE_AUTOLOADER;

if ($loader instanceof \Composer\Autoload\ClassLoader) {
    $registered = false;
    foreach (spl_autoload_functions() as $function) {
        $registered = $registered || (is_array($function) && $function[0] === $loader);
    }
    if ($registered === false) {
        $loader->register(true);
    }
}

return $loader;
