<?php namespace Pensoft\FerroDemonstrations;

use Backend;
use System\Classes\PluginBase;

/**
 * FerroDemonstrations Plugin Information File
 */
class Plugin extends PluginBase
{
    /**
     * Dependencies
     */
    public $require = ['RainLab.Location'];
    
    /**
     * Returns information about this plugin.
     *
     * @return array
     */
    public function pluginDetails()
    {
        return [
            'name'        => 'Ferro Demonstrations',
            'description' => 'No description provided yet...',
            'author'      => 'Pensoft',
            'icon'        => 'icon-map'
        ];
    }

    /**
     * Register method, called when the plugin is first registered.
     *
     * @return void
     */
    public function register()
    {

    }

    /**
     * Boot method, called right before the request route.
     *
     * @return void
     */
    public function boot()
    {

    }

    /**
     * Registers any front-end components implemented in this plugin.
     *
     * @return array
     */
    public function registerComponents()
    {
        return []; // Remove this line to activate

        return [
            'Pensoft\FerroDemonstrations\Components\MyComponent' => 'myComponent',
        ];
    }

    /**
     * Registers any back-end permissions used by this plugin.
     *
     * @return array
     */
    public function registerPermissions()
    {
        return [
            'pensoft.ferrodemonstrations.some_permission' => [
                'tab' => 'FerroDemonstrations',
                'label' => 'Some permission'
            ],
        ];
    }

    /**
     * Registers back-end navigation items for this plugin.
     *
     * @return array
     */
    public function registerNavigation()
    {

        return [
            'ferrodemonstrations' => [
                'label'       => 'Ferro Demonstrations',
                'url'         => Backend::url('pensoft/ferrodemonstrations/demonstrations'),
                'icon'        => 'icon-map',
                'permissions' => ['pensoft.ferrodemonstrations.*'],
                'order'       => 500,
            ],
        ];
    }
}
