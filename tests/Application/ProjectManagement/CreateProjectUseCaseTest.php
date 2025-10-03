<?php

declare(strict_types=1);

namespace App\Tests\Application\ProjectManagement;

use App\Application\Common\Interfaces\InputInterface;
use App\Application\ProjectManagement\CreateProjectInput;
use App\Application\ProjectManagement\CreateProjectUseCase;
use App\Application\ProjectManagement\Interfaces\ProjectPresenterInterface;
use App\Application\ProjectManagement\ProjectModelView;
use App\Domain\ProjectManagement\Interfaces\ProjectFactoryInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectManagerInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectRepositoryInterface;
use App\Domain\ProjectManagement\Project;
use InvalidArgumentException;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class CreateProjectUseCaseTest extends TestCase
{
    private CreateProjectUseCase $useCase;

    /** @var MockObject&ProjectRepositoryInterface */
    private ProjectRepositoryInterface $projectRepository;

    /** @var MockObject&ProjectFactoryInterface */
    private ProjectFactoryInterface $projectFactory;

    /** @var MockObject&ProjectManagerInterface */
    private ProjectManagerInterface $projectManager;

    /** @var MockObject&ProjectPresenterInterface */
    private ProjectPresenterInterface $projectPresenter;

    protected function setUp(): void
    {
        $this->projectFactory = $this->createMock(ProjectFactoryInterface::class);
        $this->projectManager = $this->createMock(ProjectManagerInterface::class);
        $this->projectRepository = $this->createMock(ProjectRepositoryInterface::class);
        $this->projectPresenter = $this->createMock(ProjectPresenterInterface::class);

        $this->useCase = new CreateProjectUseCase(
            $this->projectFactory,
            $this->projectManager,
            $this->projectRepository,
            $this->projectPresenter
        );
    }

    public function testExecuteCreatesProjectSuccessfully(): void
    {
        $input = new CreateProjectInput(clientId: 'client_test-id', name: 'Test Project');
        $projectIdString = 'project_test-id';
        $project = Project::create(id: 'project_test-id', clientId: 'client_test-id', name: 'Test Project');
        $modelView = new ProjectModelView(
            id: 'project_test-id',
            clientId: 'client_test-id',
            name: 'Test Project',
            active: true
        );

        $this->projectRepository
            ->expects($this->once())
            ->method('nextId')
            ->willReturn($projectIdString)
        ;

        $this->projectFactory
            ->expects($this->once())
            ->method('create')
            ->with($projectIdString, 'client_test-id', 'Test Project')
            ->willReturn($project)
        ;

        $this->projectManager
            ->expects($this->once())
            ->method('save')
            ->with($project)
            ->willReturn($project)
        ;

        $this->projectPresenter
            ->expects($this->once())
            ->method('present')
            ->with($project)
            ->willReturn($modelView)
        ;

        $result = $this->useCase->execute($input);

        $this->assertSame($modelView, $result);
        $this->assertInstanceOf(ProjectModelView::class, $result);
    }

    public function testExecuteThrowsExceptionForInvalidInput(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Expected CreateProjectInput.');

        $invalidInput = new class implements InputInterface {};

        $this->useCase->execute($invalidInput);
    }

    public function testExecuteUsesRepositoryForNextId(): void
    {
        $input = new CreateProjectInput(clientId: 'client_test-id', name: 'Test Project');
        $projectIdString = 'project_generated-id';
        $project = Project::create(id: 'project_generated-id', clientId: 'client_test-id', name: 'Test Project');
        $modelView = new ProjectModelView(
            id: 'project_generated-id',
            clientId: 'client_test-id',
            name: 'Test Project',
            active: true
        );

        $this->projectRepository
            ->expects($this->once())
            ->method('nextId')
            ->willReturn($projectIdString)
        ;

        $this->projectFactory
            ->expects($this->once())
            ->method('create')
            ->with($projectIdString, 'client_test-id', 'Test Project')
            ->willReturn($project)
        ;

        $this->projectManager
            ->expects($this->once())
            ->method('save')
            ->with($project)
            ->willReturn($project)
        ;

        $this->projectPresenter
            ->expects($this->once())
            ->method('present')
            ->with($project)
            ->willReturn($modelView)
        ;

        /** @var ProjectModelView $result */
        $result = $this->useCase->execute($input);

        $this->assertSame('project_generated-id', $result->id);
    }
}
