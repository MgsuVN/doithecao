<?php
    define("IN_SITE", true);
    require_once(__DIR__."/../../../config/config.php");
    require_once(__DIR__."/../../../config/function.php");
    
    
   $IULA= new IULA();
  if(isset($_GET['partner_id']))
  {
        $partner_id = xss($_GET['partner_id']);  
        $layapi = $IULA->get_row("SELECT * FROM `merchants` WHERE `partner_id` = '$partner_id' ");
        if(!$layapi)
        {
            $data= array('status' => "100", 'message' => "API KEY KHÔNG ĐÚNG");
            die(json_encode($data, JSON_PRETTY_PRINT));
        }
$sql = "SELECT * FROM softcard_products WHERE `status` = 'ON';";
$result = $IULA->query($sql);
if ($result->num_rows > 0) {
    $data = array();
    while ($row = $result->fetch_assoc()) {
        $service_code = $row['service_code'];
        $sql_cardvalue = "SELECT value, id FROM softcard_items WHERE service_code = '$service_code'";
        $result_cardvalue = $IULA->query($sql_cardvalue);
        $cardvalue = array();
        while ($row_cardvalue = $result_cardvalue->fetch_assoc()) {
            $cardvalue[] = $row_cardvalue;
        }
        $item = array(
            "name" => $row['name'],
            "slug" => $row['slug'],
            "service_code" => $service_code,
            "image" => $row['image'],
            "short_description" => $row['short_description'],
            "description" => $row['description'],
            "imgurl" => $base_url.'/'.$row['image'],
            "cardvalue" => $cardvalue
        );
        $data[] = $item;
    }
die(json_encode($data, JSON_PRETTY_PRINT));
}
      
}

