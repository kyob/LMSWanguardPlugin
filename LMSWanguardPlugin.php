<?php
/*
 * Copyright (C) 2026 Łukasz Kopiszka
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License Version 2
 * as published by the Free Software Foundation.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 */

class LMSWanguardPlugin extends LMSPlugin
{
    const PLUGIN_NAME = 'LMS Wanguard API plugin';
    const PLUGIN_DESCRIPTION = 'Integration with Wanguard API.';
    const PLUGIN_AUTHOR = 'Łukasz Kopiszka &lt;lukasz@alfa-system.pl&gt;';
    const PLUGIN_SOFTWARE_VERSION = '1.0.0';
    const PLUGIN_DIRECTORY_NAME = 'LMSWanguardPlugin';

    public function registerHandlers()
    {
        $this->handlers = array(
            'smarty_initialized' => array(
                'class' => 'WanguardHandler',
                'method' => 'smartyWanguard'
            ),
            'modules_dir_initialized' => array(
                'class' => 'WanguardHandler',
                'method' => 'modulesDirWanguard'
            ),
            'welcome_before_module_display' => array(
                'class' => 'WanguardHandler',
                'method' => 'welcomeWanguard'
            ),
            'access_table_initialized' => array(
                'class' => 'WanguardHandler',
                'method' => 'accessTableInit'
            ),
            'nodeinfo_before_display' => array(
                'class' => 'WanguardHandler',
                'method' => 'nodeInfoBeforeDisplay'
            )
        );
    }
}

require_once __DIR__ . DIRECTORY_SEPARATOR . 'handlers' . DIRECTORY_SEPARATOR . 'WanguardHandler.php';
