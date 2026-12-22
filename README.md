# Region bundle for symfony

[![Build Status](https://github.com/siganushka/region-bundle/actions/workflows/ci.yaml/badge.svg)](https://github.com/siganushka/region-bundle/actions/workflows/ci.yaml)
[![Latest Stable Version](https://poser.pugx.org/siganushka/region-bundle/v/stable)](https://packagist.org/packages/siganushka/region-bundle)
[![Latest Unstable Version](https://poser.pugx.org/siganushka/region-bundle/v/unstable)](https://packagist.org/packages/siganushka/region-bundle)
[![License](https://poser.pugx.org/siganushka/region-bundle/license)](https://packagist.org/packages/siganushka/region-bundle)

提供国内行政区划四级联动，数据来源 [Administrative-divisions-of-China](https://github.com/modood/Administrative-divisions-of-China)

### 说明

- 一级：省、自治区、直辖市
- 二级：市、县、自治州、自治县
- 三级：区、县
- 四级：乡镇/街道

### 安装

```bash
$ composer require siganushka/region-bundle
```

> 本包在 `recipes-contrib` 中提供了配方。`Flex` 提示是否执行 `contrib` 配方时请选择 `y`（或先在 `composer.json` 中设置 `extra.symfony.allow-contrib: true`），否则不会生成配置文件与实体，且因 `region_class` 为必填项导致应用无法启动。

### 配置

```yaml
# ./config/packages/siganushka_region.yaml

siganushka_region:
    region_class: App\Entity\Region
```

### 实体

组件只提供映射超类，需要在项目中继承：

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

### 使用

更新数据库映射信息：

```bash
$ php bin/console doctrine:schema:update --force
```

导入行政区划数据：

```bash
$ php bin/console siganushka:region:update
```

> 默认导入 3 级数据，可使用 `--level=2/3/4` 参数自定义数据等级。

导入路由：

```yaml
# ./config/routes.yaml

siganushka_region:
    resource: "@SiganushkaRegionBundle/config/routes.php"
    prefix: /api
```

> 导入后可通过 `php bin/console debug:route` 查看已导入路由。

### 示例

实体对象：

```php
// src/Entity/UserAddress.php

use App\Entity\Region;

class UserAddress
{
    #[ORM\ManyToOne]
    #[ORM\JoinColumn('province_code', referencedColumnName: 'code')]
    private ?Region $province = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn('city_code', referencedColumnName: 'code')]
    private ?Region $city = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn('district_code', referencedColumnName: 'code')]
    private ?Region $district = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn('street_code', referencedColumnName: 'code')]
    private ?Region $street = null;

    // ...
}
```

> 注意 `Region` 主键为 `code`，同时为保证独立和可复用性，关联时必须为单向关系，不要指定 `inversedBy` 参数。

表单类型：

```php
// src/Form/UserAddressType.php

use Siganushka\RegionBundle\Form\Type\RegionType;

class UserAddressType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('province', RegionType::class, [
                'cascader_target' => 'city',
            ])
            ->add('city', RegionType::class, [
                'cascader_target' => 'district',
            ])
            ->add('district', RegionType::class, [
                'cascader_target' => 'street',
            ])
            ->add('street', RegionType::class)
        ;
    }

    // ...
}
```

> 选项 `cascader_target` 指定了要联动的下一级字段，不管是二级、三级还是四级，只需要指定该参数即可。前端联动效果由 [AssetMapper](https://symfony.com/doc/current/frontend/asset_mapper.html) 和 [StimulusBundle](https://symfony.com/bundles/StimulusBundle/current/index.html) 实现。
