<?php
/**
 * Plugin Name: Saxon admin only sign in
 * Description: Only administrators can sign in, by password, Google, Microsoft, XML-RPC or application password. Nobody can register an account.
 * Author: Saxon Enterprises, Inc.
 *
 * Must use plugin: upload to wp-content/mu-plugins/. Nothing to activate.
 * To allow other people to sign in or register again, remove this file.
 *
 * @package SaxonAdminOnly
 */

defined( 'ABSPATH' ) || exit;

/**
 * @param WP_User $user User.
 * @return bool
 */
function saxon_admin_only_is_admin( $user ) {
	return $user instanceof WP_User && in_array( 'administrator', (array) $user->roles, true );
}

// Registration stays off whatever Settings, General says. Saxon Social Login checks this option too.
add_filter( 'pre_option_users_can_register', '__return_zero' );

/**
 * Refuse everyone but administrators, after the other checks have confirmed who they are.
 *
 * Saxon Social Login runs this filter too, so it covers Google and Microsoft.
 *
 * @param null|WP_User|WP_Error $user Result so far.
 * @return null|WP_User|WP_Error
 */
function saxon_admin_only_authenticate( $user ) {
	if ( $user instanceof WP_User && ! saxon_admin_only_is_admin( $user ) ) {
		return new WP_Error( 'saxon_admin_only', __( 'Sign in is limited to the site administrator.' ) );
	}
	return $user;
}
add_filter( 'authenticate', 'saxon_admin_only_authenticate', PHP_INT_MAX );

/**
 * Application passwords for the REST API skip the filter above.
 *
 * @param bool    $available Whether the user may use them.
 * @param WP_User $user      User.
 * @return bool
 */
function saxon_admin_only_app_passwords( $available, $user ) {
	return $available && saxon_admin_only_is_admin( $user );
}
add_filter( 'wp_is_application_passwords_available_for_user', 'saxon_admin_only_app_passwords', PHP_INT_MAX, 2 );

/**
 * No password reset emails for accounts that cannot sign in.
 *
 * @param bool|WP_Error $allow   Whether to allow the reset.
 * @param int           $user_id User ID.
 * @return bool|WP_Error
 */
function saxon_admin_only_password_reset( $allow, $user_id ) {
	return saxon_admin_only_is_admin( get_userdata( $user_id ) ) ? $allow : false;
}
add_filter( 'allow_password_reset', 'saxon_admin_only_password_reset', PHP_INT_MAX, 2 );
