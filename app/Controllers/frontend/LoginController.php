<?php

namespace App\Controllers\frontend;

use App\Controllers\BaseController;
use App\Models\UserModel;


class LoginController extends BaseController
{
    public function index()
    {
        return view('frontend/pages/login');
    }

    public function authenticate()
    {
        $userModel = new UserModel();

        // Get Form Data
        $username = trim($this->request->getPost('username'));
        $password = trim($this->request->getPost('password'));
        $user = $userModel
            ->groupStart()
            ->where('login_id', $username)
            ->orWhere('email', $username)
            ->orWhere('mobile', $username)
            ->groupEnd()
            ->first();



        // Validation
        if (empty($username) || empty($password)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please enter Login ID/Email and Password.');
        }

        // Find User
        $user = $userModel
            ->groupStart()
            ->where('login_id', $username)
            ->orWhere('email', $username)
            ->orWhere('mobile', $username)
            ->groupEnd()
            ->first();

        // User Not Found
        if (!$user) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'User not found.');
        }

        // Password Check
        if (!password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid Password.');
        }

        // Account Status
        if ($user['status'] != 'active') {
            return redirect()->back()
                ->with('error', 'Your account is inactive.');
        }

        // Verification
        if ($user['is_verified'] != 1) {
            return redirect()->back()
                ->with('error', 'Your account is not verified.');
        }

        // Update Last Login
        $userModel->update($user['id'], [
            'last_login' => date('Y-m-d H:i:s')
        ]);

        // Create Session
        session()->set([
            'user_id'     => $user['id'],
            'login_id'    => $user['login_id'],
            'username'    => $user['username'],
            'email'       => $user['email'],
            'role_id'     => $user['role_id'],
            'logged_in'   => true
        ]);

        // ERP URL
        $erpURL = env('ERP_URL');

        // Redirect According To Role
        switch ($user['role_id']) {

            // Super Admin
            case 1:
                return redirect()->to('http://localhost/dscs_erp/admin/dashboard')
                    ->with('success', 'Welcome Super Admin!');

                // Admin
            case 2:

                return redirect()
                    ->to('http://localhost/dscs_erp/admin/dashboard')
                    ->with('success', 'Welcome Admin!');

                // Teacher
            case 3:

                return redirect()
                    ->to('http://localhost/dscs_erp/teacher/dashboard')
                    ->with('success', 'Welcome Teacher!');

                // Student
            case 4:

                return redirect()
                    ->to('http://localhost/dscs_erp/student/dashboard')
                    ->with('success', 'Welcome Student!');

            default:

                session()->destroy();

                return redirect()->back()
                    ->with('error', 'Invalid Role Assigned.');
        }
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')
            ->with('success', 'Logout Successfully.');
    }
}
