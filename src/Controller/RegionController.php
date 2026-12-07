<?php

declare(strict_types=1);

namespace Siganushka\RegionBundle\Controller;

use Doctrine\ORM\QueryBuilder;
use Siganushka\GenericBundle\Controller\Crud\GetCollectionTrait;
use Siganushka\GenericBundle\Controller\Crud\GetItemTrait;
use Siganushka\RegionBundle\Dto\RegionQueryDto;
use Siganushka\RegionBundle\Repository\RegionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/regions', requirements: ['id' => '\d{2,9}'])]
class RegionController extends AbstractController
{
    use GetCollectionTrait;
    use GetItemTrait;

    public function __construct(private readonly RegionRepository $repository)
    {
        $this->configureCrud(
            entityName: $repository->getClassName(),
            entityIdentifier: 'code',
            queryDtoClass: RegionQueryDto::class,
            paginationUsed: false,
        );
    }

    protected function createEntityQueryBuilder(RegionQueryDto $dto): QueryBuilder
    {
        return $this->repository->createQueryBuilderFromDto('r', $dto);
    }
}
