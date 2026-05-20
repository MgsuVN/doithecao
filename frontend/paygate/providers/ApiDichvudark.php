<?php
if (!defined('IN_SITE')) {
    die('The Request Not Found');
}
class ApiDichvudark {
    private $IULA;
    public function __construct(IULA $IULA)
    {
        $this->IULA = $IULA;
    }
     public function historyVcb($Token)
    {
     $dataPost = array(
      "Loai_api" => "lsgd",
      );
      $curl = curl_init();
      curl_setopt_array($curl, array(
      CURLOPT_URL => "https://api.dichvudark.vn/api/ApiVcb",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_SSL_VERIFYPEER => false,
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 30,
      CURLOPT_CUSTOMREQUEST => "POST",
      CURLOPT_POSTFIELDS => $dataPost,
      CURLOPT_HTTPHEADER => array(
      "Code: iGpZDQ2KpnTb39wwGbJAWjU52TT3tT0FidRNJYuhGh9L7xF9M2",
      "Token: $Token")
      ));
      $response = curl_exec($curl);
      curl_close($curl);
      return json_decode($response, true);
    }
     public function historyMb($Token, $AccountNumberMb)
    {
     $dataPost = array(
      "Loai_api" => "lsgdv2",
      );
      $curl = curl_init();
      curl_setopt_array($curl, array(
      CURLOPT_URL => "https://api.dichvudark.vn/api/ApiMbBank",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_SSL_VERIFYPEER => false,
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 30,
      CURLOPT_CUSTOMREQUEST => "POST",
      CURLOPT_POSTFIELDS => $dataPost,
      CURLOPT_HTTPHEADER => array(
      "Code: rVejrvb6qt4NevN294ytu8P6NCz7q5JPEGVtEgWdPf64d36Tyy5jsSngPcefxHMkwsU2r2QDpacmhGRw3LTVrtwRxWJmvRvJuGZSdNs3YdXvVQRRu5tN3c8dZbC985bn5JTDaqnG24LWg7XN87SYwH9aQYMWeJcKeHaJ8fLKkPSG8daEr3ZNU3mKTrA9rbmMPJwELN5xjfTYSDJFYjHpNsYbCNbFFheZgEZmcgnXYUdXxFGUBK79pqhG9DJt3cvhf4aEbwaLK9bVQkRF3q4rPCnP9mfRKqrEvFYmjLfdvnpavqRUzaQp2dPUffNTVLXTDuPbqZ5HmBtPJ47sMP6nGAyg8AeSJ8zDBywuGQpwg9FVfrUA7LuyD4VLB3dVdUmjr7mvDj2bj7KdRZsRFdmUPruQkwYrmVzF889RfaQdjzdMhAbXMUjXcY3hTrSRAz26XSdkB3G9jn2aDk6gZC6HAUqx7JBahtE2k7uCyVpVLy5FScWeM7P8brcTSSaMcUdNgLzW8srFfwak6WB6XfJN6nEzn6Fj639AQWbFse7e3m3F4KfrwHaswPCj55ffdGkbcV4zEfm8YgwVvGMp3DXTqJSWhpsQmeV7krab37AxjvNp2qgVjGuhxLrnshgxSeQ69UYntgV3hgYzPJbCemwmsc3np2qENZFygEasmk7HqcVpAUHJHZfvUK5XWcKhKVTd32bZDkvXfMVVfPBewng6YVbzt368DW9SQe8rfcaZHfpMQgHnKYxenweP9vHXwcJU6f3aCPwt5cFGaBcg872fpbGZknMbD9chw4tKjfCCSXYbgr9BJF5dchS6DQdknjjUMbzaQnec3BNhYZV2jBmgULSa6fWcUmXEKRbcsvXWNSg8nfVhJ3e6BRrzV86hcTu9wz22hqTRedzgTDDVmtS5uRRmYNxWKSwWtep5ngELxZDKv3m8QVkyErGRZwksHUxxrbdfgcNGv5M6HaqzPNuXkcDXmjUDV3rqg5AKeDtteYxg4jqgtztRxrVqtpMYnR5UE2mpACER2QAW29LFm2Q6QvXr3W62QRsSVqSZeeENjJ7KAxu2m2GBMTH5zCnzVHCMm5eG64XAaJYxHLaxuK4HKUWahYa2NAAkaqy5kXJLkCPxrGcb4HrA9qgtkmdSk6HaPpsCae9pfPVK6UddGcHFuAPtNqMMFB9g9EXkLuCUhyQPKnBpYp4mkFYnzHXn4MSHAUr8QL5a3J29t4UgH4hJVSM348HREfmC8guGGbdBW8dPtr7vaP3CrLYhjCQEuVUXsasTY9UGskMtt2QL9e8qM6hFTHYQ8rR46Tbh7TMy2bMxCEQpbF3yMCxXytnL2tUwS5YVWNTExqr82KCCeQjmwk63uwZ2tb9wCmFZTpR82NLBB2PyjhGAth4vR5DaknqX7XaDX3wgnx5FJXxHfnCMNFuXBEkbNszAdwWE79EDGaqUntPRwzVGRXQHHE3sYG9H9PKNHWnU3QP7MBYCu4pMfp7hSD2HVZh46R4MMYJgv7Nn7dRwQQBTAmZgcjmNwa2uv3GbYaaxH3WrNfbN9pCr8YtqgsWpXW7DeEDSv7kmbb6yHBg3hadHF69u6s2NQDjrQfFSe95frF8YtTDRMjtU6LzQ9HWJW8myA83C2G4Myzb9X2cnD8Qg2PhnV8tuwAGwukbp5sxUu4Ej4jDbfvq7G4PjKZCFNEQqMBmSBSbBLe6MYKReHySGE9BdB9jS7aD4JLSQAhzJmzVKLGLKCpG7r5GBpp6TRmLCCdUeA6fb3Cyn93xJqJUrGFBEmP43fxJvQS6rkVBHBnG9d6XZYXN5bSazV7uFG27Nu9y4hQpMJ54hMVRNsDGrV6hjeQDtmDRVVYJLrDkhPsgvEQ3DvePBWVVrXeeSrEq2mp7KuJt5zEzgGSbvPubdVnELqp7zb7tujyZDG3Fc4jEBwV6JHwA34KdAvVqu9kmqdEkKWGJKftFeSTuVNgyDXh2fJLnhtF28s7xVumyqYyzNVRjTCG8e3yag8hTc3UhPFUyfatSGYeEP8mBsDRtekAgBTymnAMTR",
      "Token: $Token",
      "Stk: $AccountNumberMb")
      ));
      $response = curl_exec($curl);
      curl_close($curl);
      return json_decode($response, true);
    }
    public function transferMomo($wallet_orders_ruttien, $token, $password)
    {
        $sdtnguoinhan = $wallet_orders_ruttien['account_num'];
        $money  = $wallet_orders_ruttien['net_amount'];
        $noidung = $wallet_orders_ruttien['description'];
        $dataPost = array(
        "Loai_api" => "chuyentien", 
        );
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => "https://api.dichvudark.vn/api/ApiMomo",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => $dataPost,
        CURLOPT_HTTPHEADER => array(
        "Code: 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",
        "Token: $token",
        "Phone: $sdtnguoinhan",
        "Password: $password",
        "Amount: $money",
        "Comment: $noidung")
        ));
    $response = curl_exec($curl);
    $error = curl_error($curl);
    curl_close($curl);
    $result = json_decode($response, true);
    // Kiểm tra kết quả cURL và lỗi cURL
    if ($result && !$error) {
        if ($result['status'] == 200) {
            // Cập nhật thông tin cho trạng thái hoàn thành
            $this->IULA->update("wallet_orders_ruttien", [
                'status' => 'completed', 
                'message' => $result['msg'] ?? 'Chuyển tiền thành công',
                'client_note' => 'Đã chuyển tiền',
                'payment_trans_id' => isset($result['tranId']) ? $result['tranId'] : '',
                'updated_at' => gettime(),
                'log' => isset($result) ? json_encode($result) : ''
            ], " `id` = '".$wallet_orders_ruttien['id']."' ");

            if ($result['balance']) {
                // Cập nhật số dư trong bảng paygates
                $this->IULA->update("paygates", ['balance' => $result['balance']], "`code` = 'Momo'");
                require_once(__DIR__."/../../../frontend/telegram/helpers/telegramhelper.php");
                $teleHelp = new TelegramHelper($this->IULA);
                $content  = "Có giao dịch chuyển tiền MOMO API.DICHVUDARK\n";
                $content  .= "Số tiền: ".number_format($wallet_orders_ruttien['net_amount'])."\n";
                $content  .= "Nội dung: ".$wallet_orders_ruttien['description']."\n";
                $content  .= "Mã giao dịch[MOMO]: ".$result['tranId']."\n";
                $content  .= "Mã giao dịch[WEB]: ".$wallet_orders_ruttien['order_code']."\n";
                $content  .= "Số tiền còn lại[MOMO]: ".number_format($result['balance'])."đ\n";
                $teleHelp->sendMessage($content);
            }
             return 1;
        } else {
            // Cập nhật thông tin cho trạng thái thất bại
            $this->IULA->update("wallet_orders_ruttien", [
                'status' => 'failed', 
                'message' => $result['msg'] ?? 'Chuyển tiền thất bại',
                'client_note' => 'Đang chuyển tiền',
                'payment_trans_id' => isset($result['transId']) ? $result['transId'] : '',
                'failed_pay' => $wallet_orders_ruttien['failed_pay'] + 1,  
                'updated_at' => gettime(),
                'log' => isset($result) ? json_encode($result) : $wallet_orders_ruttien['log']
            ], " `id` = '".$wallet_orders_ruttien['id']."' ");
            return $result['msg'] ?? 'Chuyển tiền thất bại';
        }
    } else {
        // Cập nhật thông tin cho trạng thái hold khi có lỗi cURL
        $this->IULA->update("wallet_orders_ruttien", [
            'status' => 'hold', 
            'message' => isset($error) ? $error : 'Lỗi cURL: admin check kỹ lại đơn này trước khi chuyển lại',
            'client_note' => 'Đang chuyển tiền',
            'payment_trans_id' => isset($result['transId']) ? $result['transId'] : '',
            'failed_pay' => $wallet_orders_ruttien['failed_pay'] + 1,  
            'updated_at' => gettime(),
            'log' => isset($result) ? json_encode($result) : $wallet_orders_ruttien['log']
        ], " `id` = '".$wallet_orders_ruttien['id']."' ");
       return isset($error) ? $error : 'Lỗi cURL: admin check kỹ lại đơn này trước khi chuyển lại';
    }
}
    public function getHistoryMomo($token)
    {
    $dataPost = array(
    "Loai_api" => "lsgd1h",
    );
    $curl = curl_init();
    curl_setopt_array($curl, array(
    CURLOPT_URL => "https://api.dichvudark.vn/api/ApiMomo",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_POSTFIELDS => $dataPost,
    CURLOPT_HTTPHEADER => array(
    "Code: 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",
    "Token: $token",
    "Hour: 1")
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    return json_decode($response, true);
    }
    public function balanceMomo($token)
    {
    return 0;
    }
   
}
