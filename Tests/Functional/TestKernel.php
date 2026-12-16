<?php

namespace Vlabs\MediaBundle\Tests\Functional;

use Doctrine\Bundle\DoctrineBundle\DoctrineBundle;
use Knp\Bundle\GaufretteBundle\KnpGaufretteBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Component\HttpKernel\Kernel;
use Vlabs\MediaBundle\Handler\LocalFileSystemHandler;
use Vlabs\MediaBundle\Tests\Functional\Entity\DocumentFile;
use Vlabs\MediaBundle\VlabsMediaBundle;

class TestKernel extends Kernel implements CompilerPassInterface
{
    public function registerBundles(): iterable
    {
        return [new FrameworkBundle(), new TwigBundle(), new DoctrineBundle(), new KnpGaufretteBundle(), new VlabsMediaBundle()];
    }

    public function registerContainerConfiguration(LoaderInterface $loader): void
    {
        $loader->load(function (ContainerBuilder $container)
        {
            $framework = [
                'secret'                => 'test',
                'test'                  => true,
                'form'                  => true,
                'http_method_override'  => false,
                'handle_all_throwables' => true,
                'php_errors'            => ['log' => true],
            ];
            if (Kernel::VERSION_ID >= 70300)
            {
                $framework['property_info'] = ['with_constructor_extractor' => true];
            }
            $container->loadFromExtension('framework', $framework);
            $container->loadFromExtension('doctrine', [
                'dbal' => ['driver' => 'pdo_sqlite', 'memory' => true],
                'orm'  => [
                    'controller_resolver' => ['auto_mapping' => false],
                    'mappings'            => [
                        'VlabsMediaTest' => [
                            'is_bundle' => false,
                            'type'      => 'attribute',
                            'dir'       => __DIR__ . '/Entity',
                            'prefix'    => 'Vlabs\MediaBundle\Tests\Functional\Entity',
                        ],
                    ],
                ],
            ]);
            $container->loadFromExtension('vlabs_media', [
                'image_cache' => ['cache_dir' => __DIR__ . '/../Fixtures/cache'],
                'mapping'     => [
                    'document_file' => ['class' => DocumentFile::class, 'handler' => LocalFileSystemHandler::class],
                ],
            ]);
            $container->register(LocalFileSystemHandler::class)
                ->setPublic(true)
                ->addMethodCall('setNamer', [new Reference('vlabs_media.namer')]);
        });
    }

    public function process(ContainerBuilder $container): void
    {
        $container->getDefinition('form.factory')->setPublic(true);
    }

    public function getProjectDir(): string
    {
        return dirname(__DIR__, 2);
    }

    public function getCacheDir(): string
    {
        return $this->getTmpDir() . '/cache';
    }

    public function getLogDir(): string
    {
        return $this->getTmpDir() . '/log';
    }

    private function getTmpDir(): string
    {
        return sprintf('%s/vlabs_media_tests/%s/%s', sys_get_temp_dir(), md5(__DIR__), Kernel::VERSION);
    }
}
