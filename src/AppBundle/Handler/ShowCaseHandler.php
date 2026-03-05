<?php
namespace AppBundle\Handler;
use Doctrine\Common\Persistence\ObjectManager;
use Symfony\Component\Form\FormFactoryInterface;
use AppBundle\Entity\Dummy;
use AppBundle\Form\DummyType;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

class ShowCaseHandler
{
    private $om;
    private $entityClass;
    private $repository;
    private $formFactory;
    public function __construct(ObjectManager $om, $entityClass, FormFactoryInterface $formFactory)
    {
        $this->om = $om;
        $this->entityClass = $entityClass;
        $this->repository = $this->om->getRepository($this->entityClass);
        $this->formFactory = $formFactory;
        $this->todoRepository = $this->om->getRepository('AppBundle\Entity\CatEstatusCatalogos');
    }
    /**
     * Obtener la lista de Dummys.
     *
     * @param int $limit  Cuantos registros debe regresar por pagina
     * @param int $offset Pagina desde la cual comienza la lista de listas Dummy(la primer pagina es 0)
     * @param string $orderby
     * @param array $parameters
     *
     * @return array
     */
    public function all($limit = 0, $offset = 0, $orderby = null, $parameters = array())
    {
        return $this->repository->findBy($parameters, $orderby, $limit, $offset);
    }
    /**
     * Obtiene un solo registro Dummy.
     *
     * @param mixed $id
     *
     * @return Dummy
     */
    public function get($id)
    {
        return $this->repository->find($id);
    }
    /**
     * Crea un nuevo registro Dummy.
     *
     * @param array $parameters
     *
     * @return Dummy
     */
    public function post(array $parameters)
    {
        $dummy = new $this->entityClass();
        return $this->processForm($dummy, $parameters['dummy'], 'POST');
    }
    /**
     * Actualiza una lista Dummy existente o Crea una lista Dummy con la informacion proporcionada.
     *
     * @param Dummy $dummy
     * @param array         $parameters
     *
     * @return Dummy
     */
    public function put(Dummy $dummy, array $parameters)
    {
        return $this->processForm($dummy, $parameters['dummy'], 'PUT');
    }
    /**
     * Actualiza una lista Dummy existente con la informacion proporcionada.
     *
     * @param Dummy $dummy
     * @param array         $parameters
     *
     * @return Dummy
     */
    public function patch(Dummy $dummy, array $parameters)
    {
        return $this->processForm($dummy, $parameters['dummy'], 'PATCH');
    }
    /**
     * Elimina una lista Dummy existente.
     *
     * @param Dummy $dummy
     * @return boolean
     */
    public function delete(Dummy $dummy)
    {
        try{
            $this->om->remove($dummy);
            $this->om->flush();
            return true;
        } catch(\Exception $e){
            throw new InvalidFormException($e->getMessage());
        }
    }
    /**
     * Procesamiento del Formulario
     *
     * @param Dummy $dummy
     * @param array         $parameters
     * @param String        $method
     *
     * @return Dummy
     *
     * @throws InvalidFormException | BaseDatosException
     */
    private function processForm(Dummy $dummy, array $parameters, $method = "PUT")
    {
        $form = $this->formFactory->create(DummyType::class, $dummy, array('method' => $method));
        $idEstatus = $parameters['id_estatus'];
        unset($parameters['id_estatus']);
        $form->submit($parameters, 'PATCH' !== $method);
        if ($form->isValid()) {
            $dummy = $form->getData();
            try{
                $estatus = $this->todoRepository->find($idEstatus);
                $dummy->setIdEstatus($estatus);
                $this->om->persist($dummy);
                $this->om->flush();
                return $dummy;
            } catch(\Exception $e){
                throw new BaseDatosException($e->getMessage(), $form);
            }
        }
        throw new InvalidFormException('Informacion no válida: '.'\\n '.(string) $form->getErrors(true, false), $form);
    }
}
?>