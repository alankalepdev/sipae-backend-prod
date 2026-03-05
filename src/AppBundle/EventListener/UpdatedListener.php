<?php
/**
 * User: Green-4
 * Date: 12/07/2016
 * Time: 17:00
 */

namespace AppBundle\EventListener;

use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Event\LifecycleEventArgs;

class UpdatedListener {
    const EDITAR_ACTION = "Editar";

    /**
     * @param LifecycleEventArgs $args
     */
    public function postUpdate(LifecycleEventArgs $args) {
        /*$arrayData = array_merge($this->getFieldNameValue($args),
            $this->getRelationNameValue($args));
        $uow = $this->getEntityManager($args) -> getUnitOfWork();
        $uow -> computeChangeSets();
        $changeSets = $uow ->getEntityChangeSet($this->getEntity($args));*/

        var_dump("Holiii");

        /*$this->insertLogBitacora(self::EDITAR_ACTION, json_encode($arrayData),
            $this->getEntity($args), $this->getEntityManager($args), $this->getTableName($args));*/
    }

    /**
     * @param LifecycleEventArgs $args
     * @return array
     */
    private function getFieldNameValue(LifecycleEventArgs $args){
        return $this->getEntityManager($args)->
            getClassMetadata(get_class($this->getEntity($args)))->getFieldNames();
    }

    private function getRelationNameValue(LifecycleEventArgs $args) {
        return $this->getEntityManager($args)->
        getClassMetadata(get_class($this->getEntity($args)))->getAssociationNames();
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

    private function insertLogBitacora($accion, $data, $entity, EntityManager $em, $table) {
        $connection = $em -> getConnection();
        $connection->beginTransaction();
        $connection->setAutoCommit(false);
        $usuario = "";

        $execMatriculas = $connection -> prepare(
            'EXEC insertBitacora @accion = :accion,
					@data = :data,
					@tabla = :tabla,
					@usuario = :usuario,
					@idObjeto = :idObjeto;');

        $execMatriculas -> bindParam(':accion', $accion);
        $execMatriculas -> bindParam(':data', $data);
        $execMatriculas -> bindParam(':tabla', $table);
        $execMatriculas -> bindParam(':usuario', $usuario);
        $execMatriculas -> bindParam(':idObjeto', $entity->getId());
        $execMatriculas ->execute();

        $connection -> commit();
        $connection -> close();
    }
}