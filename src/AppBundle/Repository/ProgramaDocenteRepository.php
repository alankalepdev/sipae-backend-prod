<?php
namespace AppBundle\Repository;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query\Expr\Join;

class ProgramaDocenteRepository extends EntityRepository
{
    public function getByUsuario($id)
    {
        $qb = $this->createQueryBuilder('p');
        $qb->leftJoin('AppBundle:Usuarios', 'usr', Join::WITH, 'p.id = usr.idProgramaDocente')
        ->where($qb->expr()->eq('usr.id', $id));
        return $qb->getQuery()->getResult();
    }
}