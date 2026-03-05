<?php

namespace AppBundle\Handler;

use AppBundle\Entity\PlantillaCorreo;
use AppBundle\Util\Correo;
use Symfony\Component\Config\Definition\Exception\Exception;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use AppBundle\Exception\SwiftMailerException;
use AppBundle\Exception\BaseDatosException;
use PHPMailer;

/**
 * La clase CorreoService que permite crear, editar, eliminar y enviar correos.
 *
 * @author Servando Loya
 */
class CorreoHandler
{

    /**
     * @var \Swift_Mailer
     */
    protected $mailer; //Esta variable es de tipo Swift_Mailer que esta en el bundle SwiftMailer.
    /**
     * @var \Doctrine\ORM\EntityManager;
     */
    protected $em; //Esta variable va a tener el entity manager.

    /**
     * @var ContainerInterface
     */
    protected $container;

    /**
     * @var EntidadesHandler
     */
    protected $entityHandle;

    /**
     * @var int
     */
    const NUMERO_CORREOS = 50;

    /**
     * @var int
     */
    const TIEMPO_SEG = 20;

    public function __construct($em, $mailer, $container)
    {
        $this->mailer = $mailer;
        $this->em = $em;
        $this->container = $container;
    }


    //Es posible setear un mailer personalizado, pero no es necesario para crear, editar y guardar un correo.
    /**
     * @param \Swift_Mailer $mailer
     */
    public function setMailer($mailer)
    {
        $this->mailer = $mailer;
    }


    /**
     * Guarda un Correo en un objeto PlantillaCorreo en la BD. Si se pasa el Id de PlantillaCorreo entonces
     * no se crea un nuevo objeto PlantillaCorreo, solo se actualiza.
     * Si el Id no existe entonces no hace nada.
     * @param Correo $correo
     * @param integer $idPlantilla
     *
     */
    public function put($correo, $idPlantilla = null)
    {
        $plantilla = null;
        if ($idPlantilla and (!$plantilla = $this->getPlantilla($idPlantilla))) {
            return;
        }

        $plantilla = $correo->llenarPlantilla($plantilla);

        $em = $this->em;
        $em->persist($plantilla);
        $em->flush();

    }

    /**
     * Busca y recupara un objeto PlantillaCorreo de la base de datos mediante el Id de la plantilla y lo
     * transforma a un objeto Correo. Si no se especifica un id entonces se crea un nuevo objeto correo.
     * @param integer $idPlantillaCorreo
     * @return Correo | null
     */
    public function getCorreo($idPlantillaCorreo = null)
    {
        try {
            $plantilla = null;
            if ($idPlantillaCorreo) {
                $plantilla = $this->getPlantilla($idPlantillaCorreo);
                if (!$plantilla) {
                    throw new Exception(sprintf('El recurso \'%s\' no fue encontrado.', $idPlantillaCorreo));
                }
            }

            $correo = $this->generarNuevoCorreo($plantilla);
        } catch (\Exception $e) {
            throw new BaseDatosException($e->getMessage());
        }
        return $correo;
    }

    /**
     * Busca y recupera un objeto PlantillaCorreo de la base de datos mediante el Id de la plantilla.
     * @param integer $idPlantillaCorreo
     * @return PlantillaCorreo | null
     */
    public function getPlantilla($idPlantillaCorreo)
    {
        $em = $this->em;
        $plantilla = $em->find(PlantillaCorreo::class, $idPlantillaCorreo);
        return $plantilla;
    }

    /**
     * Busca y elimina un objeto PlantillaCorreo de la base de datos mediante el Id de la plantilla.
     * @param integer $idPlantillaCorreo
     */
    public function delete($idPlantillaCorreo)
    {
        $em = $this->em;
        $plantilla = $this->getPlantilla($idPlantillaCorreo);
        if ($plantilla) {
            $em->remove($plantilla);
            $em->flush();
        } else {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.', $idPlantillaCorreo));
        }

    }

