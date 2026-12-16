<?php

namespace Vlabs\MediaBundle\Tests\Adapter\Orm;

use PHPUnit\Framework\TestCase;
use Vlabs\MediaBundle\Adapter\Orm\DoctrineOrmAdapter;

class DoctrineOrmAdapterTest extends TestCase
{
    protected function getEventArgsMock()
    {
        $args = $this->getMockBuilder('Doctrine\Persistence\Event\LifecycleEventArgs')
                ->disableOriginalConstructor()
                ->getMock();

        $args
            ->expects($this->any())
            ->method('getObject')
            ->will($this->returnValue($this->getBaseFileMock()))
        ;

        $args
            ->expects($this->any())
            ->method('getObjectManager')
            ->will($this->returnValue($this->getEntityManagerMock()))
        ;

        return $args;
    }

    public function getBaseFileMock()
    {
        $mock = $this->getMockBuilder('Vlabs\MediaBundle\Entity\BaseFileInterface')
               ->disableOriginalConstructor()
               ->getMock();

        return $mock;
    }

    public function getEntityManagerMock()
    {
        $mock = $this->getMockBuilder('Doctrine\ORM\EntityManagerInterface')
               ->disableOriginalConstructor()
               ->getMock();

        $mock
            ->expects($this->any())
            ->method('getMetadataFactory')
            ->will($this->returnValue($this->getClassMetadataFactoryMock()))
        ;

        return $mock;
    }

    public function getClassMetadataFactoryMock()
    {
        $mock = $this->getMockBuilder('Doctrine\ORM\Mapping\ClassMetadataFactory')
               ->disableOriginalConstructor()
               ->getMock();

        $mock
            ->expects($this->any())
            ->method('getLoadedMetadata')
            ->will($this->returnValue(array()))
        ;

        return $mock;
    }

    public function testGetObjet()
    {
        $adapter = new DoctrineOrmAdapter();
        $adapter->getObject($this->getEventArgsMock());

        $this->assertInstanceOf('Vlabs\MediaBundle\Entity\BaseFileInterface', $adapter->getObject($this->getEventArgsMock()));
    }

    public function testGetLoadedMetaDatas()
    {
        $adapter = new DoctrineOrmAdapter();

        $this->assertSame(array(), $adapter->getLoadedMetaDatas($this->getEventArgsMock()));
    }

    public function testGetClass()
    {
        $adapter = new DoctrineOrmAdapter();
        $baseFile = $this->getBaseFileMock();

        $this->assertSame(get_class($baseFile), $adapter->getClass($baseFile));
    }
}
