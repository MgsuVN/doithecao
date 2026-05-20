<?php

if (!defined('IN_SITE')) {
    die('The Request Not Found');
}
class AffiliateHelper {
    private $IULA;
    public function __construct(IULA $IULA)
    {
        $this->IULA = $IULA;
    }
    public function affiliatechargingAct($charging)
    {
        try 
        {
         $getUser = $this->IULA->get_row("SELECT * FROM `users` WHERE `id` = '".$charging['user_id']."' ");
         $getUser_nguoimoi = $this->IULA->get_row("SELECT * FROM `users` WHERE `number_wallets` = '".$getUser['ref_id']."' ");
         $chietkhau_ref = $this->IULA->site('ref_ck');
         if($charging['real_value'] > 0 && $charging['real_value'] < 5000000)
        {
         $tonghoahong = $charging['real_value'] * $chietkhau_ref / 100;
                       // ADD LỊCH SỬ HOA HỒNG   
                        $this->IULA->insert("affiliates", array(
                        'user_id'   => $getUser_nguoimoi['id'], // người nhận hh
                        'user_id_nap' => $getUser['id'],// người nạp thẻ
                        'user_name'     => $getUser_nguoimoi['name'],
                        'order_code'      => 'AFF_'.$charging['id'],
                        'ref_id'      => $getUser['ref_id'],
                        'description'      =>'Hoa hồng thẻ  '.$charging['serial'].' Từ :'. $getUser_nguoimoi['name'],
                        'order_price'       => $charging['real_value'],
                        'amount'      => $tonghoahong,
                        'seri_the'      => $charging['serial'],
                        'status'      => 'hoantat',
                        'created_at'      => gettime(),
                    ));
         require_once(__DIR__."/../../../frontend/wallet/helpers/wallethelper.php");
        $w_helper = new WalletHelper($this->IULA);
        $response = $w_helper->AddCredits($getUser_nguoimoi['id'], abs($tonghoahong), "Hoa hồng đổi thẻ từ ".$getUser['username'], 'AFF_'.$charging['id'], "0",  "affiliate");
        return true;
        }
        } catch (\Exception $e) {
            return false;
        }
    }
}
