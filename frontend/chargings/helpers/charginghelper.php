<?php


if (!defined('IN_SITE')) {
    die('The Request Not Found');
}
class ChargingHelper {
    private $IULA;
    public function __construct(IULA $IULA)
    {
        $this->IULA = $IULA;
    }
  public function insertCharging($data, $getUser, $method = "WEB")
{
    try {
        $telco = xss($data['telco']);
        $post_value = xss($data['amount']);
        $serial = xss($data['serial']);
        $code = xss($data['code']);
        $partner_id = xss($data['partner_id'] ?? null);
        $request_id = xss($data['request_id'] ?? null);

        if ($this->IULA->get_row("SELECT * FROM `chargings` WHERE `code` = '$code' AND `telco` = '$telco' ")) {
            return "Mã thẻ đã tồn tại trong hệ thống!!";
        }

        $info_card = $this->IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '$telco' AND `value` = '$post_value' ");
        if (!$info_card) {
            return "Loại thẻ hoặc mệnh giá không tồn tại";
        }

        $array_checkFormatCard = $this->checkFormatCard($telco, $serial, $code);
        if ($array_checkFormatCard['status'] != true) {
            return $array_checkFormatCard['msg'];
        }

        $fees = $this->getFees($info_card, $getUser);
        if ($fees == 100 || $fees < 3) {
            return "Thẻ này hiện đang bảo trì!";
        }

        $amount = $post_value - $post_value * $fees / 100;

        if ($method == 'API') {
            $provider_trans_id = 'AP' . random('123456789', 4) . time();
        } else {
            $provider_trans_id = random('123456789', 4) . time();
        }

        // Chuẩn hóa loại thẻ để lấy api_link tương ứng
        $type_key = strtolower($telco);
        if ($type_key == 'vietnammobile') {
            $type_key = 'vietnammobile';
        } elseif ($type_key == 'vinaphone') {
            $type_key = 'vina';
        } elseif ($type_key == 'mobifone') {
            $type_key = 'mobi';
        }

        // Lấy api_link từ database dựa trên loại thẻ
        $api_link = $this->IULA->site("api_link_doithe_$type_key");
        if (empty($api_link)) {
            return "Không tìm thấy API link cho loại thẻ $telco";
        }

        $lastInsertedId = $this->IULA->insert_id("chargings", [
            'user_id'            => $getUser['id'],
            'code'               => $code,
            'serial'             => $serial,
            'telco'              => $telco,
            'post_value'         => $post_value,
            'fees'               => $fees,
            'amount'             => $amount,
            'status'             => 99,
            'method'             => $method,
            'ipaddress'          => myip(),
            'partner_id'         => $partner_id,
            'request_id'         => $request_id,
            'created_at'         => gettime(),
            'provider_trans_id'  => $provider_trans_id,
            'provider'           => $api_link, // Thay $_ENV['LINK_WEB_ME'] bằng api_link riêng
            'admin_note'         => ''
        ]);

        if (!$lastInsertedId) {
            return "Có lỗi trong quá trình xử lý vui lòng gửi lại thẻ";
        }

        // Thêm log
        $this->IULA->insert("chargings_log", [
            'provider_logs'  => '',
            'merchant_logs'  => '',
            'charging_id'    => $lastInsertedId,
        ]);

        $info_card = $this->IULA->get_row("SELECT * FROM `chargings` WHERE `id` = '$lastInsertedId' ");
        require_once(__DIR__."/../../../frontend/chargings/providers/providers.php");
        $charging = new charging($this->IULA);
        $result = $charging->postcard($info_card);
        $this->xulytheAPI($info_card, $result);

        $result["status"] = 99;
        $result["id"] = $info_card['id'];
        $result["value"] = NULL;
        $result["trans_id"] = NULL;
        return $result;
    } catch (\Exception $e) {
        return "Có lỗi trong quá trình xử lý: " . $e->getMessage();
    }
}
    
