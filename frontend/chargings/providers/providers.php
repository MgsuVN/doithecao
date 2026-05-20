<?php
if (!defined('IN_SITE')) {
    die('The Request Not Found');
}

class charging {
    private $IULA;

    public function __construct(IULA $IULA)
    {
        $this->IULA = $IULA;
        require_once(__DIR__."/../../../frontend/chargings/model/charginglog.php");
        $this->cLog = new charginglog($this->IULA);
    }

    public function postcard($charging)
    {
        try {
            $code = $charging['code'];
            $serial = $charging['serial'];
            $loaithe = $charging['telco'];
            $post_value = $charging['post_value'];
            $provider_trans_id = $charging['provider_trans_id'];

            // Chuẩn hóa loại thẻ để lấy api_link tương ứng
            $type_key = strtolower($loaithe);
            if ($type_key == 'vietnammobile') {
                $type_key = 'vietnammobile';
                $loaithe = 'VNMOBI';
            } elseif ($type_key == 'vinaphone') {
                $type_key = 'vina';
            } elseif ($type_key == 'mobifone') {
                $type_key = 'mobi';
            }

            // Lấy api_link từ database dựa trên loại thẻ
            $api_link = $this->IULA->site("api_link_doithe_$type_key");
            if (empty($api_link)) {
                throw new Exception("Không tìm thấy API link cho loại thẻ $loaithe");
            }

            $url = "https://$api_link?sign=" . md5($this->IULA->site("partner_key_doithe_$type_key") . $code . $serial) . 
                   "&telco=" . $loaithe . 
                   "&code=" . $code . 
                   "&serial=" . $serial . 
                   "&amount=" . $post_value . 
                   "&request_id=" . $provider_trans_id . 
                   "&partner_id=" . $this->IULA->site("partner_id_doithe_$type_key") . 
                   "&command=charging";

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $data = curl_exec($ch);
            $error = curl_error($ch);
            curl_close($ch);
            $result = json_decode($data, true);
            $this->cLog->insertLog($charging['id'], $data, "provider_logs");

            if ($result && !$error) {
                if ($result['status'] == 99) {
                    $result["status"] = 99;
                    $result["id"] = $charging['id'];
                    $result["value"] = $result["value"] ?? NULL;
                    $result["trans_id"] = NULL;
                    $result["admin_note"] = $result['message'] . ' ' . gettime();
                    return $result;
                } elseif ($result['status'] == 3) {
                    $result["status"] = 3;
                    $result["id"] = $charging['id'];
                    $result["value"] = $result["value"] ?? NULL;
                    $result["trans_id"] = NULL;
                    $result["admin_note"] = $result['message'] . ' ' . gettime();
                    return $result;
                } elseif ($result['status'] == 4) {
                    $result["status"] = 4;
                    $result["id"] = $charging['id'];
                    $result["value"] = $result["value"] ?? NULL;
                    $result["trans_id"] = NULL;
                    $result["admin_note"] = $result['message'] . ' ' . gettime();
                    return $result;
                } else {
                    $result["status"] = 99;
                    $result["id"] = $charging['id'];
                    $result["value"] = $result["value"] ?? NULL;
                    $result["trans_id"] = NULL;
                    $result["admin_note"] = $result['message'] . ' ' . gettime();
                    return $result;
                }
            } else {
                $this->cLog->insertLog($charging['id'], isset($error) ? $error : 'Lỗi ngoại lệ!', "provider_logs");
                $result["status"] = 99;
                $result["id"] = $charging['id'];
                $result["value"] = $result["value"] ?? NULL;
                $result["trans_id"] = NULL;
                $result["admin_note"] = isset($error) ? $error . gettime() : 'Lỗi không xác định!' . gettime();
                require_once(__DIR__."/../../../frontend/telegram/helpers/telegramhelper.php");
                $teleHelp = new TelegramHelper($this->IULA);
                $content = "Có thẻ chờ xử lý do không đẩy được sang web mẹ \n";
                $content .= "Loại thẻ: " . $loaithe . "\n";
                $content .= "Seri: $serial \n";
                $content .= "Code: $code \n";
                $content .= "Nguyên nhân thất bại: " . (isset($error) ? $error : 'Lỗi không xác định!') . gettime() . " \n";
                $teleHelp->sendMessage($content);
                return $result;
            }
        } catch (\Exception $e) {
            $this->cLog->insertLog($charging['id'], $e->getMessage(), "provider_logs");
            $result["status"] = 99;
            $result["id"] = $charging['id'];
            $result["value"] = $result["value"] ?? NULL;
            $result["trans_id"] = NULL;
            $result["admin_note"] = 'Không đẩy được thẻ sang web mẹ do: ' . $e->getMessage() . " " . gettime();
            require_once(__DIR__."/../../../frontend/telegram/helpers/telegramhelper.php");
            $teleHelp = new TelegramHelper($this->IULA);
            $content = "Có thẻ chờ xử lý do không đẩy được sang web mẹ \n";
            $content .= "Loại thẻ: " . $loaithe . "\n";
            $content .= "Seri: $serial \n";
            $content .= "Code: $code \n";
            $content .= "Nguyên nhân thất bại: " . $e->getMessage() . gettime() . " \n";
            $teleHelp->sendMessage($content);
            return $result;
        }
    }

