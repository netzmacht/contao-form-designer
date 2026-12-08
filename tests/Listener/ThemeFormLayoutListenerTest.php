<?php

declare(strict_types=1);

namespace Netzmacht\Contao\FormDesigner\Tests\Listener;

use Contao\CoreBundle\Event\LayoutEvent;
use Contao\CoreBundle\Twig\LayoutTemplate;
use Contao\LayoutModel;
use Contao\Model;
use Contao\PageModel;
use Netzmacht\Contao\FormDesigner\Factory\FormLayoutFactory;
use Netzmacht\Contao\FormDesigner\Layout\FormLayout;
use Netzmacht\Contao\FormDesigner\LayoutManager;
use Netzmacht\Contao\FormDesigner\Listener\ThemeFormLayoutListener;
use Netzmacht\Contao\FormDesigner\Model\FormLayout\FormLayoutModel;
use Netzmacht\Contao\FormDesigner\Model\FormLayout\FormLayoutRepository;
use PHPUnit\Framework\Attributes\RequiresMethod;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use ReflectionClass;
use ReflectionProperty;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\Response;

final class ThemeFormLayoutListenerTest extends TestCase
{
    private const int THEME_ID = 3;

    /** The LayoutEvent is available since Contao 5.7. */
    #[RequiresMethod(LayoutEvent::class, 'getLayout')]
    public function testRegistersDefaultThemeLayoutOnLayoutEvent(): void
    {
        $formLayout = $this->createStub(FormLayout::class);
        $manager    = $this->createLayoutManager();
        $listener   = new ThemeFormLayoutListener(
            $manager,
            $this->createRepository($this->createFormLayoutModel()),
            $this->createFactory($formLayout),
            new NullLogger(),
        );

        $listener->onLayout($this->createLayoutEvent($this->createLayoutModel()));

        self::assertTrue($manager->hasDefaultThemeLayout());
        self::assertSame($formLayout, $manager->getDefaultLayout());
    }

    public function testRegistersDefaultThemeLayoutOnPageLayoutHook(): void
    {
        $formLayout = $this->createStub(FormLayout::class);
        $manager    = $this->createLayoutManager();
        $listener   = new ThemeFormLayoutListener(
            $manager,
            $this->createRepository($this->createFormLayoutModel()),
            $this->createFactory($formLayout),
            new NullLogger(),
        );

        $listener->onPageLayout($this->createModel(PageModel::class, []), $this->createLayoutModel());

        self::assertSame($formLayout, $manager->getDefaultLayout());
    }

    #[RequiresMethod(LayoutEvent::class, 'getLayout')]
    public function testSkipsLayoutEventWithoutLayout(): void
    {
        $repository = $this->createMock(FormLayoutRepository::class);
        $repository->expects(self::never())->method('findDefaultByTheme');

        $manager  = $this->createLayoutManager();
        $listener = new ThemeFormLayoutListener(
            $manager,
            $repository,
            $this->createStub(FormLayoutFactory::class),
            new NullLogger(),
        );

        $listener->onLayout($this->createLayoutEvent(null));

        self::assertFalse($manager->hasDefaultThemeLayout());
    }

    #[RequiresMethod(LayoutEvent::class, 'getLayout')]
    public function testSkipsThemeWithoutDefaultFormLayout(): void
    {
        $factory = $this->createMock(FormLayoutFactory::class);
        $factory->expects(self::never())->method('create');

        $manager  = $this->createLayoutManager();
        $listener = new ThemeFormLayoutListener(
            $manager,
            $this->createRepository(null),
            $factory,
            new NullLogger(),
        );

        $listener->onLayout($this->createLayoutEvent($this->createLayoutModel()));

        self::assertFalse($manager->hasDefaultThemeLayout());
    }

    private function createLayoutManager(): LayoutManager
    {
        return new LayoutManager(
            $this->createStub(EventDispatcherInterface::class),
            $this->createStub(FormLayout::class),
        );
    }

    private function createRepository(FormLayoutModel|null $model): FormLayoutRepository
    {
        $repository = $this->createMock(FormLayoutRepository::class);
        $repository
            ->expects(self::once())
            ->method('findDefaultByTheme')
            ->with(self::THEME_ID)
            ->willReturn($model);

        return $repository;
    }

    private function createFactory(FormLayout $formLayout): FormLayoutFactory
    {
        $factory = $this->createMock(FormLayoutFactory::class);
        $factory
            ->expects(self::once())
            ->method('create')
            ->with('bootstrap', ['id' => 1, 'pid' => self::THEME_ID, 'type' => 'bootstrap'])
            ->willReturn($formLayout);

        return $factory;
    }

    private function createLayoutEvent(LayoutModel|null $layout): LayoutEvent
    {
        $template = new LayoutTemplate('page/layout', static fn () => new Response());

        return new LayoutEvent($template, $this->createModel(PageModel::class, []), $layout);
    }

    private function createLayoutModel(): LayoutModel
    {
        return $this->createModel(LayoutModel::class, ['id' => 5, 'pid' => self::THEME_ID]);
    }

    private function createFormLayoutModel(): FormLayoutModel
    {
        return $this->createModel(
            FormLayoutModel::class,
            ['id' => 1, 'pid' => self::THEME_ID, 'type' => 'bootstrap'],
        );
    }

    /**
     * Create a model without hitting the database or the service container.
     *
     * @param class-string<T>     $className
     * @param array<string,mixed> $data
     *
     * @return T
     *
     * @template T of Model
     */
    private function createModel(string $className, array $data): Model
    {
        $model = (new ReflectionClass($className))->newInstanceWithoutConstructor();
        (new ReflectionProperty(Model::class, 'arrData'))->setValue($model, $data);

        return $model;
    }
}