   public function getFees($info_card, $getUser)
  {
    if (is_array($info_card) && isset($info_card[$getUser['nhom_ck']])) {
        $fees = $info_card[$getUser['nhom_ck']];
        if ($fees) {
            return $fees;
        }
    }
    return 100;
  }
    
    
public function depositCharging($charging, $card_value, $status, $restore = "no")
{
    $menhgiathuc = $card_value;
    $card_value = min($charging['post_value'], $card_value);
    
    // Lấy thông tin user
    $user = $this->IULA->get_row("SELECT * FROM `users` WHERE `id` = '" . $charging['user_id'] . "' ");
    
    // Lấy thông tin chiết khấu và phí phạt từ bảng chiet_khau
    $info_card = $this->IULA->get_row("SELECT * FROM `chiet_khau` WHERE `telco` = '" . $charging['telco'] . "' AND `value` = '$card_value' ");
    $fees = $this->getFees($info_card, $user);
    
    // Nếu là sai mệnh giá (status == 2), lấy phí phạt theo nhóm từ bảng chiet_khau
    if ($status == 2) {
        switch ($user['nhom_ck']) {
            case 'nhom_ck_1':
                $penalty = $info_card['phat_ck_nhom1'] ?? 0; // Nếu không có giá trị thì mặc định là 0
                break;
            case 'nhom_ck_2':
                $penalty = $info_card['phat_ck_nhom2'] ?? 0;
                break;
            case 'nhom_ck_3':
                $penalty = $info_card['phat_ck_nhom3'] ?? 0;
                break;
            case 'nhom_ck_4':
                $penalty = $info_card['phat_ck_nhom4'] ?? 0;
                break;
            default:
                $penalty = 0; // Giá trị mặc định nếu không thuộc nhóm nào
        }
    } else {
        $penalty = 0;
    }
    
    // Tính số tiền nạp
    $deposit_amount = $card_value * (100 - $fees) * 0.01 * (100 - $penalty) * 0.01;
    
    require_once(__DIR__ . "/../../../frontend/wallet/helpers/wallethelper.php");
    $w_helper = new WalletHelper($this->IULA);
    
    if ($restore === "yes") {
        $order_code = "CARD_" . $charging['id'] . "_RS";
    } else {
        $order_code = "CARD_" . $charging['id'];
    }
    
    $response = $w_helper->AddCredits(
        $charging['user_id'], 
        abs($deposit_amount), 
        "Nap the:" . $charging['serial'] . " / " . $charging['code'], 
        $order_code, 
        "0", 
        "charging"
    );
    
    if ($response) {
        $this->IULA->update("chargings", [
            'real_value' => $menhgiathuc,
            'status' => $status,
            'penalty' => $penalty,
            'fees' => $fees,
            'amount' => $deposit_amount,
            'updated_at' => gettime(),
        ], "`id` = '" . $charging['id'] . "' ");
        
        return "COMPLETED";
    }
    
    return $response;
}
    public function xulytheAPI($charging, $result)
   {
    switch ($result["status"]) {
        case 1:
            $output = $this->ACTION_THEDUNG($charging, $result);
            break;
        case 2:
            $output = $this->ACTION_SAIMENHGIA($charging, $result);
            break;
        case 3:
            $output = $this->ACTION_THELOI($charging, $result);
            break;
        case 4:
            $output = $this->ACTION_BOQUA($charging, $result);
            break;
        default:
            $output = $this->ACTION_CHOXULY($charging, $result);
            return $output;
    }
    return $output;
  }

    
    public function ACTION_THEDUNG($charging,  $result = NULL)
    {
        if ($charging['status'] == 99) {
            if (isset($result["reset_allow"]) && $result["reset_allow"] == 'yes') {
                $restore = "yes";
            } else {
                $restore = "no";
            }
            $output = $this->depositCharging($charging, $result["value"], 1, $restore);
            if ($output && $output === "COMPLETED") {
                if (isset($result["admin_note"])) {
                    $this->IULA->update("chargings", [
                    'admin_note' => $charging['admin_note']."\n".$result['admin_note'] ?? null."\n",
                    'updated_at' => gettime(),
                ], "`id` = '".$charging['id']."' ");
                }
                if (isset($result["provider_amount"]) && 0 < $result["provider_amount"]) {
                     $this->IULA->update("chargings", [
                    'profit' => $result["provider_amount"] - $charging["amount"],
                    'provider_amount' => $result["provider_amount"],
                ], "`id` = '".$charging['id']."' ");
                
                    //NOTI LỖ THẺ
                if ($result["provider_amount"] - $charging["amount"] <  0 )
                {
                 $note = "Lỗ Thẻ ".($result["provider_amount"] - $charging["amount"])." ". $charging["code"]."\n";   
                 $note .= " ".$charging["telco"]." | ".$charging["post_value"]." \n";   ;   
                 $this->sendNotice($note);
                }
                
                }
                //THANH TOÁN HOA HỒNG ĐỔI THẺ
                if ($this->IULA->site('status_ref')  == 'ON') 
                {
                require_once(__DIR__."/../../../frontend/affiliate/helpers/affiliatehelper.php");
                $aft = new AffiliateHelper($this->IULA);   
                $aft->affiliatechargingAct($charging);
                }
                $this->callMerchant($charging);
                return 1;
            }
            return $output;
        }
        return NULL;
    }
    
