:navigation-title: ChangeLog

..  _changelog:

=========
ChangeLog
=========

Version 5.1.0
=============

*   FEATURE: Enable or disable each IAS extension via Site Settings
*   FEATURE: Add IAS "none left" extension, disabled by default
*   FEATURE: Add PSR-14 event `ModifyIasExtensionsEvent` to add, remove,
    replace and reorder IAS extensions without overriding the event listener
*   TASK: Register IAS extensions generically in JavaScript, in the order
    defined in PHP
*   TASK: Split the event listener into dedicated, unit tested services
*   TASK: Add unit tests and PHPStan level 9 to CI
*   BUGFIX: Declare support for PHP 8.2 up to PHP 8.5 in composer.json and
    ext_emconf.php
*   TASK: Lint PHP files with overtrue/phplint instead of plain ``php -l``
*   BUGFIX: Use the defaults of the Site Settings definitions in the
    frontend
*   BUGFIX: Remove Content Security Policy mutation already defined by core
*   BUGFIX: Deny access to Resources/Private on Apache 2.4 without
    mod_access_compat
*   TASK: Move Site Settings labels to translatable labels.xlf files
*   BUGFIX: Use XLIFF 1.2 for all language files again, as Crowdin parses
    ``.xlf`` files as XLIFF 1.2 only and extracted no strings from the 2.0
    files
*   BUGFIX: Sync the Site Settings labels with Crowdin
*   TASK: Run Rector in CI and test PHP 8.4 and 8.5
*   BUGFIX: Require ssch/typo3-rector 3.18, the first version compatible
    with rector/rector 2.9
*   DOCS: Add upgrade instructions for the breaking changes of 5.0.0

Version 5.0.1
=============

*   BUGFIX: Add ext_emconf.php again, as the TER upload with tailor still
    requires it

Version 5.0.0
=============

*   TASK: Add TYPO3 14 compatibility
*   TASK: Remove TYPO3 13 compatibility
*   FEATURE: Add event listener to include frontend JavaScript, replacing the
    former TypoScript based inclusion
*   FEATURE: Add configurable custom loader icon path
*   FEATURE: Add Content Security Policy mutation to allow the extension's
    inline configuration script under a strict CSP
*   BUGFIX: Resolve scroll container selector safely in JavaScript instead of
    injecting the site setting value as raw JavaScript code
*   TASK: Update XLIFF files to version 2.0
*   TASK: Simplify JavaScript inclusion and clean up Services.yaml
*   TASK: Include JavaScript only if the site set is assigned to the current
    site
*   TASK: Define extension version in composer.json and remove ext_emconf.php
*   TASK: Add Build folder and GitHub workflows for CI and TER release

Version 4.0.1
=============

*   BUGFIX: Add missing locallang files

Version 4.0.0
=============

*   FEATURE: Add TYPO3 13 compatibility
*   TASK: Remove TYPO3 9, 10, 11, 12 compatibility
*   TASK: Use Site Settings for configuration
*   TASK: Disable jquery implementation by default.
*   TASK: Load jquery locally. Not external, because of DSGVO
*   TASK: Update documentation

Version 3.3.0
=============

*   FEATURE: Add TYPO3 12 compatibility
*   BUGFIX: Use EXT: for JavaScript file references
*   DOCS: Update configuration section
*   DOCS: Update installation section

Version 3.2.0
=============

*   Add TYPO3 11 compatibility

Version 3.1.1
=============

*   Remove title from SVG icons

Version 3.1.0
=============

*   Remove TYPO3 7.6 and 8.7 compatibility
*   Add TYPO3 10.4 compatibility
*   Add better Ext Icon

Version 3.0.0
=============

*   Update infinitescrolling JS library to 2.3.1
*   Update Documentation. Add ChangeLog.
*   Better TS implementation. Solve side-effects of JS in TS.
*   Update various translations
*   Add Trigger JS. Needed for History functionality

Version 2.2.0
=============

*   Add compatibility for TYPO3 9.5

Version 2.1.1
=============

*   Replace $_EXTKEY with "infinitescrolling"

Version 2.1.0
=============

*   Add possibility to load previous items after back-button of browser

Version 2.0.0
=============

*   Update infinitescrolling JS library to 2.2.3
*   Remove invalid TS constants

Version 1.2.0
=============

*   Update documentation, Compatibility for TYPO3 8. Remove unneeded files

Version 1.1.1
=============

*   Update version in ext_emconf.php

Version 1.1.0
=============

*   Compatibility for TYPO3 6.2 and 7.6

Version 1.0.5
=============

*   Update email addresses

Version 1.0.3
=============

*   Removed default doc/manual.sxw file (no code changes)

Version 1.0.2
=============

*   Changed manual format (no code changes)

Version 1.0.1
=============

*   Initial release
