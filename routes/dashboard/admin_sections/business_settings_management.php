<?php

        Route::group(['prefix' => 'business-settings', 'as' => 'business-settings.', 'middleware' => ['module:settings', 'actch']], function () {
            Route::get('business-setup/{tab?}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'business_index'])->name('business-setup');
            Route::get('react-setup', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'react_setup'])->name('react-setup');
            Route::post('react-update', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'react_update'])->name('react-update');
            Route::post('update-setup', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'business_setup'])->name('update-setup');
            Route::post('update-landing-setup', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'landing_page_settings_update'])->name('update-landing-setup');
            Route::delete('delete-custom-landing-page', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'delete_custom_landing_page'])->name('delete-custom-landing-page');
            Route::post('update-dm', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_dm'])->name('update-dm');
            Route::post('update-disbursement', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_disbursement'])->name('update-disbursement');
            Route::post('update-websocket', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_websocket'])->name('update-websocket');
            Route::post('update-store', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_store'])->name('update-store');
            Route::post('update-order', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_order'])->name('update-order');
            Route::post('update-priority', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_priority'])->name('update-priority');
            Route::post('update-mobile-app', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_mobile_app'])->name('update-mobile-app');
            Route::get('app-settings', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'app_settings'])->name('app-settings');
            Route::POST('app-settings', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_app_settings'])->name('update-app-settings');
            Route::POST('app-version-update', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_app_version'])->name('app-version-update');
            Route::POST('send-update-notification', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'sendUpdateNotification'])->name('send-update-notification');
            Route::GET('test-notification', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'testNotification'])->name('test-notification');
            Route::GET('send-test-notifications', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'sendTestNotifications'])->name('send-test-notifications');
            Route::get('app-update-analytics', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'appUpdateAnalytics'])->name('app-update-analytics');
            Route::get('pages/admin-landing-page-settings/{tab?}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'admin_landing_page_settings'])->name('admin-landing-page-settings');
            Route::POST('pages/admin-landing-page-settings/{tab}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_admin_landing_page_settings'])->name('update-admin-landing-page-settings');
            Route::get('promotional-status/{id}/{status}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'promotional_status'])->name('promotional-status');
            Route::get('pages/admin-landing-page-settings/promotional-section/edit/{id}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'promotional_edit'])->name('promotional-edit');
            Route::post('promotional-section/update/{id}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'promotional_update'])->name('promotional-update');
            Route::delete('banner/delete/{banner}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'promotional_destroy'])->name('promotional-delete');
            Route::get('feature-status/{id}/{status}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'feature_status'])->name('feature-status');
            Route::get('pages/admin-landing-page-settings/feature-list/edit/{id}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'feature_edit'])->name('feature-edit');
            Route::post('feature-section/update/{id}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'feature_update'])->name('feature-update');
            Route::delete('feature/delete/{feature}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'feature_destroy'])->name('feature-delete');
            Route::get('criteria-status/{id}/{status}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'criteria_status'])->name('criteria-status');
            Route::get('pages/admin-landing-page-settings/why-choose-us/criteria-list/edit/{id}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'criteria_edit'])->name('criteria-edit');
            Route::post('criteria-section/update/{id}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'criteria_update'])->name('criteria-update');
            Route::delete('admin/criteria/delete/{criteria}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'criteria_destroy'])->name('criteria-delete');
            Route::get('review-status/{id}/{status}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'review_status'])->name('review-status');
            Route::get('pages/admin-landing-page-settings/testimonials/review-list/edit/{id}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'review_edit'])->name('review-edit');
            Route::post('review-section/update/{id}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'review_update'])->name('review-update');
            Route::delete('review/delete/{review}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'review_destroy'])->name('review-delete');
            Route::get('pages/react-landing-page-settings/{tab?}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'react_landing_page_settings'])->name('react-landing-page-settings');
            Route::POST(
                'pages/react-landing-page-settings/{tab?}',
                [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_react_landing_page_settings']
            )->name('react-landing-page-settings-update');
            Route::DELETE('react-landing-page-settings/{tab}/{key}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'delete_react_landing_page_settings'])->name('react-landing-page-settings-delete');
            Route::get('review-react-status/{id}/{status}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'review_react_status'])->name('review-react-status');
            Route::get('pages/react-landing-page-settings/testimonials/review-react-list/edit/{id}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'review_react_edit'])->name('review-react-edit');
            Route::post('review-react-section/update/{id}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'review_react_update'])->name('review-react-update');
            Route::delete('review-react/delete/{review}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'review_react_destroy'])->name('review-react-delete');
            Route::get('pages/flutter-landing-page-settings/{tab?}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'flutter_landing_page_settings'])->name('flutter-landing-page-settings');
            Route::POST('pages/flutter-landing-page-settings/{tab}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_flutter_landing_page_settings'])->name('flutter-landing-page-settings-update');
            Route::get('flutter-criteria-status/{id}/{status}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'flutter_criteria_status'])->name('flutter-criteria-status');
            Route::get('pages/flutter-landing-page-settings/special-criteria/edit/{id}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'flutter_criteria_edit'])->name('flutter-criteria-edit');
            Route::post('flutter-criteria-section/update/{id}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'flutter_criteria_update'])->name('flutter-criteria-update');
            Route::delete('flutter/criteria/delete/{criteria}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'flutter_criteria_destroy'])->name('flutter-criteria-delete');
            Route::get('landing-page-settings/{tab?}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'landing_page_settings'])->name('landing-page-settings');
            Route::POST('landing-page-settings/{tab}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_landing_page_settings'])->name('landing-page-settings-update');
            Route::DELETE('landing-page-settings/{tab}/{key}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'delete_landing_page_settings'])->name('landing-page-settings-delete');

            // Centerlize login
            Route::group(['prefix' => 'login-settings', 'as' => 'login-settings.'], function () {
                Route::get('login-setup', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'login_settings'])->name('index');
                Route::post('login-setup/update', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'login_settings_update'])->name('update');
            });

            Route::get('login-url-setup', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'login_url_page'])->name('login_url_page');
            Route::post('login-url-setup/update', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'login_url_page_update'])->name('login_url_update');

            Route::get('email-setup/{type}/{tab?}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'email_index'])->name('email-setup');
            Route::POST('email-setup/{type}/{tab?}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_email_index'])->name('email-setup-update');
            Route::get('email-status/{type}/{tab}/{status}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_email_status'])->name('email-status');

            Route::get('toggle-settings/{key}/{value}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'toggle_settings'])->name('toggle-settings');
            Route::get('site_direction', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'site_direction'])->name('site_direction');


            Route::get('fcm-index', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'fcm_index'])->name('fcm-index');
            Route::get('fcm-config', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'fcm_config'])->name('fcm-config');
            Route::post('update-fcm', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_fcm'])->name('update-fcm');

            Route::post('update-fcm-messages', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_fcm_messages'])->name('update-fcm-messages');
            Route::post('update-fcm-messages-rental', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'update_fcm_messages_rental'])->name('update-fcm-messages-rental');

            Route::get('currency-add', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'currency_index'])->name('currency-add');
            Route::post('currency-add', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'currency_store']);
            Route::get('currency-update/{id}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'currency_edit'])->name('currency-update');
            Route::put('currency-update/{id}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'currency_update']);
            Route::delete('currency-delete/{id}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'currency_delete'])->name('currency-delete');

            Route::get('pages/business-page/terms-and-conditions', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'terms_and_conditions'])->name('terms-and-conditions');
            Route::post('pages/business-page/terms-and-conditions', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'terms_and_conditions_update']);

            Route::get('pages/business-page/qaidha-terms', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'qaidha_terms'])->name('qaidha-terms');
            Route::post('pages/business-page/qaidha-terms', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'qaidha_terms_update']);

            Route::get('pages/business-page/privacy-policy', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'privacy_policy'])->name('privacy-policy');
            Route::post('pages/business-page/privacy-policy', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'privacy_policy_update']);

            Route::get('pages/business-page/islamic-sharia', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'islamic_sharia'])->name('islamic-sharia');
            Route::post('pages/business-page/islamic-sharia', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'islamic_sharia_update']);

            Route::get('pages/business-page/about-us', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'about_us'])->name('about-us');
            Route::post('pages/business-page/about-us', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'about_us_update']);

            Route::get('pages/business-page/refund', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'refund_policy'])->name('refund');
            Route::post('pages/business-page/refund', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'refund_update']);
            Route::get('pages/refund-policy/{status}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'refund_policy_status'])->name('refund-policy-status');

            Route::get('pages/business-page/cancelation', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'cancellation_policy'])->name('cancelation');
            Route::post('pages/business-page/cancelation', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'cancellation_policy_update']);
            Route::get('pages/cancellation-policy/{status}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'cancellation_policy_status'])->name('cancellation-policy-status');

            Route::get('pages/business-page/shipping-policy', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'shipping_policy'])->name('shipping-policy');
            Route::post('pages/business-page/shipping-policy', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'shipping_policy_update']);
            Route::get('pages/shipping-policy/{status}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'shipping_policy_status'])->name('shipping-policy-status');
            // Social media
            Route::get('social-media/fetch', [\App\Domains\Zones\Http\Controllers\Admin\SocialMediaController::class, 'fetch'])->name('social-media.fetch');
            Route::get('social-media/status-update', [\App\Domains\Zones\Http\Controllers\Admin\SocialMediaController::class, 'social_media_status_update'])->name('social-media.status-update');
            Route::resource('pages/social-media', '\App\Domains\Zones\Http\Controllers\Admin\SocialMediaController');


            Route::get('notification-setup', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'notification_setup'])->name('notification_setup');
            Route::get('notification-status-change/{key}/{user_type}/{type}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'notification_status_change'])->name('notification_status_change');



            Route::group(['prefix' => 'file-manager', 'as' => 'file-manager.'], function () {
                Route::get('/download/{file_name}/{storage?}', [\App\Domains\Zones\Http\Controllers\Admin\FileManagerController::class, 'download'])->name('download');
                Route::get('/index/{folder_path?}/{storage?}', [\App\Domains\Zones\Http\Controllers\Admin\FileManagerController::class, 'index'])->name('index');
                Route::post('/image-upload', [\App\Domains\Zones\Http\Controllers\Admin\FileManagerController::class, 'upload'])->name('image-upload');
                Route::delete('/delete/{file_path}', [\App\Domains\Zones\Http\Controllers\Admin\FileManagerController::class, 'destroy'])->name('destroy');
            });

            Route::group(['prefix' => 'external-system', 'as' => 'external-system.'], function () {
                Route::get('drivemond-configuration', [\App\Domains\Zones\Http\Controllers\Admin\ExternalConfigurationController::class, 'index'])->name('drivemond-configuration');
                Route::post('update-drivemond-configuration', [\App\Domains\Zones\Http\Controllers\Admin\ExternalConfigurationController::class, 'updateDrivemondConfiguration'])->name('update-drivemond-configuration');
            });
            Route::group(['prefix' => 'third-party', 'as' => 'third-party.'], function () {
                Route::get('sms-module', [\App\Domains\Zones\Http\Controllers\Admin\SMSModuleController::class, 'sms_index'])->name('sms-module');
                Route::post('sms-module-update/{sms_module}', [\App\Domains\Zones\Http\Controllers\Admin\SMSModuleController::class, 'sms_update'])->name('sms-module-update');
                Route::get('payment-method', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'payment_index'])->name('payment-method');
                // Route::post('payment-method-update/{payment_method}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'payment_update'])->name('payment-method-update');
                Route::post('payment-method-update', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'payment_config_update'])->name('payment-method-update');
                Route::get('config-setup', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'config_setup'])->name('config-setup');
                Route::post('config-update', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'config_update'])->name('config-update');
                Route::get('mail-config', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'mail_index'])->name('mail-config');
                Route::get('test-mail', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'test_mail'])->name('test');
                Route::post('mail-config', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'mail_config']);
                Route::post('mail-config-status', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'mail_config_status'])->name('mail-config-status');
                Route::get('send-mail', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'send_mail'])->name('mail.send');
                // social media login
                Route::group(['prefix' => 'social-login', 'as' => 'social-login.'], function () {
                    Route::get('view', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'viewSocialLogin'])->name('view');
                    Route::post('update/{service}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'updateSocialLogin'])->name('update');
                });
                //recaptcha
                Route::get('recaptcha', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'recaptcha_index'])->name('recaptcha_index');
                Route::post('recaptcha-update', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'recaptcha_update'])->name('recaptcha_update');
                //firebase-otp
                Route::get('firebase-otp', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'firebase_otp_index'])->name('firebase_otp_index');
                Route::post('firebase-otp-update', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'firebase_otp_update'])->name('firebase_otp_update');
                //file_system
                Route::get('storage-connection', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'storage_connection_index'])->name('storage_connection_index');
                Route::post('storage-connection-update/{name}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'storage_connection_update'])->name('storage_connection_update');
            });
            // Offline payment Methods
            Route::get('/offline-payment', [\App\Domains\Payments\Http\Controllers\Admin\OfflinePaymentMethodController::class, 'index'])->name('offline');
            Route::get('/offline-payment/new', [\App\Domains\Payments\Http\Controllers\Admin\OfflinePaymentMethodController::class, 'create'])->name('offline.new');
            Route::post('/offline-payment/store', [\App\Domains\Payments\Http\Controllers\Admin\OfflinePaymentMethodController::class, 'store'])->name('offline.store');
            Route::get('/offline-payment/edit/{id}', [\App\Domains\Payments\Http\Controllers\Admin\OfflinePaymentMethodController::class, 'edit'])->name('offline.edit');
            Route::post('/offline-payment/update', [\App\Domains\Payments\Http\Controllers\Admin\OfflinePaymentMethodController::class, 'update'])->name('offline.update');
            Route::post('/offline-payment/delete', [\App\Domains\Payments\Http\Controllers\Admin\OfflinePaymentMethodController::class, 'delete'])->name('offline.delete');
            Route::get('/offline-payment/status/{id}', [\App\Domains\Payments\Http\Controllers\Admin\OfflinePaymentMethodController::class, 'status'])->name('offline.status');



            //db clean
            Route::get('db-index', [\App\Domains\Zones\Http\Controllers\Admin\DatabaseSettingController::class, 'db_index'])->name('db-index');
            Route::post('db-clean', [\App\Domains\Zones\Http\Controllers\Admin\DatabaseSettingController::class, 'clean_db'])->name('clean-db');

            Route::group(['prefix' => 'language', 'as' => 'language.'], function () {
                Route::get('', [\App\Domains\Zones\Http\Controllers\Admin\LanguageController::class, 'index'])->name('index');
                Route::post('add-new', [\App\Domains\Zones\Http\Controllers\Admin\LanguageController::class, 'store'])->name('add-new');
                Route::get('update-status', [\App\Domains\Zones\Http\Controllers\Admin\LanguageController::class, 'update_status'])->name('update-status');
                Route::get('update-default-status', [\App\Domains\Zones\Http\Controllers\Admin\LanguageController::class, 'update_default_status'])->name('update-default-status');
                Route::post('update', [\App\Domains\Zones\Http\Controllers\Admin\LanguageController::class, 'update'])->name('update');
                Route::get('translate/{lang}', [\App\Domains\Zones\Http\Controllers\Admin\LanguageController::class, 'translate'])->name('translate');
                Route::post('translate-submit/{lang}', [\App\Domains\Zones\Http\Controllers\Admin\LanguageController::class, 'translate_submit'])->name('translate-submit');
                Route::post('remove-key/{lang}', [\App\Domains\Zones\Http\Controllers\Admin\LanguageController::class, 'translate_key_remove'])->name('remove-key');
                Route::get('delete/{lang}', [\App\Domains\Zones\Http\Controllers\Admin\LanguageController::class, 'delete'])->name('delete');
                Route::any('auto-translate/{lang}', [\App\Domains\Zones\Http\Controllers\Admin\LanguageController::class, 'auto_translate'])->name('auto-translate');
                Route::get('auto-translate-all/{lang}', [\App\Domains\Zones\Http\Controllers\Admin\LanguageController::class, 'auto_translate_all'])->name('auto_translate_all');
            });

            Route::get('order-cancel-reasons/status/{id}/{status}', [\App\Domains\Orders\Http\Controllers\Admin\OrderCancelReasonController::class, 'status'])->name('order-cancel-reasons.status');
            Route::get('order-cancel-reasons', [\App\Domains\Orders\Http\Controllers\Admin\OrderCancelReasonController::class, 'index'])->name('order-cancel-reasons.index');
            Route::post('order-cancel-reasons/store', [\App\Domains\Orders\Http\Controllers\Admin\OrderCancelReasonController::class, 'store'])->name('order-cancel-reasons.store');
            Route::put('order-cancel-reasons/update', [\App\Domains\Orders\Http\Controllers\Admin\OrderCancelReasonController::class, 'update'])->name('order-cancel-reasons.update');
            Route::delete('order-cancel-reasons/destroy/{id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderCancelReasonController::class, 'destroy'])->name('order-cancel-reasons.destroy');

            Route::post('automated-message/store', [\App\Domains\Customers\Http\Controllers\Admin\AutomatedMessageController::class, 'store'])->name('automated_message.store');
            Route::put('automated-message/update', [\App\Domains\Customers\Http\Controllers\Admin\AutomatedMessageController::class, 'update'])->name('automated_message.update');
            Route::get('automated-message/status/{id}/{status}', [\App\Domains\Customers\Http\Controllers\Admin\AutomatedMessageController::class, 'status'])->name('automated_message.status');
            Route::delete('automated-message/destroy/{id}', [\App\Domains\Customers\Http\Controllers\Admin\AutomatedMessageController::class, 'destroy'])->name('automated_message.destroy');

            Route::group(['namespace' => 'System', 'prefix' => 'system-addon', 'as' => 'system-addon.', 'middleware' => ['module:user_management']], function () {
                Route::get('/', [\App\Domains\Zones\Http\Controllers\Admin\System\AddonController::class, 'index'])->name('index');
                Route::post('publish', [\App\Domains\Zones\Http\Controllers\Admin\System\AddonController::class, 'publish'])->name('publish');
                Route::post('activation', [\App\Domains\Zones\Http\Controllers\Admin\System\AddonController::class, 'activation'])->name('activation');
                Route::post('upload', [\App\Domains\Zones\Http\Controllers\Admin\System\AddonController::class, 'upload'])->name('upload');
                Route::post('delete', [\App\Domains\Zones\Http\Controllers\Admin\System\AddonController::class, 'delete_theme'])->name('delete');
            });
        });