    public function ACTION_SAIMENHGIA($charging,  $result = NULL)
    {
        if ($charging['status'] == 99) {
            if (isset($result["reset_allow"]) && $result["reset_allow"] == 1) {
                $restore = "yes";
            } else {
                $restore = "no";
            }
            $output = $this->depositCharging($charging, $result["value"], 2, $restore);
            if ($output && $output === "COMPLETED") {
                if (isset($result["admin_note"])) {
                    $this->IULA->update("chargings", [
                    'admin_note' => $charging['admin_note']."\n".$result['admin_note'] ?? null."\n",
                    'updated_at' => gettime(),
                ], "`id` = '".$charging['id']."' ");
                }
                
            /*
                if (isset($result["provider_amount"]) && 0 < $result["provider_amount"]) {
                     $this->IULA->update("chargings", [
                    'profit' => $result["provider_amount"] - $charging["amount"],
                    'provider_amount' => $result["provider_amount"],
                ], "`id` = '".$charging['id']."' ");
                
                    //NOTI LỖ THẺ
                if ($result["provider_amount"] - $charging["amount"] <  0 )
                {
                 $note = "Lỗ Thẻ ".($result["provider_amount"] - $charging["amount"])." ". $charging["code"]."\n";   
                 $note .= " ".$charging["telco"]." | ".$charging["post_value"]." \n";   
                 $this->sendNotice($note);
                }
                
                }
                */
                
               if ($this->IULA->site('status_ref')  == 'ON') 
                {
                require_once(__DIR__."/../../../frontend/affiliate/helpers/affiliatehelper.php");
                $aft = new AffiliateHelper($this->IULA);   
                $aft->affiliatechargingAct($charging);
                }
                $this->callMerchant($charging);
                return 2;
            }
            return $output;
        }
        return NULL;
    }
    
    public function ACTION_THELOI($charging,  $result = NULL)
    {
         if ($charging['status'] == 99) {
             $this->IULA->update("chargings", [
              'admin_note' => $charging['admin_note']."\n".$result['admin_note'] ?? null."\n",
              'status' => 3,
              'amount' => 0,
              'updated_at' => gettime(),
            ], "`id` = '".$charging['id']."' ");
            $this->callMerchant($charging);
            return 3;
        }
        return NULL;
    }
    
    public function ACTION_BOQUA($charging, $result)
    {
        if ($charging['status'] == 99) {
             $this->IULA->update("chargings", [
              'admin_note' => $charging['admin_note']."\n".$result['admin_note'] ?? null."\n",
              'status' => 4,
              'updated_at' => gettime(),
            ], "`id` = '".$charging['id']."' ");
            $charging['status'] = '4';
            $this->callMerchant($charging);
            return 4;
        }
        return NULL;
    }
    public function ACTION_CHOXULY($charging, $result = null)
    {
        if ($charging['status'] == 99) {
            if (isset($result["admin_note"])) {
                $this->IULA->update("chargings", [
              'admin_note' => $result['admin_note'] ?? null."\n",
                    'updated_at' => gettime(),
                ], "`id` = '".$charging['id']."' ");
            }
            return 99;
        }
        
        return null;
    }


    
    
    
    public function recallback($charging)
    {
        $this->callMerchant($charging);
    }
    
