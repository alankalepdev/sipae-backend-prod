<?php
/**
 * User: Green-4
 * Date: 12/07/2016
 * Time: 17:00
 */

namespace AppBundle\EventListener;

use AppBundle\Handler\EntidadesHandler;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Event\LifecycleEventArgs;
use JMS\Serializer\SerializationContext;
use JMS\Serializer\SerializerBuilder;

class CreatedListener {
    const CREAR_ACTION = "CREAR";

    private $container;

    public function  __construct($container) {
        $this->container = $container;
    }

    /**
     * @param LifecycleEventArgs $args
     */
    public function postPersist(LifecycleEventArgs $args) {
        $serializer = SerializerBuilder::create()->build();
        $this->container->get('app.entity.handler')->insertLogBitacora(
            self::CREAR_ACTION, $serializer->serialize($this->getEntity($args),
            'json', SerializationContext::create()->enableMaxDepthChecks()),
            $this->getEntity($args), $this->getEntityManager($args), $this->getTableName($args));
    }

    /**
     * @param LifecycleEventArgs $args
     * @return string
     */
    private function getTableName(LifecycleEventArgs $args) {
        return $this->getEntityManager($args)->
        getClassMetadata(get_class($this->getEntity($args)))->getTableName();
    }

    /**
     * @param LifecycleEventArgs $args
     * @return EntityManager
     */
    private function getEntityManager(LifecycleEventArgs $args) {
        return $args->getEntityManager();
    }

    /**
     * @param LifecycleEventArgs $args
     * @return object
     */
    private function getEntity(LifecycleEventArgs $args) {
        return $args->getEntity();
    }
}