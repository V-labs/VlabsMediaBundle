<?php

/*
 * This file is part of the VlabsMediaBundle package.
 *
 * (c) Valentin Ferriere <http://www.v-labs.fr>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Vlabs\MediaBundle\EventListener;

use Doctrine\Common\EventArgs;
use Vlabs\MediaBundle\Handler\HandlerManager;
use Vlabs\MediaBundle\Entity\BaseFileInterface;
use Vlabs\MediaBundle\Filter\FilterChain;
use Vlabs\MediaBundle\Handler\MediaHandlerInterface;

/**
 * Handle file system operation
 * Move & remove medias
 *
 * Subscribed to the prePersist/preRemove/postRemove Doctrine events via the
 * "doctrine.event_listener" service tag in Resources/config/services.php
 * instead of implementing EventSubscriber (deprecated since symfony/doctrine-bridge 6.3).
 *
 * @author Valentin Ferriere <valentin.ferriere@gmail.com>
 */
class UploaderListener
{
    private $handlerManager;
    private $filterChain;
    private $toRemove = array();

    public function __construct(HandlerManager $handlerManager, FilterChain $filterChain)
    {
        $this->handlerManager = $handlerManager;
        $this->filterChain = $filterChain;
    }

    /**
     * Checks for for file to move.
     *
     * @param EventArgs $args The event arguments.
     */
    public function prePersist(EventArgs $args)
    {
        $entity = $this->handlerManager->getAdapter()->getObject($args);

        if ($entity instanceof BaseFileInterface) {
            $handler = $this->handlerManager->getHandlerForClass(
                $this->handlerManager->getAdapter()->getClass($entity),
                array_keys($this->handlerManager->getAdapter()->getLoadedMetaDatas($args))
            );
            
            if($handler instanceof MediaHandlerInterface) {
                $handler->move($entity);
            }
        }
    }

    /**
     * Store the paths to remove for entity
     *
     * @param EventArgs $args The event arguments.
     */
    public function preRemove(EventArgs $args)
    {
        $entity = $this->handlerManager->getAdapter()->getObject($args);

        if ($entity instanceof BaseFileInterface) {
            $identity = spl_object_hash($entity);
            $identityCache = sprintf("%s_cache", $identity);

            $handler = $this->handlerManager->getHandlerForObject($entity);
            $this->toRemove[get_class($handler)][$identity] = $handler->getUri($entity);
            if(!array_key_exists($identityCache, $this->toRemove[get_class($handler)])) {
                $this->toRemove[get_class($handler)] = array_merge($this->toRemove[get_class($handler)], array($identityCache => array()));
            }
            // here we can take any filters, we just need the cache path
            /** @var $filter \Vlabs\MediaBundle\Filter\FilterInterface */
            $filter = $this->filterChain->getFilter('resize');
            $cachedPaths = $filter->getAllCachedPaths($entity->getName());
            $this->toRemove[get_class($handler)][$identityCache] = array_merge($this->toRemove[get_class($handler)][$identityCache], $cachedPaths);
        }
    }

    /**
     * Remove the file
     *
     * @param EventArgs $args The event arguments.
     */
    public function postRemove(EventArgs $args)
    {
        $entity = $this->handlerManager->getAdapter()->getObject($args);
        
        if ($entity instanceof BaseFileInterface) {
            $identity = spl_object_hash($entity);
            $identityCache = sprintf("%s_cache", $identity);

            $handler = $this->handlerManager->getHandlerForDelete(
                    $this->handlerManager->getAdapter()->getClass($entity)
                );
            
            foreach ($this->toRemove as $handlerClass => $paths) {
                if(get_class($handler) == $handlerClass) {
                    $path = $paths[$identity];
                    $handler->remove($path);
                    foreach($paths[$identityCache] as $path) {
                        $handler->remove($path);
                    }
                }
            }
        }
    }
}
