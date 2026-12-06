/*
 * This file is part of wsc_swplugin_frankenphputils.
 *
 * (c) Christian Säum <Christian.Saeum@Web-SEO-Consulting.eu> - Web-SEO-Consulting.eu
 *
 * This source file is subject to the GNU Affero General Public License v3
 * that is bundled with this source code in the file LICENSE.
 */

import './page/wsc-frankenphp-utils-index';

const { Module } = Shopware;

Module.register('wsc-frankenphp-utils', {
    type: 'plugin',
    name: 'wsc-frankenphp-utils',
    title: 'wsc-frankenphp-utils.title',
    description: 'wsc-frankenphp-utils.description',
    color: '#F19D35',
    icon: 'regular-tools',


    routes: {
        index: {
            component: 'wsc-frankenphp-utils-index',
            path: 'index',
        },
    },

    settingsItem: [{
        group: 'plugins',
        label: 'wsc-frankenphp-utils.title',
        to: 'wsc.frankenphp.utils.index',
        icon: 'regular-tools',
        position: 100,
    }],
});
