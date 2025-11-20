<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    //

    function index() {
        return view('admin.dashboard');
    }

    function settings() {
        return view('admin.settings');
    }
    function updateProfile(Request $request) {
        // Logic to update profile
    }
    function changePassword(Request $request) {
        // Logic to change password
    }
    function logout() {
        // Logic to logout
    }

    function addItemForm(){
        return view('admin.addItem');
    }
}
