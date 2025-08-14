<?php

class EI_Api
{
    /**
     * @var string
     */
    private $token = '';

    /**
     * @var string
     */
    private $endpoint = '';

    public function __construct()
    {
        $this->token = get_option('ei_api_key');
        
        $this->endpoint = get_option('ei_endpoint');
    }

    public function send( $path, $data = [], $method = 'POST' )
    {
        $body = json_encode( $data );

        $endpoint  = $this->endpoint . '/' . $path;

        $curl = curl_init();

        // curl_setopt_array($curl, array(
        //     CURLOPT_URL => $endpoint,
        //     CURLOPT_RETURNTRANSFER => true,
        //     CURLOPT_ENCODING => '',
        //     CURLOPT_POSTFIELDS => $body,
        //     CURLOPT_MAXREDIRS => 10,
        //     CURLOPT_TIMEOUT => 0,
        //     CURLOPT_FOLLOWLOCATION => true,
        //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //     CURLOPT_CUSTOMREQUEST => $method,
        //     CURLOPT_HTTPHEADER => array(
        //         'Authorization: ' . $this->token
        //     ),
        // ));

        curl_setopt_array($curl, array(
            CURLOPT_URL => $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => array(
              'Authorization: ' . $this->token,
              'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);

        error_log('api response');
        error_log($body);
        error_log($endpoint);
        error_log($response);
        error_log(print_r($response, true));

        curl_close($curl);

        return json_decode( $response );
    }

    public function log($post_data, $response)
    {
        $response_object = json_decode( $response );

        $data = [
            'post_data' => $post_data,
            'response' => $response,
            'response_code' => $response_object->code,
            'status' => $response_object->code == 200 ? 'success' : 'error'
        ];

        FoodwayApiLogs::store( $data );
    }
}