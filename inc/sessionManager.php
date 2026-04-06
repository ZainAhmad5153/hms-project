<?php

namespace sessionManager;

class sessionManager {

    public function Set($key, $value)
    {
        $_SESSION[$key] = $value;
        // Don't reset expire time here as it would extend session unnecessarily
    }
    
    public function Get($key)
    {
        if(isset($_SESSION[$key])) {
            return $_SESSION[$key];
        } else {
            return null;
        }
    }
    
    public function isExpired()
    {
        // Check if session has expire time set
        if(!isset($_SESSION['expire'])) {
            // If no expire time, session is considered valid but we should set one
            $_SESSION['start'] = time();
            $_SESSION['expire'] = $_SESSION['start'] + (30 * 60);
            return false;
        }
        
        $now = time();
        if ($now > $_SESSION['expire']) {
            session_unset();
            session_destroy();
            return true;
        } else {
            // Refresh the expire time to extend session on activity
            $_SESSION['start'] = time();
            $_SESSION['expire'] = $_SESSION['start'] + (30 * 60);
            return false;
        }
    }
    
    public function remove($key)
    {
        if(isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
    
    public function start()
    {
        if(session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Only initialize session times if they don't exist
        if(!isset($_SESSION['start'])) {
            $_SESSION['start'] = time();
            $_SESSION['expire'] = $_SESSION['start'] + (30 * 60);
        }
    }
    
    // Optional: Add a method to manually extend session
    public function extendSession()
    {
        $_SESSION['start'] = time();
        $_SESSION['expire'] = $_SESSION['start'] + (30 * 60);
    }
}