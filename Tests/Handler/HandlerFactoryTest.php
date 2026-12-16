<?php

namespace Vlabs\MediaBundle\Tests\Handler;

use PHPUnit\Framework\TestCase;
use Vlabs\MediaBundle\Handler\HandlerFactory;

class HandlerFactoryTest extends TestCase
{
    public function getContainerMock($identifier)
    {
        $mock = $this->getMockBuilder('Symfony\Component\DependencyInjection\ContainerInterface')
               ->disableOriginalConstructor()
               ->getMock();
        
        switch($identifier)
        {
            case 'vlabs_media.handler.local_file_system';
                $mock
                    ->expects($this->any())
                    ->method('get')
                    ->will($this->returnValue($this->getLocalFileSystemHandlerMock()))
                ;
                break;
            
            case 'vlabs_gaufrette_dummy_fs' :
                $services = array(
                    'vlabs_media.handler.gaufrette' => $this->getGaufretteHandlerMock(),
                    'knp_gaufrette.filesystem_map' => $this->getFileSystemMapMock(),
                );

                $mock
                    ->expects($this->exactly(2))
                    ->method('get')
                    ->will($this->returnCallback(function ($id) use ($services) {
                        return $services[$id];
                    }))
                ;
                break;
            
            default :
                $mock
                    ->expects($this->any())
                    ->method('get')
                    ->will($this->returnValue(new \stdClass()))
                ;
                break;
        }

        return $mock;
    }
    
    public function getFileSystemMapMock()
    {
        $mock = $this->getMockBuilder('Gaufrette\FilesystemMap')
           ->disableOriginalConstructor()
           ->getMock();
        
        $mock
            ->expects($this->any())
            ->method('get')
            ->will($this->returnValue($this->getFileSystemMock()))
        ;
        
        return $mock;
    }
    
    public function getFileSystemMock()
    {
        $mock = $this->getMockBuilder('Gaufrette\Filesystem')
           ->disableOriginalConstructor()
           ->getMock();
        
        return $mock;
    }
    
    public function getGaufretteHandlerMock()
    {
        return $this->getMockBuilder('Vlabs\MediaBundle\Handler\GaufretteHandler')
                                ->disableOriginalConstructor()
                                ->getMock();
    }
    
    public function getLocalFileSystemHandlerMock()
    {
        return $this->getMockBuilder('Vlabs\MediaBundle\Handler\LocalFileSystemHandler')
                                ->disableOriginalConstructor()
                                ->getMock();
    }
    
    public function identifiersBag()
    {
        return array(
            array('vlabs_media.handler.local_file_system'),
            array('vlabs_gaufrette_dummy_fs'),
        );
    }
    
    /**
     * @dataProvider identifiersBag
     */
    public function testFactoryReturnHandler($identifier)
    {
        $factory = new HandlerFactory($this->getContainerMock($identifier));
        $handler = $factory->getHandler($identifier);
        
        $this->assertInstanceOf('Vlabs\MediaBundle\Handler\MediaHandlerInterface', $handler);
    }
    
    public function testFactoryReturnException()
    {
        $this->expectException(\Exception::class);

        $factory = new HandlerFactory($this->getContainerMock('foo'));
        $factory->getHandler('foo');
    }
}