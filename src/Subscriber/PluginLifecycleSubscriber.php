<?php

declare(strict_types=1);

/*
 * This file is part of wsc_swplugin_frankenphputils.
 *
 * (c) Christian Säum <Christian.Saeum@Web-SEO-Consulting.eu> - Web-SEO-Consulting.eu
 *
 * This source file is subject to the GNU Affero General Public License v3
 * that is bundled with this source code in the file LICENSE.
 */

namespace WSC\WSC_SWPlugin_FrankenPHPUtils\Subscriber;

use Shopware\Core\Framework\Plugin\Event\PluginPostActivateEvent;
use Shopware\Core\Framework\Plugin\Event\PluginPostDeactivateEvent;
use Shopware\Core\Framework\Plugin\Event\PluginPostInstallEvent;
use Shopware\Core\Framework\Plugin\Event\PluginPostUninstallEvent;
use Shopware\Core\Framework\Plugin\Event\PluginPostUpdateEvent;
use Shopware\Storefront\Theme\Event\ThemeCopyToLiveEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use WSC\WSC_SWPlugin_FrankenPHPUtils\Service\FrankenPHPService;

class PluginLifecycleSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly FrankenPHPService $frankenPHPService,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return array_merge(
            [
                PluginPostInstallEvent::class => 'onPluginPostInstall',
                PluginPostActivateEvent::class => 'onPluginPostActivate',
                PluginPostDeactivateEvent::class => 'onPluginPostDeactivate',
                PluginPostUninstallEvent::class => 'onPluginPostUninstall',
                PluginPostUpdateEvent::class => 'onPluginPostUpdate',
            ],
            class_exists(ThemeCopyToLiveEvent::class)
                ? [ThemeCopyToLiveEvent::class => 'onThemeCopyToLive']
                : []
        );
    }

    public function onPluginPostInstall(PluginPostInstallEvent $event): void
    {
        $pluginName = $event->getContext()->getPlugin()->getName();
        $this->handleLifecycleEvent('install:' . $pluginName);
    }

    public function onPluginPostActivate(PluginPostActivateEvent $event): void
    {
        $pluginName = $event->getContext()->getPlugin()->getName();
        $this->handleLifecycleEvent('activate:' . $pluginName);
    }

    public function onPluginPostDeactivate(PluginPostDeactivateEvent $event): void
    {
        $pluginName = $event->getContext()->getPlugin()->getName();
        $this->handleLifecycleEvent('deactivate:' . $pluginName);
    }

    public function onPluginPostUninstall(PluginPostUninstallEvent $event): void
    {
        $pluginName = $event->getContext()->getPlugin()->getName();
        $this->handleLifecycleEvent('uninstall:' . $pluginName);
    }

    public function onPluginPostUpdate(PluginPostUpdateEvent $event): void
    {
        $pluginName = $event->getContext()->getPlugin()->getName();
        $this->handleLifecycleEvent('update:' . $pluginName);
    }

    /**
     * The event only exists in some Shopware versions (see getSubscribedEvents), so it is typed as object.
     */
    public function onThemeCopyToLive(object $event): void
    {
        $this->handleLifecycleEvent('theme_copy_to_live');
    }

    private function handleLifecycleEvent(string $triggeredBy): void
    {
        if ($this->frankenPHPService->isAutoThemeCompileEnabled()) {
            $this->frankenPHPService->compileTheme('plugin_event:' . $triggeredBy);
        }

        if ($this->frankenPHPService->isAutoRestartEnabled()) {
            // restartWorkers() löscht var/cache intern – kein separates clearCache() nötig
            $this->frankenPHPService->restartWorkers('plugin_event:' . $triggeredBy);
        } elseif ($this->frankenPHPService->isAutoCacheClearEnabled()) {
            $this->frankenPHPService->clearCache('plugin_event:' . $triggeredBy);
        }
    }
}
