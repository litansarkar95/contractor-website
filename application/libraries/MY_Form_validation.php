<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Form_validation extends CI_Form_validation
{
    public function __construct($rules = array())
    {
        parent::__construct($rules);

   $this->set_message('required',             '{field} is required.');
$this->set_message('isset',                '{field} is required.');
$this->set_message('valid_email',          '{field} must be a valid email address.');
$this->set_message('min_length',           '{field} must be at least {param} characters long.');
$this->set_message('max_length',           '{field} cannot exceed {param} characters.');
$this->set_message('matches',              '{field} does not match.');
$this->set_message('alpha_dash',           '{field} may only contain alpha-numeric characters, underscores, and dashes.');
$this->set_message('in_list',              '{field} must be a valid value.');
$this->set_message('is_natural',           '{field} must be an integer (0 or greater).');
$this->set_message('is_natural_no_zero',   '{field} must be a valid value.');
$this->set_message('safe_url',             '{field} is not a safe URL.');
$this->set_message('bi_icon',              '{field} has an invalid format (e.g., bi-house).');
$this->set_message('css_classes',          '{field} may only contain letters, numbers, dashes, underscores, and spaces.');
$this->set_message('strong_password',      '{field} must be at least 8 characters long and contain at least one letter and one number.');
$this->set_message('unique_except',        'This {field} already exists.');

        $this->set_error_delimiters('', '');
    }

    /** Safe */
    public function safe_url($str)
    {
        if ($str === '' OR $str === NULL)
        {
            return TRUE;
        }
        if (preg_match('/^\s*(javascript|data|vbscript):/i', $str))
        {
            return FALSE;
        }
        return ! preg_match('/[\s<>"\'\\\\\x00-\x1F]/u', $str);
    }

    /** Bootstrap Icons  */
    public function bi_icon($str)
    {
        return ($str === '' OR $str === NULL) ? TRUE : (bool) preg_match('/^bi-[a-z0-9]+(-[a-z0-9]+)*$/', $str);
    }

    /** */
    public function css_classes($str)
    {
        return ($str === '' OR $str === NULL) ? TRUE : (bool) preg_match('/^[A-Za-z0-9_ \-]+$/', $str);
    }

    public function strong_password($str)
    {
        return strlen($str) >= 8 && preg_match('/[A-Za-z]/', $str) && preg_match('/[0-9]/', $str);
    }

    /**
     * edit 
     * : unique_except[menus.slug,5]  -id)
     */
    public function unique_except($str, $param)
    {
        $parts = explode(',', $param);
        $tf    = explode('.', $parts[0]);
        if (count($tf) !== 2)
        {
            return FALSE;
        }
        $this->CI->db->where($tf[1], $str);
        if (isset($parts[1]) && (int) $parts[1] > 0)
        {
            $this->CI->db->where('id !=', (int) $parts[1]);
        }
        return $this->CI->db->limit(1)->get($tf[0])->num_rows() === 0;
    }
}
