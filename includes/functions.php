<?php

function updateUserStatus($clientId, $status) {
    $path = ($status == 'activate') ? 'clientes/ativar/' . $clientId :  'clientes/inativar/' . $clientId;

    $api = new EI_Api();

    $response = $api->send($path, [], 'PATCH');

    $description = ($status == 'activate') ? 'Ativar cliente ' . $clientId : 'Desativar cliente ' . $clientId;

    eiLog( $response, [], $description );
}

function eiCreateCustomer( $data ) {
    $api = new EI_Api();

    $response = $api->send('clientes', $data, 'POST');

    if( $response->success ) {
        $description = 'Cliente criado com sucesso ' . $data['nome'];
    } else {
        $description = 'Erro ao criar cliente ' . $data['nome'];
    }

    eiLog( $response, $data, $description );

    return $response;
}

function eiCreateUser( $data ) {
    $api = new EI_Api();

    $response = $api->send('usuarios', $data, 'POST');

    if( $response->success ) {
        $description = 'Usuário criado com sucesso ' . $data['nome'];
    } else {
        $description = 'Erro ao criar usuário ' . $data['nome'];
    }

    eiLog( $response, $data, $description );

    return $response;
}

function eiLog( $response, $post_data = [], $description = '' ) {
    $post_data = json_encode($post_data);

    $data = [
        'post_data' => $post_data,
        'description' => $description,
        'response' => json_encode( $response ),
        'response_code' => $response->success ? 200 : 400,
        'status' => $response->success ? 'success' : 'error'
    ];

    EiApiLogs::store( $data );
}

function getUserFullName( $id ) {
    $name = '';

    $billing_first_name = get_user_meta( $id, 'billing_first_name', true );
    $billing_last_name = get_user_meta( $id, 'billing_last_name', true );

    if( ! empty($billing_first_name) ) {
        $name = $billing_first_name . ' ' . $billing_last_name;
    } else {
        $user_info = get_userdata( $id );

        $name = $user_info->last_name .  ' ' . $user_info->first_name;
    }

    return $name;
}

function sendWelcomeEmail( $data ) {
    ob_start();

    require EI_PATH . 'templates/new-user-email.php';

    $message = ob_get_contents();

    ob_end_clean();

    $to = $data['email'];
    $subject = 'Acessos Easy IFRS';
    $headers = array( 'Content-Type: text/html; charset=UTF-8' );

    $sent = wp_mail( $to, $subject, $message, $headers );
}

function generateUsername( $username )
{
    $formatedUsername = '';

    if( strlen( $username ) > 20 ) {
        $sanitizedUsername = sanitize_title( $username );

        $formatedUsername = substr( $sanitizedUsername, 0, 20 );
    } else {
        $formatedUsername = $username;
    }

    return $formatedUsername;
}