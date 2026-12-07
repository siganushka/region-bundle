<?php

declare(strict_types=1);

namespace Siganushka\RegionBundle\Tests\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Knp\Component\Pager\PaginatorInterface;
use Siganushka\RegionBundle\Controller\RegionController;
use Siganushka\RegionBundle\Tests\Entity\AbstractRegionTestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\YamlFileLoader;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;

class RegionControllerTest extends AbstractRegionTestCase
{
    protected RegionController $controller;
    protected Serializer $serializer;

    protected function setUp(): void
    {
        parent::setUp();

        $loader = new YamlFileLoader(__DIR__.'/../../config/serialization/Region.yaml');
        $factory = new ClassMetadataFactory($loader);

        $this->serializer = new Serializer([new ObjectNormalizer($factory)], [new JsonEncoder()]);
        $this->controller = new RegionController($this->regionRepository);

        $metadata = $this->createMock(ClassMetadata::class);
        $metadata->method('getSingleIdentifierFieldName')->willReturn('code');

        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->method('getClassMetadata')->willReturn($metadata);
        $entityManager->method('getRepository')->willReturn($this->regionRepository);
        $this->controller->entityManager = $entityManager;
    }

    public function testGetCollection(): void
    {
        $paginator = $this->createMock(PaginatorInterface::class);

        $response = $this->controller->getCollection(new Request(), $this->serializer, $paginator);
        static::assertSame('[{"code":"100000","name":"foo","depth":0,"root":true,"leaf":false}]', $response->getContent());

        $response = $this->controller->getCollection(new Request(['parent' => '100000']), $this->serializer, $paginator);
        static::assertSame('[{"code":"110000","name":"bar","depth":1,"root":false,"leaf":false}]', $response->getContent());

        $response = $this->controller->getCollection(new Request(['parent' => '110000']), $this->serializer, $paginator);
        static::assertSame('[{"code":"111000","name":"baz","depth":2,"root":false,"leaf":true}]', $response->getContent());

        $response = $this->controller->getCollection(new Request(['parent' => '111000']), $this->serializer, $paginator);
        static::assertSame('[]', $response->getContent());

        $response = $this->controller->getCollection(new Request(['parent' => '123']), $this->serializer, $paginator);
        static::assertSame('[]', $response->getContent());
    }

    public function testGetItem(): void
    {
        $response = $this->controller->getItem($this->serializer, '100000');
        static::assertSame('{"code":"100000","name":"foo","depth":0,"root":true,"leaf":false}', $response->getContent());

        $response = $this->controller->getItem($this->serializer, '110000');
        static::assertSame('{"code":"110000","name":"bar","depth":1,"root":false,"leaf":false}', $response->getContent());

        $response = $this->controller->getItem($this->serializer, '111000');
        static::assertSame('{"code":"111000","name":"baz","depth":2,"root":false,"leaf":true}', $response->getContent());
    }

    public function testGetItemNotFoundHttpException(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->expectExceptionMessage('Not Found');

        $this->controller->getItem($this->serializer, 'invalid_code');
    }
}
