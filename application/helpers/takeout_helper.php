<?php

function is_logged_in()
{
    $ci = get_instance();
    if (!$ci->session->userdata('role') || $ci->session->userdata('userid') == "") {
        redirect('Login');
    } else {
        $role_id = $ci->session->userdata('role');
        $menu = $ci->uri->segment(1);
        $roleId = $ci->db->get_where('ms_role', ['role' => $role_id])->row_array();
        $role_id_new = $roleId['id'];

        // Query all rows that match the module_url
        $queryMenu = $ci->db->get_where('ms_module', ['module_url' => $menu]);
        
        $accessGranted = false;

        foreach ($queryMenu->result_array() as $menuRow) {
            $menu_id = $menuRow['id'];

            // Check if the user has access to this menu_id
            $userAccess = $ci->db->get_where('ms_module_link', [
                'role_id' => $role_id_new,
                'module_id' => $menu_id,
                'status' => 1
            ]);

            // If access is found, set the flag to true
            if ($userAccess->num_rows() > 0) {
                $accessGranted = true;
                break;
            }
        }

        // If no access is granted to any of the menu_id, redirect to Blocked
        if (!$accessGranted) {
            redirect('Blocked');
        }
    }
}


