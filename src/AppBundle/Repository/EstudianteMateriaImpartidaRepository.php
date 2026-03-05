<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 15/12/2016
 * Time: 05:19 PM
 */

namespace AppBundle\Repository;


use AppBundle\Entity\MateriaImpartida;
use AppBundle\Entity\Usuarios;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query\Expr\Join;

class EstudianteMateriaImpartidaRepository extends EntityRepository
{
    public function getByMateriaImpartidaUsuario(MateriaImpartida $materiaImpartida, Usuarios $usuarios){
        $qb = $this->createQueryBuilder('estudiante_materia_impartida');
        $qb
            ->innerJoin('AppBundle:MateriaImpartida', 'materiaImpartida', Join::WITH, 'materiaImpartida.id = estudiante_materia_impartida.idMateriaImpartida')
            ->innerJoin('AppBundle:Materias', 'materia', Join::WITH, 'materia.id = materiaImpartida.idMateria')
            ->innerJoin('AppBundle:Estudiantes', 'estudiante', Join::WITH, 'estudiante.id = estudiante_materia_impartida.idEstudiante')
            ->innerJoin('AppBundle:Tutores', 'tutor', Join::WITH, 'tutor.id = estudiante.idTutor')
            ->innerJoin('AppBundle:Profesores', 'profesor', Join::WITH, 'profesor.id = tutor.idProfesor')
            ->where($qb->expr()->eq('estudiante_materia_impartida.idMateriaImpartida', $materiaImpartida->getId()))
            ->andWhere($qb->expr()->eq('profesor.idUsuario', $usuarios->getId()));
            return $qb->getQuery()->getResult();
    }

}