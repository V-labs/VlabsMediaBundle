<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Vlabs\MediaBundle\Annotation\CdnReader as AnnotationCdnReader;
use Vlabs\MediaBundle\Annotation\MediaReader as AnnotationMediaReader;
use Vlabs\MediaBundle\Attribute\CdnReader as AttributeCdnReader;
use Vlabs\MediaBundle\Attribute\MediaReader as AttributeMediaReader;
use Vlabs\MediaBundle\EventListener\UploaderListener;
use Vlabs\MediaBundle\Extension\TwigExtension;
use Vlabs\MediaBundle\Filter\AbstractFilter;
use Vlabs\MediaBundle\Filter\FilterChain;
use Vlabs\MediaBundle\Filter\ImageCropFilter;
use Vlabs\MediaBundle\Filter\ImageResizeFilter;
use Vlabs\MediaBundle\Form\Type\DelFileType;
use Vlabs\MediaBundle\Form\Type\FileType;
use Vlabs\MediaBundle\Handler\AbstractHandler;
use Vlabs\MediaBundle\Handler\GaufretteHandler;
use Vlabs\MediaBundle\Handler\HandlerFactory;
use Vlabs\MediaBundle\Handler\HandlerManager;
use Vlabs\MediaBundle\Handler\LocalFileSystemHandler;

return static function (ContainerConfigurator $container): void
{
    $parameters = $container->parameters();

    $parameters->set('vlabs_media.type.file.class', FileType::class);
    $parameters->set('vlabs_media.listener.uploader.class', UploaderListener::class);
    $parameters->set('vlabs_media.handler_factory.class', HandlerFactory::class);
    $parameters->set('vlabs_media.handler.local_file_system.class', LocalFileSystemHandler::class);
    $parameters->set('vlabs_media.annotation.media_reader.class', AnnotationMediaReader::class);
    $parameters->set('vlabs_media.attribute.media_reader.class', AttributeMediaReader::class);
    $parameters->set('vlabs_media.handler.manager.class', HandlerManager::class);
    $parameters->set('vlabs_media.handler.abstract_handler.mail_manager.class', AbstractHandler::class);
    $parameters->set('vlabs_media_twig_extension.class', TwigExtension::class);
    $parameters->set('vlabs_media.type.del_file.class', DelFileType::class);
    $parameters->set('vlabs_media.handler.gaufrette.class', GaufretteHandler::class);
    $parameters->set('vlabs_media.annotation.cdn_reader.class', AnnotationCdnReader::class);
    $parameters->set('vlabs_media.attribute.cdn_reader.class', AttributeCdnReader::class);
    $parameters->set('vlabs_media.filter_chain.class', FilterChain::class);
    $parameters->set('vlabs_media.filter.abstract_filter.class', AbstractFilter::class);
    $parameters->set('vlabs_media.filter.crop.class', ImageCropFilter::class);
    $parameters->set('vlabs_media.filter.resize.class', ImageResizeFilter::class);

    $services = $container->services();

    $services->set('vlabs_media.namer', '%vlabs_media.namer.class%');

    $services->set('vlabs_media.annotation.media_reader', '%vlabs_media.annotation.media_reader.class%');

    $services->set('vlabs_media.annotation.cdn_reader', '%vlabs_media.annotation.cdn_reader.class%')
        ->args([service('vlabs_media.adapter')]);

    $services->set('vlabs_media.attribute.media_reader', '%vlabs_media.attribute.media_reader.class%');

    $services->set('vlabs_media.attribute.cdn_reader', '%vlabs_media.attribute.cdn_reader.class%')
        ->args([service('vlabs_media.adapter')]);

    $services->set('vlabs_media.adapter', '%vlabs_media.adapter.class%');

    $services->set('vlabs_media.filter_chain', '%vlabs_media.filter_chain.class%');

    $services->set('vlabs_media.filter.abstract_filter', '%vlabs_media.filter.abstract_filter.class%')
        ->abstract()
        ->args(['%vlabs_media.cache_dir%']);

    $services->set('vlabs_media.filter.crop', '%vlabs_media.filter.crop.class%')
        ->parent('vlabs_media.filter.abstract_filter')
        ->tag('vlabs_media.filter', ['alias' => 'crop']);

    $services->set('vlabs_media.filter.resize', '%vlabs_media.filter.resize.class%')
        ->parent('vlabs_media.filter.abstract_filter')
        ->tag('vlabs_media.filter', ['alias' => 'resize']);

    $services->set('vlabs_media.handler.abstract_handler', '%vlabs_media.handler.abstract_handler.mail_manager.class%')
        ->abstract()
        ->call('setNamer', [service('vlabs_media.namer')]);

    $services->set('vlabs_media.handler.local_file_system', '%vlabs_media.handler.local_file_system.class%')
        ->parent('vlabs_media.handler.abstract_handler');

    $services->set('vlabs_media.handler.gaufrette', '%vlabs_media.handler.gaufrette.class%')
        ->parent('vlabs_media.handler.abstract_handler')
        ->args([service('vlabs_media.attribute.cdn_reader')]);

    $services->set('vlabs_media.handler_factory', '%vlabs_media.handler_factory.class%')
        ->args([service('service_container')]);

    $services->set('vlabs_media.handler.manager', '%vlabs_media.handler.manager.class%')
        ->args([
            service('vlabs_media.attribute.media_reader'),
            service('vlabs_media.handler_factory'),
            service('vlabs_media.adapter'),
        ]);

    $services->set('vlabs_media.type.file', '%vlabs_media.type.file.class%')
        ->args([service('vlabs_media.handler.manager')])
        ->tag('form.type', ['alias' => 'vlabs_file']);

    $services->set('vlabs_media.type.del_file', '%vlabs_media.type.del_file.class%')
        ->tag('form.type', ['alias' => 'vlabs_del_file']);

    $services->set('vlabs_media.listener.uploader', '%vlabs_media.listener.uploader.class%')
        ->args([
            service('vlabs_media.handler.manager'),
            service('vlabs_media.filter_chain'),
        ])
        ->tag('doctrine.event_listener', ['event' => 'prePersist'])
        ->tag('doctrine.event_listener', ['event' => 'preRemove'])
        ->tag('doctrine.event_listener', ['event' => 'postRemove']);

    $services->set('vlabs_media_twig_extension', '%vlabs_media_twig_extension.class%')
        ->args([
            service('vlabs_media.handler.manager'),
            service('vlabs_media.filter_chain'),
            '%vlabs_media.templates%',
        ])
        ->tag('twig.extension');
};
