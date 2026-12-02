<?php
/**
 * CLMRMS – Application settings
 */
return [
    'app_name'    => 'CLMRMS',
    'app_full'    => 'Computer Laboratory Maintenance System',
    'school'      => 'ACLC College of Mandaue',

    // Session
    'session_name' => 'CLMRMSSESSID',
    'session_lifetime' => 60 * 60 * 8, // 8 hours

    // Default admin (created by schema seed; change password after first login)
    'default_admin_user' => 'admin',
];
