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
    public function sendMessage($message)
    {
        try 
        {
           $token_tele = $this->IULA->site('telegram_token')  ??  '';
           $id_tele = $this->IULA->site('telegram_chat_id')  ??  '';
           if($token_tele && $id_tele && $id_tele  !=  '' && $token_tele  !=  '')
          {
           $url = "https://api.telegram.org/bot$token_tele/sendMessage?chat_id=$id_tele&text=".urlencode($message);
           $response = file_get_contents($url);
            return true;
          }
           return true ;
        } catch (\Exception $e) {
            return true;
        }
    }
}
