<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 15/12/2016
 * Time: 06:14 PM
 */

namespace AppBundle\Repository;


use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\NoResultException;
use Doctrine\ORM\Query\Expr\Join;

class FirmasValidacionRepository extends EntityRepository
{
    public function getEstudiantesByActaCalificacion($idActaCalificacion){
        $qb = $this->createQueryBuilder('firmas_validacion');
        $qb->select('firmas_validacion.id');
        $qb
            ->innerJoin('AppBundle:DocumentoFirmaSimpleActaCalificacion', 'dfsac', Join::WITH, 'dfsac.id = firmas_validacion.idDocumentoFirmaSimpleActaCalificacion')
            ->andWhere($qb->expr()->eq('dfsac.idActaCalificacion', $idActaCalificacion));
        return $qb->getQuery()->getResult();
    }
}