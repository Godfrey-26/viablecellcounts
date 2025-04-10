<?php
namespace Bgs\Vcc\classes\caller;
/**
 * makes all the api calls necessary
 */

class ApiCaller 
{
    private $ch;

    public function __construct(private $url)
    {
        $this->url = $url;
        $this->ch = curl_init();
    }
    
    private function setOptions($endpoint, $method, $headers=[], $data=[])
    {
         curl_setopt($this->ch, CURLOPT_URL, $this->url.$endpoint);

         curl_setopt($this->ch, CURLOPT_RETURNTRANSFER, true);

         curl_setopt($this->ch, CURLOPT_FOLLOWLOCATION, true);
         /**
          * handling self signed certificates
          */
          curl_setopt($this->ch, CURLOPT_CAINFO, 'C:/xampp/apache/conf/server.crt/sprlserver.local.crt'); //gets the ssl certificate

          curl_setopt($this->ch, CURLOPT_SSL_VERIFYPEER, 1); //

          curl_setopt($this->ch, CURLOPT_SSL_VERIFYHOST, 2);//checks the name of ssl certificates for match  
          /**
           * 
           * Post 
           */
         if($method == 'POST'){
            curl_setopt($this->ch, CURLOPT_POST,true); //initiates a post method
   
            curl_setopt($this->ch, CURLOPT_POSTFIELDS,json_encode($data));
            //headers formating
            curl_setopt($this->ch, CURLOPT_HTTPHEADER, 
            array(
              'Content-Type: application/json',
              'Content-Length:'.strlen(json_encode($data))
            ));
         }

         if(in_array($method, ['PUT','DELETE']))
         {
            curl_setopt($this->ch, CURLOPT_CUSTOMREQUEST, $method);
         }
         
         if(!empty($data))
         {
            curl_setopt($this->ch, CURLOPT_POSTFIELDS, http_build_query($data));
         }

         if(!empty($headers))
         {
            curl_setopt($this->ch, CURLOPT_HTTPHEADER, $headers);
         }
    }

    /**
     * get method
     */
    public function get($endpoint, $headers=[])
    {
        $this->setOptions($endpoint, 'GET',$headers);
        return $this->execute();
    }
    /**
     * a post 
     */
    public function post($endpoint, $headers, $data)
    {
         $this->setOptions($endpoint, 'POST', $headers, $data);
         return $this->execute();
    }
    /**
     * put method
     */
    public function put($endpoint, $headers=[], $data=[])
    {
        $this->setOptions($endpoint, 'PUT',$headers,$data);
        return $this->execute();
    }
    /**
     * delete
     */
    public function delete($endpoint, $headers=[], $data=[])
    {
        $this->setOptions($endpoint, 'DELETE', $headers, $data);
        return $this->execute();
    }
    /**
     * execution
     */
    private function execute()
    {
        $response = curl_exec($this->ch);
         
        $codeHttp = curl_getinfo($this->ch, CURLINFO_HTTP_CODE);

        if(curl_errno($this->ch))
        {
            echo 'Error:'.curl_error($this->ch);
        }

        curl_close($this->ch);

        return [
            'status'=>$codeHttp,
            'response'=>$response
        ];


    }
} 