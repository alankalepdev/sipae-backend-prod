<?php

namespace AppBundle\Util;
use AppBundle\Entity\PlantillaCorreo;
/**
 * Esta clase no deberia ser instanciada y guardada en la base de datos.
 * Solo se instancia para mandar un correo mediante el CorreoService.
 * Si se requiere guardar un correo en la base de datos entonces se utiliza la clase Plantilla correo, pero existe un
 * metodo para generar y/o llenar PlantillaCorreo en esta clase que se llama llenarPlantilla.
 */

class Correo{

    /**
     * @var string
     */
    private $asunto;
    /**
     * @var string
     */
    private $remitente;

    /**
     * @var array
     */
    private $destinatario;
    /**
     * @var string
     */
    private $cuerpo;

    /**
     * @var array
     */
    private $adjuntos;
    /**
     * @var string
     */
    private $textoPlano;
    /**
     * @var array
     */
    private $contenidoEmbebido;

    /**
     * Constructor Correo que no necesita un objeto PlantillaCorreo.
     */
     public function __construct()
    {

    }

    /**
     * Utiliza un objeto CorreoPlantilla con datos existentes y extrae sus datos para esta clase.
     *
     * @param PlantillaCorreo $plantilla
     *
     */
    public function extraerDatosPlantilla($plantilla)
    {
        $datosCorreo = $plantilla->getDatosCorreo();

        $this->setAsunto($plantilla->getAsunto());
        $this->setRemitente(array_key_exists('remitente', $datosCorreo) ?  $datosCorreo['remitente'] : null);
        $this->setDestinatario(array_key_exists('destinatario', $datosCorreo) ?  $datosCorreo['destinatario'] : null);
        $this->setAdjuntos(array_key_exists('adjuntos', $datosCorreo) ?  $datosCorreo['adjuntos'] : null);
        $this->setContenidoEmbebido(array_key_exists('embebidos', $datosCorreo) ?  $datosCorreo['embebidos'] : null);
        $this->setTextoPlano(array_key_exists('textoPlano', $datosCorreo) ?  $datosCorreo['textoPlano'] : null);
        $this->setCuerpo($plantilla->getCuerpo());
    }

    /**
     * Llena una plantilla ya existente con los datos de esta clase. Si la plantilla no se pasa entonces crea una nueva.
     * Esta clase hace un mapeo entre un objeto Correo y un objeto PlantillaCorreo, es decir que si pone null algun valor
     * entonces se borrara del objeto PlantillaCorreo.
     * @param PlantillaCorreo $plantilla
     *
     * @return PlantillaCorreo
     */
    public function llenarPlantilla(PlantillaCorreo $plantilla = null)
    {
        $plantilla =  $plantilla ?: new PlantillaCorreo(); //Si la plantilla no existe crea una nueva.

        //Agrega los datos asunto y cuerpo al objeto PlantillaCorreo.
        $plantilla->setAsunto($this->getAsunto());
        $plantilla->setCuerpo($this->getCuerpo());

        //Agrega los demas datos al array datosCorreo del objeto PlantillaCorreo.
        $datosCorreo = [];
        if(($this->getRemitente()) != null){ $datosCorreo['remitente'] = $this->getRemitente();}
        elseif(array_key_exists('remitente', $datosCorreo)){ unset($datosCorreo['remitente']); }

        if(($this->getDestinatario()) != null){ $datosCorreo['destinatario'] = $this->getDestinatario();}
        elseif(array_key_exists('destinatario', $datosCorreo)){ unset($datosCorreo['destinatario']); }

        if(($this->getAdjuntos()) != null){ $datosCorreo['adjuntos'] = $this->getAdjuntos();}
        elseif(array_key_exists('adjuntos', $datosCorreo)){ unset($datosCorreo['adjuntos']); }

        if(($this->getContenidoEmbebido()) != null){ $datosCorreo['embebidos'] = $this->getContenidoEmbebido();}
        elseif(array_key_exists('embebidos', $datosCorreo)){ unset($datosCorreo['embebidos']); }

        if(($this->getTextoPlano()) != null){ $datosCorreo['textoPlano'] = $this->getTextoPlano();}
        elseif(array_key_exists('textoPlano', $datosCorreo)){ unset($datosCorreo['textoPlano']); }

      //  $datosCorreo['destinatario'] = $this->getDestinatario();
        //$datosCorreo['adjuntos'] = $this->getAdjuntos();
     //   $datosCorreo['embebidos'] = $this->getContenidoEmbebido();
      //  $datosCorreo['textoPlano'] = $this->getTextoPlano();
        $plantilla->setDatosCorreo($datosCorreo);

        return $plantilla;

    }


    /**
     * Set asunto
     *
     * @param string $asunto
     *
     * @return PlantillaCorreo
     */
    public function setAsunto($asunto)
    {
        $this->asunto = $asunto;

        return $this;
    }

    /**
     * Get asunto
     *
     * @return string
     */
    public function getAsunto()
    {
        return $this->asunto;
    }

    /**
     * Set cuerpo
     *
     * @param string $cuerpo
     *
     * @return PlantillaCorreo
     */
    public function setCuerpo($cuerpo)
    {
        $this->cuerpo = $cuerpo;

        return $this;
    }

    /**
     * Get cuerpo
     *
     * @return string
     */
    public function getCuerpo()
    {
        return $this->cuerpo;
    }

    /**
     * Set adjuntos
     *
     * @param array $adjuntos
     *
     * @return PlantillaCorreo
     */
    public function setAdjuntos($adjuntos)
    {
        $this->adjuntos = $adjuntos;

        return $this;
    }

    /**
     * Get adjuntos
     *
     * @return array
     */
    public function getAdjuntos()
    {
        return $this->adjuntos;
    }



    /**
     * Set remitente
     *
     * @param string $remitente
     *
     * @return PlantillaCorreo
     */
    public function setRemitente($remitente)
    {
        $this->remitente = $remitente;

        return $this;
    }

    /**
     * Get remitente
     *
     * @return string
     */
    public function getRemitente()
    {
        return $this->remitente;
    }

    /**
     * Set destinatario
     *
     * @param array $destinatario
     *
     * @return PlantillaCorreo
     */
    public function setDestinatario($destinatario)
    {
        $this->destinatario = $destinatario;

        return $this;
    }

    /**
     * Get destinatario
     *
     * @return array
     */
    public function getDestinatario()
    {
        return $this->destinatario;
    }

    /**
     * Set textoPlano
     *
     * @param string $textoPlano
     *
     * @return Correo
     */
    public function setTextoPlano($textoPlano)
    {
        $this->textoPlano = $textoPlano;

        return $this;
    }

    /**
     * Get textoPlano
     *
     * @return string
     */
    public function getTextoPlano()
    {
        return $this->textoPlano;
    }

    /**
     * @return array
     */
    public function getContenidoEmbebido()
    {
        return $this->contenidoEmbebido;
    }

    /**
     * @param array $contenidoEmbebido
     */
    public function setContenidoEmbebido($contenidoEmbebido)
    {
        $this->contenidoEmbebido = $contenidoEmbebido;
    }


}
