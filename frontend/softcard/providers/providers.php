<?php

class softcard {
    private $IULA;

    public function __construct(IULA $IULA)
    {
        $this->IULA = $IULA;
    }

    public function buycard($softcard_order)
    {
        try {
            $partner_key_muathe = $this->IULA->site('partner_key_muathe');
            $partner_id_muathe = $this->IULA->site('partner_id_muathe');
            $wallet_number = $this->IULA->site('sovi_webme');
            $order_code = $softcard_order['order_code'];
            
            // Lấy danh sách các thẻ liên quan đến order_code
            $related_orders = $this->IULA->get_list("SELECT * FROM `softcards_orders` WHERE `order_code` = '$order_code'");
            
            foreach ($related_orders as $softcard_order) {
                $request_id = $order_code . '_' . $softcard_order['service_code']; // Tạo request_id duy nhất cho từng loại thẻ
                $dataPost = array(
                    'partner_id'        => $partner_id_muathe,
                    'command'           => 'buycard',
                    'request_id'        => $request_id,
                    'service_code'      => $softcard_order['service_code'],
                    'wallet_number'     => $wallet_number,
                    'value'             => $softcard_order['value'],
                    'qty'               => $softcard_order['qty'],
                    'sign'              => md5($partner_key_muathe . $partner_id_muathe . 'buycard' . $request_id),
                );
                
                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => 'https://'.$_ENV['LINK_API_MUATHE'].'/api/cardws',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => json_encode($dataPost),
                    CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
                ));
                $response = curl_exec($curl);
                curl_close($curl);
                $response = json_decode($response, true);
                
                if ($response && isset($response['status']) && $response['status'] == 1) {
                    // LƯU DATA CARD
                    foreach ($response['data']['cards'] as $infocard) {
                        $this->IULA->insert("softcard_purchased", [
                            'name' => $infocard['name'],
                            'serial' => $infocard['serial'],
                            'code' => $infocard['code'],
                            'order_code' => $order_code,
                            'softcard_order_id' => $softcard_order['id'],
                            'user_id' => $softcard_order['user_id'],
                            'value' => $softcard_order['value'],
                            'created_at' => gettime(),
                            'updated_at' => gettime()
                        ]);          
                    }
                    
                    // Kiểm tra nếu số lượng thẻ khớp với yêu cầu
                    if (is_array($response['data']['cards']) && count($response['data']['cards']) == $softcard_order['qty']) {
                        $this->IULA->update("softcards_orders", [
                            'status' => 'completed',
                            'logs' => json_encode($response),
                            'message' => $response['message'] ?? NULL,
                            'provider_total_price' => $response['data']['total_price'] ?? NULL,
                            'provider_order_code' => $response['data']['order_code'] ?? NULL,
                            'profit' => $softcard_order['total_price'] - $response['data']['total_price'] ?? NULL,
                            'updated_at' => gettime()
                        ], " `order_code` = '$order_code' AND `service_code` = '".$softcard_order['service_code']."' AND `value` = '".$softcard_order['value']."' ");
                    } else {
                        $this->IULA->update("softcards_orders", [
                            'status' => 'failed',
                            'logs' => json_encode($response),
                            'message' => 'Lỗi lấy thẻ cào từ web mẹ',
                            'provider_total_price' => $response['data']['total_price'] ?? NULL,
                            'provider_order_code' => $response['data']['order_code'] ?? NULL,
                            'updated_at' => gettime()
                        ], " `order_code` = '$order_code' AND `service_code` = '".$softcard_order['service_code']."' AND `value` = '".$softcard_order['value']."' ");
                        
                        // Gửi thông báo lỗi qua Telegram
                        require_once(__DIR__."/../../../frontend/telegram/helpers/telegramhelper.php");
                        $teleHelp = new TelegramHelper($this->IULA);
                        $content = "Có đơn mua thẻ lỗi, admin kiểm tra xử lý cho khách\n";
                        $content .= "Order_code: ".$order_code."\n";
                        $teleHelp->sendMessage($content);
                    }
                } else {
                    $this->IULA->update("softcards_orders", [
                        'status' => 'failed',
                        'logs' => json_encode($response),
                        'message' => $response['message'] ?? 'Lỗi không xác định',
                        'updated_at' => gettime()
                    ], " `order_code` = '$order_code' AND `service_code` = '".$softcard_order['service_code']."' AND `value` = '".$softcard_order['value']."' ");
                    
                    // Gửi thông báo lỗi qua Telegram
                    require_once(__DIR__."/../../../frontend/telegram/helpers/telegramhelper.php");
                    $teleHelp = new TelegramHelper($this->IULA);
                    $content = "Có đơn mua thẻ lỗi, admin kiểm tra xử lý cho khách\n";
                    $content .= "Order_code: ".$order_code."\n";
                    $content .= "Service_code: ".$softcard_order['service_code']."\n";
                    $teleHelp->sendMessage($content);
                }
            }
            return true;
        } catch (\Exception $e) {
            $this->IULA->update("softcards_orders", [
                'status' => 'failed',
                'logs' => $e->getMessage(),
                'message' => $e->getMessage(),
                'updated_at' => gettime()
            ], " `order_code` = '$order_code' ");
            return false;
        }
    }

    public function getbalance()
    {
        try {     
            $partner_key_muathe = $this->IULA->site('partner_key_muathe');
            $partner_id_muathe = $this->IULA->site('partner_id_muathe');
            $wallet_number = $this->IULA->site('sovi_webme');    
            $dataPost = array(
                'partner_id'        => $partner_id_muathe,
                'command'           => 'getbalance',
                'wallet_number'     => $wallet_number,
                'sign'              => md5($partner_key_muathe.$partner_id_muathe.'getbalance'),
            );
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://'.$_ENV['LINK_API_MUATHE'].'/api/cardws',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode($dataPost),
                CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
            ));
            $response = curl_exec($curl);
            curl_close($curl);
            $response = json_decode($response, true);
            return $response;
            if ($response) {
                return abs($response['balance']);
            }
            return 0;
        } catch (\Exception $e) {
            return 0;
        }
    }
    
    public function redownloadCard($charging)
    {
        $command  = 'redownload';
        $dataPost = array(
            'partner_id' => $this->IULA->site('partner_id'),
            'command' => $command,
            'request_id' => $charging['request_id'],
            'order_code' => $charging['order_code'],
            'sign' => md5($this->IULA->site('partner_key').$this->IULA->site('partner_id').$command.$charging['request_id']),
        );
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://'.$_ENV['LINK_API_MUATHE'].'/api/cardws',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($dataPost),
            CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        return json_decode($response, true);
    }
}
