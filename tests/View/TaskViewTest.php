<?php

namespace Tests\View;

use PHPUnit\Framework\TestCase;
use App\View\TaskView;
use App\Model\Task;

class TaskViewTest extends TestCase
{
    public function testMustDisplayTasks(): void
    {
        $view = new TaskView();
        $task = new Task("Estudar PHP");

        ob_start();
        $view->listTasks([$task]);
        $output = ob_get_clean();

        $this->assertSame("[ ] 1 - Estudar PHP\n\n", $output);
    }
}
