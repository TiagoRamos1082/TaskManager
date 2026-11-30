<?php

namespace Tests\Model;

use PHPUnit\Framework\TestCase;
use App\Model\Task;

class TaskTest extends TestCase
{
    public function testMustCreateTask(): void
    {
        $task = new Task("Estudar PHP");

        $this->assertSame("Estudar PHP", $task->getTitle());
        $this->assertFalse($task->getStatus());
    }

    public function testMustChangeTaskTitle(): void
    {
        $task = new Task("Estudar PHP");

        $task->setTitle("Estudar PHPUnit");

        $this->assertSame("Estudar PHPUnit", $task->getTitle());
    }

    public function testMustToggleTaskStatus(): void
    {
        $task = new Task("Estudar PHP");

        $task->changeStatus();
        $this->assertTrue($task->getStatus());

        $task->changeStatus();
        $this->assertFalse($task->getStatus());
    }
}
