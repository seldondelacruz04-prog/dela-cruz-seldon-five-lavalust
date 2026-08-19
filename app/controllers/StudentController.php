<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class StudentController extends Controller
{
    public function index()
    {
        $data['title'] = 'Student Home Page';
        $this->call->view('student/index', $data);
    }

    public function profile()
    {
        $student = [
            'student_id' => 'MCC2024-00031',       
            'name'       => 'Seldon Five S. Dela Cruz',   
            'course'     => 'BS Information Technology',
            'year'       => '3rd Year',
            'section'    => '3-F1',
            'email'      => 'seldondelacruz04@gmail.com',
            'address'    => 'Calapan City, Oriental Mindoro, Philippines', 
            'contact'    => '09633899538',
            'skills'     => 'Web Development, Graphic Design, Problem Solving',
            'hobbies'    => 'Coding, Gaming, Photography',
            'description'=> 'IT student passionate about building web applications and exploring new technologies.',
            'facebook'   => 'https://www.facebook.com/seldon.delacruz.2024',
            'instagram'  => 'https://instagram.com/sldndc',
            'github'     => 'https://github.com/seldondelacruz04-prog/dela-cruz-seldon-five-lavalust'
        ];

        $this->call->view('student/profile', $student);
    }

    // Test route: Allow access
    public function allow_access()
    {
        $_SESSION['student_access'] = true;
        redirect('student/profile');
    }

    // Test route: Block access
    public function block_access()
    {
        $_SESSION['student_access'] = false;
        redirect('student/profile');
    }
}