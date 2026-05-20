<?php

if (!defined('IN_SITE')) {
    die('The Request Not Found');
}
class TelegramHelper {
    private $IULA;
    public function __construct(IULA $IULA)
    {
        $this->IULA = $IULA;
    }
    public function sendMessage($message, $token_tele, $id_tele)
    {
        try 
        {
           $url = "https://api.telegram.org/bot$token_tele/sendMessage?chat_id=$id_tele&text=".urlencode($message);
           $response = file_get_contents($url);
           return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
