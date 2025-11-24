<?php

$modern_ecommerce_custom_style= "";

//colors
$color = get_theme_mod('storefront_ecommerce_shop_primary_color', '#31797e');
$color_heading = get_theme_mod('storefront_ecommerce_shop_heading_color', '#34394c');
$color_text = get_theme_mod('storefront_ecommerce_shop_text_color', '#7f8495');
$color_slider_bg = get_theme_mod('storefront_ecommerce_shop_slider_bg_color', '#ecf5f4');
$color_footer_bg = get_theme_mod('storefront_ecommerce_shop_footer_bg', '#34394c');


$modern_ecommerce_custom_style .= ":root {";
    $modern_ecommerce_custom_style .= "--theme-primary-color: {$color};";
    $modern_ecommerce_custom_style .= "--theme-heading-color: {$color_heading};";
    $modern_ecommerce_custom_style .= "--theme-text-color: {$color_text};";
    $modern_ecommerce_custom_style .= "--slider-bg-color: {$color_slider_bg};";
    $modern_ecommerce_custom_style .= "--theme-footer-color: {$color_footer_bg};";
$modern_ecommerce_custom_style .= "}";