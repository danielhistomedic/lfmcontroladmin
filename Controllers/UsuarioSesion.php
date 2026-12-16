<?php

/**
 * Controlador UsuarioSesion 
 */
class UsuarioSesion extends Controllers
{

    private $session;

    /**
     * Método Constructor de Controlador UsuarioSesion.
     * Inicializa Controllers::__construct.
     * Inicializa y valida datos de session.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Verifica el estatus de la sesión
     */
    public function getEstatusSesion()
    {
        /*-------------------------------------------
        [ Validación de Sesion ]*/
        header('Cache-Control: no-store');
        header('Content-Type: application/json; charset=UTF-8');
        $this->session = new Session();
        if (!$this->session->getStatus()) {
            $arrResponse = getResponse('Sesión terminada', 'error', false);
            $arrResponse['data']['respuesta'] = 'Cerrar Sesion';
        } else {
            // Actualizar el formulario de salida tras regenerar el identificador de sesion.
            $logout = $this->session->getCsrfToken('logout');
            $arrResponse = getResponse('Sesión activa', 'ok', false);
            $arrResponse['data']['respuesta'] = 'Sesion Activa';
            $arrResponse['data']['logoutToken'] = $logout;
        }

        /*-------------------------------------------
            [ Retorna respuesta json_encode ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }
}
