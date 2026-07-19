<?php
defined('BASEPATH') or exit('No direct script access allowed');

function is_logged_in()
{
    $CI = get_instance();
    if (!$CI->session->userdata('email')) {
        redirect('auth');
    } else {
        $role_id = $CI->session->userdata('role_id');
        // Cek apakah admin?
        if ($role_id != 1) {
            redirect('auth/blocked');
        }
    }
}
