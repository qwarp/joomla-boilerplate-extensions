<?php

/**
 * @package     plg_content_qwboilerplate
 * @copyright   (C) 2026 Your Name
 * @license     GNU General Public License version 2 or later
 *
 * SERVICE PROVIDER: the plugin's entry point. It tells Joomla how to build the
 * plugin object and injects what the object needs (dependency injection).
 */

\defined('_JEXEC') or die;

use QuantumWarp\Plugin\Content\QWBoilerplate\Extension\QWBoilerplate;
use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Database\DatabaseInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

/**
 * The qwboilerplate service provider.
 *
 * @since  1.0.0
 */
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
    public function register(Container $container): void
    {
        $factory = function (Container $container): QWBoilerplate {
            // getPlugin() returns the stored name, type and settings.
            // Do not pass a dispatcher here: that style is deprecated.
            $plugin = new QWBoilerplate((array) PluginHelper::getPlugin('content', 'qwboilerplate'));

            $plugin->setApplication(Factory::getApplication());
            $plugin->setDatabase($container->get(DatabaseInterface::class));

            return $plugin;
        };

        /*
         * lazy() delays creating the object until one of its events fires
         * (needs PHP 8.4; on 8.3 it does nothing). The check keeps the plugin
         * working on any Joomla build without lazy().
         */
        $container->set(
            PluginInterface::class,
            method_exists($container, 'lazy') ? $container->lazy(QWBoilerplate::class, $factory) : $factory
        );
    }
};