    /**
     * Envia el correo. Puede utilizar directamente el objeto Correo o se puede especificar el Id de un objeto PlantillaCorreo
     *  guardado en la BD.
     * Regresa un array que contiene tanto los resultados del envio en string, como todos los destinatarios fallidos.
     * @param Correo $correo
     * @param integer $IdPlantillaCorreo
     * @param array $reemplazos
     *
     * @return array
     *
     */
    public function post($correo = null, $IdPlantillaCorreo = null, $reemplazos = null)
    {
        try {
            if ($correo) {
                return $this->enviarCorreo($correo, $reemplazos);
            } elseif ($plantilla = $this->getPlantilla($IdPlantillaCorreo)) {
                $correo = $this->generarNuevoCorreo($plantilla);
                return $this->enviarCorreo($correo, $reemplazos);
            } else {
                throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.', $IdPlantillaCorreo));
            }
        } catch (\Exception $e) {
            //var_dump($e->getTraceAsString());
            throw new BaseDatosException($e->getMessage());
        }
    }


    /**
     * Obtiene datos de un objeto Correo y luego se envia.
     * Regresa un array que contiene tanto los resultados del envio en string, como todos los destinatarios fallidos.
     * @param Correo $correo
     * @param array $reemplazos
     * @return array
     */
    private function enviarCorreo($correo, $reemplazos = null)
    {
        $mailer = $this->mailer;
        $mensajeResultadoEnvio = [];
        try {

            if (is_null($mailer)) {
                throw  new Exception('No se ha definido la propiedad mailer en CorreoHandler.');
            }
            //Se checa si estan los minimos campos necesarios en el correo.
            $this->validarPlantilla($correo);
            //Se crea un objeto correo de tipo Swift_Message.
            $swiftCorreo = \Swift_Message::newInstance();
            /*->setSubject($correo->getAsunto())
            ->setFrom($correo->getRemitente())
            ->setBody($correo->getCuerpo(), 'text/html')
            ->addPart($correo->getTextoPlano(), 'text/plain');*/

            //Se agrega contenido embebido si es que existe.
            $this->agregarContenidoEmbebido($swiftCorreo, $correo);

            //Se agregan adjuntos al correo si es que hay adjuntos.
            $this->agregarAdjuntos($swiftCorreo, $correo);

            //Este plugin se desconecta y reconecta al servidor cliente de correo por cada NUMERO_CORREOS y hace una
            //pausa entre reconexion de TIEMPO_SEG.
            $mailer->registerPlugin(new \Swift_Plugins_AntiFloodPlugin(self::NUMERO_CORREOS, self::TIEMPO_SEG));

            //Este plugin reemplaza palabras con llaves (ej. {nombreEstudiante}) en el cuerpo del correo por datos personalizados.
            if ($reemplazos) {
                $mailer->registerPlugin(new \Swift_Plugins_DecoratorPlugin($reemplazos));
            }

            //Envia un correo por cada destinatario. Esto impide que cada correo llegue sin todos los destinatarios escritos.
            $mensajeResultadoEnvio = $this->enviarCorreoPorDestinatario($swiftCorreo, $correo, $mailer);
        } catch (\Exception $e) {
            throw new SwiftMailerException(sprintf('El correo no pudo ser enviado: \'%s\'', $e->getMessage()));
        }

        return $mensajeResultadoEnvio;
    }

    /**
     * Verifica si la plantilla tiene los campos necesarios para mandar el correo. Si no, lanza una excepcion.
     * @param Correo $correo
     */
    private function validarPlantilla($correo)
    {

        if (is_null($correo->getAsunto())) {
            throw new Exception('No se ha agregado un Asunto al correo.');
        } elseif (is_null($correo->getRemitente())) {
            throw new Exception('No se ha agregado un Remitente al correo.');
        } elseif (count($correo->getDestinatario()) <= 0) {
            throw new Exception('No se ha agregado minimo un Destinatario al correo.');
        } elseif (is_null($correo->getCuerpo())) {
            throw new Exception('No se ha agregado un Cuerpo al correo.');
        }
    }

