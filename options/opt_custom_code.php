<?php 
// CSS Code
Redux::setSection('energyland_opt', array(
    'title'            => esc_html__( 'Custom CSS', 'energyland' ),
    'id'               => 'head_custom_css',
    'subsection'       => false,
    'icon'             => 'dashicons dashicons-editor-code',
    'fields'           => array(

        array(
            'id' => 'css_code',
            'type' => 'ace_editor',
            'title' => __( 'Custom CSS Style' , 'energyland' ),
            'desc' => __( 'Paste your CSS Code or write CSS style here. without (style) tag' , 'energyland' ),
            'mode'     => 'css',
            'compiler' => true,
            'validate' => array(
                'css'
            )
        ),

    )
) );