    public function convertData($data)
    {
        if (isset($data["status"]) && isset($data["request_id"])) {
            $charging = $this->IULA->get_row("SELECT * FROM `chargings` WHERE `provider_trans_id` = '".$data["request_id"]."' AND `status` = '99'");
            if (!$charging) {
                return NULL;
            }
            $this->cLog->insertLog($charging['id'], json_encode($data), "provider_logs");
            if ($data["status"] == 1 && $data["value"] == $charging['post_value']) {
                $result["status"] = 1;
                $result["id"] = $charging['id'];
                $result["value"] = $data["value"] ?? NULL;
                $result["trans_id"] = $data["request_id"];
                $result["provider_amount"] = $data["amount"] ?? 0;
                $result["admin_note"] = $data['message'] . ' ' . gettime();
            } else {
                if ($data["status"] == 2) {
                    $result["status"] = 2;
                    $result["id"] = $charging['id'];
                    $result["value"] = $data["card_value"] ?? $data["value"];
                    $result["trans_id"] = $data["request_id"];
                    $result["provider_amount"] = $data["amount"] ?? 0;
                    $result["admin_note"] = $data['message'] . ' ' . gettime();
                } else {
                    if ($data["status"] == 3) {
                        $result["status"] = 3;
                        $result["id"] = $charging['id'];
                        $result["value"] = $data["value"] ?? NULL;
                        $result["trans_id"] = $data["request_id"];
                        $result["admin_note"] = $data['message'] . ' ' . gettime();
                    } else {
                        $result["status"] = 99;
                        $result["id"] = $charging['id'];
                        $result["value"] = $data["value"] ?? NULL;
                        $result["trans_id"] = $data["request_id"];
                        $result["admin_note"] = $data['message'] . ' ' . gettime();
                    }
                }
            }
            return $result;
        }
        return NULL;
    }

    public function getStatus($charging)
    {
        $type_key = strtolower($charging['telco']);
        if ($type_key == 'vietnammobile') {
            $type_key = 'vietnammobile';
        } elseif ($type_key == 'vinaphone') {
            $type_key = 'vina';
        } elseif ($type_key == 'mobifone') {
            $type_key = 'mobi';
        }

        $api_link = $this->IULA->site("api_link_doithe_$type_key");
        if (empty($api_link)) {
            throw new Exception("Không tìm thấy API link cho loại thẻ " . $charging['telco']);
        }

        $post_url = "https://$api_link";
        $request_id = $charging['provider_trans_id'];
        $dataPost = [];
        $dataPost["partner_id"] = $this->IULA->site("partner_id_doithe_$type_key");
        $dataPost["request_id"] = $charging['provider_trans_id'];
        $dataPost["telco"] = $charging['telco'];
        $dataPost["amount"] = $charging['amount'];
        $dataPost["serial"] = $charging['serial'];
        $dataPost["code"] = $charging['code'];
        $dataPost["command"] = "check";
        $sign = md5($this->IULA->site("partner_key_doithe_$type_key") . $charging['code'] . $charging['serial']);
        $dataPost["sign"] = $sign;

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $post_url,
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
        $data_array = json_decode($response, true);

        if ($data_array['message'] == 'CARD_NOT_EXISTED') {
            $this->postcard($charging);
            $this->IULA->update("chargings", [
                'admin_note' => $charging['admin_note'] . "\n" . " Thẻ chưa đẩy sang web mẹ, hệ thống đã tự động gửi lại thẻ lúc " . gettime() . " \n",
            ], "`id` = '" . $charging['id'] . "' ");
            return false;
        }
        if ($data_array['status'] == 99) {
            $this->IULA->update("chargings", [
                'admin_note' => "Thẻ vẫn chờ xử lý, lấy status thất bại " . gettime() . " \n",
            ], "`id` = '" . $charging['id'] . "' ");
            return false;
        }
        $result = $this->convertData($data_array);
        return $result;
    }

    public function check_seri($telco, $serial, $partner_id, $sign)
    {
        $type_key = strtolower($telco);
        if ($type_key == 'vietnammobile') {
            $type_key = 'vietnammobile';
        } elseif ($type_key == 'vinaphone') {
            $type_key = 'vina';
        } elseif ($type_key == 'mobifone') {
            $type_key = 'mobi';
        }

        $api_link = $this->IULA->site("api_link_doithe_$type_key");
        if (empty($api_link)) {
            throw new Exception("Không tìm thấy API link cho loại thẻ $telco");
        }

        $dataPost = array(
            'telco' => $telco,
            'serial' => $serial,
            'partner_id' => $partner_id,
            'sign' => $sign,
        );

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://$api_link/api/checkcard",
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

 public function getfee($telco = null)
{
    if ($telco === null) {
        return false; // Yêu cầu truyền telco để tránh lấy tất cả
    }

    $type_key = strtolower($telco);
    if ($type_key == 'vietnammobile') {
        $type_key = 'vietnammobile';
    } elseif ($type_key == 'vinaphone') {
        $type_key = 'vina';
    } elseif ($type_key == 'mobifone') {
        $type_key = 'mobi';
    }

    $api_link = $this->IULA->site("api_link_doithe_$type_key");
    $partner_id = $this->IULA->site("partner_id_doithe_$type_key");

    if (empty($api_link) || empty($partner_id)) {
        error_log("getfee: Missing api_link or partner_id for $type_key");
        return false;
    }

    $url = "https://$api_link/getfee?partner_id=$partner_id";
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET'
    ));
    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
        error_log("getfee: cURL error for $type_key: $err");
        return false;
    }

    $data = json_decode($response, true);
    if ($data && is_array($data)) {
        // Lọc chỉ giữ dữ liệu của loại thẻ tương ứng
        $filtered_data = [];
        $target_telco = strtoupper($telco == 'VIETNAMOBILE' ? 'VNMOBI' : $telco);
        foreach ($data as $item) {
            if (strtoupper($item['telco']) == $target_telco) {
                $item['telco'] = strtoupper($telco); // Chuẩn hóa về định dạng database
                $filtered_data[] = $item;
            }
        }
        return $filtered_data ?: false;
    }

    error_log("getfee: Invalid response for $type_key: " . $response);
    return false;
} 
}
