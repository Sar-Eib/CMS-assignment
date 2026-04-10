<?php
/*
Plugin Name: Mit Custom CMS Plugin
Description: Et samlet plugin der viser hooks i både frontend og backend (Admin Notice, Dashboard Widget og Footer hilsen).
Version: 1.2
Author: Dit Navn
*/

// 1. FRONTEND: En hilsen i bunden af sitet
function min_custom_footer_hilsen() {
    echo '<div style="text-align:center; padding:20px; background:#764ba2; color:white; font-family:sans-serif;">
            🚀 Dette site er under udvikling - CMS Opgave 2026
          </div>';
}
add_action('wp_footer', 'min_custom_footer_hilsen');

// 2. BACKEND: En gul besked øverst i admin-panelet
function cms_opgave_admin_notice() {
    echo '<div class="notice notice-warning is-dismissible">
             <p><strong>Opgave-tjek:</strong> Husk at tjekke om alle billeder i galleriet har "Alt-tekst" for bedre SEO/Accessibility!</p>
          </div>';
}
add_action('admin_notices', 'cms_opgave_admin_notice');

// 3. BACKEND: En lille huskeliste direkte på Dashboard-forsiden
function cms_dashboard_widget() {
    wp_add_dashboard_widget('cms_opgave_widget', '📌 Projekt Status', 'cms_widget_indhold');
}
function cms_widget_indhold() {
    echo "<p>Status på CMS opgave:</p>
          <ul>
            <li>✅ WordPress Environment: <strong>WAMP</strong></li>
            <li>✅ Custom Theme: <strong>Modern Gallery</strong></li>
            <li>✅ Custom Plugin: <strong>Active</strong></li>
          </ul>";
}
add_action('wp_dashboard_setup', 'cms_dashboard_widget');