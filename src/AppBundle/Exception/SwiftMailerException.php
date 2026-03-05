<?php
namespace AppBundle\Exception;

use FOS\RestBundle\Util\Codes;
use Symfony\Component\HttpFoundation\Response;

class SwiftMailerException extends \RuntimeException
{
    protected $form;

    public function __construct($message, $form = null)
    {
        parent::__construct($message);

        $this->form = $form;
    }

    /**
     * @return array|null
     */
    public function getErrors()
    {
        $statusCode = Codes::HTTP_BAD_REQUEST;
        $contenido['code'] = $statusCode;
        $contenido['message'] = $this->getMessage();
        return new Response(
                json_encode($contenido),
                $statusCode,
                array('content-type' => 'application/json')
            );
    }
}