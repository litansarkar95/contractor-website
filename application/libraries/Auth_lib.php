<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Auth_lib
{
    const MAX_ATTEMPTS  = 5;     // এতবার ভুল হলে লক
    const LOCK_MINUTES  = 15;    // কত মিনিট লক থাকবে
    const GENERIC_ERROR = 'Email or password is incorrect.';
    // অচেনা ইমেইলেও একই সময় লাগানোর জন্য নকল হ্যাশ (সময় দেখে ইমেইল চেনা যাবে না)
    const DUMMY_HASH    = '$2y$12$nhb8ajcbT2al7Falol2Sse9ZS6ygR6YX4.IVect7JXZVVGr6y5XAu';

    protected $CI;
    protected $cached = FALSE;
    protected $user   = NULL;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->model(array('user_model', 'audit_model'));
        $this->CI->load->library('session');
    }

    /**
     * লগইন আইডি কোন ধরনের তা বোঝা: email / phone / username
     * @return array(type, normalized_value)
     */
    public function classify($login)
    {
        $login = trim($login);
        if (strpos($login, '@') !== FALSE)
        {
            return array('email', strtolower($login));
        }
        if (preg_match('/^[+0-9\s\-()]+$/', $login))
        {
            return array('phone', $this->normalize_phone($login));
        }
        return array('username', strtolower($login));
    }

    /** +8801712-345678 / 8801712345678 / 01712 345678  →  01712345678 (না মিললে মূল সংখ্যাই) */
    public function normalize_phone($phone)
    {
        $d = preg_replace('/\D+/', '', $phone);
        if (strpos($d, '880') === 0 && strlen($d) === 13)
        {
            $d = '0' . substr($d, 3);
        }
        return $d;
    }

    /** @return array(bool ok, string error) */
    public function attempt($login, $password)
    {
        list($type, $value) = $this->classify($login);
        $row = $this->CI->user_model->get_by_login($type, $value);

        if ( ! $row)
        {
            password_verify($password, self::DUMMY_HASH);
            $this->CI->audit_model->log(NULL, 'login_failed', 'login_credential', NULL, NULL, array('login' => $value));
            return array(FALSE, self::GENERIC_ERROR);
        }

        if ($row->is_locked)
        {
            return array(FALSE, $this->lock_message((int) $row->lock_minutes_left));
        }

        if ( ! (int) $row->is_active || ! password_verify($password, $row->password_hash))
        {
            $locked = (int) $row->is_active
                ? $this->CI->user_model->record_failure($row, self::MAX_ATTEMPTS, self::LOCK_MINUTES)
                : FALSE;
            $this->CI->audit_model->log($row->id, $locked ? 'login_locked' : 'login_failed', 'login_credential', $row->id);
            return array(FALSE, $locked ? $this->lock_message(self::LOCK_MINUTES) : self::GENERIC_ERROR);
        }

        // সফল
        if (password_needs_rehash($row->password_hash, PASSWORD_BCRYPT))
        {
            $this->CI->user_model->update_password($row->id, $this->hash($password), $row->must_change_password);
        }
        $this->CI->session->sess_regenerate(TRUE);
        $this->CI->session->set_userdata('auth_user_id', (int) $row->id);
        $this->CI->user_model->record_success($row->id, $this->CI->input->ip_address());
        $this->CI->audit_model->log($row->id, 'login', 'login_credential', $row->id);
        $this->cached = FALSE;
        return array(TRUE, '');
    }

    /**  */
    public function user()
    {
        if ($this->cached)
        {
            return $this->user;
        }
        $id = (int) $this->CI->session->userdata('auth_user_id');
        $this->user = $id ? $this->CI->user_model->get_active($id) : NULL;
        if ($this->user)
        {
            $this->user->permission_list = $this->CI->user_model->permission_codes($this->user->role_id);
        }
        elseif ($id)
        {
            $this->CI->session->unset_userdata('auth_user_id');
        }
        $this->cached = TRUE;
        return $this->user;
    }

    /** 'menus.edit' — "*" বা "menus.*" থাকলেও চলবে */
    public function can($perm)
    {
        $u = $this->user();
        if ( ! $u)
        {
            return FALSE;
        }
        foreach ($u->permission_list as $p)
        {
            if ($p === '*' || $p === $perm)
            {
                return TRUE;
            }
            if (substr($p, -2) === '.*' && strpos($perm, substr($p, 0, -1)) === 0)
            {
                return TRUE;
            }
        }
        return FALSE;
    }

    public function logout()
    {
        $u = $this->user();
        if ($u)
        {
            $this->CI->audit_model->log($u->id, 'logout', 'login_credential', $u->id);
        }
        $this->CI->session->sess_destroy();
        $this->cached = FALSE;
        $this->user   = NULL;
    }

    public function hash($password)
    {
        return password_hash($password, PASSWORD_BCRYPT, array('cost' => 12));
    }

    protected function lock_message($minutes)
    {
        $bn = strtr((string) max(1, (int) $minutes), array(
            '0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪',
            '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯'));
        return 'অনেকবার ভুল চেষ্টা হয়েছে। অ্যাকাউন্ট ' . $bn . ' মিনিটের জন্য লক করা হয়েছে।';
    }
}
