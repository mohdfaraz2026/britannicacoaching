<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
// Agent
$route['agent-login'] = 'AgentLogin/login';
$route['agent-signup'] = 'AgentLogin/Signup';
$route['register'] = 'AgentLogin/Register';
$route['thankyou'] = 'AgentLogin/Thankyou';
$route['signin'] = 'AgentLogin/signin';
$route['logout'] = 'AgentLogin/Logout';
$route['contact-details'] = 'Agent/ContactDetail';
$route['agent-documents'] = 'Agent/AgentDocument';
$route['brochure-request'] = 'Agent/BrochureRequest';
$route['downloads'] = 'Agent/Downloads';
$route['your-students'] = 'Agent/AgentStudent';

$route['contact-information'] = 'Landing/index';
$route['get-info'] = 'Landing/GetInfo';
$route['migration-info'] = 'Landing/MigrationInfo';


//COUNSELLOR
$route['counsellor-login'] = 'CounsellorLogin/login';
$route['counsellor-task'] = 'Counsellor/Task';
$route['counsellor-report'] = 'Counsellor/report';
$route['counsellor-report/(:any)/(:any)'] = 'Counsellor/report/$1/$2';

// TUTOR
$route['tutor-login'] = 'TutorLogin/login';
$route['tutor-dashboard'] = 'Tutor/index';
$route['tutor-profile'] = 'Tutor/Profile';
$route['tutor-classes'] = 'Tutor/Classes';
$route['tutor-upload/(:any)'] = 'Tutor/Upload/$1';
$route['tutor-upload'] = 'Tutor/Upload/';
$route['tutor-upload/(:any)/(:any)/(:any)'] = 'Tutor/Upload/$1/$2/$3';
$route['tutor-students'] = 'Tutor/Students/';
$route['tutor-students/(:any)/(:any)/(:any)'] = 'Tutor/Students/$1/$2/$3';
$route['tutor-student/(:any)'] = 'Tutor/studentProfile/$1';

// STUDENT
$route['student-login'] = 'StudentLogin/login';
$route['student-dashboard'] = 'Student/index';
$route['student-profile'] = 'Student/Profile';
$route['student-notes'] = 'Student/studentNotes';

//ADMIN
$route['admin-login'] = 'AdminLogin/login';
$route['admin-dashboard'] = 'Admin/index';
$route['admin-profile'] = 'Admin/Profile';
$route['admin-counsellor'] = 'Admin/Counsellor';

//REGISTRATION FORM
$route['user-registration'] = 'Common/userRegister';
$route['registeration-success'] = 'Common/registerSuccess';

//**DEMO SCHEDULE CALANDER **//
$route['demo-schedule-calander'] = 'DemoScheduleCalander';

$route['default_controller'] = 'Welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
