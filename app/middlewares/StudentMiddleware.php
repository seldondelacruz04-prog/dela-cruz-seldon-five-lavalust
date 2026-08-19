<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class StudentMiddleware extends Controller
{
    public function index()
    {
        // Allow access to the student profile
        return true;
    }
}