    /**
     * Agrega contenido embebido al correo.
     * @param \Swift_Message $swiftCorreo
     * @param Correo $correo
     */
    private function agregarContenidoEmbebido($swiftCorreo, $correo)
    {
        $contenidoEmbebido = $correo->getContenidoEmbebido() ?: [];
        //Agrega contenido embebido al correo, si es que hay.
        //El metodo embed genera un Id de cada contenido embebido que debe insertarse en una propiedad src o href en
        //los tags del correo.
        foreach ($contenidoEmbebido as $contenido => $contenidoValor) {
            $contenidoValor = $swiftCorreo->embed(\Swift_EmbeddedFile::fromPath($contenidoValor));

            $swiftCorreo->setBody(str_replace($contenido, $contenidoValor, $swiftCorreo->getBody()));
        }
    }

    /**
     * Agrega adjuntos al correo.
     * @param \Swift_Message $swiftCorreo
     * @param Correo $correo
     */
    private function agregarAdjuntos($swiftCorreo, $correo)
    {
        $adjuntos = $correo->getAdjuntos() ?: [];
        //Agrega un adjunto a la vez al correo.
        foreach ($adjuntos as $adjunto) {
            if (is_string($adjunto)) {
                $swiftCorreo->attach(\Swift_Attachment::fromPath($adjunto));
            }
        }
    }

    /**
     * Se envia un correo por cada destinatario para que en su cabezera de correo no aparezcan otros destinatarios.
     * @param \Swift_Message $swiftCorreo
     * @param Correo $correo
     * @param \Swift_Mailer $mailer
     * @return array
     */
    private function enviarCorreoPorDestinatario($swiftCorreo, $correo, $mailer)
    {
        $destinatariosFallidos = [];
        $numEnviados = 0;
        $resultados = [];

        //Se envia un correo por cada destinatario.
        //$direcciones = $correo->getDestinatario() ?: [];
        //var_dump($direcciones);
        //foreach ($direcciones as $direccion => $nombre) {
        /*if (is_int($direccion)) {
            $swiftCorreo->setTo($nombre);
        } else {
            $swiftCorreo->setTo([$direccion => $nombre]);
        }*/
        $mail = $this->mailConfig($correo->getCuerpo(), $correo);
        //var_dump($mail);
        if ($mail->send())
            $numEnviados++;//= $mailer->send($swiftCorreo, $destinatariosFallidos);
        else {
            //var_dump($correo);
            throw new Exception('Ocurrio un error al enviar el correo: ' + $mail->ErrorInfo);
        }

        //}
        //Se guardan los resultados del envio y tambien todos los destinatarios fallidos.
        $resultados['enviados'] = $numEnviados;
        $resultados['fallidos'] = $destinatariosFallidos;

        return $resultados;
    }

    /**
     * Instancia y obtiene un nuevo objeto Correo.
     * @param $PlantillaCorreo $plantilla
     * @return Correo
     */
    private function generarNuevoCorreo($plantilla = null)
    {
        $correo = new Correo();
        if ($plantilla) {
            $correo->extraerDatosPlantilla($plantilla);
        }

        return $correo;
    }

    private function mailConfig($plantilla, Correo $correo) {
        $mail = new PHPMailer;
        $mail->isSMTP();
        //$mail->SMTPDebug = 3;
        $mail->SetLanguage("es", "/phpmailer/language/");
        $mail->CharSet = 'UTF-8';

        $mail->Host = $this->container->getParameter('mailer_host');
        $mail->SMTPAuth = $this->container->getParameter('mailer_auth'); // TODO cambiar a false para servido SIPAE

        $mail->Username = $this->container->getParameter('mailer_user');
        $mail->Password = $this->container->getParameter('mailer_password');

        $mail->SMTPSecure = $this->container->getParameter('mailer_encryption');
        $mail->SMTPAutoTLS = true;

        $mail->Port = $this->container->getParameter('mailer_port');
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        $mail->setFrom('sipae_docencia@colsan.edu.mx');
        $mail->addAddress($correo->getDestinatario()[0]);
        $mail->addCC("sipae_docencia@colsan.edu.mx,docencia@colsan.edu.mx");

        $mail->isHTML(true);

        $mail->Subject = $correo->getAsunto();
        $mail->Body    = $plantilla;

        return $mail;
    }

    function renderPlantilla($arrayPlantilla, $plantilla){
        $html = $this->container->get('twig')->render($plantilla, $arrayPlantilla);
        return $html;
    }
}