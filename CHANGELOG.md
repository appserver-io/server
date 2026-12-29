# Version 11.0.0

## Bugfixes

* Optional settings may be missing in a JSON configuration

## Features

* Compatibility with PHP 8 (requires at least 8.2)
* Every thread registers the autoloader of Composer itself, see src/autoloader.php
* Compatibility with the extension fhreads
* Declare all properties
* Switch unit tests to PHPUnit 10.5

# Version 10.0.1

## Bugfixes

* None

## Features

* Switch to appserver-io/logger version ~2.0

# Version 10.0.0

## Bugfixes

* None

## Features

* Add shutdown function and exception handler to MultithreadedServer class

# Version 9.0.0

## Bugfixes

* None

## Features

* Add MainConfigurationInterface
* Add minor customizations for PHP 7

# Version 8.0.0

## Bugfixes

* None

## Features

* Add possibilty to define ciphers to use in SSL context

# Version 7.0.1

## Bugfixes

* Fixed/Refactored server parameter initialization

## Features

* None

# Version 7.0.0

## Bugfixes

* None

## Features

* Add SSL configuration options

# Version 6.1.2

## Bugfixes

* None

## Features

* Explictly enable TLS 1.0/1.1 + 1.2 server protocols only

# Version 6.1.1

## Bugfixes

* None

## Features

* Disable SSL2/SSL3 server connections

# Version 6.1.0

## Bugfixes

* None

## Features

* Add module configuration by passing params

# Version 6.0.2

## Bugfixes

* Fixed warning with constants when flags have been passed

## Features

* None

# Version 6.0.1

## Bugfixes

* Fixed warning with unknown constant when no flags have been passed

## Features

* None

# Version 6.0.0

## Bugfixes

* None

## Features

* Allow initialization flags for server socket
* Add sendTo() and receiveFrom() methods to StreamSocket to allow handle UDP connections

# Version 5.0.1

## Bugfixes

* Do not inherit anything in worker threads instead of constants

## Features

* None

# Version 5.0.0

## Bugfixes

* None

## Features

* Added headers module compatibility to configuration

# Version 4.0.2

## Bugfixes

* Fixed sql select query in RewriteMap Module.

## Features

* None

# Version 4.0.1

## Bugfixes

* Minor syntax fix for UpstreamConfigurationInterface to be implemented instead of extended...

## Features

* None

# Version 4.0.0

## Bugfixes

* None

## Features

* Implement stop() method and controlled shutdown functionality

# Version 3.1.0

## Bugfixes

* None

## Features

* Added support for upstreams and proxy functionality

# Version 3.0.0

## Bugfixes

* None

## Features

* Extend ModuleVars with VOLATILE_HANDLERS constant
* Add constants for auto index functionality to ServerVars
* Extend ServerVarsArrayTrait with type mapping functionality
* Extend ServerConfigurationInterface with getAutoIndexTemplatePath() and getAutoIndex() methods
* Extend ServerJsonConfiguration + ServerXmlConfiguration with getAutoIndexTemplatePath() and getAutoIndex() methods

# Version 2.0.1

## Bugfixes

* fixed error logging on multiple ssl certificate errors
* fixed relative and absolut cert path configuration

## Features

* None

# Version 2.0.0

## Bugfixes

* None

## Features

* Added sni server certs feature which also needs php version 5.6

# Version 1.0.1

## Bugfixes

* Add missing server variables constants REDIRECT_URL and REDIRECT_URI to ServerVars dictionary

## Features

* None

# Version 1.0.0

## Bugfixes

* None

## Features

* Switched to stable dependencies due to version 1.0.0 release

# Version 0.2.3

## Bugfixes

* None

## Features

* Added welcome-page support

# Version 0.2.2

## Bugfixes

* Missing use statement in case of StreamReadExceptions

## Features

* Applied new file name and comment conventions

# Version 0.2.1

## Bugfixes

* Wrong vendor within the biuld.xml project name

## Features

* Added module variable for volatile analytics configuration
* Added an optional deploy path ANT property

# Version 0.2.0

## Bugfixes

* None

## Features

* Moved to appserver-io organisation
* Refactored namespaces

# Version 0.1.10

## Bugfixes

* Bugfix for ServerException in MultiThreadedServer::run() method if no Profile logger has been registered

## Features

* Add ServerContextInterface::hasLogger() method to querie whether a logger has been registered or not

# Version 0.1.9

## Bugfixes

* None

## Features

* Add dependency to appserver-io/logger
* Add monitoring and profiling logger to MultiThreadedServer

# Version 0.1.8

## Bugfixes

* Removed enum like server state usage to simple consts due to incompatibility with pthreads v1.0.2

## Features

* None

# Version 0.1.7

## Bugfixes

* None

## Features

* Added dummy loggers

# Version 0.1.6

## Bugfixes

* Removed deprecated server.php script
* Refactored ZTS check

## Features

* None

# Version 0.1.5

## Bugfixes

* None

## Features

* Added server states

# Version 0.1.4

## Bugfixes

* Replace UNIX directory separators with OS specific directory separators when loading SSL certificate

## Features

* None

# Version 0.1.3

## Bugfixes

* None

## Features

* Replace local $serverUp variable with a member variable that holds the server state

# Version 0.1.2

## Bugfixes

* Bugfix for invalid mime type key 3gpp 3gp => add separate key/value pair
* Add PHPUnit test for MimeTypes class

## Features

* None

# Version 0.1.1

## Bugfixes

* None

## Features

* Refactoring ANT PHPUnit execution process
* Composer integration by optimizing folder structure (move bootstrap.php + phpunit.xml.dist => phpunit.xml)
* Switch to new appserver-io/build build- and deployment environment
