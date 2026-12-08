<?php

declare(strict_types=1);

namespace Netzmacht\Contao\FormDesigner\Listener;

use Contao\CoreBundle\Event\LayoutEvent;
use Contao\LayoutModel;
use Contao\PageModel;
use Netzmacht\Contao\FormDesigner\Layout\FormLayout;
use Netzmacht\Contao\FormDesigner\LayoutManager;

final class ThemeFormLayoutListener extends AbstractListener
{
    /**
     * Handle the generate page hook.
     *
     * @param PageModel   $pageModel   Page model.
     * @param LayoutModel $layoutModel Layout model.
     *
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function onPageLayout(PageModel $pageModel, LayoutModel $layoutModel): void
    {
        $this->registerThemeLayout($layoutModel);
    }

    /**
     * Handle the layout event of modern layouts.
     *
     * Modern layouts are rendered by the content composition builder which does not trigger the getPageLayout hook.
     * The layout event is dispatched before the slots are rendered, so the default theme layout is registered in time.
     */
    public function onLayout(LayoutEvent $event): void
    {
        $layoutModel = $event->getLayout();
        if ($layoutModel === null) {
            return;
        }

        $this->registerThemeLayout($layoutModel);
    }

    private function registerThemeLayout(LayoutModel $layoutModel): void
    {
        /** @psalm-suppress RedundantCastGivenDocblockType */
        $model = $this->repository->findDefaultByTheme((int) $layoutModel->pid);
        if (! $model) {
            return;
        }

        $this->createFormLayout(
            $model,
            static function (LayoutManager $manager, FormLayout $formLayout): void {
                $manager->setDefaultThemeLayout($formLayout);
            },
        );
    }
}
