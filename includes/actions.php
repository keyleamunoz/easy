<?php

function handle_subscription_active( $subscription ) {
    $wcCustomerUser = get_post_meta( $subscription->get_id(), '_customer_user', true );

    if( empty( $wcCustomerUser ) ) return;

    $clientId = get_user_meta( $wcCustomerUser, 'easyifrs_client_id', true );
    $isSubscriptionNew = empty( $clientId ) ? true : false;

    if( $isSubscriptionNew ) {
        $data = [
            "nome" => getUserFullName( $wcCustomerUser ),
            "ativado" => true
        ];

        $response = eiCreateCustomer( $data );

        error_log(print_r($response, true));

        if( $response->success ) {
            update_user_meta( $wcCustomerUser, 'easyifrs_client_id', $response->data->clienteId );
            update_user_meta( $wcCustomerUser, 'easyifrs_status', 'active' );

            $user_data = get_userdata( $wcCustomerUser );

            $data = [
                'username' => generateUsername( $user_data->user_login ),
                'password' => wp_generate_password(),
                'role' => 2,
                'nome' => getUserFullName( $wcCustomerUser ),
                'email' => $user_data->user_email,
                'clienteId' => $response->data->clienteId
            ];

            $user_response = eiCreateUser( $data );

            if( isset( $user_response->success ) && $user_response->success ) {
                update_user_meta( $wcCustomerUser, 'easyifrs_user_id', $user_response->data->usuarioId );

                sendWelcomeEmail( $data );
            }
        }
    } else {
        updateUserStatus( $clientId, 'activate' );
        update_user_meta( $wcCustomerUser, 'easyifrs_status', 'active' );
    }
}
add_action( 'woocommerce_subscription_status_active', 'handle_subscription_active' );


function handle_subscription_inactive( $subscription ) {
    $wcCustomerUser = get_post_meta( $subscription->get_id(), '_customer_user', true );

    if( empty( $wcCustomerUser ) ) return;

    $clientId = get_user_meta( $wcCustomerUser, 'easyifrs_client_id', true );

    if( empty( $clientId ) ) return;

    updateUserStatus( $clientId, 'inactivate' );
    update_user_meta( $wcCustomerUser, 'easyifrs_status', 'inactive' );
}
add_action( 'woocommerce_subscription_status_cancelled', 'handle_subscription_inactive' );
add_action( 'woocommerce_subscription_status_on-hold', 'handle_subscription_inactive' );