<?php

namespace App\Models;
use CodeIgniter\Model;

class SMS extends Model
{
  private $autorization = "Authorization: Bearer " . "TU_TOKEN";
  private $fields_string = "";
  private $smstype = "0"; // 0: remitente largo, 1: remitente corto
  private $shorturl = "0"; // acortador URL

  public function sendSMS($smstext = '', $smsnumber = '')
  {
    #$this->autorization .= $this->token

    $url = 'https://api3.gamanet.pe/token/smssend';
    $fields = array(
      'smsnumber' => urlencode($smsnumber),
      'smstext' => urlencode($smstext),
      'smstype' => urlencode($this->smstype),
      'shorturl' => urlencode($this->shorturl)
    );

    foreach ($fields as $key => $value) {
      $this->fields_string .= $key . '=' . $value . '&';
    }
    $fields_string = rtrim($this->fields_string, '&');

    $ch = curl_init();

    //configuramos la URL, numero de variables POST y los datos POST
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/x-www-form-urlencoded', $this->autorization));
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); //Descomentarlo si usa HTTPS
    curl_setopt($ch, CURLOPT_POST, count($fields));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $this->fields_string);

    $result = curl_exec($ch);

    //cerramos la conexion
    curl_close($ch);

    //Resultado
    $array = json_decode($result, true);
    return ($array["message"] === 0) ? true : false;
  }
}


