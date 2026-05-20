<?php
if (!defined('IN_SITE')) {
    die('The Request Not Found');
}

class rechargews
{
    private $IULA;

    public function __construct(IULA $IULA)
    {
        $this->IULA = $IULA;
        require_once(__DIR__ . "/../../../frontend/recharge/model/rechargewslog.php");
        $this->cLog = new rechargewslog($this->IULA);
    }

    public function rechargews($rechargews_order)
    {
        try {
            $initial_order_code = $rechargews_order['order_code'];
            $partner_id = $this->IULA->site('partner_id_rechargews');
            $partner_key = $this->IULA->site('partner_key_rechargews');
            $request_id = $rechargews_order['request_id'];
            $service_code = $rechargews_order['service_code'];
            $account_info = json_decode($rechargews_order['account_info'], true);
            $qty = $rechargews_order['qty'];
            $amount = $rechargews_order['price'];
            $sign = md5($partner_key . $partner_id . 'topup' . $request_id);

            $data = array(
                'partner_id' => $partner_id,
                'command' => 'topup',
                'request_id' => $request_id,
                'service_code' => $service_code,
                'amount' => $amount,
                'qty' => $qty,
                'account_info' => $account_info,
                'sign' => $sign
            );

            $data_string = json_encode($data);
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://' . $_ENV['LINK_WEB_TOPUP'] . '/api/rechargews',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => $data_string,
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json'
                ),
            ));

            $response = curl_exec($curl);
            $error = curl_error($curl);
            curl_close($curl);

            if ($error) {
                return ['status' => 'error', 'message' => $error];
            }
            $result = json_decode($response, true);
            $this->IULA->update("rechargews_order", [
                'admin_note' => json_encode($result, JSON_UNESCAPED_UNICODE),
            ], " `order_code` = '$initial_order_code'");
            $status = $result['status'] ?? ($result['data']['status'] ?? null);
            if ($status && in_array($status, ['success', 'pending'])) {
                $api_request_id = $result['data']['request_id'] ?? null;
                $api_order_code = $result['data']['order_code'] ?? null;

                if ($api_request_id && $api_order_code) {
                    $this->IULA->update("rechargews_order", [
                        'request_id' => $api_request_id,
                        'order_code' => $api_order_code,
                        'status' => $status,
                    ], " `order_code` = '$initial_order_code' ");
                }

               $result['status'] = 'success';
               return $result;
            } else {
                $this->cLog->insertLog($request_id, json_encode($result), "rechargews");
                return ['status' => 'error', 'message' => 'Nạp tiền thất bại', 'api_response' => $result];
            }
        } catch (\Exception $e) {
            error_log("Exception: " . $e->getMessage());
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
    public function getStatus($rechargews_order)
    {
        try {

            $partner_id = $this->IULA->site('partner_id_rechargews');
            $command = 'getstatus';
            $request_id = $rechargews_order['request_id'];
            $order_code = $rechargews_order['order_code'];
            $sign = md5($this->IULA->site('partner_key_rechargews') . $partner_id . $command . $request_id);

            $dataPost = array(
                'partner_id' => $partner_id,
                'command' => $command,
                'request_id' => $request_id,
                'order_code' => $order_code,
                'sign' => $sign,
            );

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://' . $_ENV['LINK_WEB_TOPUP'] . '/api/rechargews',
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
            $error = curl_error($curl);
            curl_close($curl);

            if ($error) {
                error_log("Lỗi cURL: " . $error);
                return ['status' => 'error', 'message' => $error];
            }

            $response = json_decode($response, true);
            $status = $response['status'] ?? ($response['data']['status'] ?? null);


            if ($status && in_array($status, ['success', 'completed'])) {
                $response['status'] = 'success';
                return $response;
            } else {
                return ['status' => 'error', 'message' => 'Kết quả getstatus thất bại hoặc không có thông tin số dư'];
            }
        } catch (\Exception $e) {
            error_log("Exception: " . $e->getMessage());
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
    public function getProducts()
    {
        try {

            $partner_key_rechargews = $this->IULA->site('partner_key_rechargews');
            $partner_id = $this->IULA->site('partner_id_rechargews');
            $command = 'productlist';
            $sign = md5($partner_key_rechargews . $partner_id . $command);

            $dataPost = array(
                'partner_id' => $partner_id,
                'command' => $command,
                'sign' => $sign,
            );

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://' . $_ENV['LINK_WEB_TOPUP'] . '/api/rechargews',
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
            $error = curl_error($curl);
            curl_close($curl);

            if ($error) {
                return ['status' => 'error', 'message' => $error];
            }

            $response = json_decode($response, true);

            return $response;

        } catch (\Exception $e) {
            error_log("Exception: " . $e->getMessage());
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function getBalance()
    {
        try {

            $partner_key_rechargews = $this->IULA->site('partner_key_rechargews');
            $partner_id = $this->IULA->site('partner_id_rechargews');
            $command = 'getbalance';
            $sign = md5($partner_key_rechargews . $partner_id . $command);

            $dataPost = array(
                'partner_id' => $partner_id,
                'command' => $command,
                'sign' => $sign,
            );

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://' . $_ENV['LINK_WEB_TOPUP'] . '/api/rechargews',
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
            $error = curl_error($curl);
            curl_close($curl);

            if ($error) {
                return ['status' => 'error', 'message' => $error];
            }

            $response = json_decode($response, true);

            if ($response && isset($response['status']) && $response['status'] === 'success') {
                return $response;
            } else {
                return ['status' => 'error', 'message' => 'Kết quả getBalance thất bại hoặc không có thông tin số dư'];
            }
        } catch (\Exception $e) {
            error_log("Exception: " . $e->getMessage());
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }


}
?>