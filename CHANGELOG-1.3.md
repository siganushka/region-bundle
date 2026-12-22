# 更新日志

## 1.3.0 (2026-12-22)

### 新增

- `RegionInterface` 契约，用于抽离实体实现
- 配置项 `siganushka_region.region_class`，用于指定项目中的区域实体

### 变更

- `Siganushka\RegionBundle\Entity\Region` 更名为 `AbstractRegion`，并改为映射超类，由项目自行继承实现
- 原实体上的 `readOnly`、`ORM\Cache` 与自定义主键生成器设定不再内置
- 查询构造改用 `generic-bundle` 的 `QueryFilter`
- 兼容 `doctrine/collections` <= 3.1
- 依赖 `siganushka/generic-bundle: ^1.3`
- 移除 `siganushka/doctrine-contracts` 依赖，改为直接依赖 `doctrine/orm: ^3.0`

### 移除

- `Siganushka\RegionBundle\Doctrine\ORM\Id\RegionCodeGenerator`

### 修复

- 兼容 `Symfony` 8.2 的独立 `AssetMapperBundle`
- 混合配置（`true` 与数组并存）的解析
- 避免使用 `array_find()` 以兼容 `PHP` 8.2
