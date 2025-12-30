<?php
namespace App\Models;

use App\Core\Model;

class Setting extends Model {
    
    protected $table = 'settings';
    
    /**
     * Get site settings (latest record)
     */
    public function getSiteSettings() {
        return $this->last('id');
    }
    
    /**
     * Get specific setting value
     */
    public function get($key, $default = null) {
        $setting = $this->findBy('key', $key);
        return $setting ? $setting['value'] : $default;
    }
    
    /**
     * Update or create setting
     */
    public function set($key, $value) {
        $existing = $this->findBy('key', $key);
        
        if ($existing) {
            return $this->update($existing['id'], ['value' => $value]);
        } else {
            return $this->create([
                'key' => $key,
                'value' => $value,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
    }
}