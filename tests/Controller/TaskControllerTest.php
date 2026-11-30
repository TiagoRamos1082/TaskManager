<?php

namespace Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\TaskController;
use App\View\TaskView;
use ReflectionProperty;

class TaskControllerTest extends TestCase
{
    public function testMustStopWhenUserSelectsExit(): void
    {
        $view = $this->createMock(TaskView::class);

        $view->expects($this->once())
            ->method('menu')
            ->with([])
            ->willReturn(0);

        $controller = new TaskController();

        $property = new ReflectionProperty(TaskController::class, 'view');
        $property->setValue($controller, $view);

        $controller->execute();
    }
}
