<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function login($nim, $password)
    {
        $user = $this->db->get_where('users', ['nim' => $nim])->row();
        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return FALSE;
    }

    public function register($data)
    {
        return $this->db->insert('users', $data);
    }

    public function get_user($field, $value)
    {
        return $this->db->get_where('users', [$field => $value])->row();
    }

    public function insert_reset($email, $token, $expiredAt)
    {
        $this->db->insert('password_resets', [
            'email'      => $email,
            'token'      => $token,
            'expired_at' => $expiredAt,
        ]);
    }

    public function get_reset($token)
    {
        return $this->db->get_where('password_resets', ['token' => $token])->row();
    }

    public function delete_reset($email)
    {
        $this->db->delete('password_resets', ['email' => $email]);
    }

    public function update_password($email, $hash)
    {
        $this->db->where('email', $email);
        $this->db->update('users', ['password' => $hash]);
    }
}