<?php
/**
 * Uninstall handler for Kashida Image Optimizer.
 *
 * Generated WebP/AVIF files are removed only when the user explicitly enabled
 * the cleanup option. Original image files are never deleted or modified.
 */
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

$kashimop_settings = get_option( 'kashimop_settings', array() );
$kashimop_cleanup_enabled = is_array( $kashimop_settings )
    && ! empty( $kashimop_settings['delete_optimized_on_uninstall'] );

if ( $kashimop_cleanup_enabled ) {
    $kashimop_upload = wp_upload_dir();
    $kashimop_upload_basedir = isset( $kashimop_upload['basedir'] ) ? realpath( $kashimop_upload['basedir'] ) : false;

    if ( $kashimop_upload_basedir && is_dir( $kashimop_upload_basedir ) ) {
        $kashimop_attachment_ids = get_posts( array(
            'post_type'              => 'attachment',
            'post_status'            => 'any',
            'post_mime_type'         => array( 'image/jpeg', 'image/png' ),
            'posts_per_page'         => -1,
            'fields'                 => 'ids',
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ) );

        foreach ( $kashimop_attachment_ids as $kashimop_attachment_id ) {
            $kashimop_original = get_attached_file( $kashimop_attachment_id );
            if ( ! is_string( $kashimop_original ) || '' === $kashimop_original ) {
                continue;
            }

            $kashimop_extension = strtolower( pathinfo( $kashimop_original, PATHINFO_EXTENSION ) );
            if ( ! in_array( $kashimop_extension, array( 'jpg', 'jpeg', 'png' ), true ) ) {
                continue;
            }

            $kashimop_metadata = wp_get_attachment_metadata( $kashimop_attachment_id );
            $kashimop_sources = array( $kashimop_original );
            if ( is_array( $kashimop_metadata ) && ! empty( $kashimop_metadata['sizes'] ) && is_array( $kashimop_metadata['sizes'] ) ) {
                $kashimop_base_dir = dirname( $kashimop_original );
                foreach ( $kashimop_metadata['sizes'] as $kashimop_size ) {
                    if ( ! empty( $kashimop_size['file'] ) && is_string( $kashimop_size['file'] ) && basename( $kashimop_size['file'] ) === $kashimop_size['file'] ) {
                        $kashimop_sources[] = $kashimop_base_dir . DIRECTORY_SEPARATOR . $kashimop_size['file'];
                    }
                }
            }

            foreach ( $kashimop_sources as $kashimop_source ) {
                $kashimop_source_real = realpath( $kashimop_source );
                if ( ! $kashimop_source_real || 0 !== strpos( $kashimop_source_real, $kashimop_upload_basedir . DIRECTORY_SEPARATOR ) ) {
                    continue;
                }
                $kashimop_info = pathinfo( $kashimop_source_real );
                foreach ( array( 'webp', 'avif' ) as $kashimop_format ) {
                    $kashimop_derivative = $kashimop_info['dirname'] . DIRECTORY_SEPARATOR . $kashimop_info['filename'] . '.' . $kashimop_format;
                    if ( is_file( $kashimop_derivative ) ) {
                        $kashimop_derivative_real = realpath( $kashimop_derivative );
                        if ( $kashimop_derivative_real && 0 === strpos( $kashimop_derivative_real, $kashimop_upload_basedir . DIRECTORY_SEPARATOR ) ) {
                            wp_delete_file( $kashimop_derivative_real );
                        }
                    }
                }
            }
        }
    }
}

// Remove plugin settings regardless of whether derivative cleanup was enabled.
delete_option( 'kashimop_settings' );
delete_option( 'kio_settings' );
delete_transient( 'kashimop_batch_ids_cache' );
