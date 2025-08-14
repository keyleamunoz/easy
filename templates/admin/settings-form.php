<div class="wrap">

    <?php if( isset( $_POST['action'] ) && $_POST['action'] == 'ei-save-settings' ): ?>
        <div id="setting-error-nfe_export" class="notice notice-success settings-error is-dismissible"> 
            <p><strong>Configurações salvas.</strong></p>
            
            <button type="button" class="notice-dismiss"><span class="screen-reader-text">Dispensar este aviso.</span></button>
        </div>
    <?php endif ?>


    <h2><?php _e('Configurações Integração API', 'ei-integrations'); ?></h2>
    <div id="nds-wp-list-table-demo">     
        <div id="nds-post-body">    
            <form method="POST" action="<?php echo admin_url( 'admin.php?page=ei-config' ); ?>">

                <table class="form-table">
                    <tbody>
                        <tr>
                            <th scope="row">
                                <label for="ei_api_key">Chave da API</label>
                            </th>
                            <td>
                                <input type="text" name="ei_api_key" id="ei_api_key" class="regular-text code" value="<?= $ei_api_key ?>">
                            </td>
                        </tr>

                        <tr>
                            <th scope="row">
                                <label for="ei_css">URL da API</label>
                            </th>
                            <td>
                                <input type="text" name="ei_endpoint" id="ei_endpoint" class="regular-text code" value="<?= $ei_endpoint ?>">
                            </td>
                        </tr>
                    </tbody>
                </table>

                <input type="hidden" name="action" value="ei-save-settings" />

                <p class="submit">
                    <input type="submit" name="submit" id="submit" class="button button-primary" value="Salvar Configurações" />
                </p>
            </form>
        </div>  
    </div>
</div>