   public function callMerchant($charging)
    {
    try {
        require_once(__DIR__."/../../../frontend/chargings/model/charginglog.php");
        $cLog = new charginglog($this->IULA);
        $merchant = $this->IULA->get_row("SELECT * FROM merchants WHERE partner_id = '" . $charging['partner_id'] . "'");
        $charging = $this->IULA->get_row("SELECT * FROM `chargings` WHERE `id` = ".$charging['id']."  ");
        if ($merchant && $charging['method'] == 'API') {
            $message = '';
            switch ($charging['status']) {
                case 1:
                    $message = 'Nap The Thanh Cong';
                    break;
                case 2:
                    $message = 'Nap The Thanh Cong Nhung Sai Menh Gia';
                    break;
                case 3:
                    $message = 'The Sai Hoac Da Su Dung Vui Long Kiem Tra Lai';
                    break;
                case 4:
                    $message = 'Bao Tri';
                    break;
                default:
                    $message = 'The Dang Xu Ly Vui Long Cho';
            }
            $postdata = [
                'status' => $charging['status'],
                'message' => $message,
                'request_id' => $charging['request_id'],
                'declared_value' => $charging['post_value'],
                'value' => $charging['real_value'] ?? 0,
                'card_value' => $charging['real_value'] ?? 0,
                'amount' => $charging['amount'] ?? 0,
                'code' => strval($charging['code']),
                'serial' => strval($charging['serial']),
                'telco' => $charging['telco'],
                'trans_id' => $charging['id'],
                'callback_sign' => md5($merchant['partner_key'] . $charging['code'] . $charging['serial']),
            ];
            $ch = curl_init();
            $callback_url = $merchant['callback'];
            $callback_type = $merchant['callback_type'];
            $callback_post_type = $merchant['callback_post_type'];

            if ($callback_type == 'POST') {
                if ($callback_post_type == 'Json') {
                    // Gửi dữ liệu theo phương thức POST và định dạng JSON
                    curl_setopt($ch, CURLOPT_URL, $callback_url);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postdata));
                    curl_setopt($ch, CURLOPT_HTTPHEADER, [
                        'Content-Type: application/json',
                        'Cache-Control: no-cache'
                    ]);
                } else {
                    // Gửi dữ liệu theo phương thức POST không sử dụng JSON
                    curl_setopt($ch, CURLOPT_URL, $callback_url);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postdata));
                }
            } elseif ($callback_type == 'GET') {
                // Gửi dữ liệu theo phương thức GET
                $url = $callback_url . '?' . http_build_query($postdata);
                curl_setopt($ch, CURLOPT_URL, $url);
            }

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            curl_close($ch);

            if (isset($response)) {
            $cLog->insertLog($charging['id'], json_encode($postdata), "merchant_logs");   
            $cLog->insertLog($charging['id'], $response, "merchant_response");   
            }
        }
    } catch (\Exception $e) {
         $cLog->insertLog($charging['id'],  $e->getMessage(), "merchant_logs");     
    }
}
  
  
  
  
  public function sendNotice($content)
    {
            require_once(__DIR__."/../../../frontend/telegram/helpers/telegramhelper.php");
            $teleHelp = new TelegramHelper($this->IULA);
            $teleHelp->sendMessage($content);
        
    }
    
    
 public function checkFormatCard($type, $seri, $pin){
    $seri = strlen($seri);
    $pin = strlen($pin);
    $data = [];
    if($type == "VIETTEL"){
        if($seri != 11 && $seri != 14){
            $data = [
                'status'    => false,
                'msg'       => 'Độ dài seri không phù hợp'
            ];
            return $data;
        }
        if($pin != 13 && $pin != 15){
            $data = [
                'status'    => false,
                'msg'       => 'Độ dài mã thẻ không phù hợp'
            ];
            return $data;
        }
    }
    if($type == "MOBIFONE"){
        if($seri != 15){
            $data = [
                'status'    => false,
                'msg'       => 'Độ dài seri không phù hợp'
            ];
            return $data;
        }
        if($pin != 12){
            $data = [
                'status'    => false,
                'msg'       => 'Độ dài mã thẻ không phù hợp'
            ];
            return $data;
        }
    }
    if($type == "VIETNAMOBILE"){
        if($seri != 16){
            $data = [
                'status'    => false,
                'msg'       => 'Độ dài seri không phù hợp'
            ];
            return $data;
        }
        if($pin != 12){
            $data = [
                'status'    => false,
                'msg'       => 'Độ dài mã thẻ không phù hợp'
            ];
            return $data;
        }
    }
    if( $type == "VINAPHONE"){
        if($seri != 14){
            $data = [
                'status'    => false,
                'msg'       => 'Độ dài seri không phù hợp'
            ];
            return $data;
        }
        if($pin != 14){
            $data = [
                'status'    => false,
                'msg'       => 'Độ dài mã thẻ không phù hợp'
            ];
            return $data;
        }
    }
    if($type == "GARENA"){
        if($seri != 9){
            $data = [
                'status'    => false,
                'msg'       => 'Độ dài seri không phù hợp'
            ];
            return $data;
        }
        if($pin != 16){
            $data = [
                'status'    => false,
                'msg'       => 'Độ dài mã thẻ không phù hợp'
            ];
            return $data;
        }
    }
    if($type == "ZING"){
        if($seri != 12){
            $data = [
                'status'    => false,
                'msg'       => 'Độ dài seri không phù hợp'
            ];
            return $data;
        }
        if($pin != 9){
            $data = [
                'status'    => false,
                'msg'       => 'Độ dài mã thẻ không phù hợp'
            ];
            return $data;
        }
    }
    if($type == "VCOIN"){
        if($seri != 12){
            $data = [
                'status'    => false,
                'msg'       => 'Độ dài seri không phù hợp'
            ];
            return $data;
        }
        if($pin != 12){
            $data = [
                'status'    => false,
                'msg'       => 'Độ dài mã thẻ không phù hợp'
            ];
            return $data;
        }
    }
    $data = [
        'status'    => true,
        'msg'       => 'Thẻ hợp lệ'
    ];
    return $data;
}


 
}
