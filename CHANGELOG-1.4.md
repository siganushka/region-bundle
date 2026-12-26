# 更新日志

## 1.4.0 (未发布)

### 变更

- 地区列表接口改为经由 `RegionRepository::prepareQuery()` 执行查询，便于项目层覆盖该钩子自定义查询

### 弃用

- `RegionRepository::createQueryBuilderFromDto()`，改用 `createQueryBuilderWithQueryDto()`，将在 2.0 移除
