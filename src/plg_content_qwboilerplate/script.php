<?php

/**
 * @package     plg_content_qwboilerplate
 * @copyright   (C) 2026 Your Name
 * @license     GNU General Public License version 2 or later
 *
 * INSTALL SCRIPT: optional hooks run by the Joomla installer. Database tables
 * are handled by the SQL files declared in the manifest, not here.
 */

use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Installer\InstallerScriptTrait;
use Joomla\CMS\Language\Text;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

return new class () implements ServiceProviderInterface {

    /**
     * Registers the service provider with a DI container.
     *
     * @param   Container  $container  The DI container.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function register(Container $container)
    {
        $container->set(
            InstallerScriptInterface::class,
            new class ($container->get(AdministratorApplication::class)
        ) implements InstallerScriptInterface {

            // libraries/src/Installer/InstallerScriptTrait.php
            use InstallerScriptTrait {
                InstallerScriptTrait::preflight as iScriptTraitPre;
                InstallerScriptTrait::postflight as iScriptTraitPost;
            }

            /**
             * The Administrator Application Object
             *
             * @var    AdministratorApplication
             * @since  1.0.0
             */
            private AdministratorApplication $app;

            /**
             * Constructor. Stores the application and sets the minimum PHP and Joomla
             * versions, which are checked by InstallerScriptTrait::preflight().
             *
             * @param   AdministratorApplication  $app  The application object
             *
             * @since   1.0.0
             */
            public function __construct(AdministratorApplication $app)
            {
                $this->minimumPhp    = '8.4';
                $this->minimumJoomla = '6.0.0';
                $this->app = $app;
            }

            /**
             * Function called before the installation/update/removal procedure commences.
             *
             * Runs the trait's preflight first, which checks the minimum PHP and Joomla
             * versions and blocks downgrades.
             *
             * @param   string            $type     The type of change (install or discover_install, update, uninstall)
             * @param   InstallerAdapter  $adapter  The adapter calling this method
             *
             * @return  boolean  True to continue, false to abort the procedure
             *
             * @since   1.0.0
             */
            public function preflight(string $type, InstallerAdapter $adapter): bool
            {
                // Run trait preflight code (libraries/src/Installer/InstallerScriptTrait.php::preflight)
                // Currently checks if the extension passes the minimum requirements to be installed (minimum PHP and Joomla versions) and can the extension be downgraded
                if (!$this->iScriptTraitPre($type, $adapter)) {
                    return false;
                }

                switch ($type) {
                    // Before initial installation
                    case 'install':
                        break;

                    // Before updating
                    case 'update':
                        break;

                    // Before uninstalling
                    case 'uninstall':
                        break;

                    // Before discovered installation
                    case 'discover_install':
                        break;
                }

                return true;
            }

            /**
             * Function called after the extension is installed, but before postflight.
             *
             * @param   InstallerAdapter  $adapter  The adapter calling this method
             *
             * @return  boolean  True on success, false to abort and roll back the installation
             *
             * @since   1.0.0
             */
            public function install(InstallerAdapter $adapter): bool
            {
                $this->app->enqueueMessage(Text::_('PLG_CONTENT_QWBOILERPLATE_INSTALLED'), 'message');

                return true;
            }

            /**
             * Function called after the extension is updated, but before postflight.
             *
             * @param   InstallerAdapter  $adapter  The adapter calling this method
             *
             * @return  boolean  True on success, false to abort the update
             *
             * @since   1.0.0
             */
            public function update(InstallerAdapter $adapter): bool
            {
                $this->app->enqueueMessage(Text::_('PLG_CONTENT_QWBOILERPLATE_UPDATED'), 'message');

                return true;
            }

            /**
             * Function called during uninstallation, after preflight but before the
             * extension's database tables and files are removed.
             *
             * @param   InstallerAdapter  $adapter  The adapter calling this method
             *
             * @return  boolean  True on success. Returning false does not stop the uninstallation
             *
             * @since   1.0.0
             */
            public function uninstall(InstallerAdapter $adapter): bool
            {
                $this->app->enqueueMessage(Text::_('PLG_CONTENT_QWBOILERPLATE_UNINSTALLED'), 'message');

                return true;
            }

            /**
             * Function called at the end of the installation/update/removal procedure.
             *
             * Runs the trait's postflight first, which deletes any files and folders
             * listed in $deleteFiles and $deleteFolders.
             *
             * @param   string            $type     The type of change (install or discover_install, update, uninstall)
             * @param   InstallerAdapter  $adapter  The adapter calling this method
             *
             * @return  boolean  True on success. Returning false does not undo the procedure
             *
             * @since   1.0.0
             */
            public function postflight(string $type, InstallerAdapter $adapter): bool
            {
                // Run trait postflight code (libraries/src/Installer/InstallerScriptTrait.php::postflight)
                // Currently runs removeFiles()
                if (!$this->iScriptTraitPost($type, $adapter)) {
                    return false;
                }

                switch ($type) {
                    // After initial installation
                    case 'install':
                        break;

                    // After updating
                    case 'update':
                        break;

                    // After uninstalling
                    case 'uninstall':
                        break;

                    // After discovered installation
                    case 'discover_install':
                        break;
                }

                return true;
            }
        });
    }
};
