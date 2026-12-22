# 从 1.2 升级到 1.3

## 实体

- `Siganushka\RegionBundle\Entity\Region` 更名为 `AbstractRegion`，并改为映射超类

  组件不再提供可直接使用的实体，需要项目自行继承：

  ```php
  // ./src/Entity/Region.php

  namespace App\Entity;

  use Doctrine\ORM\Mapping as ORM;
  use Siganushka\RegionBundle\Entity\AbstractRegion;
  use Siganushka\RegionBundle\Repository\RegionRepository;

  #[ORM\Entity(repositoryClass: RegionRepository::class)]
  class Region extends AbstractRegion
  {
  }
  ```

  原实体内置的 `#[ORM\Cache]` 与 `readOnly` 不再自动继承，如需只读缓存语义请在自定义实体上自行声明。

- 移除 `Siganushka\RegionBundle\Doctrine\ORM\Id\RegionCodeGenerator`

  主键 `code` 由行政区划数据导入写入，不再使用自定义主键生成器。

## 配置

- 新增必填配置项 `siganushka_region.region_class`，未配置会导致容器编译失败（`Unrecognized option` 或缺少必填项）

  ```yaml
  # ./config/packages/siganushka_region.yaml

  siganushka_region:
      region_class: App\Entity\Region
  ```

## 依赖

- `siganushka/generic-bundle` 升级到 `^1.3`（`Nestable` 已更名为 `AbstractNestable`）
- 不再依赖 `siganushka/doctrine-contracts`，改为直接依赖 `doctrine/orm: ^3.0`；如需 `DeletableInterface`、`TimestampableTrait` 等契约，请自行 `composer require siganushka/doctrine-contracts`
