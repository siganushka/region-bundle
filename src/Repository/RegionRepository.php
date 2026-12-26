<?php

declare(strict_types=1);

namespace Siganushka\RegionBundle\Repository;

use Doctrine\ORM\QueryBuilder;
use Siganushka\GenericBundle\Repository\NestableRepository;
use Siganushka\RegionBundle\Dto\RegionQueryDto;
use Siganushka\RegionBundle\Model\RegionInterface;

/**
 * @template T of RegionInterface = RegionInterface
 *
 * @extends NestableRepository<T>
 */
class RegionRepository extends NestableRepository
{
    #[\Override]
    public function createQueryBuilderWithQueryDto(string $alias, object $dto): QueryBuilder
    {
        \assert($dto instanceof RegionQueryDto);

        return parent::createQueryBuilderWithQueryDto($alias, $dto)
            ->orderBy(\sprintf('%s.parent', $alias), 'ASC')
            ->addOrderBy(\sprintf('%s.code', $alias), 'ASC')
            ->setMaxResults(100)
        ;
    }

    /**
     * @deprecated since 1.4, use createQueryBuilderWithQueryDto() instead.
     */
    public function createQueryBuilderFromDto(string $alias, RegionQueryDto $dto): QueryBuilder
    {
        return $this->createQueryBuilderWithQueryDto($alias, $dto);
    }
}
