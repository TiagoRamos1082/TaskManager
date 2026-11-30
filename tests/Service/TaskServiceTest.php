<?php

namespace Tests\Service;

use PHPUnit\Framework\TestCase;
use App\Service\TaskService;
use Exception;

class TaskServiceTest extends TestCase
{
    public function testMustCreateTask(): void
    {
        $service = new TaskService();

        $result = $service->createTask("Estudar PHP");

        $this->assertTrue($result);
        $this->assertCount(1, $service->listTasks());
        $this->assertSame("Estudar PHP", $service->listTasks()[0]->getTitle());
    }

    public function testMustRejectEmptyTaskTitle(): void
    {
        $service = new TaskService();

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Titulo invalido!");

        $service->createTask("");
    }

    public function testMustChangeTaskStatus(): void
    {
        $service = new TaskService();
        $service->createTask("Estudar PHP");

        $service->changeStatus(1);

        $this->assertTrue($service->listTasks()[0]->getStatus());
    }

    public function testMustChangeTaskTitle(): void
    {
        $service = new TaskService();
        $service->createTask("Estudar PHP");

        $service->changeTitleTask([1, "Estudar PHPUnit"]);

        $this->assertSame("Estudar PHPUnit", $service->listTasks()[0]->getTitle());
    }

    public function testMustDeleteTask(): void
    {
        $service = new TaskService();
        $service->createTask("Estudar PHP");

        $result = $service->deleteTask(1);

        $this->assertTrue($result);
        $this->assertCount(0, $service->listTasks());
    }

    public function testMustThrowExceptionWhenTaskDoesNotExist(): void
    {
        $service = new TaskService();

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Tarefa nao encontrada!");

        $service->changeStatus(1);
    }

    public function testMustRejectTaskTitleContainingOnlyWhitespace(): void
    {
        $service = new TaskService();

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Titulo invalido!");

        $service->createTask("   ");
    }
}
