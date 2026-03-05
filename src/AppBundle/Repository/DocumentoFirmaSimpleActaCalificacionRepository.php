<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 15/12/2016
 * Time: 04:15 PM
 */

namespace AppBundle\Repository;


use AppBundle\Entity\ActaCalificacion;
use AppBundle\Entity\Roles;
use AppBundle\Entity\Usuarios;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\NoResultException;
use Doctrine\ORM\Query\Expr\Join;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DocumentoFirmaSimpleActaCalificacionRepository extends EntityRepository
{
    public function getByActaCalificacionRolUsuario(ActaCalificacion $actaCalificacion,Roles $idRol, Usuarios $idUsuario)
    {
        $qb = $this->createQueryBuilder('documento_firma_simple_acta_calificacion');
        $qb
            ->innerJoin('AppBundle:DocumentoFirmaSimple', 'documento_firma_simple', Join::WITH, 'documento_firma_simple.id = documento_firma_simple_acta_calificacion.idDocumentoFirmaSimple')
            ->innerJoin('AppBundle:FirmaSimple', 'firma_simple', Join::WITH, 'firma_simple.id = documento_firma_simple.idFirmaSimple')
            ->where($qb->expr()->eq('documento_firma_simple_acta_calificacion.idActaCalificacion', $actaCalificacion->getId()))
            ->andWhere($qb->expr()->eq('documento_firma_simple_acta_calificacion.idRol', $idRol->getId()))
            ->andWhere($qb->expr()->eq('firma_simple.idUsuario', $idUsuario->getId()));
        try {
            return $qb->getQuery()->getSingleResult();
        }
        catch(NoResultException $e) {
            //throw new NotFoundHttpException(sprintf('No existe Documento de Firma Simple para el Acta de Calificacion \'%s\', de Rol \'%s\' y con el usuario  \'%s\'',$actaCalificacion->getId(), $idRol->getId(), $idUsuario->getId()));
            return null;
        }
    }
}